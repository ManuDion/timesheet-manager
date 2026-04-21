@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Tableau de bord</h1>
            <p class="text-sm text-slate-500">Vue d’ensemble des activités pour {{ $month->translatedFormat('F Y') }}.</p>
        </div>

        <form method="GET" class="flex gap-2">
            <input type="month" name="month" value="{{ $month->format('Y-m') }}" class="rounded-xl border border-slate-300 px-4 py-2">
            <button class="rounded-xl bg-slate-900 px-4 py-2 text-white">Filtrer</button>
        </form>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Projets</p>
            <p class="mt-2 text-3xl font-bold">{{ $projectCount }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Projets actifs</p>
            <p class="mt-2 text-3xl font-bold">{{ $activeProjectCount }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Demandes RH en attente</p>
            <p class="mt-2 text-3xl font-bold">{{ $pendingLeaveCount }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Mes heures du mois</p>
            <p class="mt-2 text-3xl font-bold">{{ number_format($myHours, 2, ',', ' ') }}</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Mon statut mensuel</h2>
            <div class="mt-4 text-sm text-slate-600">
                @if($mySubmission)
                    <p><span class="font-medium">Statut :</span> {{ $mySubmission->status }}</p>
                    <p><span class="font-medium">Soumis le :</span> {{ optional($mySubmission->submitted_at)->format('d/m/Y H:i') ?: '—' }}</p>
                    <p><span class="font-medium">Superviseur :</span> {{ $mySubmission->supervisor?->fullName() ?? 'Non défini' }}</p>
                @else
                    <p>Aucune soumission enregistrée pour ce mois.</p>
                @endif
            </div>
            <div class="mt-4">
                <a href="{{ route('timesheets.index', ['month' => $month->format('Y-m')]) }}" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">
                    Ouvrir mes feuilles de temps
                </a>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Validations en attente</h2>
            <div class="mt-4 space-y-3">
                @forelse($pendingApprovals as $submission)
                    <div class="rounded-xl border border-slate-200 p-4">
                        <p class="font-medium">{{ $submission->user->fullName() }}</p>
                        <p class="text-sm text-slate-500">Période : {{ sprintf('%02d', $submission->month) }}/{{ $submission->year }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Aucune validation en attente pour votre rôle.</p>
                @endforelse
            </div>
            <div class="mt-4">
                <a href="{{ route('approvals.index') }}" class="text-sm font-medium text-slate-900 underline">Voir toutes les validations</a>
            </div>
        </div>
    </div>

    <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-900">Mes dernières saisies</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-slate-200 text-slate-500">
                    <tr>
                        <th class="px-2 py-3">Date</th>
                        <th class="px-2 py-3">Projet</th>
                        <th class="px-2 py-3">Heures</th>
                        <th class="px-2 py-3">Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestTimesheets as $entry)
                        <tr class="border-b border-slate-100">
                            <td class="px-2 py-3">{{ $entry->date->format('d/m/Y') }}</td>
                            <td class="px-2 py-3">{{ $entry->project->name }}</td>
                            <td class="px-2 py-3">{{ number_format($entry->hours_work, 2, ',', ' ') }}</td>
                            <td class="px-2 py-3">{{ $entry->notes }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-2 py-4 text-slate-500">Aucune saisie récente.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
