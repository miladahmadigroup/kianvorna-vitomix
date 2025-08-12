<?php

return [
    'app_name' => 'سیستم مدیریت کیان ورنا',
    'app_version' => '1.0.0',
    'timezone' => 'Asia/Tehran',
    'debug' => true,
    'base_url' => 'http://localhost/kianvarna',
    
    // تنظیمات امنیتی
    'secret_key' => 'kianvarna_secret_key_2024',
    'session_lifetime' => 7200, // 2 ساعت
    
    // تنظیمات فایل
    'upload_path' => 'uploads/',
    'max_file_size' => 5242880, // 5MB
    'allowed_extensions' => ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'],
    
    // تنظیمات لاگ
    'log_path' => 'logs/',
    'log_level' => 'info',
    
    // تنظیمات صفحه‌بندی
    'items_per_page' => 20,
    
    // اطلاعات شرکت
    'company' => [
        'name' => 'شرکت کیان ورنا',
        'product' => 'ویتومیکس',
        'description' => 'دستگاه وکیوم تراپی زخم'
    ]
];