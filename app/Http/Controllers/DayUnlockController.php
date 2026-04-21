<?php

namespace App\Http\Controllers;

use App\Models\DayUnlock;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DayUnlockController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = DayUnlock::with(['user', 'grantedBy'])->latest('date');

        if ($user->hasAnyRole(['supervisor', 'org_admin', 'super_admin'])) {
            if (! $user->isSuperAdmin()) {
                $query->where('organization_id', $user->organization_id);
            }
        } else {
            $query->where('user_id', $user->id);
        }

        $unlocks = $query->paginate(12);

        $staffMembers = User::where('organization_id', $user->organization_id)
            ->whereIn('role', ['staff', 'project_manager', 'supervisor'])
            ->orderBy('first_name')
            ->get();

        return view('day_unlocks.index', compact('unlocks', 'staffMembers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureRole(['supervisor', 'org_admin', 'super_admin']);

        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'date' => ['required', 'date'],
            'reason' => ['required', 'string'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $user = User::findOrFail($data['user_id']);

        if (! $request->user()->isSuperAdmin()) {
            $this->ensureOrganization((int) $user->organization_id);
        }

        $unlock = DayUnlock::create([
            ...$data,
            'organization_id' => $user->organization_id,
            'granted_by' => $request->user()->id,
            'is_used' => false,
        ]);

        ActivityLogger::log('day_unlock.created', $unlock, 'Déblocage de journée accordé.');

        return back()->with('success', 'Déblocage enregistré.');
    }
}
