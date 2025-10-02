<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category; // ← Добавили
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::latest()->paginate(10);
        $categories = Category::all(); // ← Добавили
        return view('admin.brands.index', compact('brands', 'categories'));
    }

    public function create()
    {
        $categories = Category::all(); // ← Добавили
        return view('admin.brands.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|alpha_dash|unique:brands,slug',
            'description' => 'nullable|string',
        ]);

        Brand::create($request->all());

        return redirect()->route('admin.brands.index')->with('success', 'Бренд успешно добавлен!');
    }

    public function edit(Brand $brand)
    {
        $categories = Category::all(); // ← Добавили
        return view('admin.brands.edit', compact('brand', 'categories'));
    }

    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|alpha_dash|unique:brands,slug,' . $brand->id,
            'description' => 'nullable|string',
        ]);

        $brand->update($request->all());

        return redirect()->route('admin.brands.index')->with('success', 'Бренд успешно обновлён!');
    }

    public function destroy(Brand $brand)
    {
        $brand->delete();
        return redirect()->route('admin.brands.index')->with('success', 'Бренд удалён!');
    }
}