@extends('layouts.app')
@section('title', 'Créer un client')
@section('content')
<div class="mb-4"><a href="{{ route('clients.index') }}" class="text-decoration-none">← Clients</a><h1 class="h3 mt-2">Créer un client</h1></div>
<div class="card"><div class="card-body p-4">@include('clients.form', ['action' => route('clients.store'), 'method' => 'POST'])</div></div>
@endsection
