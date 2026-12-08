<?php

namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    public function run(): void
    {
        $languages = [
            [
                'code' => 'en',
                'name' => 'English',
                'native_name' => 'Default',
                'flag_code' => 'gb',
                'is_default' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'code' => 'id',
                'name' => 'Bahasa Indonesia',
                'native_name' => 'Indonesia',
                'flag_code' => 'id',
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'code' => 'pt',
                'name' => 'Português',
                'native_name' => 'Portugal',
                'flag_code' => 'pt',
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'code' => 'tet',
                'name' => 'Tetun',
                'native_name' => 'Timor-Leste',
                'flag_code' => 'tl',
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($languages as $lang) {
            Language::updateOrCreate(
                ['code' => $lang['code']],
                $lang
            );
        }
    }
}
