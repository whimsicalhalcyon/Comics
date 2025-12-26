@extends('layout.app')
@section('title')
    Заказы
@endsection
@section('content')
    <table class="table table-hover bg-white rounded-4 shadow-sm overflow-hidden">
        <thead class="bg-light">
        <tr>
            <th class="ps-4 py-3 fw-semibold text-secondary">Номер</th>
            <th class="py-3 fw-semibold text-secondary">Дата заказа</th>
            <th class="py-3 fw-semibold text-secondary">Количество товаров</th>
            <th class="py-3 fw-semibold text-secondary">Статус</th>
            <th class="py-3 fw-semibold text-secondary">Действие</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($orders as $order)
            <tr class="align-middle">
                <td class="ps-4 fw-medium">{{ $order->id }}</td>
                <td>
                    <span class="fw-semibold text-dark">{{$order->created_at->format('d.m.y')}}</span>
                </td>
                <td>
                    <div class="d-flex align-items-center">
                        <span class="fw-semibold text-dark">{{ $order->cart->sum('count')}}</span>
                    </div>
                </td>
                <td><span class="fw-semibold text-dark">{{ $order->status }} </span></td>
                <td>
                    <form action="{{route('order.orderDelete',['order'=>$order])}}" method="post">
                        @csrf
                        @method('delete')
                        <button class="btn btn-dark">×</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
@endsection
