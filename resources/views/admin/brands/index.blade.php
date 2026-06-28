@extends('layouts.main')

@section('content')
    <div class="category-page-wrapper">
        <div class="category-container">
            <div class="category-header">
                <div class="category-header-left">
                    <div class="category-icon-wrapper" style="background: linear-gradient(135deg, #f59e0b, #ef4444);">
                        <svg class="category-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="category-title">Бренды</h1>
                        <p class="category-subtitle">Управление производителями товаров</p>
                    </div>
                </div>
                <a href="{{ route('admin.brands.create') }}" class="category-btn category-btn-submit" style="text-decoration:none;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Добавить бренд
                </a>
            </div>

            <div class="category-form-wrapper" style="padding: 0; overflow: hidden;">
                @if(session('success'))
                    <div style="padding: 16px 24px; background: #f0fdf4; color: #16a34a; border-bottom: 1px solid #dcfce7; font-weight: 500;">
                        {{ session('success') }}
                    </div>
                @endif

                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f9fafb; text-align: left; border-bottom: 2px solid #f3f4f6;">
                            <th style="padding: 16px 24px; font-size: 13px; color: #6b7280; font-weight: 600;">ID</th>
                            <th style="padding: 16px 24px; font-size: 13px; color: #6b7280; font-weight: 600;">Название</th>
                            <th style="padding: 16px 24px; font-size: 13px; color: #6b7280; font-weight: 600;">Slug</th>
                            <th style="padding: 16px 24px; font-size: 13px; color: #6b7280; font-weight: 600;">Статус</th>
                            <th style="padding: 16px 24px; font-size: 13px; color: #6b7280; font-weight: 600; text-align: right;">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($brands as $brand)
                            <tr style="border-bottom: 1px solid #f3f4f6; transition: background 0.2s;" onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='white'">
                                <td style="padding: 16px 24px; font-size: 14px; color: #6b7280;">#{{ $brand->id }}</td>
                                <td style="padding: 16px 24px; font-size: 15px; font-weight: 600; color: #111827;">{{ $brand->name }}</td>
                                <td style="padding: 16px 24px; font-size: 13px; color: #9ca3af; font-family: monospace;">{{ $brand->slug }}</td>
                                <td style="padding: 16px 24px;">
                                    @if($brand->is_active)
                                        <span style="background: #dcfce7; color: #16a34a; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">Активен</span>
                                    @else
                                        <span style="background: #f3f4f6; color: #6b7280; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">Скрыт</span>
                                    @endif
                                </td>
                                <td style="padding: 16px 24px; text-align: right;">
                                    <a href="{{ route('admin.brands.edit', $brand->id) }}" style="color: #3b82f6; text-decoration: none; font-size: 14px; font-weight: 500; margin-right: 16px;">
                                        <i class="fas fa-edit"></i> Изменить
                                    </a>
                                    <form action="{{ route('admin.brands.destroy', $brand->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Удалить бренд {{ $brand->name }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer; font-size: 14px; font-weight: 500;">
                                            <i class="fas fa-trash"></i> Удалить
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div style="padding: 16px 24px; border-top: 1px solid #f3f4f6;">
                    {{ $brands->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection