<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use App\Models\Language;
use App\Models\Translation;

class RefreshTranslations extends Command
{
    protected $signature = 'translations:refresh';
    protected $description = 'Truncate translations table and reload from files';

    public function handle()
    {
        $this->info('Truncating translations table...');
        Translation::truncate();
        
        $this->info('Reloading translations from files...');
        
        $languages = Language::all();
        
        foreach ($languages as $language) {
            $filePath = resource_path("lang/{$language->code}/translation.php");
            
            if (File::exists($filePath)) {
                $translations = include $filePath;
                
                foreach ($translations as $key => $value) {
                    Translation::create([
                        'key' => "translation.{$key}",
                        'language_id' => $language->id,
                        'value' => $value
                    ]);
                }
                
                $this->info("Loaded " . count($translations) . " translations for {$language->name}");
            }
        }
        
        $this->info('Translation refresh completed!');
    }
}