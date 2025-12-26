@extends('layout.app')
@section('title')
    Товары
@endsection
@section('content')
    <h4 class="mt-3">Товары</h4>
    <a class="btn btn-dark mb-3" href="{{route('admin.product.create')}}"><i class="fa-solid fa-plus"></i> Создать товар</a>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @foreach($products as $product)
            <div class="col">
                <div class="card mb-3 product-card shadow-sm border-0 rounded-3 overflow-hidden h-100" style="transition: all 0.3s ease;">
                    <div class="row g-0 h-100">
                        <div class="col-md-4 position-relative">
                            <img src="{{$product->img}}" class="img-fluid rounded-start h-100 w-100 object-fit-cover" alt="{{$product->name}}">
                            {{-- <span class="position-absolute top-0 start-0 bg-dark text-white px-2 py-1 small">Новинка</span> --}}

                        </div>
                        <div class="col-md-8">
                            <div class="card-body h-100 d-flex flex-column py-3">
                                <span class="h5 card-title fw-bold text-dark mb-2">{{$product->name}}</span>

                                {{-- <div class="mb-2">
                                    <span class="badge bg-secondary bg-opacity-10 text-dark border">Бестселлер</span>
                                </div> --}}

                                <p class="card-text text-muted mb-1">
                                    <span class="fw-medium text-dark">Автор:</span> {{$product->publisher}}
                                </p>
                                <p class="card-text text-muted mb-3">
                                    <span class="fw-medium text-dark">Антагонист:</span> {{$product->antagonist}}
                                </p>

                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="h5 fw-bold text-dark mb-0">{{$product->price}} ₽</span>
                                        <div class="btn-collection d-flex">
                                            <a class="btn btn-outline-primary me-1" href="{{route('admin.product.edit', ['product'=>$product->id])}}"><i class="fa-solid fa-pen"></i></a>
                                            <form action="{{route('admin.product.destroy', ['product' => $product])}}" method="post">
                                                @csrf
                                                @method('delete')
                                                <button class="btn btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
