@extends('layouts.app')

@section('title', 'Страницы — Админка')

@section('content')
<div class="section">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>📄 Страницы</h1>
        <a href="{{ route('pages.create') }}" style="padding: 8px 16px; background: #28a745; color: white; text-decoration: none; border-radius: 4px;">
            ➕ Добавить страницу
        </a>
    </div>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <table style="width: 100%; border-collapse: collapse; background: #fff;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Заголовок</th>
                <th>Slug</th>
                <th>Активна</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pages as $page)
                <tr>
                    <td>{{ $page->id }}</td>
                    <td>{{ $page->title }}</td>
                    <td>{{ $page->slug }}</td>
                    <td>
                        @if($page->is_active)
                            <span style="color: #28a745;">Да</span>
                        @else
                            <span style="color: #dc3545;">Нет</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('pages.show', $page) }}" style="color: #007bff; margin-right: 10px;">👁️</a>
                        <a href="{{ route('pages.edit', $page) }}" style="color: #ffc107; margin-right: 10px;">✏️</a>
                        <form action="{{ route('pages.destroy', $page) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="color: #dc3545; background: none; border: none; cursor: pointer;" onclick="return confirm('Удалить?')">🗑️</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 15px;">
        {{ $pages->links() }}
    </div>
</div>
@endsection