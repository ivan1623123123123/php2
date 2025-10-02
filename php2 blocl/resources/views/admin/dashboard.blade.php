@extends('layouts.app')

@section('title', 'Панель администратора')

@section('content')
<div class="section">
    <h1>👮‍♂️ Панель администратора</h1>
    <div style="display: flex; gap: 20px; flex-wrap: wrap;">
        <div style="background: #e9ecef; padding: 15px; border-radius: 8px; width: 200px;">
            <h3>📦 Товары</h3>
            <ul style="padding-left: 20px;">
                <li><a href="{{ route('products.index') }}" style="color: #007bff;">Список</a></li>
                <li><a href="{{ route('products.create') }}" style="color: #28a745;">Добавить</a></li>
            </ul>
        </div>
        <div style="background: #e9ecef; padding: 15px; border-radius: 8px; width: 200px;">
            <h3>🗂️ Категории</h3>
            <ul style="padding-left: 20px;">
                <li><a href="{{ route('categories.index') }}" style="color: #007bff;">Список</a></li>
                <li><a href="{{ route('categories.create') }}" style="color: #28a745;">Добавить</a></li>
            </ul>
        </div>
        <div style="background: #e9ecef; padding: 15px; border-radius: 8px; width: 200px;">
            <h3>🏷️ Бренды</h3>
            <ul style="padding-left: 20px;">
                <li><a href="{{ route('brands.index') }}" style="color: #007bff;">Список</a></li>
                <li><a href="{{ route('brands.create') }}" style="color: #28a745;">Добавить</a></li>
            </ul>
        </div>
        <div style="background: #e9ecef; padding: 15px; border-radius: 8px; width: 200px;">
            <h3>📋 Заказы</h3>
            <ul style="padding-left: 20px;">
                <li><a href="{{ route('orders.index') }}" style="color: #007bff;">Все заказы</a></li>
            </ul>
        </div>
    </div>
</div>
@endsection