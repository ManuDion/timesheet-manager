<?php

namespace App\Http\Controllers;

use App\Models\ProjectAssignment;
use App\Models\Timesheet;
use App\Models\TimesheetSubmission;
use App\Support\ActivityLogger;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TimesheetSubmissionController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'month' => ['required', 'date_format:Y-m'],
        ]);

        $month = Carbon::createFromFormat('Y-m', $data['month']);
        $user = $request->user();

        $timesheets = Timesheet::where('user_id', $user->id)
            ->whereYear('date', $month->year)
            ->whereMonth('date', $month->month)
            ->get();

        if ($timesheets->isEmpty()) {
            return back()->withErrors([
                'month' => 'Aucune feuille de temps trouvée pour ce mois.',
            ]);
        }

        $supervisorId = ProjectAssignment::where('user_id', $user->id)
            ->whereNotNull('report_to')
            ->value('report_to');

        $submission = TimesheetSubmission::updateOrCreate(
            [
                'user_id' => $user->id,
                'year' => $month->year,
                'month' => $month->month,
            ],
            [
                'organization_id' => $user->organization_id,
                'status' => 'submitted',
                'signed_at' => now(),
                'submitted_at' => now(),
                'supervisor_id' => $supervisorId,
                'comments' => null,
            ]
        );

        Timesheet::where('user_id', $user->id)
            ->whereYear('date', $month->year)
            ->whereMonth('date', $month->month)
            ->update(['submission_id' => $submission->id]);

        ActivityLogger::log('timesheet.submitted', $submission, 'Mois soumis pour validation.', [
            'month' => $data['month'],
        ]);

        return redirect()->route('timesheets.index', ['month' => $data['month']])->with('success', 'Le mois a été soumis pour validation.');
    }
}
