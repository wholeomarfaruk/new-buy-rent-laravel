<?php

if (!function_exists('trans_db')) {
    function trans_db($key, $replace = [], $locale = null)
    {
        $locale = $locale ?? app()->getLocale();
        
        // Try to get from database first
        $translation = \App\Models\Translation::get($key, $locale);
        
        if ($translation && $translation !== __($key)) {
            return $translation;
        }
        
        // Fallback to Laravel's translation
        return __($key, $replace, $locale);
    }
}