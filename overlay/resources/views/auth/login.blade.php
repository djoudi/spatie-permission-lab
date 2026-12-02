@extends('layout')
@section('content')
<h1>Connexion</h1><p>Authentification par session.</p>
<form method="POST" action="{{ route('login') }}">@csrf
<label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username">
<label for="password">Mot de passe</label><input id="password" name="password" type="password" required autocomplete="current-password">
<label><input type="checkbox" name="remember" value="1"> Se souvenir de moi</label>
<button>Se connecter</button></form><a href="{{ route('register') }}">Créer un compte</a>
@endsection
