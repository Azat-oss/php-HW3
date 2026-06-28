@extends('layouts.main')

@section('content')
    <div class="category-page-wrapper">
        <div class="category-container">
            <div class="category-header">
                <div class="category-header-left">
                    <div class="category-icon-wrapper" style="background: linear-gradient(135deg, #f59e0b, #ef4444);">
                        <svg class="category-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="category-title">Редактирование бренда</h1>
                        <p class="category-subtitle">Изменение данных: {{ $brand->name }}</p>
                    </div>
                </div>
                <a href="{{ route('admin.brands.index') }}" class="category-back-btn">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Назад к списку
                </a>
            </div>

            <div class="category-form-wrapper">
                <form action="{{ route('admin.brands.update', $brand->id) }}" method="POST" class="category-form">
                    @csrf @method('PUT')
                    <div class="category-form-body">
                        <!-- Название -->
                        <div class="category-form-group">
                            <label for="name" class="category-label">
                                <span class="category-label-text">Название бренда</span>
                                <span class="category-label-required">*</span>
                            </label>
                            <div class="category-input-wrapper">
                                <span class="category-input-icon">🏷️</span>
                                <input type="text" name="name" id="name" class="category-input @error('name') category-input-error @enderror" value="{{ old('name', $brand->name) }}" autofocus>
                            </div>
                            @error('name')<p class="category-error">{{ $message }}</p>@enderror
                        </div>

                        <!-- Slug -->
                        <div class="category-form-group">
                            <label for="slug" class="category-label">
                                <span class="category-label-text">URL-адрес (Slug)</span>
                            </label>
                            <div class="category-input-wrapper">
                                <span class="category-input-icon">🔗</span>
                                <input type="text" name="slug" id="slug" class="category-input @error('slug') category-input-error @enderror" value="{{ old('slug', $brand->slug) }}">
                            </div>
                            @error('slug')<p class="category-error">{{ $message }}</p>@enderror
                        </div>

                        <!-- Статус -->
                        <div class="category-form-group">
                            <label class="category-label">
                                <span class="category-label-text">Статус</span>
                            </label>
                            <div class="category-toggle-wrapper">
                                <div class="category-toggle-group">
                                    <label class="category-toggle-label category-toggle-active">
                                        <input type="checkbox" name="is_active" value="1" class="category-toggle-input" {{ old('is_active', $brand->is_active) ? 'checked' : '' }}>
                                        <span class="category-toggle-custom category-toggle-custom-active">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            Активен
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="category-form-footer">
                        <div class="category-form-footer-left">
                            <form action="{{ route('admin.brands.destroy', $brand->id) }}" method="POST" onsubmit="return confirm('Вы уверены, что хотите удалить этот бренд?')" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="category-btn" style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca;">
                                    <i class="fas fa-trash"></i> Удалить
                                </button>
                            </form>
                        </div>
                        <div class="category-form-footer-right">
                            <a href="{{ route('admin.brands.index') }}" class="category-btn category-btn-cancel">Отмена</a>
                            <button type="submit" class="category-btn category-btn-submit">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Сохранить изменения
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection