@extends('layouts.app')

@section('content')
    <div class="grid gap-6 xl:grid-cols-[420px,1fr]">
        <div class="space-y-6">
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div><h1 class="text-xl font-bold">Saisir une journée</h1><p class="mt-1 text-sm text-slate-500">Saisie quotidienne obligatoire avec détail des tâches.</p></div>
                    <form method="GET" class="flex gap-2"><input type="month" name="month" value="{{ $month->format('Y-m') }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm"><button class="rounded-xl border border-slate-300 px-3 py-2 text-sm">OK</button></form>
                </div>
                <form action="{{ route('timesheets.store') }}" method="POST" class="mt-6 space-y-4">
                    @csrf
                    <div><label class="mb-1 block text-sm font-medium">Date</label><input type="date" name="date" value="{{ old('date', now()->toDateString()) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2"></div>
                    <div><label class="mb-1 block text-sm font-medium">Projet</label><select name="project_id" required class="w-full rounded-xl border border-slate-300 px-4 py-2"><option value="">-- Sélectionner --</option>@foreach($projects as $project)<option value="{{ $project->id }}" @selected(old('project_id') == $project->id)>{{ $project->name }}</option>@endforeach</select></div>
                    <div><label class="mb-1 block text-sm font-medium">Heures travaillées</label><input type="number" step="0.5" min="0.5" max="24" name="hours_work" value="{{ old('hours_work', 8) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2"></div>
                    <div><label class="mb-1 block text-sm font-medium">Tâches effectuées</label><textarea name="notes" rows="4" required class="w-full rounded-xl border border-slate-300 px-4 py-2">{{ old('notes') }}</textarea></div>
                    <button class="w-full rounded-xl bg-slate-900 px-4 py-3 font-medium text-white">Enregistrer</button>
                </form>
            </div>
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">Statut du mois</h2>
                <div class="mt-4 space-y-2 text-sm"><p><span class="font-medium">Période :</span> {{ $month->translatedFormat('F Y') }}</p><p><span class="font-medium">Soumission :</span> {{ $submission?->status ?? 'non soumise' }}</p>@if($submission)<p><span class="font-medium">Soumis le :</span> {{ optional($submission->submitted_at)->format('d/m/Y H:i') }}</p>@endif</div>
                <form action="{{ route('timesheet-submissions.store') }}" method="POST" class="mt-5">@csrf<input type="hidden" name="month" value="{{ $month->format('Y-m') }}"><button class="w-full rounded-xl bg-emerald-600 px-4 py-3 font-medium text-white hover:bg-emerald-500">Soumettre le mois à validation</button></form>
            </div>
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">Jours débloqués</h2>
                <div class="mt-4 space-y-3 text-sm">@forelse($unlocks as $unlock)<div class="rounded-xl border border-slate-200 p-3"><p class="font-medium">{{ $unlock->date->format('d/m/Y') }}</p><p class="text-slate-500">{{ $unlock->reason }}</p><p class="text-xs text-slate-400">Utilisé : {{ $unlock->is_used ? 'Oui' : 'Non' }}</p></div>@empty<p class="text-slate-500">Aucun déblocage sur ce mois.</p>@endforelse</div>
            </div>
        </div>
        <div class="space-y-6">
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">Cumuls journaliers</h2>
                <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">@forelse($dailyTotals as $date => $total)<div class="rounded-xl bg-slate-50 p-4"><p class="text-xs uppercase tracking-wide text-slate-500">{{ \Carbon\Carbon::parse($date)->format('d/m') }}</p><p class="mt-1 text-xl font-semibold">{{ number_format($total, 2, ',', ' ') }} h</p></div>@empty<p class="text-sm text-slate-500">Aucune saisie pour cette période.</p>@endforelse</div>
            </div>
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">Liste des saisies</h2>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full text-left text-sm"><thead class="border-b border-slate-200 text-slate-500"><tr><th class="px-2 py-3">Date</th><th class="px-2 py-3">Projet</th><th class="px-2 py-3">Heures</th><th class="px-2 py-3">Notes</th><th class="px-2 py-3"></th></tr></thead><tbody>@forelse($entries as $entry)<tr class="border-b border-slate-100"><td class="px-2 py-3">{{ $entry->date->format('d/m/Y') }}</td><td class="px-2 py-3">{{ $entry->project->name }}</td><td class="px-2 py-3">{{ number_format($entry->hours_work, 2, ',', ' ') }}</td><td class="px-2 py-3">{{ $entry->notes }}</td><td class="px-2 py-3"><div class="flex gap-2"><a href="{{ route('timesheets.edit', $entry) }}" class="underline">Modifier</a><form method="POST" action="{{ route('timesheets.destroy', $entry) }}" onsubmit="return confirm('Supprimer cette saisie ?');">@csrf @method('DELETE')<button class="text-rose-600 underline">Supprimer</button></form></div></td></tr>@empty<tr><td colspan="5" class="px-2 py-4 text-slate-500">Aucune ligne trouvée.</td></tr>@endforelse</tbody></table>
                </div>
                <div class="mt-4">{{ $entries->links() }}</div>
            </div>
        </div>
    </div>
@endsection
