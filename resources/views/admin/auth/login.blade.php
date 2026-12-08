@php $siteBrand = \App\Support\SiteBrand::current(); @endphp
<!doctype html>
<html lang="fr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Connexion — {{ $siteBrand['name'] }}</title>
<link rel="icon" href="{{ $siteBrand['favicon'] }}">
@include('admin.layouts.theme')
</head>
<body class="admin-shell logement-ui admin-login">
<main class="admin-login-panel card">
<div class="admin-login-brand">
@if($siteBrand['logo'])<img src="{{ $siteBrand['logo'] }}" alt="{{ $siteBrand['name'] }}">@else<strong>{{ $siteBrand['name'] }}</strong>@endif
</div>
<div class="card-body">
<h1 class="text-center text-lg">Administration</h1>
<p class="text-center text-muted">Connectez-vous à votre compte.</p>
            @if($errors->any())
                <div class="mt-6 rounded-xl bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 space-y-5">
                @csrf
                <x-admin.input name="email" label="Adresse e-mail" type="email" value="{{ old('email') }}" required autofocus/>
                <x-admin.input name="password" label="Mot de passe" type="password" required/>
                <label class="flex items-center gap-2 text-sm text-stone-600">
                    <input type="checkbox" name="remember" value="1" class="rounded border-stone-300 text-[#c5a46d]">
                    Se souvenir de moi
                </label>
                <x-admin.button type="submit" variant="gold" class="w-full">Se connecter</x-admin.button>
            </form>

<a href="{{ url('/') }}" class="d-block text-center mt-4 text-muted">← Retour au site public</a>
</div></main></body></html>