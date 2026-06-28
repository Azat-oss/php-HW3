<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление брендами</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body style="font-family: sans-serif; margin: 20px; background-color: #fff; color: #000;">

    <h2>Управление брендами</h1>
    
    <p>
        <a href="{{ route('admin.brands.create') }}">+ Добавить бренд</a>
        &nbsp;&nbsp;|&nbsp;&nbsp;
        <a href="/brands">На сайт (к покупателям)</a>
    </p>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; width: 100%; margin-top: 15px;">
        <tr style="background: #f0f0f0;">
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
                <td>{{ $brand->is_active ? 'Активен' : 'Скрыт' }}</td>
                <td>
                    <a href="{{ route('admin.brands.edit', $brand->id) }}">Изменить</a> | 
                    
                    <form action="{{ route('admin.brands.destroy', $brand->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Удалить?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="border: none; background: none; color: red; cursor: pointer; padding: 0; font: inherit; text-decoration: underline;">Удалить</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

    <div style="margin-top: 20px;">
        {{ $brands->links() }}
    </div>

</body>
</html>