<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $brands = Brand::all(); // ← Добавили

        // Начинаем запрос к товарам
        $query = Product::with(['category', 'brand']);

        // Фильтр по категории
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Фильтр по бренду
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        // Фильтр по минимальной цене
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }

        // Фильтр по максимальной цене
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        // Сортировка
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_low':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('price', 'desc');
                    break;
                case 'newest':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'name':
                    $query->orderBy('name', 'asc');
                    break;
                default:
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(12);

        return view('products.index', compact('products', 'categories', 'brands'));
    }
}