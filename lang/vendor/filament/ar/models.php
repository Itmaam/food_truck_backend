<?php

return [
    'user' => [
        'singular' => 'مستخدم',
        'plural' => 'المستخدمين',
        'fields' => [
            'id' => 'المعرف',
            'name' => 'الاسم',
            'email' => 'البريد الإلكتروني',
            'password' => 'كلمة المرور',
        ],
    ],
    'category' => [
        'singular' => 'فئة',
        'plural' => 'الفئات',
        'fields' => [
            'id' => 'المعرف',
            'name' => 'الاسم',
        ],
    ],
    'sub_category' => [
        'singular' => 'فئة فرعية',
        'plural' => 'الفئات الفرعية',
        'fields' => [
            'id' => 'المعرف',
            'category' => 'الفئة الرئيسية',
            'name' => 'الاسم',
        ],
    ],
    'food_truck' => [
        'singular' => 'عربة طعام',
        'plural' => 'عربات الطعام',
        'fields' => [
            'id' => 'المعرف',
            'name' => 'الاسم',
            'description' => 'الوصف',
            'user' => 'المستخدم',
            'rating' => 'التقييم',
            'created_at' => 'تاريخ الإنشاء'
        ],
    ],
];
