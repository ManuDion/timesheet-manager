@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-2xl rounded-2xl bg-white p-6 shadow-sm">
        <h1 class="text-xl font-bold">Modifier un client</h1>

        <form action="{{ route('clients.update', $client) }}" method="POST" class="mt-6 space-y-4">
            @csrf
            @method('PUT')

            @if(auth()->user()->isSuperAdmin())
                <div>
                    <label class="mb-1 block text-sm font-medium">Organisation</label>
                    <select name="organization_id" class="w-full rounded-xl border border-slate-300 px-4 py-2">
                        @foreach($organizations as $organization)
                            <option value="{{ $organization->id }}" @selected(old('organization_id', $client->organization_id) == $organization->id)>{{ $organization->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div>
                <label class="mb-1 block text-sm font-medium">Nom du client</label>
                <input name="name" value="{{ old('name', $client->name) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Logo</label>
                <input name="logo" value="{{ old('logo', $client->logo) }}" class="w-full rounded-xl border border-slate-300 px-4 py-2">
            </div>

            <div class="flex gap-3">
                <button class="rounded-xl bg-slate-900 px-4 py-3 font-medium text-white">Enregistrer</button>
                <a href="{{ route('clients.index') }}" class="rounded-xl border border-slate-300 px-4 py-3">Retour</a>
            </div>
        </form>
    </div>
@endsection
