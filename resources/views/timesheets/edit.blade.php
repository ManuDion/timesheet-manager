@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl rounded-2xl bg-white p-6 shadow-sm">
        <h1 class="text-xl font-bold">Modifier une feuille de temps</h1>
        <form action="{{ route('timesheets.update', $timesheet) }}" method="POST" class="mt-6 space-y-4">
            @csrf
            @method('PUT')
            <div class="grid gap-4 md:grid-cols-3">
                <div><label class="mb-1 block text-sm font-medium">Date</label><input type="date" name="date" value="{{ old('date', $timesheet->date->toDateString()) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2"></div>
                <div class="md:col-span-2"><label class="mb-1 block text-sm font-medium">Projet</label><select name="project_id" required class="w-full rounded-xl border border-slate-300 px-4 py-2">@foreach($projects as $project)<option value="{{ $project->id }}" @selected(old('project_id', $timesheet->project_id) == $project->id)>{{ $project->name }}</option>@endforeach</select></div>
            </div>
            <div><label class="mb-1 block text-sm font-medium">Heures travaillées</label><input type="number" step="0.5" min="0.5" max="24" name="hours_work" value="{{ old('hours_work', $timesheet->hours_work) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2"></div>
            <div><label class="mb-1 block text-sm font-medium">Tâches effectuées</label><textarea name="notes" rows="5" required class="w-full rounded-xl border border-slate-300 px-4 py-2">{{ old('notes', $timesheet->notes) }}</textarea></div>
            <div class="flex gap-3"><button class="rounded-xl bg-slate-900 px-4 py-3 font-medium text-white">Enregistrer</button><a href="{{ route('timesheets.index', ['month' => $timesheet->date->format('Y-m')]) }}" class="rounded-xl border border-slate-300 px-4 py-3">Retour</a></div>
        </form>
    </div>
@endsection
