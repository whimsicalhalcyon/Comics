<nav class="navbar navbar-expand-sm bg-dark justify-content-center">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link link-light" href="{{route('welcome')}}">Главная</a>
        </li>
        <li class="nav-item">
            <a class="nav-link link-light" href="{{route('about')}}">О нас</a>
        </li>
        <li class="nav-item">
            <a class="nav-link link-light" href="{{route('catalogue')}}">Каталог</a>
        </li>
        <li class="nav-item">
            <a class="nav-link link-light" href="{{route('map')}}">Где нас найти?</a>
        </li>
        @guest()
            <li class="nav-item">
                <a class="nav-link link-light" href="{{route('registration')}}">Регистрация</a>
            </li>
            <li class="nav-item">
                <a class="nav-link link-light" href="{{route('authorization')}}">Авторизация</a>
            </li>
        @endguest
        @auth()
            @if(\Illuminate\Support\Facades\Auth::user()->role==1)
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle link-light" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Управление
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="{{route('admin.category.index')}}">Категории</a></li>
                        <li><a class="dropdown-item" href="{{route('admin.product.index')}}">Товары</a></li>
                        <li><a class="dropdown-item" href="{{route('admin.order.index')}}">Заказы</a></li>
                    </ul>
                </li>
            @endif
            <li class="nav-item">
                <a class="nav-link link-light" href="{{route('cart')}}">Корзина</a>
            </li>
            <li class="nav-item">
                <a class="nav-link link-light" href="{{route('order')}}">Заказы</a>
            </li>
            <li class="nav-item">
                <a class="nav-link link-light" href="{{route('logout')}}">Выход</a>
            </li>
        @endauth
    </ul>
</nav>
