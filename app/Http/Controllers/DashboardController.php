<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\Project;
use App\Models\Timesheet;
use App\Models\TimesheetSubmission;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $month = Carbon::createFromFormat('Y-m', $request->string('month', now()->format('Y-m'))->value());

        $projectsQuery = Project::query();
        $leaveQuery = LeaveRequest::query();

        if (! $user->isSuperAdmin()) {
            $projectsQuery->where('organization_id', $user->organization_id);
            $leaveQuery->where('organization_id', $user->organization_id);
        }

        $projectCount = $projectsQuery->count();
        $activeProjectCount = (clone $projectsQuery)->where('status', 'active')->count();
        $pendingLeaveCount = (clone $leaveQuery)->where('status', 'pending')->count();

        $myHours = Timesheet::query()
            ->where('user_id', $user->id)
            ->whereYear('date', $month->year)
            ->whereMonth('date', $month->month)
            ->sum('hours_work');

        $mySubmission = TimesheetSubmission::query()
            ->where('user_id', $user->id)
            ->where('year', $month->year)
            ->where('month', $month->month)
            ->first();

        $pendingApprovals = collect();

        if ($user->hasRole('supervisor')) {
            $pendingApprovals = TimesheetSubmission::with('user')
                ->where('supervisor_id', $user->id)
                ->where('status', 'submitted')
                ->latest()
                ->take(5)
                ->get();
        }

        if ($user->hasRole('hr_director')) {
            $pendingApprovals = TimesheetSubmission::with('user')
                ->where('organization_id', $user->organization_id)
                ->where('status', 'approved_by_supervisor')
                ->latest()
                ->take(5)
                ->get();
        }

        $latestTimesheets = Timesheet::with('project')
            ->where('user_id', $user->id)
            ->latest('date')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'month',
            'projectCount',
            'activeProjectCount',
            'pendingLeaveCount',
            'myHours',
            'mySubmission',
            'pendingApprovals',
            'latestTimesheets'
        ));
    }
}
