<?php

use ArPHP\I18N\Arabic;

if (!function_exists('arabic')) {
    function arabic(?string $text): string
    {
        if ($text === null || $text === '') {
            return '';
        }

        static $arabic = null;
        if ($arabic === null) {
            $arabic = new Arabic();
        }

        $processed = $arabic->utf8Glyphs($text);

        // تحويل الأرقام العربية إلى إنجليزية
        return strtr($processed, [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]);
    }
}

if (!function_exists('arabic_text')) {
    function arabic_text(?string $text): string
    {
        if ($text === null || $text === '') {
            return '';
        }

        // النص مفيهوش عربي
        if (!preg_match('/\p{Arabic}/u', $text)) {
            return $text;
        }

        // النص بدون HTML
        if ($text === strip_tags($text)) {
            return arabic($text);
        }

        // النص فيه HTML
        $dom = new DOMDocument('1.0', 'UTF-8');
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $text, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);
        foreach ($xpath->query('//text()') as $node) {
            $nodeValue = $node->nodeValue;
            if (preg_match('/\p{Arabic}/u', $nodeValue)) {
                $node->nodeValue = arabic($nodeValue);
            }
        }

        return $dom->saveHTML();
    }
}
