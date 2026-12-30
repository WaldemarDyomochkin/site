@extends('layouts.app')

@section('title', 'Telkow - Редактирование услуги')

@section('content')
<div class="container">
    <nav class="breadcrumbs">
        <a href="{{ route('services.index') }}">Услуги</a>
        <span>/</span>
        <span>Редактирование услуги</span>
    </nav>

    <div class="service-card">
        <h1 class="service-card__title">Добавить услугу</h1>

        @include('services._form', [
            'action' => route('services.update', $service),
            'method' => 'PUT',
            'service' => $service,
        ])
    </div>
</div>
@endsection