<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
    <div class="min-h-screen">
        <header class="bg-slate-900 text-white shadow">
            <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <a href="{{ route('dashboard') }}" class="text-xl font-bold">{{ config('app.name') }}</a>
                    <p class="text-sm text-slate-300">
                        {{ auth()->user()->fullName() }} · {{ auth()->user()->role }}
                        @if(auth()->user()->organization)
                            · {{ auth()->user()->organization->name }}
                        @endif
                    </p>
                </div>
                <nav class="flex flex-wrap gap-2 text-sm">
                    <a class="rounded bg-slate-800 px-3 py-2 hover:bg-slate-700" href="{{ route('dashboard') }}">Tableau de bord</a>
                    <a class="rounded bg-slate-800 px-3 py-2 hover:bg-slate-700" href="{{ route('timesheets.index') }}">Timesheets</a>
                    <a class="rounded bg-slate-800 px-3 py-2 hover:bg-slate-700" href="{{ route('projects.index') }}">Projets</a>
                    <a class="rounded bg-slate-800 px-3 py-2 hover:bg-slate-700" href="{{ route('leave-requests.index') }}">Congés</a>
                    <a class="rounded bg-slate-800 px-3 py-2 hover:bg-slate-700" href="{{ route('approvals.index') }}">Validations</a>
                    <a class="rounded bg-slate-800 px-3 py-2 hover:bg-slate-700" href="{{ route('day-unlocks.index') }}">Déblocages</a>

                    @if(auth()->user()->hasAnyRole(['super_admin', 'org_admin']))
                        <a class="rounded bg-slate-800 px-3 py-2 hover:bg-slate-700" href="{{ route('users.index') }}">Utilisateurs</a>
                        <a class="rounded bg-slate-800 px-3 py-2 hover:bg-slate-700" href="{{ route('clients.index') }}">Clients</a>
                        <a class="rounded bg-slate-800 px-3 py-2 hover:bg-slate-700" href="{{ route('project-types.index') }}">Types</a>
                    @endif

                    @if(auth()->user()->isSuperAdmin())
                        <a class="rounded bg-slate-800 px-3 py-2 hover:bg-slate-700" href="{{ route('organizations.index') }}">Organisations</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded bg-rose-600 px-3 py-2 hover:bg-rose-500" type="submit">Déconnexion</button>
                    </form>
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-6">
            @if (session('success'))
                <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-rose-700">
                    <p class="mb-2 font-semibold">Veuillez corriger les erreurs suivantes :</p>
                    <ul class="list-disc space-y-1 pl-5 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
