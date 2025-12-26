@extends('layout.app')
@section('title')
    Категории
@endsection
@section('content')
    <h4 class="mt-3">Создать категорию</h4>
    <form action="{{route('admin.category.store')}}" method="post" class="mb-3">
        @csrf
        @method('post')
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="name" placeholder="name@example.com" name="name">
            <label for="name">Название категории</label>
        </div>

        <button class="btn btn-dark">Создать</button>
    </form>
    @foreach($categories as $category)
        <div class="card mb-2">
            <div class="card-body d-flex align-items-center justify-content-between">
                <p class="mb-0">{{$category->name}}</p>
                <form action="{{route('admin.category.destroy', ['category'=>$category])}}" method="post">
                    @csrf
                    @method('delete')
                    <button class="btn btn-dark"><i class="fa-solid fa-trash"></i></button>
                </form>
            </div>
        </div>
    @endforeach
@endsection
