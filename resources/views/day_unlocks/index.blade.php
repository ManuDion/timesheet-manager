@extends('layouts.app')

@section('content')
    <div class="grid gap-6 xl:grid-cols-[420px,1fr]">
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h1 class="text-xl font-bold">Déblocages de journées</h1>
            <p class="mt-1 text-sm text-slate-500">Permettre la saisie rétroactive sous contrôle du superviseur.</p>
            @if(auth()->user()->hasAnyRole(['supervisor', 'org_admin']) || auth()->user()->isSuperAdmin())
                <form action="{{ route('day-unlocks.store') }}" method="POST" class="mt-6 space-y-4">
                    @csrf
                    <div><label class="mb-1 block text-sm font-medium">Employé</label><select name="user_id" required class="w-full rounded-xl border border-slate-300 px-4 py-2"><option value="">-- Sélectionner --</option>@foreach($staffMembers as $staff)<option value="{{ $staff->id }}">{{ $staff->fullName() }} ({{ $staff->role }})</option>@endforeach</select></div>
                    <div><label class="mb-1 block text-sm font-medium">Date à débloquer</label><input type="date" name="date" required class="w-full rounded-xl border border-slate-300 px-4 py-2"></div>
                    <div><label class="mb-1 block text-sm font-medium">Expiration</label><input type="datetime-local" name="expires_at" class="w-full rounded-xl border border-slate-300 px-4 py-2"></div>
                    <div><label class="mb-1 block text-sm font-medium">Motif</label><textarea name="reason" rows="4" required class="w-full rounded-xl border border-slate-300 px-4 py-2"></textarea></div>
                    <button class="w-full rounded-xl bg-slate-900 px-4 py-3 font-medium text-white">Créer le déblocage</button>
                </form>
            @else
                <p class="mt-4 text-sm text-slate-500">Vous pouvez consulter vos déblocages, mais seul un superviseur ou un administrateur peut en créer.</p>
            @endif
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold">Historique</h2>
            <div class="mt-4 overflow-x-auto"><table class="min-w-full text-left text-sm"><thead class="border-b border-slate-200 text-slate-500"><tr><th class="px-2 py-3">Date</th><th class="px-2 py-3">Employé</th><th class="px-2 py-3">Accordé par</th><th class="px-2 py-3">Statut</th><th class="px-2 py-3">Motif</th></tr></thead><tbody>@foreach($unlocks as $unlock)<tr class="border-b border-slate-100"><td class="px-2 py-3">{{ $unlock->date->format('d/m/Y') }}</td><td class="px-2 py-3">{{ $unlock->user->fullName() }}</td><td class="px-2 py-3">{{ $unlock->grantedBy->fullName() }}</td><td class="px-2 py-3">{{ $unlock->is_used ? 'Utilisé' : 'Disponible' }}</td><td class="px-2 py-3">{{ $unlock->reason }}</td></tr>@endforeach</tbody></table></div>
            <div class="mt-4">{{ $unlocks->links() }}</div>
        </div>
    </div>
@endsection
