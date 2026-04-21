@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl rounded-2xl bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold">Nouvelle demande</h1>
        <form action="{{ route('leave-requests.store') }}" method="POST" class="mt-6 space-y-5">
            @csrf
            <div class="grid gap-4 md:grid-cols-3"><div><label class="mb-1 block text-sm font-medium">Type</label><select name="type" required class="w-full rounded-xl border border-slate-300 px-4 py-2"><option value="leave" @selected(old('type') === 'leave')>Congé</option><option value="permission" @selected(old('type') === 'permission')>Permission exceptionnelle</option><option value="compensation_rest" @selected(old('type') === 'compensation_rest')>Repos de compensation</option></select></div><div><label class="mb-1 block text-sm font-medium">Début</label><input type="date" name="starts_at" value="{{ old('starts_at') }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2"></div><div><label class="mb-1 block text-sm font-medium">Fin</label><input type="date" name="ends_at" value="{{ old('ends_at') }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2"></div></div>
            <div><label class="mb-1 block text-sm font-medium">Superviseur en copie</label><select name="copied_supervisor_id" class="w-full rounded-xl border border-slate-300 px-4 py-2"><option value="">-- Aucun --</option>@foreach($supervisors as $supervisor)<option value="{{ $supervisor->id }}" @selected(old('copied_supervisor_id') == $supervisor->id)>{{ $supervisor->fullName() }}</option>@endforeach</select></div>
            <div><label class="mb-1 block text-sm font-medium">Motif</label><textarea name="reason" rows="5" required class="w-full rounded-xl border border-slate-300 px-4 py-2">{{ old('reason') }}</textarea></div>
            <div class="flex gap-3"><button class="rounded-xl bg-slate-900 px-4 py-3 font-medium text-white">Envoyer la demande</button><a href="{{ route('leave-requests.index') }}" class="rounded-xl border border-slate-300 px-4 py-3">Retour</a></div>
        </form>
    </div>
@endsection
