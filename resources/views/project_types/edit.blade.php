@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-2xl rounded-2xl bg-white p-6 shadow-sm">
        <h1 class="text-xl font-bold">Modifier un type de projet</h1>

        <form action="{{ route('project-types.update', $type) }}" method="POST" class="mt-6 space-y-4">
            @csrf
            @method('PUT')

            @if(auth()->user()->isSuperAdmin())
                <div>
                    <label class="mb-1 block text-sm font-medium">Organisation</label>
                    <select name="organization_id" class="w-full rounded-xl border border-slate-300 px-4 py-2">
                        @foreach($organizations as $organization)
                            <option value="{{ $organization->id }}" @selected(old('organization_id', $type->organization_id) == $organization->id)>{{ $organization->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div>
                <label class="mb-1 block text-sm font-medium">Nom</label>
                <input name="name" value="{{ old('name', $type->name) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Description</label>
                <textarea name="description" rows="4" class="w-full rounded-xl border border-slate-300 px-4 py-2">{{ old('description', $type->description) }}</textarea>
            </div>

            <div class="flex gap-3">
                <button class="rounded-xl bg-slate-900 px-4 py-3 font-medium text-white">Enregistrer</button>
                <a href="{{ route('project-types.index') }}" class="rounded-xl border border-slate-300 px-4 py-3">Retour</a>
            </div>
        </form>
    </div>
@endsection
