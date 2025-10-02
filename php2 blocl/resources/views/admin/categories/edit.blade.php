@extends('layouts.app')

@section('title', 'Редактировать категорию — Админка')

@section('content')
<div class="section">
    <h1>✏️ Редактировать категорию: {{ $category->name }}</h1>

    <form method="POST" action="{{ route('categories.update', $category) }}">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Название *</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                   style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Slug *</label>
            <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" required
                   style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            <small>Только латиница, цифры, тире и подчёркивание (например: hookahs)</small>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Родительская категория</label>
            <select name="parent_id" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="">Нет родителя</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (old('parent_id') ?? $category->parent_id) == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" style="padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">
            Обновить категорию
        </button>
        <a href="{{ route('admin.categories.index') }}" style="margin-left: 15px; color: #007bff;">← Назад к списку</a>
    </form>
</div>
@endsection