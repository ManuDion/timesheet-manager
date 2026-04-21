<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureRole(['super_admin', 'org_admin']);

        $users = User::query()
            ->with('organization')
            ->when(! $request->user()->isSuperAdmin(), fn ($query) => $query->where('organization_id', $request->user()->organization_id))
            ->orderBy('first_name')
            ->paginate(12);

        $organizations = $request->user()->isSuperAdmin()
            ? Organization::orderBy('name')->get()
            : collect([$request->user()->organization]);

        return view('users.index', compact('users', 'organizations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureRole(['super_admin', 'org_admin']);

        $organizationId = $request->user()->isSuperAdmin()
            ? (int) $request->input('organization_id')
            : (int) $request->user()->organization_id;

        if ($request->user()->hasRole('org_admin') && $request->input('role') === 'super_admin') {
            abort(403);
        }

        $data = $request->validate([
            'organization_id' => ['nullable', 'exists:organizations,id'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(User::ROLES)],
            'position' => ['nullable', 'string', 'max:100'],
            'phone_number' => ['nullable', 'string', 'max:50'],
            'daily_hours_target' => ['required', 'numeric', 'min:1', 'max:24'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            ...$data,
            'organization_id' => $organizationId ?: null,
            'password' => Hash::make($data['password']),
        ]);

        ActivityLogger::log('user.created', $user, 'Utilisateur créé.');

        return back()->with('success', 'Utilisateur créé avec succès.');
    }

    public function edit(User $user): View
    {
        $this->ensureRole(['super_admin', 'org_admin']);

        if (! auth()->user()->isSuperAdmin()) {
            $this->ensureOrganization((int) $user->organization_id);
        }

        $organizations = auth()->user()->isSuperAdmin()
            ? Organization::orderBy('name')->get()
            : collect([auth()->user()->organization]);

        return view('users.edit', compact('user', 'organizations'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->ensureRole(['super_admin', 'org_admin']);

        if (! auth()->user()->isSuperAdmin()) {
            $this->ensureOrganization((int) $user->organization_id);
        }

        if ($request->user()->hasRole('org_admin') && $request->input('role') === 'super_admin') {
            abort(403);
        }

        $data = $request->validate([
            'organization_id' => ['nullable', 'exists:organizations,id'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(User::ROLES)],
            'position' => ['nullable', 'string', 'max:100'],
            'phone_number' => ['nullable', 'string', 'max:50'],
            'daily_hours_target' => ['required', 'numeric', 'min:1', 'max:24'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $payload = [
            ...$data,
            'organization_id' => $request->user()->isSuperAdmin()
                ? ($data['organization_id'] ?? null)
                : $request->user()->organization_id,
        ];

        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        } else {
            unset($payload['password']);
        }

        $user->update($payload);

        ActivityLogger::log('user.updated', $user, 'Utilisateur mis à jour.');

        return redirect()->route('users.index')->with('success', 'Utilisateur mis à jour.');
    }
}
