<?php

return [
    'name' => 'مجمع دار العلوم الأثرية',
    'short_name' => 'دار العلوم الأثرية',
    'tagline' => 'قسم التعليم عن بُعد',

    // WhatsApp contact: international number, digits only. Default: +961 71 121 871.
    // A non-empty WHATSAPP_NUMBER in .env overrides it; an empty or missing value keeps the default.
    'whatsapp' => [
        'number' => preg_replace('/\D+/', '', (string) (env('WHATSAPP_NUMBER') ?: '96171121871')),
        'message' => env('WHATSAPP_MESSAGE', 'السلام عليكم، أودّ الاستفسار عن الدراسة والتسجيل في مجمع دار العلوم الأثرية.'),
    ],

    // Digital copies of library books (admin uploads). Stored on the hosting server in
    // Laravel's public storage (storage/app/public, linked to public/storage with
    // `php artisan storage:link`). Set BOOKS_DISK=r2 to use Cloudflare R2 instead.
    'books' => [
        // An empty value, or "r2" without R2 keys (e.g. a leftover from an old .env), uses the hosting server.
        'disk' => (static function () {
            $disk = env('BOOKS_DISK') ?: 'public';

            return $disk === 'r2' && ! env('R2_ACCESS_KEY_ID') ? 'public' : $disk;
        })(),
        'directory' => env('BOOKS_DIRECTORY', 'library'),
        'max_kb' => (int) env('BOOKS_MAX_KB', 102400),          // 100 MB
        'link_minutes' => (int) env('BOOKS_LINK_MINUTES', 30),  // signed download link lifetime
        'mimes' => ['pdf', 'epub', 'doc', 'docx'],
    ],

    // key => [route name, label]
    'nav' => [
        'home' => ['home', 'الرئيسية'],
        'college' => ['college', 'الكلية'],
        'school' => ['school', 'المدرسة'],
        'maqra' => ['maqra', 'المقرأة'],
        'library' => ['library', 'المكتبة'],
        'path' => ['path', 'مسار الطالب'],
    ],
];
