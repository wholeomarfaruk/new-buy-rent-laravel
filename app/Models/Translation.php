<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Translation extends Model
{
    protected $fillable = [
        'key',
        'language_id',
        'value'
    ];

    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    public static function get($key, $languageCode = null)
    {
        $languageCode = $languageCode ?? session('locale', 'en');
        
        $language = Language::where('code', $languageCode)->first();
        if (!$language) {
            $language = Language::getDefault();
        }

        if (! $language) {
            return __($key);
        }

        $translation = self::where('key', $key)
            ->where('language_id', $language->id)
            ->first();

        if ($translation) {
            return $translation->value;
        }

        // Fallback to file-based translation
        return __($key);
    }
}