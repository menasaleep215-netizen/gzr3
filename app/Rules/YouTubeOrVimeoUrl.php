<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class YouTubeOrVimeoUrl implements Rule
{
    /**
     * تحقق أن الرابط يعود لمنصات يوتيوب أو فيمو فقط
     */
    public function passes($attribute, $value): bool
    {
        if (!is_string($value) || empty($value)) {
            return true; // يمر لأن الحقل nullable، و"url" سيتولى عدم السلاسل
        }

        $host = parse_url($value, PHP_URL_HOST);
        if (!$host) {
            return false;
        }

        $host = strtolower($host);

        $allowedHosts = [
            'youtube.com',
            'www.youtube.com',
            'm.youtube.com',
            'youtu.be',
            'www.youtu.be',
            'youtube-nocookie.com',
            'www.youtube-nocookie.com',
            'vimeo.com',
            'www.vimeo.com',
            'player.vimeo.com',
        ];

        return in_array($host, $allowedHosts, true);
    }

    /**
     * رسالة الخطأ
     */
    public function message(): string
    {
        return 'رابط الفيديو يجب أن يكون من يوتيوب أو فيمو.';
    }
}