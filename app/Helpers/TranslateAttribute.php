<?php

use Illuminate\Support\Facades\Cache;
use App\Models\Attribute;
use App\Models\AttributeValue;

if (!function_exists('translateDynamic')) {
    function translateDynamic($word)
    {
        $lang = app()->getLocale();
        $key  = trim(strtolower($word));

        $translations = Cache::remember('attributes_translation_cache', 3600, function () {
            $data = [];

            foreach (Attribute::all() as $attr) {
                $names = $attr->getTranslations('name');
                if (is_array($names)) {
                    foreach ($names as $code => $text) {
                        $data[strtolower($text)] = $names;
                    }
                }
            }

            foreach (AttributeValue::all() as $val) {
                $values = $val->getTranslations('value');
                if (is_array($values)) {
                    foreach ($values as $code => $text) {
                        $data[strtolower($text)] = $values;
                    }
                }
            }

            return $data;
        });

        return $translations[$key][$lang] ?? $word;
    }
}
