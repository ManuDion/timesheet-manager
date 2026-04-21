@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ $project->name }}</h1>
            <p class="text-sm text-slate-500">{{ $project->description ?: 'Aucune description.' }}</p>
        </div>
        <div class="flex gap-3">
            @if(auth()->user()->hasAnyRole(['super_admin', 'org_admin']))
                <a href="{{ route('projects.edit', $project) }}" class="rounded-xl border border-slate-300 px-4 py-3">Modifier</a>
            @endif
            <a href="{{ route('projects.index') }}" class="rounded-xl bg-slate-900 px-4 py-3 text-white">Retour</a>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1fr,420px]">
        <div class="space-y-6">
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">Informations clés</h2>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs uppercase tracking-wide text-slate-500">Client</p><p class="mt-1 font-medium">{{ $project->client?->name ?? '—' }}</p></div>
                    <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs uppercase tracking-wide text-slate-500">Type</p><p class="mt-1 font-medium">{{ $project->projectType?->name ?? '—' }}</p></div>
                    <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs uppercase tracking-wide text-slate-500">Responsable</p><p class="mt-1 font-medium">{{ $project->owner->fullName() }}</p></div>
                    <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs uppercase tracking-wide text-slate-500">Budget</p><p class="mt-1 font-medium">{{ $project->budget ? number_format($project->budget, 0, ',', ' ') : '—' }}</p></div>
                </div>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">Membres affectés</h2>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="border-b border-slate-200 text-slate-500"><tr><th class="px-2 py-3">Nom</th><th class="px-2 py-3">Rôle projet</th><th class="px-2 py-3">Superviseur</th><th class="px-2 py-3">Taux horaire</th><th class="px-2 py-3"></th></tr></thead>
                        <tbody>
                            @foreach($project->members as $member)
                                <tr class="border-b border-slate-100">
                                    <td class="px-2 py-3">{{ $member->fullName() }}</td>
                                    <td class="px-2 py-3">{{ $member->pivot->role }}</td>
                                    <td class="px-2 py-3">{{ optional($supervisors->firstWhere('id', $member->pivot->report_to))->fullName() ?? '—' }}</td>
                                    <td class="px-2 py-3">{{ $member->pivot->hourly_rate ? number_format($member->pivot->hourly_rate, 2, ',', ' ') : '—' }}</td>
                                    <td class="px-2 py-3">
                                        @if(auth()->user()->hasAnyRole(['super_admin', 'org_admin', 'project_manager']) && $member->id !== $project->owner_id)
                                            <form method="POST" action="{{ route('projects.members.destroy', [$project, $member]) }}">@csrf @method('DELETE')<button class="text-rose-600 underline">Retirer</button></form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">Dernières saisies sur ce projet</h2>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="border-b border-slate-200 text-slate-500"><tr><th class="px-2 py-3">Date</th><th class="px-2 py-3">Employé</th><th class="px-2 py-3">Heures</th><th class="px-2 py-3">Notes</th></tr></thead>
                        <tbody>
                            @forelse($project->timesheets->sortByDesc('date')->take(10) as $entry)
                                <tr class="border-b border-slate-100"><td class="px-2 py-3">{{ $entry->date->format('d/m/Y') }}</td><td class="px-2 py-3">{{ $entry->user->fullName() }}</td><td class="px-2 py-3">{{ number_format($entry->hours_work, 2, ',', ' ') }}</td><td class="px-2 py-3">{{ $entry->notes }}</td></tr>
                            @empty
                                <tr><td colspan="4" class="px-2 py-4 text-slate-500">Aucune saisie disponible.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold">Ajouter un membre</h2>
            @if(auth()->user()->hasAnyRole(['super_admin', 'org_admin', 'project_manager']))
                <form action="{{ route('projects.members.store', $project) }}" method="POST" class="mt-4 space-y-4">
                    @csrf
                    <div><label class="mb-1 block text-sm font-medium">Utilisateur</label><select name="user_id" required class="w-full rounded-xl border border-slate-300 px-4 py-2"><option value="">-- Sélectionner --</option>@foreach($assignableUsers as $user)<option value="{{ $user->id }}">{{ $user->fullName() }} ({{ $user->role }})</option>@endforeach</select></div>
                    <div><label class="mb-1 block text-sm font-medium">Rôle sur le projet</label><input name="role" value="{{ old('role', 'staff') }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2"></div>
                    <div><label class="mb-1 block text-sm font-medium">Superviseur direct</label><select name="report_to" class="w-full rounded-xl border border-slate-300 px-4 py-2"><option value="">-- Aucun --</option>@foreach($supervisors as $supervisor)<option value="{{ $supervisor->id }}">{{ $supervisor->fullName() }}</option>@endforeach</select></div>
                    <div class="grid gap-4 md:grid-cols-2"><div><label class="mb-1 block text-sm font-medium">Taux horaire</label><input type="number" step="0.01" name="hourly_rate" value="{{ old('hourly_rate') }}" class="w-full rounded-xl border border-slate-300 px-4 py-2"></div><div><label class="mb-1 block text-sm font-medium">Date de début</label><input type="date" name="starts_at" value="{{ old('starts_at', now()->toDateString()) }}" class="w-full rounded-xl border border-slate-300 px-4 py-2"></div></div>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="active" value="1" checked class="rounded border-slate-300"> Affectation active</label>
                    <button class="w-full rounded-xl bg-slate-900 px-4 py-3 font-medium text-white">Affecter</button>
                </form>
            @else
                <p class="mt-4 text-sm text-slate-500">Vous n’avez pas les droits nécessaires pour modifier les affectations.</p>
            @endif
        </div>
    </div>
@endsection
