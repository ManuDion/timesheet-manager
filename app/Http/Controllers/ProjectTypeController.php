<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\ProjectType;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectTypeController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureRole(['super_admin', 'org_admin']);

        $types = ProjectType::with('organization')
            ->when(! $request->user()->isSuperAdmin(), fn ($query) => $query->where('organization_id', $request->user()->organization_id))
            ->latest()
            ->paginate(10);

        $organizations = $request->user()->isSuperAdmin()
            ? Organization::orderBy('name')->get()
            : collect([$request->user()->organization]);

        return view('project_types.index', compact('types', 'organizations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureRole(['super_admin', 'org_admin']);

        $data = $request->validate([
            'organization_id' => ['nullable', 'exists:organizations,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $type = ProjectType::create([
            ...$data,
            'organization_id' => $request->user()->isSuperAdmin()
                ? (int) $request->input('organization_id')
                : (int) $request->user()->organization_id,
        ]);

        ActivityLogger::log('project_type.created', $type, 'Type de projet créé.');

        return back()->with('success', 'Type de projet créé.');
    }

    public function edit(ProjectType $projectType): View
    {
        $this->ensureRole(['super_admin', 'org_admin']);

        if (! auth()->user()->isSuperAdmin()) {
            $this->ensureOrganization((int) $projectType->organization_id);
        }

        $organizations = auth()->user()->isSuperAdmin()
            ? Organization::orderBy('name')->get()
            : collect([auth()->user()->organization]);

        return view('project_types.edit', ['type' => $projectType, 'organizations' => $organizations]);
    }

    public function update(Request $request, ProjectType $projectType): RedirectResponse
    {
        $this->ensureRole(['super_admin', 'org_admin']);

        if (! auth()->user()->isSuperAdmin()) {
            $this->ensureOrganization((int) $projectType->organization_id);
        }

        $data = $request->validate([
            'organization_id' => ['nullable', 'exists:organizations,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $projectType->update([
            ...$data,
            'organization_id' => auth()->user()->isSuperAdmin()
                ? (int) ($data['organization_id'] ?? $projectType->organization_id)
                : auth()->user()->organization_id,
        ]);

        ActivityLogger::log('project_type.updated', $projectType, 'Type de projet mis à jour.');

        return redirect()->route('project-types.index')->with('success', 'Type de projet mis à jour.');
    }
}
