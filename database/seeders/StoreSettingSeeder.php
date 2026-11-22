<?php

namespace Database\Seeders;

use App\Models\StoreSetting;
use Illuminate\Database\Seeder;

class StoreSettingSeeder extends Seeder
{
    public function run(): void
    {
        StoreSetting::updateOrCreate(['id' => 1], [
            'pickup_address' => 'Адрес самовывоза необходимо указать в настройках магазина.',
            'pickup_instructions' => 'Перед посещением дождитесь подтверждения заказа.',
            'updated_at' => now(),
        ]);
    }
}
