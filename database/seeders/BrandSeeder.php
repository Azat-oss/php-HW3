<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            // Смартфоны
            'Apple', 'Samsung', 'Xiaomi', 'Google', 'OnePlus', 'Honor', 'Realme', 'POCO', 'ASUS', 'ZTE',
            // Ноутбуки и ПК
            'Lenovo', 'HP', 'Dell', 'Acer', 'MSI',
            // Комплектующие
            'Intel', 'AMD', 'NVIDIA', 'Corsair', 'Crucial', 'Western Digital', 'Seagate',
            // Аудио и Аккустика
            'JBL', 'Sony', 'Marshall', 'Sennheiser', 'Bose', 'Harman Kardon',
            // Периферия
            'Logitech', 'Razer', 'SteelSeries', 'HyperX', 'Keychron',
            // Телевизоры и Мониторы
            'LG', 'TCL', 'Philips', 'BenQ',
            // Сети
            'TP-Link', 'MikroTik', 'Keenetic', 'D-Link',
            // Носимые устройства
            'Garmin', 'Amazfit', 'Huawei',
            // Электронные книги
            'Amazon (Kindle)', 'PocketBook', 'ONYX BOOX',
            // Приставки
            'PlayStation', 'Xbox', 'Nintendo',
            // Аксессуары и накопители
            'SanDisk', 'Anker', 'Belkin', 'Ugreen', 'Baseus',
        ];

        foreach ($brands as $brandName) {
            Brand::query()->firstOrCreate(
                ['slug' => Str::slug($brandName)],
                [
                    'name' => $brandName,
                    'is_active' => true,
                ]
            );
        }
    }
}