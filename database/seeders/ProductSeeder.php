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
            ['weapon', 'Тактический бластер «Штурм»', 'Игрушечный бластер для сюжетных игр.', '2490.00', 12, 'Тактический бластер «Штурм».jpg'],
            ['weapon', 'Игрушечный автомат «Рокот»', 'Лёгкая модель для детских игровых сценариев.', '1890.00', 8, 'Игрушечный автомат «Рокот».png'],
            ['vehicles', 'Бронемашина разведки', 'Игрушечная военная машина с подвижными колёсами.', '1290.00', 15, '1.png'],
            ['figures', 'Набор солдатиков «Гарнизон»', 'Фигурки для настольных и сюжетных игр.', '790.00', 30, 'Набор солдатиков «Гарнизон».png'],
            ['sets', 'Набор «Операция»', 'Комплект аксессуаров для командной игры.', '3290.00', 5, 'Набор «Операция».png'],
            ['bows', 'Детский лук с присосками', 'Игровой лук с безопасными мягкими наконечниками.', '990.00', 10, 'Детский лук с присосками.png'],
            ['water', 'Водяной бластер', 'Игрушка для летних игр на улице.', '1190.00', 18, 'Водяной бластер.png'],
            ['rc', 'Радиоуправляемый внедорожник', 'Модель на радиоуправлении для игры дома и на улице.', '3990.00', 4, 'Радиоуправляемый внедорожник.png'],
        ];

        foreach ($items as [$code, $name, $description, $price, $quantity, $image]) {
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
                    'image' => $image,
                ]
            );
        }
    }
}
