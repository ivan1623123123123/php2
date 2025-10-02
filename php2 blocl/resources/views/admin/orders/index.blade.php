@extends('layouts.app')

@section('title', 'Заказы — Админка')

@section('content')
<div class="section">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>📋 Заказы</h1>
    </div>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <table style="width: 100%; border-collapse: collapse; background: #fff;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Пользователь</th>
                <th>Статус</th>
                <th>Сумма</th>
                <th>Дата</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->name }} ({{ $order->email }})</td>
                    <td>
                        <span style="padding: 4px 8px; border-radius: 4px; background: 
                            @if($order->status === 'new') #fff3cd
                            @elseif($order->status === 'processing') #cce5ff
                            @elseif($order->status === 'shipped') #d4edda
                            @elseif($order->status === 'completed') #d1ecf1
                            @elseif($order->status === 'cancelled') #f8d7da
                            @endif">
                            {{ $order->status }}
                        </span>
                    </td>
                    <td>{{ number_format($order->total, 0, ',', ' ') }} ₽</td>
                    <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}" style="color: #007bff; margin-right: 10px;">👁️</a>
                        <a href="{{ route('admin.orders.edit', $order) }}" style="color: #ffc107; margin-right: 10px;">✏️</a>
                        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="color: #dc3545; background: none; border: none; cursor: pointer;" onclick="return confirm('Удалить?')">🗑️</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 15px;">
        {{ $orders->links() }}
    </div>
</div>
@endsection