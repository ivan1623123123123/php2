@extends('layouts.app')

@section('title', $page->title . ' — Админка')

@section('content')
<div class="section">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>📄 {{ $page->title }}</h1>
        <a href="{{ route('pages.index') }}" style="color: #007bff;">← Назад к списку</a>
    </div>

    <div style="background: #fff; padding: 15px; border-radius: 8px;">
        <p><strong>Slug:</strong> {{ $page->slug }}</p>
        <p><strong>Активна:</strong> 
            @if($page->is_active)
                <span style="color: #28a745;">Да</span>
            @else
                <span style="color: #dc3545;">Нет</span>
            @endif
        </p>
        <div style="margin-top: 15px;">
            {!! $page->content !!}
        </div>
    </div>

    <div style="margin-top: 15px;">
        <a href="{{ route('pages.edit', $page) }}" style="padding: 8px 16px; background: #ffc107; color: #000; text-decoration: none; border-radius: 4px;">
            Редактировать
        </a>
    </div>
</div>
@endsection