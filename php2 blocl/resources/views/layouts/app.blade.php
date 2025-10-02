<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Кальянный магазин — Дым и Уют')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f9f9f9; }
        .container { display: flex; max-width: 1200px; margin: 0 auto; }
        .sidebar { width: 250px; background: #fff; padding: 15px; border-radius: 8px; margin-right: 20px; }
        .main { flex: 1; }
        .section { background: #fff; padding: 15px; margin-bottom: 20px; border-radius: 8px; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px; }
        .product-card { border: 1px solid #eee; padding: 10px; text-align: center; border-radius: 6px; }
        .product-card h4 { margin: 10px 0; font-size: 16px; }
        .price { color: #e74c3c; font-weight: bold; }
    </style>
</head>
<body>

<!-- Шапка сайта -->
<div style="background: #343a40; color: white; padding: 10px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <a href="{{ route('home') }}" style="color: white; text-decoration: none; font-weight: bold; font-size: 18px;">
            🌿 Кальянный магазин
        </a>
    </div>
    <div style="display: flex; align-items: center;">
        <!-- Кнопка корзины -->
        <a href="{{ route('cart.index') }}" style="color: white; margin-right: 20px; text-decoration: none; font-size: 16px;">
            🛒 Корзина
            @php
                $cartCount = session()->has('cart') ? count(session('cart')) : 0;
            @endphp
            @if($cartCount > 0)
                <span style="background: #ffc107; color: #000; border-radius: 50%; padding: 2px 6px; font-size: 12px; margin-left: 4px;">
                    {{ $cartCount }}
                </span>
            @endif
        </a>

        <!-- Авторизация -->
        @auth
            Привет, {{ Auth::user()?->name ?? 'Гость' }}!
            <a href="{{ route('profile.edit') }}" style="color: #007bff; margin-left: 15px;">Профиль</a>
            <a href="{{ route('logout') }}" 
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               style="color: #ffc107; margin-left: 15px;">Выйти</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        @else
            <a href="{{ route('login') }}" style="color: #007bff;">Войти</a>
            <span style="margin: 0 10px;">|</span>
            <a href="{{ route('register') }}" style="color: #28a745;">Регистрация</a>
        @endauth
    </div>
</div>

<!-- Основной контент -->
<div class="container">
    <!-- Левая колонка: категории -->
    <div class="sidebar">
        <h3>Категории</h3>
        <ul style="list-style: none; padding: 0;">
            @foreach($categories as $category)
                <li style="margin-bottom: 8px;">
                    <a href="#" style="text-decoration: none; color: #333;">{{ $category->name }}</a>
                </li>
            @endforeach
        </ul>
    </div>

    <!-- Основной контент -->
    <div class="main">
        @yield('content')
    </div>
</div>

</body>
</html>