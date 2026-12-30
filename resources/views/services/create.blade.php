@extends('layouts.app')

@section('title', 'Telkow - Новая услуга')

@section('content')
<div class="container">
    <nav class="breadcrumbs">
        <a href="{{ route('services.index') }}">Услуги</a>
        <span>/</span>
        <span>Новая услуга</span>
    </nav>

    <div class="service-card">
        <h1 class="service-card__title">Добавить услугу</h1>

        @include('services._form', [
            'action' => route('services.store'),
            'method' => 'POST',
            'service' => null,
        ])
    </div>
</div>
@endsection