<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Http\Request;

class StoreSettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings.edit', [
            'settings' => StoreSetting::current(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'pickup_address' => 'required|string|max:5000',
            'pickup_instructions' => 'nullable|string|max:5000',
        ]);

        StoreSetting::current()->update($data + [
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Настройки сохранены.');
    }
}
