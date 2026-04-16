<?php

namespace Database\Seeders;

use App\Models\Website;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WebsiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Website::create([
            "name"=> "Hero Section Banner",
            'key' => 'home-page-hero-section-banner-image',
            'value' => '',
            'type' => 'image',
            'group' => 'home-page',
        ]);
        Website::create([
            'name'=> 'Join Us Banner',
            'key' => 'home-page-join-us-banner-image',
            'value' => '',
            'type' => 'image',
            'group' => 'home-page',
        ]);
        Website::create([
            'name'=> 'Top Banner',
            'key' => 'properties-topbanner-img',
            'value' => '',
            'type' => 'image',
            'group' => 'properties-page',
        ]);
        Website::create([
            'name'=> 'Top sidebar',
            'key' => 'properties-sidebar-img',
            'value' => '',
            'type' => 'image',
            'group' => 'properties-page',
        ]);
        Website::create([
            'name'=> 'Top Banner',
            'key' => 'agency-topbanner-img',
            'value' => '',
            'type' => 'image',
            'group' => 'agency-page',
        ]);
        Website::create([
            'name'=> 'Top Banner',
            'key' => 'about-topbanner-img',
            'value' => '',
            'type' => 'image',
            'group' => 'aboutus-page',
        ]);
        Website::create([
            'name'=> 'Top Banner',
            'key' => 'contact-topbanner-img',
            'value' => '',
            'type' => 'image',
            'group' => 'contact-page',
        ]);
        Website::create([
            'name'=> 'Login Banner',
            'key' => 'login-loginbanner-img',
            'value' => '',
            'type' => 'image',
            'group' => 'login-page',
        ]);
        Website::create([
            'name'=> 'register top Banner',
            'key' => 'register-topbanner-img',
            'value' => '',
            'type' => 'image',
            'group' => 'register-page',
        ]);
        Website::create([
            'name'=> 'register side Banner',
            'key' => 'register-sidebanner-img',
            'value' => '',
            'type' => 'image',
            'group' => 'register-page',
        ]);
        Website::create([
            'name'=> 'Media center top Banner',
            'key' => 'media-topbanner-img',
            'value' => '',
            'type' => 'image',
            'group' => 'media-page',
        ]);
    }
}
