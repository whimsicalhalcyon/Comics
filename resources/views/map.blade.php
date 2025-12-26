@extends('layout.app')
@section('title')
    Где нас найти?
@endsection
@section('content')
    <h4>Где нас найти?</h4>
    <div class="contact">
        <p class="title">
            Контакты: 838995
        </p>
        <p class="title">
            Адрес: ул. Пушкина, д. Колотушкина
        </p>
        <p class="title">
            Почта: email@email.ru
        </p>
    </div>
    <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3Af1a1e813548aa16c3f964154a8d0af18545dc83f0dd536d3c4f1be1798339e35&amp;height=400&amp;lang=ru_RU&amp;scroll=true"></script>
@endsection
