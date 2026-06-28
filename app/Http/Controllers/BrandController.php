<?php

namespace App\Http\Controllers;

use App\Models\Brand;

class BrandController extends Controller
{
    // Страница со всеми брендами
    public function index()
    {
        $brands = Brand::where('is_active', true)->orderBy('name')->get();
        return view('brands.index', compact('brands'));
    }
}