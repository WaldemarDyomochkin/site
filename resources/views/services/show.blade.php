@extends('layouts.app')

@section('title', 'Telkow - Услуга')

@section('content')

<div class="container">
    
    <nav class="breadcrumbs">
        <a href="{{ route('services.index') }}">Услуги</a>
        <span>/</span>
        <span>{{ $service->name }}</span>
    </nav>

    <div class="service-card">
        <div class="service-card__header">
            <h1 class="service-card__title">{{ $service->name }}</h1>

            @if ($service->is_active)
                <span class="badge badge--active">Доступна</span>
            @else
                <span class="badge badge--inactive">Недоступна</span>
            @endif
        </div>

        @if ($service->description)
            <p class="service-card__description">{{ $service->description }}</p>
        @endif

        <div class="service-card__price">
            {{ number_format($service->price, 2, ',', ' ') }} ₽
        </div>
        <div class="service-card-btn">
        @if ($service->is_active)
            <a href="#" class="btn btn--primary">Заказать услугу</a>
            <a href="{{ route('services.edit', $service) }}" class="btn btn--primary">Редактировать</a>
            <form action="{{ route('services.destroy', $service) }}" method="POST"
                onsubmit="return confirm('Удалить услугу «{{ $service->name }}»?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn--danger">Удалить</button>
            </form>
        @else
            <button class="btn btn--disabled" disabled>Временно недоступна</button>
        @endif

        <div class="service-card__meta">
            <span>Добавлена: {{ $service->created_at->format('d.m.Y') }}</span>
        </div>
    </div>
</div>

@endsection
