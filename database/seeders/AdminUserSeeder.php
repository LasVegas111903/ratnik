<?php
namespace Database\Seeders;
use App\Models\User; use Illuminate\Database\Seeder; use Illuminate\Support\Facades\Hash;
class AdminUserSeeder extends Seeder { public function run(): void { User::updateOrCreate(['email'=>env('RATNIK_ADMIN_EMAIL','admin@ratnik.local')],['name'=>'Администратор','password'=>Hash::make(env('RATNIK_ADMIN_PASSWORD','ChangeMe123!')),'is_admin'=>true]); } }
