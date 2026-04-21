<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function index(): View
    {
        $this->ensureRole(['super_admin']);

        $organizations = Organization::latest()->paginate(10);

        return view('organizations.index', compact('organizations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureRole(['super_admin']);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:organizations,code'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $organization = Organization::create([
            ...$data,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLogger::log('organization.created', $organization, 'Nouvelle organisation créée.');

        return back()->with('success', 'Organisation créée avec succès.');
    }

    public function edit(Organization $organization): View
    {
        $this->ensureRole(['super_admin']);

        return view('organizations.edit', compact('organization'));
    }

    public function update(Request $request, Organization $organization): RedirectResponse
    {
        $this->ensureRole(['super_admin']);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', Rule::unique('organizations', 'code')->ignore($organization->id)],
            'email' => ['nullable', 'email', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $organization->update([
            ...$data,
            'is_active' => $request->boolean('is_active', false),
        ]);

        ActivityLogger::log('organization.updated', $organization, 'Organisation mise à jour.');

        return redirect()->route('organizations.index')->with('success', 'Organisation mise à jour.');
    }
}
