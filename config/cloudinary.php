<?php

return [

    // رابط الاتصال الكامل (يمكن تستخدمه مباشرة لو عندك)
    'cloud_url' => env('CLOUDINARY_URL'),

    // اسم الكلاود الخاص بك
    'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),

    // API Key
    'api_key' => env('CLOUDINARY_API_KEY'),

    // API Secret
    'api_secret' => env('CLOUDINARY_API_SECRET'),

    // إعدادات أخرى مثل upload preset (اختياري)
    'upload_preset' => env('CLOUDINARY_UPLOAD_PRESET'),

    // رابط الإشعارات (اختياري)
    'notification_url' => env('CLOUDINARY_NOTIFICATION_URL'),

];
