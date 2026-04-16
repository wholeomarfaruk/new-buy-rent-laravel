<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Language;

class LanguageSeeder extends Seeder
{
    public function run(): void
    {
        $languages = [
            [
                'name' => 'English',
                'code' => 'en',
                'is_active' => true,
                'is_default' => true
            ],
            [
                'name' => 'عربي',
                'code' => 'ar',
                'is_active' => true,
                'is_default' => false
            ],
            [
                'name' => 'Somali',
                'code' => 'so',
                'is_active' => true,
                'is_default' => false
            ]
        ];

        foreach ($languages as $language) {
            Language::updateOrCreate(
                ['code' => $language['code']],
                $language
            );
        }
    }
}