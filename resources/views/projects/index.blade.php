@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Projets</h1>
            <p class="text-sm text-slate-500">Suivi des projets, responsables et affectations.</p>
        </div>
        @if(auth()->user()->hasAnyRole(['super_admin', 'org_admin']))
            <a href="{{ route('projects.create') }}" class="rounded-xl bg-slate-900 px-4 py-3 font-medium text-white">Nouveau projet</a>
        @endif
    </div>

    <div class="mt-6 grid gap-4 lg:grid-cols-2 xl:grid-cols-3">
        @foreach($projects as $project)
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">{{ $project->name }}</h2>
                        <p class="text-sm text-slate-500">{{ $project->organization->name }}</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">{{ $project->status }}</span>
                </div>
                <dl class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Client</dt><dd>{{ $project->client?->name ?? '—' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Type</dt><dd>{{ $project->projectType?->name ?? '—' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Responsable</dt><dd>{{ $project->owner->fullName() }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Budget</dt><dd>{{ $project->budget ? number_format($project->budget, 0, ',', ' ') : '—' }}</dd></div>
                </dl>
                <div class="mt-5 flex gap-3">
                    <a href="{{ route('projects.show', $project) }}" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white">Ouvrir</a>
                    @if(auth()->user()->hasAnyRole(['super_admin', 'org_admin']))
                        <a href="{{ route('projects.edit', $project) }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium">Modifier</a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">{{ $projects->links() }}</div>
@endsection
