@extends('layout')
@section('content')
<h1>Tableau de bord RBAC</h1>
<p>Bienvenue {{ auth()->user()->name }}</p>
<p>Rôles : {{ auth()->user()->getRoleNames()->join(', ') }}</p>
<h2>Permissions effectives</h2>
<ul>@foreach(auth()->user()->getAllPermissions() as $permission)<li>{{ $permission->name }}</li>@endforeach</ul>
@can('products.view')<p><a href="{{ route('products') }}">Articles — simulation</a></p>@endcan
@can('users.manage')<p><a href="{{ route('users') }}">Gestion des rôles</a></p>@endcan
<form method="POST" action="{{ route('logout') }}">@csrf<button>Déconnexion</button></form>
@endsection
