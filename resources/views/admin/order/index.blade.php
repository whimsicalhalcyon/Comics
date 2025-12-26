@extends('layout.app')
@section('title')
    Заказы
@endsection
@section('content')
    <h4 class="mt-3">Список заказов</h4>
    <table class="table table-hover bg-white rounded-4 shadow-sm overflow-hidden mt-4">
        <thead class="bg-light ">
            <tr>
                <th class="ps-4 py-3 fw-semibold text-secondary">Номер</th>
                <th class="py-3 fw-semibold text-secondary">Дата заказа</th>
                <th class="py-3 fw-semibold text-secondary">Заказчик</th>
                <th class="py-3 fw-semibold text-secondary">Количество товаров</th>
                <th class="py-3 fw-semibold text-secondary">Статус</th>
                <th class="py-3 fw-semibold text-secondary">Действия</th>
            </tr>
        </thead>
        <tbody class="border-0">
        @foreach ($orders as $order)
            <tr class="align-middle">
                <td class="ps-4 fw-medium">{{ $order->id }}</td>
                <td>
                    <span class="text-dark">{{$order->created_at->format('d.m.y h:m:i')}}</span>
                </td>
                <td class="">
                    <span class="text-dark">{{$order->user->name}} {{$order->user->surname}} {{$order->user->patronymic}}</span>
                </td>
                <td>
                    <div class="d-flex align-items-center">
                        <span class="text-dark">{{ $order->cart->sum('count')}}</span>
                    </div>
                </td>
                <td><span class="text-dark">{{ $order->status}} </span></td>
                <td class="">
                    @if($order->status=='new')

                        <div class="btn d-flex">
                            <form action="{{route('admin.confirmed', ['order'=>$order])}}" method="post">
                                @csrf
                                @method('put')
                                <button class="btn btn-outline-dark me-2">Подтвердить</button>
                            </form>
                            <button class="btn btn-dark cansel" data-bs-toggle="collapse" data-bs-target="#cansel-{{$order->id}}" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">Отклонить</button>
                        </div>
                    @endif
                </td>
            </tr>
            <tr>
                <td colspan="6">
                    <div class="collapse" id="cansel-{{ $order->id }}">
                        <form action="{{route('admin.canseled', ['order'=>$order])}}" method="post">
                            @csrf
                            @method('put')
                            <div class="card card-body">
                                <textarea class="form-control" rows="3" placeholder="Введите причину..." name="comment" id="comment"></textarea>
                            </div>
                            <button class=" btn btn-dark mt-2">Подтвердить</button>
                        </form>
                    </div>
                </td>
            </tr>
        </tbody>
        @endforeach


@endsection
