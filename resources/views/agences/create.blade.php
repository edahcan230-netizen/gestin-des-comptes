@extends('layouts.app')
@section('title', 'Créer une agence')
@section('content')
<div class="mwb-4"><a href="{{ route('agences.index') }}" class="text-decoration-none">← Agences</a><h1 class="h3 mt-2">Créer une agence</h1></div>
<div class="card"><div class="card-body p-4">@include('agences.form', ['action' => route('agences.store'), 'method' => 'POST'])</div></div>
@endsection
