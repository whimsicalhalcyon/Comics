@extends('layout.app')
@section('title')
    Авторизация
@endsection
@section('content')
    <h4 class="mt-3">Авторизация</h4>
    <form action="{{route('auth')}}" method="post">
        @csrf
        @method('post')
        <div class="form-floating mb-3">
            <input type="text" class="form-control " id="login" placeholder="name@example.com" name="login" required>
            <label for="login">Логин</label>
            <div class="invalid-feedback" id="validationServerUsernameFeedback">
                @error('login')
                 {{$message}}
                @enderror
            </div>
        </div>

        <div class="form-floating mb-3">
            <input type="password" class="form-control" id="password" placeholder="Пароль" name="password" required>
            <label for="password">Пароль</label>
            <div class="invalid-feedback" id="validationServerUsernameFeedback">
                @error('login')
                {{$message}}
                @enderror
            </div>
        </div>

        <button class="btn btn-dark">Войти</button>
    </form>
@endsection
