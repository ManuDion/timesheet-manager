@extends('layouts.app')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[380px,1fr]">
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h1 class="text-xl font-bold">Types de projet</h1>

            <form action="{{ route('project-types.store') }}" method="POST" class="mt-6 space-y-4">
                @csrf

                @if(auth()->user()->isSuperAdmin())
                    <div>
                        <label class="mb-1 block text-sm font-medium">Organisation</label>
                        <select name="organization_id" class="w-full rounded-xl border border-slate-300 px-4 py-2">
                            @foreach($organizations as $organization)
                                <option value="{{ $organization->id }}" @selected(old('organization_id') == $organization->id)>{{ $organization->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div>
                    <label class="mb-1 block text-sm font-medium">Nom</label>
                    <input name="name" value="{{ old('name') }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Description</label>
                    <textarea name="description" rows="4" class="w-full rounded-xl border border-slate-300 px-4 py-2">{{ old('description') }}</textarea>
                </div>

                <button class="w-full rounded-xl bg-slate-900 px-4 py-3 font-medium text-white">Ajouter</button>
            </form>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold">Liste des types</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="border-b border-slate-200 text-slate-500">
                        <tr>
                            <th class="px-2 py-3">Nom</th>
                            <th class="px-2 py-3">Organisation</th>
                            <th class="px-2 py-3">Description</th>
                            <th class="px-2 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($types as $type)
                            <tr class="border-b border-slate-100">
                                <td class="px-2 py-3">{{ $type->name }}</td>
                                <td class="px-2 py-3">{{ $type->organization->name }}</td>
                                <td class="px-2 py-3">{{ $type->description ?: '—' }}</td>
                                <td class="px-2 py-3"><a class="underline" href="{{ route('project-types.edit', $type) }}">Modifier</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $types->links() }}</div>
        </div>
    </div>
@endsection
