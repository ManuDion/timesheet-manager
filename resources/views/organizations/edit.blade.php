@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-2xl rounded-2xl bg-white p-6 shadow-sm">
        <h1 class="text-xl font-bold">Modifier l’organisation</h1>

        <form action="{{ route('organizations.update', $organization) }}" method="POST" class="mt-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="mb-1 block text-sm font-medium">Nom</label>
                <input name="name" value="{{ old('name', $organization->name) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Code</label>
                <input name="code" value="{{ old('code', $organization->code) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Email</label>
                <input name="email" type="email" value="{{ old('email', $organization->email) }}" class="w-full rounded-xl border border-slate-300 px-4 py-2">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Téléphone</label>
                <input name="phone_number" value="{{ old('phone_number', $organization->phone_number) }}" class="w-full rounded-xl border border-slate-300 px-4 py-2">
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $organization->is_active) ? 'checked' : '' }} class="rounded border-slate-300">
                Organisation active
            </label>
            <div class="flex gap-3">
                <button class="rounded-xl bg-slate-900 px-4 py-3 font-medium text-white">Mettre à jour</button>
                <a href="{{ route('organizations.index') }}" class="rounded-xl border border-slate-300 px-4 py-3">Retour</a>
            </div>
        </form>
    </div>
@endsection
