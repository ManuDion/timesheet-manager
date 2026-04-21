<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Organization;
use App\Models\Project;
use App\Models\ProjectType;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $projects = Project::with(['client', 'projectType', 'owner', 'organization'])
            ->when(! $request->user()->isSuperAdmin(), fn ($query) => $query->where('organization_id', $request->user()->organization_id))
            ->latest()
            ->paginate(10);

        return view('projects.index', compact('projects'));
    }

    public function create(Request $request): View
    {
        $this->ensureRole(['super_admin', 'org_admin']);

        $organizationId = $request->user()->isSuperAdmin()
            ? (int) $request->input('organization_id', 0)
            : (int) $request->user()->organization_id;

        $organizations = $request->user()->isSuperAdmin() ? Organization::orderBy('name')->get() : collect([$request->user()->organization]);
        $clients = Client::when($organizationId, fn ($query) => $query->where('organization_id', $organizationId))->orderBy('name')->get();
        $types = ProjectType::when($organizationId, fn ($query) => $query->where('organization_id', $organizationId))->orderBy('name')->get();
        $managers = User::when($organizationId, fn ($query) => $query->where('organization_id', $organizationId))
            ->whereIn('role', ['project_manager', 'org_admin'])
            ->orderBy('first_name')
            ->get();

        return view('projects.create', compact('clients', 'types', 'managers', 'organizationId', 'organizations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureRole(['super_admin', 'org_admin']);

        $organizationId = $request->user()->isSuperAdmin()
            ? (int) $request->input('organization_id')
            : (int) $request->user()->organization_id;

        $data = $request->validate([
            'organization_id' => ['nullable', 'exists:organizations,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'client_id' => ['nullable', 'exists:clients,id'],
            'project_type_id' => ['nullable', 'exists:project_types,id'],
            'starts_at' => ['nullable', 'date'],
            'deadline' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date'],
            'owner_id' => ['required', 'exists:users,id'],
            'status' => ['required', Rule::in(['draft', 'active', 'on_hold', 'completed', 'archived'])],
            'budget' => ['nullable', 'numeric', 'min:0'],
        ]);

        $project = Project::create([
            ...$data,
            'organization_id' => $organizationId,
        ]);

        $project->members()->syncWithoutDetaching([
            $data['owner_id'] => [
                'role' => 'project_manager',
                'report_to' => null,
                'hourly_rate' => null,
                'starts_at' => now()->toDateString(),
                'ends_at' => null,
                'active' => true,
            ],
        ]);

        ActivityLogger::log('project.created', $project, 'Projet créé.');

        return redirect()->route('projects.show', $project)->with('success', 'Projet créé avec succès.');
    }

    public function show(Project $project): View
    {
        if (! auth()->user()->isSuperAdmin()) {
            $this->ensureOrganization((int) $project->organization_id);
        }

        $project->load([
            'client',
            'projectType',
            'owner',
            'members',
            'timesheets.user',
        ]);

        $assignableUsers = User::where('organization_id', $project->organization_id)
            ->whereNotIn('id', $project->members->pluck('id'))
            ->orderBy('first_name')
            ->get();

        $supervisors = User::where('organization_id', $project->organization_id)
            ->whereIn('role', ['supervisor', 'project_manager', 'org_admin'])
            ->orderBy('first_name')
            ->get();

        return view('projects.show', compact('project', 'assignableUsers', 'supervisors'));
    }

    public function edit(Project $project): View
    {
        $this->ensureRole(['super_admin', 'org_admin']);

        if (! auth()->user()->isSuperAdmin()) {
            $this->ensureOrganization((int) $project->organization_id);
        }

        $clients = Client::where('organization_id', $project->organization_id)->orderBy('name')->get();
        $types = ProjectType::where('organization_id', $project->organization_id)->orderBy('name')->get();
        $managers = User::where('organization_id', $project->organization_id)
            ->whereIn('role', ['project_manager', 'org_admin'])
            ->orderBy('first_name')
            ->get();

        return view('projects.edit', compact('project', 'clients', 'types', 'managers'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $this->ensureRole(['super_admin', 'org_admin']);

        if (! auth()->user()->isSuperAdmin()) {
            $this->ensureOrganization((int) $project->organization_id);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'client_id' => ['nullable', 'exists:clients,id'],
            'project_type_id' => ['nullable', 'exists:project_types,id'],
            'starts_at' => ['nullable', 'date'],
            'deadline' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date'],
            'owner_id' => ['required', 'exists:users,id'],
            'status' => ['required', Rule::in(['draft', 'active', 'on_hold', 'completed', 'archived'])],
            'budget' => ['nullable', 'numeric', 'min:0'],
        ]);

        $project->update($data);

        $project->members()->syncWithoutDetaching([
            $data['owner_id'] => [
                'role' => 'project_manager',
                'report_to' => null,
                'hourly_rate' => null,
                'starts_at' => $project->starts_at?->toDateString() ?: now()->toDateString(),
                'ends_at' => null,
                'active' => true,
            ],
        ]);

        ActivityLogger::log('project.updated', $project, 'Projet mis à jour.');

        return redirect()->route('projects.show', $project)->with('success', 'Projet mis à jour.');
    }

    public function addMember(Request $request, Project $project): RedirectResponse
    {
        $this->ensureRole(['super_admin', 'org_admin', 'project_manager']);

        if (! auth()->user()->isSuperAdmin()) {
            $this->ensureOrganization((int) $project->organization_id);
        }

        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'role' => ['required', 'string', 'max:100'],
            'report_to' => ['nullable', 'exists:users,id'],
            'hourly_rate' => ['nullable', 'numeric', 'min:0'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date'],
            'active' => ['nullable', 'boolean'],
        ]);

        $user = User::findOrFail($data['user_id']);
        $this->ensureOrganization((int) $user->organization_id);

        $project->members()->syncWithoutDetaching([
            $user->id => [
                'role' => $data['role'],
                'report_to' => $data['report_to'] ?? null,
                'hourly_rate' => $data['hourly_rate'] ?? null,
                'starts_at' => $data['starts_at'] ?? now()->toDateString(),
                'ends_at' => $data['ends_at'] ?? null,
                'active' => $request->boolean('active', true),
            ],
        ]);

        ActivityLogger::log('project.member_added', $project, 'Membre affecté au projet.', [
            'user_id' => $user->id,
        ]);

        return back()->with('success', 'Membre affecté au projet.');
    }

    public function removeMember(Project $project, User $user): RedirectResponse
    {
        $this->ensureRole(['super_admin', 'org_admin', 'project_manager']);

        if (! auth()->user()->isSuperAdmin()) {
            $this->ensureOrganization((int) $project->organization_id);
        }

        $project->members()->detach($user->id);

        ActivityLogger::log('project.member_removed', $project, 'Membre retiré du projet.', [
            'user_id' => $user->id,
        ]);

        return back()->with('success', 'Membre retiré du projet.');
    }
}
