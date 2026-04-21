@extends('layouts.app')

@section('content')
    <div class="grid gap-6 xl:grid-cols-[420px,1fr]">
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h1 class="text-xl font-bold">Utilisateurs</h1>
            <p class="mt-1 text-sm text-slate-500">Créer un compte utilisateur avec son rôle métier.</p>

            <form action="{{ route('users.store') }}" method="POST" class="mt-6 space-y-4">
                @csrf

                @if(auth()->user()->isSuperAdmin())
                    <div>
                        <label class="mb-1 block text-sm font-medium">Organisation</label>
                        <select name="organization_id" class="w-full rounded-xl border border-slate-300 px-4 py-2">
                            <option value="">-- Sélectionner --</option>
                            @foreach($organizations as $organization)
                                <option value="{{ $organization->id }}" @selected(old('organization_id') == $organization->id)>{{ $organization->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-medium">Prénom</label>
                        <input name="first_name" value="{{ old('first_name') }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium">Nom</label>
                        <input name="last_name" value="{{ old('last_name') }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2">
                    </div>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2">
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-medium">Rôle</label>
                        <select name="role" class="w-full rounded-xl border border-slate-300 px-4 py-2">
                            @foreach(\App\Models\User::ROLES as $role)
                                <option value="{{ $role }}" @selected(old('role') === $role)>{{ $role }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium">Heures / jour</label>
                        <input type="number" step="0.5" min="1" max="24" name="daily_hours_target" value="{{ old('daily_hours_target', 8) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2">
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-medium">Poste</label>
                        <input name="position" value="{{ old('position') }}" class="w-full rounded-xl border border-slate-300 px-4 py-2">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium">Téléphone</label>
                        <input name="phone_number" value="{{ old('phone_number') }}" class="w-full rounded-xl border border-slate-300 px-4 py-2">
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-medium">Mot de passe</label>
                        <input type="password" name="password" required class="w-full rounded-xl border border-slate-300 px-4 py-2">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium">Confirmation</label>
                        <input type="password" name="password_confirmation" required class="w-full rounded-xl border border-slate-300 px-4 py-2">
                    </div>
                </div>

                <button class="w-full rounded-xl bg-slate-900 px-4 py-3 font-medium text-white">Créer l’utilisateur</button>
            </form>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold">Liste des utilisateurs</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="border-b border-slate-200 text-slate-500">
                        <tr>
                            <th class="px-2 py-3">Nom</th>
                            <th class="px-2 py-3">Organisation</th>
                            <th class="px-2 py-3">Rôle</th>
                            <th class="px-2 py-3">Email</th>
                            <th class="px-2 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr class="border-b border-slate-100">
                                <td class="px-2 py-3">{{ $user->fullName() }}</td>
                                <td class="px-2 py-3">{{ $user->organization?->name ?? 'Plateforme' }}</td>
                                <td class="px-2 py-3">{{ $user->role }}</td>
                                <td class="px-2 py-3">{{ $user->email }}</td>
                                <td class="px-2 py-3"><a href="{{ route('users.edit', $user) }}" class="text-slate-900 underline">Modifier</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $users->links() }}</div>
        </div>
    </div>
@endsection
