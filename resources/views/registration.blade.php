@extends('layout.app')
@section('title')
    Регистрация
@endsection
@section('content')
    <h4 class="mt-3">Регистрация</h4>
    <form action="{{route('reg')}}" method="post">
        @csrf
        @method('post')
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="surname" placeholder="name@example.com" name="surname" required>
            <label for="surname">Фамилия</label>
        </div>
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="name" placeholder="name@example.com" name="name" required>
            <label for="name">Имя</label>
        </div>
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="patronymic" placeholder="name@example.com" name="patronymic" required>
            <label for="patronymic">Отчество</label>
        </div>
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="login" placeholder="name@example.com" name="login" required>
            <label for="login">Логин</label>
        </div>
        <div class="form-floating mb-3">
            <input type="email" class="form-control" id="email" placeholder="name@example.com" name="email" required>
            <label for="email">Адрес электронной почты</label>
        </div>
        <div class="form-floating mb-3">
            <input type="password" class="form-control" id="password" placeholder="Пароль" name="password" required>
            <label for="password">Пароль</label>
        </div>
        <div class="form-floating mb-3">
            <input type="password" class="form-control" id="password_confirmation" placeholder="Пароль" name="password_confirmation" required>
            <label for="password_confirmation">Повтор пароля</label>
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input bg-dark" type="checkbox" value="" id="agree" name="agree">
            <label class="form-check-label" for="agree">
                Согласен с правилами регистрации
            </label>
        </div>
        <button class="btn btn-dark">Зарегистрироваться</button>
    </form>
@endsection
