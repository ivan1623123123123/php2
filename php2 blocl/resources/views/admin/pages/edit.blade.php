@extends('layouts.app')

@section('title', 'Редактировать страницу — Админка')

@section('content')
<div class="section">
    <h1>✏️ Редактировать страницу: {{ $page->title }}</h1>

    <form method="POST" action="{{ route('pages.update', $page) }}">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Заголовок *</label>
            <input type="text" name="title" value="{{ old('title', $page->title) }}" required
                   style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Slug *</label>
            <input type="text" name="slug" value="{{ old('slug', $page->slug) }}" required
                   style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            <small>Только латиница, цифры, тире и подчёркивание (например: about-us)</small>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Содержание *</label>
            <textarea name="content" id="editor" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; height: 200px;">{{ old('content', $page->content) }}</textarea>
            <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
            <script>
                CKEDITOR.replace('editor');
            </script>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $page->is_active) ? 'checked' : '' }}>
                Активна
            </label>
        </div>

        <button type="submit" style="padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">
            Обновить страницу
        </button>
        <a href="{{ route('pages.index') }}" style="margin-left: 15px; color: #007bff;">← Назад к списку</a>
    </form>
</div>
@endsection