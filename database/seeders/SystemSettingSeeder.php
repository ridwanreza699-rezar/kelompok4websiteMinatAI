<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SystemSetting;

class SystemSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'setting_key' => 'app_name',
                'setting_value' => 'Sistem Informasi Analisis Minat Belajar Informatika',
                'setting_group' => 'general',
            ],
            [
                'setting_key' => 'app_description',
                'setting_value' => 'Platform analisis minat belajar Informatika berbasis Artificial Intelligence (AI).',
                'setting_group' => 'general',
            ],
            [
                'setting_key' => 'institution_name',
                'setting_value' => 'Universitas Mulawarman',
                'setting_group' => 'general',
            ],
            [
                'setting_key' => 'academic_year',
                'setting_value' => '2026/2027',
                'setting_group' => 'academic',
            ],
            [
                'setting_key' => 'contact_email',
                'setting_value' => 'admin@gmail.com',
                'setting_group' => 'contact',
            ],
            [
                'setting_key' => 'system_status',
                'setting_value' => 'Aktif',
                'setting_group' => 'general',
            ],
        ];

        foreach ($settings as $setting) {
            SystemSetting::updateOrCreate(
                ['setting_key' => $setting['setting_key']],
                [
                    'setting_value' => $setting['setting_value'],
                    'setting_group' => $setting['setting_group'],
                ]
            );
        }
    }
}
