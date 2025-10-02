@extends('layouts.app')

@section('title', 'Бренды — Админка')

@section('content')
<div class="section">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>🏷️ Бренды</h1>
        <a href="{{ route('brands.create') }}" style="padding: 8px 16px; background: #28a745; color: white; text-decoration: none; border-radius: 4px;">
            ➕ Добавить бренд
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
                <th>Название</th>
                <th>Slug</th>
                <th>Описание</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($brands as $brand)
                <tr>
                    <td>{{ $brand->id }}</td>
                    <td>{{ $brand->name }}</td>
                    <td>{{ $brand->slug }}</td>
                    <td>{{ Str::limit($brand->description, 50) }}</td>
                    <td>
                        <a href="{{ route('brands.edit', $brand) }}" style="color: #007bff; margin-right: 10px;">✏️</a>
                        <form action="{{ route('brands.destroy', $brand) }}" method="POST" style="display: inline;">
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
        {{ $brands->links() }}
    </div>
</div>
@endsection