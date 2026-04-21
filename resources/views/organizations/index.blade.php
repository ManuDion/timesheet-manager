@extends('layouts.app')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[380px,1fr]">
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h1 class="text-xl font-bold">Organisations</h1>
            <p class="mt-1 text-sm text-slate-500">Créer une nouvelle entité cliente de la plateforme.</p>

            <form action="{{ route('organizations.store') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="mb-1 block text-sm font-medium">Nom</label>
                    <input name="name" value="{{ old('name') }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Code</label>
                    <input name="code" value="{{ old('code') }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Email</label>
                    <input name="email" type="email" value="{{ old('email') }}" class="w-full rounded-xl border border-slate-300 px-4 py-2">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Téléphone</label>
                    <input name="phone_number" value="{{ old('phone_number') }}" class="w-full rounded-xl border border-slate-300 px-4 py-2">
                </div>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300">
                    Organisation active
                </label>
                <button class="w-full rounded-xl bg-slate-900 px-4 py-3 font-medium text-white">Enregistrer</button>
            </form>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold">Liste des organisations</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="border-b border-slate-200 text-slate-500">
                        <tr>
                            <th class="px-2 py-3">Nom</th>
                            <th class="px-2 py-3">Code</th>
                            <th class="px-2 py-3">Contact</th>
                            <th class="px-2 py-3">Statut</th>
                            <th class="px-2 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($organizations as $organization)
                            <tr class="border-b border-slate-100">
                                <td class="px-2 py-3">{{ $organization->name }}</td>
                                <td class="px-2 py-3">{{ $organization->code }}</td>
                                <td class="px-2 py-3">{{ $organization->email ?: '—' }}</td>
                                <td class="px-2 py-3">{{ $organization->is_active ? 'Actif' : 'Inactif' }}</td>
                                <td class="px-2 py-3">
                                    <a href="{{ route('organizations.edit', $organization) }}" class="text-slate-900 underline">Modifier</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $organizations->links() }}</div>
        </div>
    </div>
@endsection
