<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    // Menampilkan seluruh pengaturan sistem
    public function index()
    {
        $settings = SystemSetting::orderBy('setting_group')
            ->orderBy('setting_key')
            ->get();

        return view('admin.settings.index', compact('settings'));
    }

    // Menyimpan atau memperbarui pengaturan
    public function update(Request $request)
    {
        $validated = $request->validate([
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable', 'string', 'max:5000'],
        ]);

        foreach ($validated['settings'] as $key => $value) {
            SystemSetting::updateOrCreate(
                ['setting_key' => $key],
                [
                    'setting_value' => $value,
                    'setting_group' => 'general',
                ]
            );
        }

        return back()->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }
}
