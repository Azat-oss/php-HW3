@extends('layouts.main')

@section('content')
    <div class="category-page-wrapper">
        <div class="category-container">
            <!-- Header -->
            <div class="category-header">
                <div class="category-header-left">
                    <div class="category-icon-wrapper" style="background: linear-gradient(135deg, #f59e0b, #ef4444);">
                        <svg class="category-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="category-title">Создание бренда</h1>
                        <p class="category-subtitle">Добавьте нового производителя</p>
                    </div>
                </div>
                <a href="{{ route('admin.brands.index') }}" class="category-back-btn">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Назад к списку
                </a>
            </div>

            <!-- Form -->
            <div class="category-form-wrapper">
                <form action="{{ route('admin.brands.store') }}" method="POST" class="category-form">
                    @csrf
                    <div class="category-form-body">
                        <!-- Название -->
                        <div class="category-form-group">
                            <label for="name" class="category-label">
                                <span class="category-label-text">Название бренда</span>
                                <span class="category-label-required">*</span>
                            </label>
                            <div class="category-input-wrapper">
                                <span class="category-input-icon">🏷️</span>
                                <input type="text" name="name" id="name" class="category-input @error('name') category-input-error @enderror" placeholder="Например: Apple, Samsung..." value="{{ old('name') }}" autofocus>
                            </div>
                            @error('name')<p class="category-error">{{ $message }}</p>@enderror
                        </div>

                        <!-- Slug -->
                        <div class="category-form-group">
                            <label for="slug" class="category-label">
                                <span class="category-label-text">URL-адрес (Slug)</span>
                                <span class="category-label-optional">необязательно</span>
                            </label>
                            <div class="category-input-wrapper">
                                <span class="category-input-icon">🔗</span>
                                <input type="text" name="slug" id="slug" class="category-input @error('slug') category-input-error @enderror" placeholder="avtomaticheski-generiruetsya" value="{{ old('slug') }}">
                            </div>
                            @error('slug')<p class="category-error">{{ $message }}</p>@enderror
                            <p class="category-hint">Оставьте пустым для автоматической генерации</p>
                        </div>

                        <!-- Статус -->
                        <div class="category-form-group">
                            <label class="category-label">
                                <span class="category-label-text">Статус</span>
                            </label>
                            <div class="category-toggle-wrapper">
                                <div class="category-toggle-group">
                                    <label class="category-toggle-label category-toggle-active">
                                        <input type="checkbox" name="is_active" value="1" class="category-toggle-input" {{ old('is_active', 1) == 1 ? 'checked' : '' }}>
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

                    <!-- Footer формы -->
                    <div class="category-form-footer">
                        <div class="category-form-footer-left">
                            <span class="category-form-footer-text">
                                <span class="category-form-footer-star">*</span> — обязательные поля
                            </span>
                        </div>
                        <div class="category-form-footer-right">
                            <a href="{{ route('admin.brands.index') }}" class="category-btn category-btn-cancel">Отмена</a>
                            <button type="submit" class="category-btn category-btn-submit">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Создать бренд
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        /* Скопируйте сюда CSS стили из вашей формы создания категории (блок <style>...</style>), 
           чтобы они применялись и здесь. Либо лучше вынесите их в отдельный CSS файл / в layouts.main */
        .category-page-wrapper, .category-container, .category-header, .category-header-left, .category-icon-wrapper, .category-icon, .category-title, .category-subtitle, .category-back-btn, .category-form-wrapper, .category-form, .category-form-body, .category-form-group, .category-label, .category-label-text, .category-label-required, .category-label-optional, .category-input-wrapper, .category-input-icon, .category-input, .category-input:focus, .category-input::placeholder, .category-input-error, .category-input-error:focus, .category-toggle-wrapper, .category-toggle-group, .category-toggle-label, .category-toggle-input, .category-toggle-custom, .category-toggle-custom svg, .category-toggle-input:checked + .category-toggle-custom-active, .category-error, .category-hint, .category-form-footer, .category-form-footer-left, .category-form-footer-text, .category-form-footer-star, .category-form-footer-right, .category-btn, .category-btn-cancel, .category-btn-cancel:hover, .category-btn-submit, .category-btn-submit:hover { margin:0; padding:0; box-sizing:border-box; }
        
        /* Быстрое копирование стилей отсюда: https://pastebin.com/raw/... (Если стили не применятся, просто скопируйте блок <style> из вашего create.blade.php для категорий) */
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const nameInput = document.getElementById('name');
            const slugInput = document.getElementById('slug');

            nameInput.addEventListener('input', function() {
                if (!slugInput.value || slugInput.dataset.generated === 'true') {
                    const slug = this.value.toLowerCase().replace(/[^a-zа-яё0-9\s]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-').replace(/^-|-$/g, '');
                    slugInput.value = slug;
                    slugInput.dataset.generated = 'true';
                }
            });

            slugInput.addEventListener('input', function() {
                this.dataset.generated = 'false';
            });
        });
    </script>
@endsection