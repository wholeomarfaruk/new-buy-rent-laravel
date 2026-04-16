<?php

namespace App\Console\Commands;

use App\Models\Language;
use App\Models\Translation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ImportTranslationsToDatabase extends Command
{
    protected $signature = 'translations:import';
    protected $description = 'Import translations from language files to database';

    public function handle()
    {
        $langPath = resource_path('lang');
        $languages = Language::all();

        foreach ($languages as $language) {
            $filePath = $langPath . '/' . $language->code . '/translation.php';
            
            if (File::exists($filePath)) {
                $translations = include $filePath;
                
                foreach ($translations as $key => $value) {
                    Translation::updateOrCreate(
                        ['key' => "translation.$key", 'language_id' => $language->id],
                        ['value' => $value]
                    );
                }
                
                $this->info("Imported translations for {$language->name}");
            }
        }

        $this->info('Translation import completed!');
    }
}