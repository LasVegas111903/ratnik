<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['weapon', 'Тактический бластер «Штурм»', 'Игрушечный бластер для сюжетных игр.', '2490.00', 12],
            ['weapon', 'Игрушечный автомат «Рубеж»', 'Лёгкая модель для детских игровых сценариев.', '1890.00', 8],
            ['vehicles', 'Бронемашина разведки', 'Игрушечная военная машина с подвижными колёсами.', '1290.00', 15],
            ['figures', 'Набор солдатиков «Гарнизон»', 'Фигурки для настольных и сюжетных игр.', '790.00', 30],
            ['sets', 'Набор «Операция»', 'Комплект аксессуаров для командной игры.', '3290.00', 5],
            ['bows', 'Детский лук с присосками', 'Игровой лук с безопасными мягкими наконечниками.', '990.00', 10],
            ['water', 'Водяной бластер', 'Игрушка для летних игр на улице.', '1190.00', 18],
            ['rc', 'Радиоуправляемый внедорожник', 'Модель на радиоуправлении для игры дома и на улице.', '3990.00', 4],
            ['sports', 'Набор мягких мячей', 'Набор для активных игр.', '590.00', 20],
        ];

        foreach ($items as [$code, $name, $description, $price, $quantity]) {
            $category = Category::where('code', $code)->first();

            if (! $category) {
                continue;
            }

            Product::firstOrCreate(
                ['name' => $name],
                [
                    'category_id' => $category->id,
                    'description' => $description,
                    'price' => $price,
                    'quantity' => $quantity,
                    'is_active' => true,
                ]
            );
        }
    }
}
