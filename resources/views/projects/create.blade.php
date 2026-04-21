@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-4xl rounded-2xl bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold">Créer un projet</h1>

        <form action="{{ route('projects.store') }}" method="POST" class="mt-6 space-y-5">
            @csrf
            @if(auth()->user()->isSuperAdmin())
                <div>
                    <label class="mb-1 block text-sm font-medium">Organisation</label>
                    <select name="organization_id" required class="w-full rounded-xl border border-slate-300 px-4 py-2">
                        <option value="">-- Sélectionner --</option>
                        @foreach($organizations as $organization)
                            <option value="{{ $organization->id }}" @selected(old('organization_id', $organizationId) == $organization->id)>{{ $organization->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">Nom du projet</label>
                    <input name="name" value="{{ old('name') }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Responsable de projet</label>
                    <select name="owner_id" required class="w-full rounded-xl border border-slate-300 px-4 py-2">
                        <option value="">-- Sélectionner --</option>
                        @foreach($managers as $manager)
                            <option value="{{ $manager->id }}" @selected(old('owner_id') == $manager->id)>{{ $manager->fullName() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">Client</label>
                    <select name="client_id" class="w-full rounded-xl border border-slate-300 px-4 py-2">
                        <option value="">-- Aucun --</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>{{ $client->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Type de projet</label>
                    <select name="project_type_id" class="w-full rounded-xl border border-slate-300 px-4 py-2">
                        <option value="">-- Aucun --</option>
                        @foreach($types as $type)
                            <option value="{{ $type->id }}" @selected(old('project_type_id') == $type->id)>{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Description</label>
                <textarea name="description" rows="4" class="w-full rounded-xl border border-slate-300 px-4 py-2">{{ old('description') }}</textarea>
            </div>
            <div class="grid gap-4 md:grid-cols-4">
                <div><label class="mb-1 block text-sm font-medium">Début</label><input type="date" name="starts_at" value="{{ old('starts_at') }}" class="w-full rounded-xl border border-slate-300 px-4 py-2"></div>
                <div><label class="mb-1 block text-sm font-medium">Deadline</label><input type="date" name="deadline" value="{{ old('deadline') }}" class="w-full rounded-xl border border-slate-300 px-4 py-2"></div>
                <div><label class="mb-1 block text-sm font-medium">Fin</label><input type="date" name="ends_at" value="{{ old('ends_at') }}" class="w-full rounded-xl border border-slate-300 px-4 py-2"></div>
                <div><label class="mb-1 block text-sm font-medium">Budget</label><input type="number" step="0.01" name="budget" value="{{ old('budget') }}" class="w-full rounded-xl border border-slate-300 px-4 py-2"></div>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Statut</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 px-4 py-2">
                    @foreach(['draft', 'active', 'on_hold', 'completed', 'archived'] as $status)
                        <option value="{{ $status }}" @selected(old('status', 'active') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-3">
                <button class="rounded-xl bg-slate-900 px-4 py-3 font-medium text-white">Créer le projet</button>
                <a href="{{ route('projects.index') }}" class="rounded-xl border border-slate-300 px-4 py-3">Annuler</a>
            </div>
        </form>
    </div>
@endsection
