<?php

namespace App\Http\Controllers;

use App\Models\DayUnlock;
use App\Models\Project;
use App\Models\Timesheet;
use App\Models\TimesheetSubmission;
use App\Support\ActivityLogger;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TimesheetController extends Controller
{
    public function index(Request $request): View
    {
        $monthValue = $request->string('month', now()->format('Y-m'))->value();
        $month = Carbon::createFromFormat('Y-m', $monthValue);

        $entries = Timesheet::with('project')
            ->where('user_id', $request->user()->id)
            ->whereYear('date', $month->year)
            ->whereMonth('date', $month->month)
            ->when($request->filled('project_id'), fn ($query) => $query->where('project_id', $request->integer('project_id')))
            ->orderByDesc('date')
            ->paginate(15);

        $projects = $request->user()->assignedProjects()
            ->wherePivot('active', true)
            ->orderBy('name')
            ->get();

        $submission = TimesheetSubmission::where('user_id', $request->user()->id)
            ->where('year', $month->year)
            ->where('month', $month->month)
            ->first();

        $dailyTotals = Timesheet::query()
            ->select('date', DB::raw('SUM(hours_work) as total'))
            ->where('user_id', $request->user()->id)
            ->whereYear('date', $month->year)
            ->whereMonth('date', $month->month)
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        $unlocks = DayUnlock::where('user_id', $request->user()->id)
            ->whereYear('date', $month->year)
            ->whereMonth('date', $month->month)
            ->latest('date')
            ->get();

        return view('timesheets.index', compact('entries', 'projects', 'submission', 'month', 'dailyTotals', 'unlocks'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'date' => ['required', 'date'],
            'project_id' => ['required', 'exists:projects,id'],
            'hours_work' => ['required', 'numeric', 'min:0.5', 'max:24'],
            'notes' => ['required', 'string'],
        ]);

        $user = $request->user();
        $date = Carbon::parse($data['date'])->startOfDay();
        $project = Project::findOrFail($data['project_id']);

        if (! $user->assignedProjects()->where('project_id', $project->id)->exists()) {
            abort(403, 'Vous n’êtes pas affecté à ce projet.');
        }

        if (! $this->isEntryAllowed($user->id, $date)) {
            return back()->withErrors([
                'date' => 'La saisie rétroactive est bloquée. Faites valider un déblocage par votre superviseur.',
            ])->withInput();
        }

        $this->ensureSubmissionEditable($user->id, $date);

        $existingHours = Timesheet::where('user_id', $user->id)
            ->whereDate('date', $date->toDateString())
            ->where('project_id', '!=', $project->id)
            ->sum('hours_work');

        if (($existingHours + (float) $data['hours_work']) > (float) $user->daily_hours_target) {
            return back()->withErrors([
                'hours_work' => 'Le total journalier dépasse le plafond défini pour cet employé.',
            ])->withInput();
        }

        $timesheet = Timesheet::updateOrCreate(
            [
                'user_id' => $user->id,
                'project_id' => $project->id,
                'date' => $date->toDateString(),
            ],
            [
                'organization_id' => $user->organization_id,
                'hours_work' => $data['hours_work'],
                'notes' => $data['notes'],
                'submission_id' => null,
            ]
        );

        DayUnlock::where('user_id', $user->id)
            ->whereDate('date', $date->toDateString())
            ->where('is_used', false)
            ->update(['is_used' => true]);

        ActivityLogger::log('timesheet.saved', $timesheet, 'Feuille de temps enregistrée.');

        return redirect()->route('timesheets.index', ['month' => $date->format('Y-m')])->with('success', 'Feuille de temps enregistrée.');
    }

    public function edit(Timesheet $timesheet): View
    {
        abort_if($timesheet->user_id !== auth()->id(), 403);

        $projects = auth()->user()->assignedProjects()->wherePivot('active', true)->orderBy('name')->get();

        return view('timesheets.edit', compact('timesheet', 'projects'));
    }

    public function update(Request $request, Timesheet $timesheet): RedirectResponse
    {
        abort_if($timesheet->user_id !== $request->user()->id, 403);

        $data = $request->validate([
            'date' => ['required', 'date'],
            'project_id' => ['required', 'exists:projects,id'],
            'hours_work' => ['required', 'numeric', 'min:0.5', 'max:24'],
            'notes' => ['required', 'string'],
        ]);

        $date = Carbon::parse($data['date'])->startOfDay();

        if (! $this->isEntryAllowed($request->user()->id, $date)) {
            return back()->withErrors([
                'date' => 'Modification interdite pour cette date sans déblocage valide.',
            ])->withInput();
        }

        $this->ensureSubmissionEditable($request->user()->id, $date);

        $existingHours = Timesheet::where('user_id', $request->user()->id)
            ->whereDate('date', $date->toDateString())
            ->where('id', '!=', $timesheet->id)
            ->where('project_id', '!=', $data['project_id'])
            ->sum('hours_work');

        if (($existingHours + (float) $data['hours_work']) > (float) $request->user()->daily_hours_target) {
            return back()->withErrors([
                'hours_work' => 'Le total journalier dépasse le plafond défini.',
            ])->withInput();
        }

        $timesheet->update([
            'project_id' => $data['project_id'],
            'date' => $date->toDateString(),
            'hours_work' => $data['hours_work'],
            'notes' => $data['notes'],
            'submission_id' => null,
        ]);

        ActivityLogger::log('timesheet.updated', $timesheet, 'Feuille de temps modifiée.');

        return redirect()->route('timesheets.index', ['month' => $date->format('Y-m')])->with('success', 'Feuille de temps mise à jour.');
    }

    public function destroy(Timesheet $timesheet): RedirectResponse
    {
        abort_if($timesheet->user_id !== auth()->id(), 403);

        $this->ensureSubmissionEditable($timesheet->user_id, Carbon::parse($timesheet->date));

        $month = Carbon::parse($timesheet->date)->format('Y-m');
        $timesheet->delete();

        ActivityLogger::log('timesheet.deleted', null, 'Feuille de temps supprimée.');

        return redirect()->route('timesheets.index', ['month' => $month])->with('success', 'Feuille de temps supprimée.');
    }

    protected function isEntryAllowed(int $userId, Carbon $date): bool
    {
        if ($date->isToday()) {
            return true;
        }

        if ($date->isFuture()) {
            return false;
        }

        return DayUnlock::where('user_id', $userId)
            ->whereDate('date', $date->toDateString())
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })
            ->exists();
    }

    protected function ensureSubmissionEditable(int $userId, Carbon $date): void
    {
        $submission = TimesheetSubmission::where('user_id', $userId)
            ->where('year', $date->year)
            ->where('month', $date->month)
            ->first();

        if ($submission && ! in_array($submission->status, ['rejected_by_supervisor', 'rejected_by_hr'], true)) {
            abort(403, 'Cette période a déjà été soumise et ne peut plus être modifiée.');
        }
    }
}
