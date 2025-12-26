@extends('layout.app')

@section('title', 'О нас')

@section('content')
    <div class="container mt-5 mb-5" style="max-width: 900px;">
        <h4 class="fw-bold mb-4 text-center">Новинки компании</h4>

        <div id="productCarousel" class="carousel slide position-relative" data-bs-ride="carousel">
            <!-- Индикаторы -->
            <div class="carousel-indicators">
                @foreach($products as $key => $product)
                    <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="{{ $key }}"
                            class="{{ $key==0 ? 'active' : '' }}" aria-label="Слайд {{ $key+1 }}"></button>
                @endforeach
            </div>

            <!-- Слайды -->
            <div class="carousel-inner rounded-3 border">
                @foreach($products as $key => $product)
                    <div class="carousel-item {{ $key==0 ? 'active' : '' }}">
                        <div class="card border-0 rounded-0">
                            <div class="row g-0 align-items-center">
                                <!-- Изображение -->
                                <div class="col-md-5">
                                    <img src="{{ $product->img }}"
                                         class="img-fluid w-100 h-100 object-fit-cover"
                                         style="max-height: 500px;"
                                         alt="{{ $product->name }}">
                                </div>

                                <!-- Контент -->
                                <div class="col-md-7 bg-light">
                                    <div class="card-body p-4">
                                        <h4 class="fw-bold mb-3">{{ $product->name }}</h4>
                                        <p class="text-muted mb-2"><strong>Категория:</strong> {{ $product->category->name }}</p>
                                        <p class="text-muted mb-2"><strong>Издатель:</strong> {{ $product->publisher }}</p>
                                        <p class="text-muted mb-4"><strong>Антагонист:</strong> {{ $product->antagonist }}</p>

                                        <p class="text-secondary small mb-0">
                                            Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                                            Aspernatur atque, corporis deleniti doloremque fuga iste maiores
                                            nostrum odio quaerat tempore.
                                        </p>

                                        {{--                                    <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-primary mt-3 px-4 rounded-pill">--}}
                                        {{--                                        Подробнее--}}
                                        {{--                                    </a>--}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Кнопки навигации -->
            <button class="carousel-control-prev position-absolute top-50 start-0 translate-middle-y"
                    type="button" data-bs-target="#productCarousel" data-bs-slide="prev"
                    style="filter: none;">
                <span class="carousel-control-prev-icon bg-secondary bg-opacity-25 rounded-circle p-3" aria-hidden="true"></span>
                <span class="visually-hidden">Предыдущий</span>
            </button>
            <button class="carousel-control-next position-absolute top-50 end-0 translate-middle-y"
                    type="button" data-bs-target="#productCarousel" data-bs-slide="next"
                    style="filter: none;">
                <span class="carousel-control-next-icon bg-secondary bg-opacity-25 rounded-circle p-3" aria-hidden="true"></span>
                <span class="visually-hidden">Следующий</span>
            </button>
        </div>
    </div>
@endsection
