<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    //
    // Разрешаем массовое заполнение этих полей
    protected $fillable = [
        'name',
        'slug',
        'is_active',
    ];

     public function products()
    {
        // Указываем, что бренд имеет много товаров
        return $this->hasMany(Product::class);
    }
}
