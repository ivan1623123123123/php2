@extends('layouts.app')

@section('title', 'Добавить бренд — Админка')

@section('content')
<div class="section">
    <h1>➕ Добавить бренд</h1>

    <form method="POST" action="{{ route('brands.store') }}">
        @csrf

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Название *</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Slug *</label>
            <input type="text" name="slug" value="{{ old('slug') }}" required
                   style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            <small>Только латиница, цифры, тире и подчёркивание (например: al-fakher)</small>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Описание</label>
            <textarea name="description" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; height: 100px;">{{ old('description') }}</textarea>
        </div>

        <button type="submit" style="padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">
            Сохранить бренд
        </button>
        <a href="{{ route('admin.brands.index') }}" style="margin-left: 15px; color: #007bff;">← Назад к списку</a>
    </form>
</div>
@endsection