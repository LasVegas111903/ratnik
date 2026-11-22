<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['weapon', 'Игрушечное оружие'], ['vehicles', 'Военная техника'],
            ['figures', 'Фигурки и солдатики'], ['sets', 'Игровые наборы'],
            ['other', 'Другие игрушки'], ['bows', 'Луки и арбалеты'],
            ['water', 'Водяные бластеры'], ['rc', 'Радиоуправляемые модели'],
            ['sports', 'Спортивные игрушки'],
        ];
        foreach ($categories as [$code, $name]) {
            Category::updateOrCreate(['code' => $code], ['name' => $name]);
        }
    }
}
