<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use App\Models\Language;
use App\Models\Translation;

class ExtractTranslations extends Command
{
    protected $signature = 'translations:extract';
    protected $description = 'Extract missing translation keys from Blade files';

    public function handle()
    {
        $this->info('Extracting translation keys from Blade files...');
        
        $keys = $this->extractKeysFromFiles();
        $this->info('Found ' . count($keys) . ' translation keys');
        
        $this->updateTranslationFiles($keys);
        $this->updateDatabase($keys);
        
        $this->info('Translation extraction completed!');
    }

    private function extractKeysFromFiles()
    {
        $keys = [];
        $files = File::allFiles(resource_path('views'));
        
        foreach ($files as $file) {
            if ($file->getExtension() === 'php') {
                $content = File::get($file->getPathname());
                
                // Match __('translation.key') patterns
                preg_match_all("/__\(['\"]translation\.([^'\"]+)['\"]\)/", $content, $matches);
                foreach ($matches[1] as $key) {
                    $keys[] = $key;
                }
                
                // Match {{ __('translation.key') }} patterns
                preg_match_all("/\{\{\s*__\(['\"]translation\.([^'\"]+)['\"]\)\s*\}\}/", $content, $matches);
                foreach ($matches[1] as $key) {
                    $keys[] = $key;
                }
            }
        }
        
        return array_unique($keys);
    }

    private function updateTranslationFiles($keys)
    {
        $languages = ['en', 'ar', 'so'];
        
        foreach ($languages as $lang) {
            $filePath = resource_path("lang/{$lang}/translation.php");
            
            if (File::exists($filePath)) {
                $translations = include $filePath;
            } else {
                $translations = [];
            }
            
            $updated = false;
            foreach ($keys as $key) {
                if (!isset($translations[$key])) {
                    $translations[$key] = ucwords(str_replace(['-', '_'], ' ', $key));
                    $updated = true;
                }
            }
            
            if ($updated) {
                $this->writeTranslationFile($filePath, $translations);
                $this->info("Updated {$lang}/translation.php with missing keys");
            }
        }
    }

    private function updateDatabase($keys)
    {
        $languages = Language::all();
        
        foreach ($languages as $language) {
            foreach ($keys as $key) {
                $fullKey = "translation.{$key}";
                
                if (!Translation::where('key', $fullKey)->where('language_id', $language->id)->exists()) {
                    Translation::create([
                        'key' => $fullKey,
                        'language_id' => $language->id,
                        'value' => ucwords(str_replace(['-', '_'], ' ', $key))
                    ]);
                }
            }
        }
        
        $this->info('Updated database with missing translations');
    }

    private function writeTranslationFile($filePath, $translations)
    {
        ksort($translations);
        
        $content = "<?php\n\nreturn [\n";
        foreach ($translations as $key => $value) {
            $content .= "    '{$key}' => '{$value}',\n";
        }
        $content .= "];\n";
        
        File::put($filePath, $content);
    }
}