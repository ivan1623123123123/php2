@extends('layouts.app')

@section('title', 'Корзина')

@section('content')
<div class="section">
    <h1>🛒 Корзина</h1>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    @if(empty($cart))
        <p>Ваша корзина пуста.</p>
        <a href="{{ route('home') }}" style="color: #007bff;">← Вернуться в магазин</a>
    @else
        <table style="width: 100%; border-collapse: collapse; background: #fff;">
            <thead>
                <tr>
                    <th>Товар</th>
                    <th>Цена</th>
                    <th>Кол-во</th>
                    <th>Итого</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $item)
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ number_format($item['price'], 0, ',', ' ') }} ₽</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>{{ number_format($item['price'] * $item['quantity'], 0, ',', ' ') }} ₽</td>
                        <td>
                            <form action="{{ route('cart.remove', $item['id']) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" style="color: #dc3545; background: none; border: none; cursor: pointer;">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align: right;"><strong>Итого:</strong></td>
                    <td><strong>{{ number_format($total, 0, ',', ' ') }} ₽</strong></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

        <div style="margin-top: 20px;">
            <a href="{{ route('order.create') }}" 
            style="margin-left: 15px; padding: 8px 16px; background: #28a745; color: white; text-decoration: none; border-radius: 4px;">
            Оформить заказ
            </a>
            <!-- <a href="{{ route('home') }}" style="text-decoration: none; color: #007bff;">← Продолжить покупки</a>
            <button style="margin-left: 15px; padding: 8px 16px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Оформить заказ
            </button> -->
        </div>
    @endif
</div>
@endsection