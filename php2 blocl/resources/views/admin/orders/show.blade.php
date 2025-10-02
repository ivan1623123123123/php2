@extends('layouts.app')

@section('title', 'Заказ #' . $order->id . ' — Админка')

@section('content')
<div class="section">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>📋 Заказ #{{ $order->id }}</h1>
        <a href="{{ route('admin.orders.index') }}" style="color: #007bff;">← Назад к списку</a>
    </div>

    <div style="background: #fff; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <h3>Информация о заказе</h3>
        <p><strong>Статус:</strong> {{ $order->status }}</p>
        <p><strong>Имя:</strong> {{ $order->name }}</p>
        <p><strong>Email:</strong> {{ $order->email }}</p>
        <p><strong>Телефон:</strong> {{ $order->phone }}</p>
        <p><strong>Адрес:</strong> {{ $order->address }}</p>
        <p><strong>Дата:</strong> {{ $order->created_at->format('d.m.Y H:i') }}</p>
        <p><strong>Сумма:</strong> {{ number_format($order->total, 0, ',', ' ') }} ₽</p>
    </div>

    <div style="background: #fff; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <h3>Состав заказа</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th>Товар</th>
                    <th>Цена</th>
                    <th>Кол-во</th>
                    <th>Итого</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>{{ number_format($item->price, 0, ',', ' ') }} ₽</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->total, 0, ',', ' ') }} ₽</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align: right;"><strong>Общая сумма:</strong></td>
                    <td><strong>{{ number_format($order->total, 0, ',', ' ') }} ₽</strong></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <a href="{{ route('admin.orders.edit', $order) }}" style="padding: 8px 16px; background: #ffc107; color: #000; text-decoration: none; border-radius: 4px;">
        Изменить статус
    </a>
</div>
@endsection