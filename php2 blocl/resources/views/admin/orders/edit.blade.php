@extends('layouts.app')

@section('title', 'Изменить заказ #' . $order->id . ' — Админка')

@section('content')
<div class="section">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>✏️ Изменить заказ #{{ $order->id }}</h1>
        <a href="{{ route('admin.orders.show', $order) }}" style="color: #007bff;">← Назад к заказу</a>
    </div>

    <form method="POST" action="{{ route('admin.orders.update', $order) }}">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Статус *</label>
            <select name="status" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="new" {{ $order->status === 'new' ? 'selected' : '' }}>Новый</option>
                <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>В обработке</option>
                <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Отправлен</option>
                <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Выполнен</option>
                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Отменён</option>
            </select>
        </div>

        <button type="submit" style="padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">
            Обновить статус
        </button>
    </form>
</div>
@endsection