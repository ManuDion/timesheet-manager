@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div><h1 class="text-2xl font-bold">Demandes de congés / permissions</h1><p class="text-sm text-slate-500">Gestion des absences, permissions et repos de compensation.</p></div>
        <a href="{{ route('leave-requests.create') }}" class="rounded-xl bg-slate-900 px-4 py-3 font-medium text-white">Nouvelle demande</a>
    </div>
    <div class="mt-6 grid gap-4 lg:grid-cols-2">
        @forelse($leaveRequests as $requestItem)
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4"><div><h2 class="text-lg font-semibold">{{ $requestItem->user->fullName() }}</h2><p class="text-sm text-slate-500">{{ $requestItem->type }} · {{ $requestItem->starts_at->format('d/m/Y') }} au {{ $requestItem->ends_at->format('d/m/Y') }}</p></div><span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium">{{ $requestItem->status }}</span></div>
                <div class="mt-4 text-sm text-slate-600"><p><span class="font-medium">Motif :</span> {{ $requestItem->reason }}</p><p><span class="font-medium">Superviseur en copie :</span> {{ $requestItem->supervisorCopy?->fullName() ?? '—' }}</p>@if($requestItem->decision_comment)<p><span class="font-medium">Commentaire décision :</span> {{ $requestItem->decision_comment }}</p>@endif</div>
                @if(auth()->user()->hasAnyRole(['hr_director', 'org_admin']) || auth()->user()->isSuperAdmin())
                    <form action="{{ route('leave-requests.status', $requestItem) }}" method="POST" class="mt-5 space-y-3">@csrf @method('PATCH')<textarea name="decision_comment" rows="3" placeholder="Commentaire RH" class="w-full rounded-xl border border-slate-300 px-4 py-2"></textarea><div class="flex gap-3"><button name="status" value="approved" class="rounded-xl bg-emerald-600 px-4 py-3 text-sm font-medium text-white">Approuver</button><button name="status" value="rejected" class="rounded-xl bg-rose-600 px-4 py-3 text-sm font-medium text-white">Rejeter</button></div></form>
                @endif
            </div>
        @empty
            <p class="text-sm text-slate-500">Aucune demande trouvée.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $leaveRequests->links() }}</div>
@endsection
