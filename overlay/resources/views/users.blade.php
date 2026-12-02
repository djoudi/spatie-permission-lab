@extends('layout')
@section('content')
<h1>Utilisateurs et rôles</h1>
@foreach($users as $user)
<p>{{ $user->email }} — {{ $user->getRoleNames()->join(', ') }}</p>
@if(!$user->hasRole('admin') && !$user->is(auth()->user()))
<form method="POST" action="{{ route('users.role',$user) }}">@csrf
<select name="role">@foreach(['lecteur','gestionnaire'] as $role)<option @selected($user->hasRole($role))>{{ $role }}</option>@endforeach</select><button>Modifier</button></form>
@endif
@endforeach
<a href="{{ route('dashboard') }}">Retour</a>
@endsection
