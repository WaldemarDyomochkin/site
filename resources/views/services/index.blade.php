@extends('layouts.app')

@section('title', 'Telkow - Услуги')

@section('content')
<div class="container">
    <h1>Наши услуги</h1>

    <div class="cards-grid">
        @foreach ($services as $service)
            <div class="card">
                <a href="{{ route('services.show', $service->id) }}">
                    {{ $service->name }}
                </a>

                @if ($service->description)
                    <p class="card__description">{{ $service->description }}</p>
                @endif

                <div class="card__price">
                    {{ number_format($service->price, 2, ',', ' ') }} ₽
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection