@extends('layouts.app')
@section('title', 'Modifier un client')
@section('content')
<div class="mb-4"><a href="{{ route('clients.show', $client) }}" class="text-decoration-none">← Détails du client</a><h1 class="h3 mt-2">Modifier le client</h1></div>
<div class="card"><div class="card-body p-4">@include('clients.form', ['action' => route('clients.update', $client), 'method' => 'PUT'])</div></div>
@endsection
