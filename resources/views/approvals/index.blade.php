@extends('layouts.app')

@section('content')
    <div class="rounded-2xl bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-2 lg:flex-row lg:items-center lg:justify-between">
            <div><h1 class="text-2xl font-bold">Validations</h1><p class="text-sm text-slate-500">Examiner et valider les feuilles mensuelles soumises.</p></div>
        </div>
        <div class="mt-6 grid gap-4 lg:grid-cols-2">
            @forelse($submissions as $submission)
                <div class="rounded-2xl border border-slate-200 p-5">
                    <div class="flex items-start justify-between gap-4"><div><h2 class="text-lg font-semibold">{{ $submission->user->fullName() }}</h2><p class="text-sm text-slate-500">Période : {{ sprintf('%02d', $submission->month) }}/{{ $submission->year }}</p></div><span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">{{ $submission->status }}</span></div>
                    <dl class="mt-4 space-y-2 text-sm"><div class="flex justify-between gap-4"><dt class="text-slate-500">Superviseur</dt><dd>{{ $submission->supervisor?->fullName() ?? '—' }}</dd></div><div class="flex justify-between gap-4"><dt class="text-slate-500">RH</dt><dd>{{ $submission->hrDirector?->fullName() ?? '—' }}</dd></div><div class="flex justify-between gap-4"><dt class="text-slate-500">Heures du mois</dt><dd>{{ number_format($submission->totalHours(), 2, ',', ' ') }}</dd></div></dl>
                    <form method="POST" action="{{ route('approvals.update', $submission) }}" class="mt-5 space-y-3">@csrf @method('PATCH')<textarea name="comments" rows="3" placeholder="Commentaire de validation / rejet" class="w-full rounded-xl border border-slate-300 px-4 py-2">{{ old('comments') }}</textarea><div class="flex gap-3"><button name="decision" value="approve" class="rounded-xl bg-emerald-600 px-4 py-3 text-sm font-medium text-white">Approuver</button><button name="decision" value="reject" class="rounded-xl bg-rose-600 px-4 py-3 text-sm font-medium text-white">Rejeter</button></div></form>
                </div>
            @empty
                <p class="text-sm text-slate-500">Aucune soumission à traiter.</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $submissions->links() }}</div>
    </div>
@endsection
