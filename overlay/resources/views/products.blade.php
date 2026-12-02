@extends('layout')
@section('content')
<h1>Articles — laboratoire</h1><p>Les boutons simulent les opérations sans modifier de stock.</p>
@foreach(['create'=>'Ajouter','update'=>'Modifier','delete'=>'Supprimer'] as $operation=>$label)
@can('products.'.$operation)
<form method="POST" action="{{ url('/products/demo/'.$operation) }}">@csrf<button>{{ $label }}</button></form>
@else<p>{{ $label }} : interdit</p>@endcan
@endforeach
<a href="{{ route('dashboard') }}">Retour</a>
@endsection
