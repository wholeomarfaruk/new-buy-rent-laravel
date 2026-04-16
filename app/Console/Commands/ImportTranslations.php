<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Language;
use App\Models\Translation;
use Illuminate\Support\Facades\File;

class ImportTranslations extends Command
{
    protected $signature = 'translations:import';
    protected $description = 'Import existing translation files to database';

    public function handle()
    {
        $this->info('Importing translations from files...');

        $languages = Language::all();
        $langPath = resource_path('lang');

        foreach ($languages as $language) {
            $filePath = $langPath . '/' . $language->code . '/translation.php';
            
            if (File::exists($filePath)) {
                $translations = include $filePath;
                
                foreach ($translations as $key => $value) {
                    Translation::updateOrCreate(
                        [
                            'key' => 'translation.' . $key,
                            'language_id' => $language->id
                        ],
                        [
                            'value' => $value
                        ]
                    );
                }
                
                $this->info("Imported {$language->name} translations");
            } else {
                $this->warn("Translation file not found for {$language->name}: {$filePath}");
            }
        }

        $this->info('Translation import completed!');
    }
}