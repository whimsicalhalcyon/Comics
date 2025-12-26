@extends('layout.app')
@section('title')
    Создание товара
@endsection
@section('content')
    <h4>Создание товара</h4>
    <form action="{{route('admin.product.store')}}" method="post" enctype="multipart/form-data">
        @csrf
        @method('post')
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="name" placeholder="name@example.com" name="name">
            <label for="name">Название</label>
        </div>
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="price" placeholder="name@example.com" name="price">
            <label for="price">Цена</label>
        </div>
        <div class="form-floating mb-3">
            <input type="number" class="form-control" id="count" placeholder="name@example.com" name="count">
            <label for="count">Количество</label>
        </div>
        <div class="form-floating mb-3">
            <input type="file" class="form-control" id="img" placeholder="name@example.com" name="img">
            <label for="img">Изображение</label>
        </div>
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="publisher" placeholder="name@example.com" name="publisher">
            <label for="publisher">Автор</label>
        </div>
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="antagonist" placeholder="name@example.com" name="antagonist">
            <label for="antagonist">Антагонист</label>
        </div>
        <select class="form-select mb-3" aria-label="Выберите категорию" name="category_id">
            @foreach($categories as $category)
                <option value="{{$category->id}}">{{$category->name}}</option>
            @endforeach
        </select>
        <button class="btn btn-dark">Создать</button>
    </form>
@endsection
