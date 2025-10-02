<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Category; // ← Для шаблона
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::latest()->paginate(10);
        $categories = Category::all(); // ← Для шаблона
        return view('admin.pages.index', compact('pages', 'categories'));
    }

    public function create()
    {
        $categories = Category::all(); // ← Для шаблона
        return view('admin.pages.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|alpha_dash|unique:pages,slug',
            'content' => 'required|string',
            'is_active' => 'boolean',
        ]);

        Page::create($request->all());

        return redirect()->route('admin.pages.index')->with('success', 'Страница успешно добавлена!');
    }

    public function show(Page $page)
    {
        $categories = Category::all(); // ← Для шаблона
        return view('admin.pages.show', compact('page', 'categories'));
    }

    public function edit(Page $page)
    {
        $categories = Category::all(); // ← Для шаблона
        return view('admin.pages.edit', compact('page', 'categories'));
    }

    public function update(Request $request, Page $page)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|alpha_dash|unique:pages,slug,' . $page->id,
            'content' => 'required|string',
            'is_active' => 'boolean',
        ]);

        $page->update($request->all());

        return redirect()->route('admin.pages.index')->with('success', 'Страница успешно обновлена!');
    }

    public function destroy(Page $page)
    {
        $page->delete();
        return redirect()->route('admin.pages.index')->with('success', 'Страница удалена!');
    }
}