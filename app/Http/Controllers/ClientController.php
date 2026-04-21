<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Organization;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureRole(['super_admin', 'org_admin']);

        $clients = Client::with('organization')
            ->when(! $request->user()->isSuperAdmin(), fn ($query) => $query->where('organization_id', $request->user()->organization_id))
            ->latest()
            ->paginate(10);

        $organizations = $request->user()->isSuperAdmin()
            ? Organization::orderBy('name')->get()
            : collect([$request->user()->organization]);

        return view('clients.index', compact('clients', 'organizations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureRole(['super_admin', 'org_admin']);

        $data = $request->validate([
            'organization_id' => ['nullable', 'exists:organizations,id'],
            'name' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'string', 'max:255'],
        ]);

        $client = Client::create([
            ...$data,
            'organization_id' => $request->user()->isSuperAdmin()
                ? (int) $request->input('organization_id')
                : (int) $request->user()->organization_id,
        ]);

        ActivityLogger::log('client.created', $client, 'Client créé.');

        return back()->with('success', 'Client créé avec succès.');
    }

    public function edit(Client $client): View
    {
        $this->ensureRole(['super_admin', 'org_admin']);

        if (! auth()->user()->isSuperAdmin()) {
            $this->ensureOrganization((int) $client->organization_id);
        }

        $organizations = auth()->user()->isSuperAdmin()
            ? Organization::orderBy('name')->get()
            : collect([auth()->user()->organization]);

        return view('clients.edit', compact('client', 'organizations'));
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $this->ensureRole(['super_admin', 'org_admin']);

        if (! auth()->user()->isSuperAdmin()) {
            $this->ensureOrganization((int) $client->organization_id);
        }

        $data = $request->validate([
            'organization_id' => ['nullable', 'exists:organizations,id'],
            'name' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'string', 'max:255'],
        ]);

        $client->update([
            ...$data,
            'organization_id' => auth()->user()->isSuperAdmin()
                ? (int) ($data['organization_id'] ?? $client->organization_id)
                : auth()->user()->organization_id,
        ]);

        ActivityLogger::log('client.updated', $client, 'Client mis à jour.');

        return redirect()->route('clients.index')->with('success', 'Client mis à jour.');
    }
}
