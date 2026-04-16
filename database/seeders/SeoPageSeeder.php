<?php

namespace Database\Seeders;

use App\Models\SeoPage;
use Illuminate\Database\Seeder;

class SeoPageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            ['page_key' => 'home', 'page_name' => 'Home Page'],
            ['page_key' => 'properties', 'page_name' => 'Properties Page'],
            ['page_key' => 'agencies', 'page_name' => 'Agencies Page'],
            ['page_key' => 'about', 'page_name' => 'About Us Page'],
            ['page_key' => 'media', 'page_name' => 'Media Blogs Page'],
            ['page_key' => 'contact', 'page_name' => 'Contact Us Page'],
        ];

        foreach ($pages as $page) {
            SeoPage::updateOrCreate(
                ['page_key' => $page['page_key']],
                $page
            );
        }
    }
}