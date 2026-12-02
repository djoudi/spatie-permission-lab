@extends('layout')
@section('content')
<h1>Créer un compte</h1><form method="POST" action="{{ route('register') }}">@csrf
<label for="name">Nom</label><input id="name" name="name" value="{{ old('name') }}" required>
<label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required>
<label for="password">Mot de passe (8 caractères minimum)</label><input id="password" type="password" name="password" required autocomplete="new-password">
<label for="confirmation">Confirmation</label><input id="confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
<button>S'inscrire</button></form><a href="{{ route('login') }}">Se connecter</a>
@endsection
