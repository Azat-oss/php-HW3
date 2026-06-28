@extends('layouts.main')

@section('content')
    <div style="padding: 20px;">
        
        <h1 style="all: revert;">Управление брендами</h1>
        
        <p style="margin-bottom: 20px;">
            <a href="{{ route('admin.brands.create') }}" style="all: revert; text-decoration: underline; cursor: pointer;">+ Добавить новый бренд</a>
            <span style="margin: 0 10px;">|</span>
            <a href="{{ route('brands.index') }}" style="all: revert; text-decoration: underline; cursor: pointer;">← Назад к списку на сайте</a>
        </p>

        @if(session('success'))
            <p style="color: green; margin-bottom: 15px;">{{ session('success') }}</p>
        @endif

        <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%; text-align: left;">
            <tr style="background: #f9f9f9;">
                <th>ID</th>
                <th>Название</th>
                <th>Slug</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
            
            @foreach($brands as $brand)
                <tr>
                    <td>{{ $brand->id }}</td>
                    <td>{{ $brand->name }}</td>
                    <td>{{ $brand->slug }}</td>
                    <td>
                        @if($brand->is_active)
                            Активен
                        @else
                            Скрыт
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.brands.edit', $brand->id) }}" style="all: revert; text-decoration: underline; cursor: pointer;">
                            Изменить
                        </a>
                        
                        | 
                        
                        <form action="{{ route('admin.brands.destroy', $brand->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Точно удалить?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="all: revert; background: none; border: none; color: red; cursor: pointer; text-decoration: underline; padding: 0; font: inherit;">
                                Удалить
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>

        <div style="margin-top: 20px;">
            {{ $brands->links() }}
        </div>

    </div>
@endsection