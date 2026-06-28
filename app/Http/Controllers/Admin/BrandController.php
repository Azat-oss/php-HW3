<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    // Список брендов
    public function index()
    {
        $brands = Brand::orderBy('name')->paginate(15);
        return view('brands-admin-plain', compact('brands'));
    }

    // Форма создания
    public function create()
    {
        return view('admin.brands.create');
    }

    // Сохранение нового бренда
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        
        Brand::create([
            'name' => $request->name,
            'slug' => $request->slug ?: Str::slug($request->name),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.brands.index')->with('success', 'Бренд добавлен');
    }

    // Форма редактирования
    public function edit(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    // Обновление бренда
    public function update(Request $request, Brand $brand)
    {
        $request->validate(['name' => 'required|string|max:255']);

        $brand->update([
            'name' => $request->name,
            'slug' => $request->slug ?: Str::slug($request->name),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.brands.index')->with('success', 'Бренд обновлен');
    }

    // Удаление бренда
    public function destroy(Brand $brand)
    {
        // Отвязываем товары, чтобы не было ошибки БД
        if (method_exists($brand, 'products')) {
            $brand->products()->update(['brand_id' => null]);
        }
        
        $brand->delete();
        return redirect()->route('admin.brands.index')->with('success', 'Бренд удален');
    }
}