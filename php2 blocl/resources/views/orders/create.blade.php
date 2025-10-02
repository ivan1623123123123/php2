@extends('layouts.app')

@section('title', 'Оформление заказа')

@section('content')
<div class="section">
    <h1>📦 Оформление заказа</h1>

    @if(session('error'))
        <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('order.store') }}">
        @csrf

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Имя *</label>
            <input type="text" name="name" value="{{ old('name', Auth::user()?->name) }}" required
                   style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            @error('name')<div style="color: red; font-size: 0.9em;">{{ $message }}</div>@enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Email *</label>
            <input type="email" name="email" value="{{ old('email', Auth::user()?->email) }}" required
                   style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            @error('email')<div style="color: red; font-size: 0.9em;">{{ $message }}</div>@enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Телефон *</label>
            <input type="text" name="phone" value="{{ old('phone') }}" required
                   style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            @error('phone')<div style="color: red; font-size: 0.9em;">{{ $message }}</div>@enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Адрес доставки *</label>
            <textarea name="address" required
                      style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; height: 80px;">{{ old('address') }}</textarea>
            @error('address')<div style="color: red; font-size: 0.9em;">{{ $message }}</div>@enderror
        </div>

        <h3>Состав заказа:</h3>
        <table style="width: 100%; border-collapse: collapse; background: #fff; margin-bottom: 20px;">
            <thead>
                <tr>
                    <th>Товар</th>
                    <th>Цена</th>
                    <th>Кол-во</th>
                    <th>Итого</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $item)
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ number_format($item['price'], 0, ',', ' ') }} ₽</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>{{ number_format($item['price'] * $item['quantity'], 0, ',', ' ') }} ₽</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align: right;"><strong>Итого:</strong></td>
                    <td><strong>{{ number_format($total, 0, ',', ' ') }} ₽</strong></td>
                </tr>
            </tfoot>
        </table>

        <button type="submit" style="padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">
            Оформить заказ
        </button>
        <a href="{{ route('cart.index') }}" style="margin-left: 15px; color: #007bff;">← Вернуться в корзину</a>
    </form>
</div>
@endsection