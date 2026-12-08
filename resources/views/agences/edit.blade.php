@extends('layouts.app')
@section('title', 'Modifier une agence')
@section('content')
<div class="mb-4"><a href="{{ route('agences.show', $agence) }}" class="text-decoration-none">← Détails de l’agence</a><h1 class="h3 mt-2">Modifier l’agence</h1></div>
<div class="card"><div class="card-body p-4">@include('agences.form', ['action' => route('agences.update', $agence), 'method' => 'PUT'])</div></div>
@endsection
