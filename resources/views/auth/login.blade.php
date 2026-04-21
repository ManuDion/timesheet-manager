<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100">
    <div class="flex min-h-screen items-center justify-center px-4 py-10">
        <div class="grid w-full max-w-6xl gap-8 lg:grid-cols-2">
            <div class="rounded-3xl bg-slate-900 p-8 text-white shadow-xl">
                <h1 class="text-3xl font-bold">Timesheet Manager</h1>
                <p class="mt-4 text-slate-300">
                    Application responsive de gestion de feuilles de temps, de validations hiérarchiques,
                    de congés et de suivi multi-organisations.
                </p>
                <div class="mt-8 rounded-2xl bg-slate-800 p-5 text-sm">
                    <p class="font-semibold">Comptes de démonstration</p>
                    <ul class="mt-3 space-y-2 text-slate-300">
                        <li>superadmin@example.com / password</li>
                        <li>admin@acme.test / password</li>
                        <li>rh@acme.test / password</li>
                        <li>pm@acme.test / password</li>
                        <li>supervisor@acme.test / password</li>
                        <li>staff1@acme.test / password</li>
                        <li>staff2@acme.test / password</li>
                    </ul>
                </div>
            </div>

            <div class="rounded-3xl bg-white p-8 shadow-xl">
                <h2 class="text-2xl font-semibold text-slate-900">Connexion</h2>
                <p class="mt-2 text-sm text-slate-500">Entrez vos identifiants pour accéder à l’application.</p>

                @if ($errors->any())
                    <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="POST" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label class="mb-1 block text-sm font-medium" for="email">Adresse email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-slate-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium" for="password">Mot de passe</label>
                        <input id="password" name="password" type="password" required class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-slate-500 focus:outline-none">
                    </div>

                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remember" class="rounded border-slate-300">
                        Se souvenir de moi
                    </label>

                    <button type="submit" class="w-full rounded-xl bg-slate-900 px-4 py-3 font-semibold text-white hover:bg-slate-800">
                        Se connecter
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
