@extends('layout.app')

@section('title', 'Подробнее')

@section('content')
    <div class="container mt-3 mb-3">
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
            <div class="row g-0">
                <div class="col-md-5">
                    <img src="{{ $product->img }}" class="img-fluid h-100 w-100 object-fit-cover" alt="{{ $product->name }}">
                </div>
                <div class="col-md-7 d-flex align-items-center">
                    <div class="card-body p-4">
                        <h2 class="card-title fw-bold mb-3">{{ $product->name }}</h2>

                        <div class="mb-3">
                            <span class="badge bg-dark me-2">{{ $product->category->name }}</span>
                            <small class="text-muted">{{ $product->created_at->format('d.m.Y') }}</small>
                        </div>

                        <ul class="list-unstyled mb-4">
                            <li><strong>Издатель:</strong> {{ $product->publisher }}</li>
                            <li><strong>Антагонист:</strong> {{ $product->antagonist }}</li>
                        </ul>

                        <p class="card-text text-secondary">
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                            Aspernatur fuga, iusto modi neque nisi nulla quibusdam soluta velit voluptate voluptates.
                        </p>

                        <a href="{{ route('catalogue') }}" class="btn btn-outline-secondary mt-3">
                            ← Назад к списку
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
