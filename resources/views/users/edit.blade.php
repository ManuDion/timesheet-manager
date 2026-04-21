@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl rounded-2xl bg-white p-6 shadow-sm">
        <h1 class="text-xl font-bold">Modifier l’utilisateur</h1>

        <form action="{{ route('users.update', $user) }}" method="POST" class="mt-6 space-y-4">
            @csrf
            @method('PUT')

            @if(auth()->user()->isSuperAdmin())
                <div>
                    <label class="mb-1 block text-sm font-medium">Organisation</label>
                    <select name="organization_id" class="w-full rounded-xl border border-slate-300 px-4 py-2">
                        <option value="">-- Plateforme / aucune --</option>
                        @foreach($organizations as $organization)
                            <option value="{{ $organization->id }}" @selected(old('organization_id', $user->organization_id) == $organization->id)>{{ $organization->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">Prénom</label>
                    <input name="first_name" value="{{ old('first_name', $user->first_name) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Nom</label>
                    <input name="last_name" value="{{ old('last_name', $user->last_name) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2">
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Rôle</label>
                    <select name="role" class="w-full rounded-xl border border-slate-300 px-4 py-2">
                        @foreach(\App\Models\User::ROLES as $role)
                            <option value="{{ $role }}" @selected(old('role', $user->role) === $role)>{{ $role }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-3">
                <div>
                    <label class="mb-1 block text-sm font-medium">Poste</label>
                    <input name="position" value="{{ old('position', $user->position) }}" class="w-full rounded-xl border border-slate-300 px-4 py-2">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Téléphone</label>
                    <input name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" class="w-full rounded-xl border border-slate-300 px-4 py-2">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Heures / jour</label>
                    <input type="number" step="0.5" min="1" max="24" name="daily_hours_target" value="{{ old('daily_hours_target', $user->daily_hours_target) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2">
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">Nouveau mot de passe</label>
                    <input type="password" name="password" class="w-full rounded-xl border border-slate-300 px-4 py-2">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Confirmation</label>
                    <input type="password" name="password_confirmation" class="w-full rounded-xl border border-slate-300 px-4 py-2">
                </div>
            </div>

            <div class="flex gap-3">
                <button class="rounded-xl bg-slate-900 px-4 py-3 font-medium text-white">Enregistrer</button>
                <a href="{{ route('users.index') }}" class="rounded-xl border border-slate-300 px-4 py-3">Retour</a>
            </div>
        </form>
    </div>
@endsection
