@extends('layout.app')
@section('title')
    Корзина
@endsection
@section('content')
    <h4 class="fw-semibold mb-4 mt-3">Корзина</h4>
    @if($order)
        <table class="table table-hover bg-white rounded-4 shadow-sm overflow-hidden">
            <thead class="bg-light">
            <tr>
                <th class="ps-4 py-3 fw-semibold text-secondary">Номер</th>
                <th class="py-3 fw-semibold text-secondary">Товар</th>
                <th class="py-3 fw-semibold text-secondary">Цена</th>
                <th class="py-3 fw-semibold text-secondary">Количество</th>
                <th class="py-3 fw-semibold text-secondary"></th>
            </tr>
            </thead>
            <tbody>
            @foreach ($carts as $cart)
                <tr class="align-middle">
                    <td class="ps-4 fw-medium">{{ $cart->id }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="{{ asset($cart->product->img) }}"
                                 alt="Товар"
                                 class="rounded-3 shadow-sm me-3"
                                 style="width:80px; height:120px; object-fit: cover;">
                            <span class="fw-semibold text-dark">{{ $cart->product->name ?? 'Название неизвестно' }}</span>
                        </div>
                    </td>
                    <td><span class="fw-semibold text-dark">{{ $cart->product->price }} ₽</span></td>
                    <td>
                        <div class="d-flex align-items-center">
                            <form action="{{route('cart.decrementCart', ['product'=>$cart->product])}}" method="post">
                                @csrf
                                @method('put')
                                <button class="btn btn-outline-dark px-2 py-1">−</button>
                            </form>
                            <span class="mx-3 fw-medium">{{ $cart->count }}</span>
                            <form action="{{route('cart.addCart', ['product'=>$cart->product])}}" method="post">
                                @csrf
                                @method('post')
                                <button class="btn btn-outline-dark fw-bold px-2 py-1">+</button>
                            </form>
                        </div>
                    </td>
                    <td>
                        <form action="{{route('cart.deleteCart', ['product'=>$cart->product])}}" method="post">
                            @csrf
                            @method('delete')
                            <button class="btn btn-dark">×</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center pt-3 mt-3 border-top">
            <div class="fw-semibold text-dark">Итого: {{$cart->order->sum}} ₽</div>
            <button class="btn btn-dark shadow-sm" id="checkout-btn">
                Оформить заказ
            </button>
        </div>
        @else
            <h4>Ваша корзина пуста</h4>
    @endif


    <div class="modal-overlay position-fixed top-0 start-0 w-100 h-100 d-none align-items-center justify-content-center"
         style="background-color: rgba(0,0,0,0.5); z-index:1050;" id="order-modal">
        <div class="bg-white rounded-4 p-4 shadow-lg" style="max-width: 400px; width: 100%;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-semibold mb-0">Подтверждение заказа</h5>
                <button class="btn-close" id="close-modal"></button>
            </div>
            <form action="{{route('submitOrder')}}" method="post">
                @csrf
                @method('post')
                <p class="mb-2">Для подтверждения заказа введите пароль:</p>
                <input type="password"
                       class="form-control mb-4"
                       placeholder="Введите пароль"
                       name="password"
                       id="password">
                <div class="d-flex justify-content-end gap-2">
                    <a class="btn btn-outline-secondary rounded-3 px-3" id="cancel-btn">Отмена</a>
                    <button class="btn btn-dark px-3" id="confirm-order">Подтвердить заказ</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById("checkout-btn").addEventListener("click", function(event) {

            document.getElementById("order-modal").classList.remove("d-none");
        });

        document.getElementById("close-modal").addEventListener("click", function() {
            document.getElementById("order-modal").classList.add("d-none");
        });

        document.getElementById("cancel-btn").addEventListener("click", function() {
            document.getElementById("order-modal").classList.add("d-none");
        });
    </script>
    <style>
        .modal-overlay {
            display: flex;
            justify-content: center;
            align-items: center;
            max-height: 100vh;
            padding: 2rem;
        }
    </style>
@endsection
