@extends('layouts.app')

@section('title', 'Главная — Кальянный магазин')

@section('content')
<div class="section">
    <h1>🔥 Новинки</h1>
    @if($newProducts->isEmpty())
        <p>Нет новинок</p>
    @else
        <div class="product-grid">
            @foreach($newProducts as $product)
                <div class="product-card">
                    <!-- Изображение товара -->
                    @if($product->image)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width: 100%; height: 150px; object-fit: cover; border-radius: 6px;">
                    @else
                        <div style="width: 100%; height: 150px; background: #e9ecef; display: flex; align-items: center; justify-content: center; border-radius: 6px;">
                            <span style="color: #6c757d;">Нет изображения</span>
                        </div>
                    @endif

                    <div style="margin-top: 10px;">📦 {{ $product->name }}</div>
                    <div class="price">{{ number_format($product->price, 0, ',', ' ') }} ₽</div>
                    <small>{{ $product->brand->name ?? '' }}</small>
                    
                    <!-- Кнопка "В корзину" -->
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" style="margin-top: 10px;">
                        @csrf
                        <button type="submit" style="width: 100%; padding: 6px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
                            В корзину
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>

<div class="section">
    <h1>⭐ Лидеры продаж</h1>
    @if($popularProducts->isEmpty())
        <p>Нет лидеров продаж</p>
    @else
        <div class="product-grid">
            @foreach($popularProducts as $product)
                <div class="product-card">
                    <!-- Изображение товара -->
                    @if($product->image)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width: 100%; height: 150px; object-fit: cover; border-radius: 6px;">
                    @else
                        <div style="width: 100%; height: 150px; background: #e9ecef; display: flex; align-items: center; justify-content: center; border-radius: 6px;">
                            <span style="color: #6c757d;">Нет изображения</span>
                        </div>
                    @endif

                    <div style="margin-top: 10px;">📦 {{ $product->name }}</div>
                    <div class="price">{{ number_format($product->price, 0, ',', ' ') }} ₽</div>
                    <small>{{ $product->brand->name ?? '' }}</small>
                    
                    <!-- Кнопка "В корзину" -->
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" style="margin-top: 10px;">
                        @csrf
                        <button type="submit" style="width: 100%; padding: 6px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
                            В корзину
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>

<div class="section">
    <h1>🛒 Все товары</h1>

    <!-- Фильтры -->
    <form method="GET" action="{{ route('home') }}" style="margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <div>
                <label style="display: block; margin-bottom: 5px;">Категория</label>
                <select name="category_id" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="">Все категории</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px;">Бренд</label>
                <select name="brand_id" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="">Все бренды</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px;">Мин. цена</label>
                <input type="number" name="price_min" value="{{ request('price_min') }}" placeholder="от" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px;">Макс. цена</label>
                <input type="number" name="price_max" value="{{ request('price_max') }}" placeholder="до" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px;">Сортировка</label>
                <select name="sort" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="">По умолчанию</option>
                    <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Новинки</option>
                    <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Дешёвые</option>
                    <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Дорогие</option>
                    <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>По названию</option>
                </select>
            </div>
        </div>

        <div style="margin-top: 15px;">
            <button type="submit" style="padding: 8px 16px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Применить фильтры
            </button>
            <a href="{{ route('home') }}" style="margin-left: 10px; color: #6c757d;">Сбросить</a>
        </div>
    </form>

    <!-- Список товаров -->
    <div class="product-grid">
        @foreach($products as $product)
            <div class="product-card">
                <!-- Изображение товара -->
                @if($product->image)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width: 100%; height: 150px; object-fit: cover; border-radius: 6px;">
                @else
                    <div style="width: 100%; height: 150px; background: #e9ecef; display: flex; align-items: center; justify-content: center; border-radius: 6px;">
                        <span style="color: #6c757d;">Нет изображения</span>
                    </div>
                @endif

                <div style="margin-top: 10px;">📦 {{ $product->name }}</div>
                <div class="price">{{ number_format($product->price, 0, ',', ' ') }} ₽</div>
                <small>{{ $product->brand->name ?? '' }}</small>
                
                <!-- Кнопка "В корзину" -->
                <form action="{{ route('cart.add', $product->id) }}" method="POST" style="margin-top: 10px;">
                    @csrf
                    <button type="submit" style="width: 100%; padding: 6px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
                        В корзину
                    </button>
                </form>
            </div>
        @endforeach
    </div>

    <div style="margin-top: 20px;">
        {{ $products->links() }}
    </div>
</div>
@endsection