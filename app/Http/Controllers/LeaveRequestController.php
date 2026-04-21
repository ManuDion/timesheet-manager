<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LeaveRequestController extends Controller
{
    public function index(Request $request): View
    {
        $query = LeaveRequest::with(['user', 'supervisorCopy', 'approver']);

        if ($request->user()->hasAnyRole(['hr_director', 'org_admin']) || $request->user()->isSuperAdmin()) {
            if (! $request->user()->isSuperAdmin()) {
                $query->where('organization_id', $request->user()->organization_id);
            }
        } else {
            $query->where('user_id', $request->user()->id);
        }

        $leaveRequests = $query->latest()->paginate(12);

        $supervisors = User::where('organization_id', $request->user()->organization_id)
            ->whereIn('role', ['supervisor', 'project_manager', 'org_admin'])
            ->orderBy('first_name')
            ->get();

        return view('leave_requests.index', compact('leaveRequests', 'supervisors'));
    }

    public function create(Request $request): View
    {
        $supervisors = User::where('organization_id', $request->user()->organization_id)
            ->whereIn('role', ['supervisor', 'project_manager', 'org_admin'])
            ->orderBy('first_name')
            ->get();

        return view('leave_requests.create', compact('supervisors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['leave', 'permission', 'compensation_rest'])],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after_or_equal:starts_at'],
            'copied_supervisor_id' => ['nullable', 'exists:users,id'],
            'reason' => ['required', 'string'],
        ]);

        $leaveRequest = LeaveRequest::create([
            ...$data,
            'organization_id' => $request->user()->organization_id,
            'user_id' => $request->user()->id,
            'status' => 'pending',
        ]);

        ActivityLogger::log('leave_request.created', $leaveRequest, 'Demande de congé / permission créée.');

        return redirect()->route('leave-requests.index')->with('success', 'Demande enregistrée.');
    }

    public function updateStatus(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $this->ensureRole(['hr_director', 'org_admin', 'super_admin']);

        if (! auth()->user()->isSuperAdmin()) {
            $this->ensureOrganization((int) $leaveRequest->organization_id);
        }

        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
            'decision_comment' => ['nullable', 'string'],
        ]);

        $leaveRequest->update([
            'status' => $data['status'],
            'decision_comment' => $data['decision_comment'] ?? null,
            'approver_id' => $request->user()->id,
            'approved_at' => $data['status'] === 'approved' ? now() : null,
            'rejected_at' => $data['status'] === 'rejected' ? now() : null,
        ]);

        ActivityLogger::log('leave_request.updated', $leaveRequest, 'Statut de demande mis à jour.', [
            'status' => $data['status'],
        ]);

        return back()->with('success', 'Statut mis à jour.');
    }
}
