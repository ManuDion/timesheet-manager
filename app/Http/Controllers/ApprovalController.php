<?php

namespace App\Http\Controllers;

use App\Models\TimesheetSubmission;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApprovalController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = TimesheetSubmission::with(['user', 'supervisor', 'hrDirector']);

        if ($user->hasRole('supervisor')) {
            $query->where('supervisor_id', $user->id)->where('status', 'submitted');
        } elseif ($user->hasRole('hr_director')) {
            $query->where('organization_id', $user->organization_id)->where('status', 'approved_by_supervisor');
        } elseif (! $user->isSuperAdmin() && ! $user->hasRole('org_admin')) {
            abort(403);
        }

        if ($user->hasRole('org_admin') && ! $user->isSuperAdmin()) {
            $query->where('organization_id', $user->organization_id);
        }

        $submissions = $query->latest()->paginate(12);

        return view('approvals.index', compact('submissions'));
    }

    public function update(Request $request, TimesheetSubmission $submission): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'comments' => ['nullable', 'string'],
        ]);

        $user = $request->user();

        if (! $user->isSuperAdmin()) {
            $this->ensureOrganization((int) $submission->organization_id);
        }

        if ($user->hasRole('supervisor')) {
            abort_unless($submission->supervisor_id === $user->id && $submission->status === 'submitted', 403);

            $submission->update([
                'status' => $data['decision'] === 'approve' ? 'approved_by_supervisor' : 'rejected_by_supervisor',
                'supervisor_approved_at' => $data['decision'] === 'approve' ? now() : null,
                'comments' => $data['comments'],
            ]);
        } elseif ($user->hasRole('hr_director') || $user->hasRole('org_admin') || $user->isSuperAdmin()) {
            abort_unless(in_array($submission->status, ['approved_by_supervisor', 'submitted'], true), 403);

            $submission->update([
                'status' => $data['decision'] === 'approve' ? 'ready_to_pay' : 'rejected_by_hr',
                'hr_director_id' => $user->id,
                'hr_approved_at' => $data['decision'] === 'approve' ? now() : null,
                'comments' => $data['comments'],
            ]);
        } else {
            abort(403);
        }

        ActivityLogger::log('timesheet.approval_updated', $submission, 'Décision de validation enregistrée.', [
            'decision' => $data['decision'],
        ]);

        return back()->with('success', 'Décision enregistrée avec succès.');
    }
}
