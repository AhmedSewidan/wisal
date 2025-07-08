<?php

namespace Modules\Apps\Entities;


class FrontSection
{
    const PARENT_HAS_CHILDREN = [
        'slider',
        'categories',
        'members-2',
        'line-data',
        'cards', 'news-cards', 'content-cards',
        'content-colabs', 'content-icons', 'content-reviews', 'content-steps',
        'about-cards',
        'about-tabs',
        'about-tabs-members',
        'about-tabs-members-2',
        'about-accordion',
        'new-news',
        'breadcrumb',
    ];
    const TYPES = [

        "slider" => [],
        "child_slider" => [

            [
                'type' => 'text',
                'key' => 'btn_title_en',
                'name' => [
                    'en' => 'Button title en',
                    'ar' => ' عنوان الزر انجليزي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'btn_title_ar',
                'name' => [
                    'en' => 'Button title ar',
                    'ar' => 'عنوان الزر بالعربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'url',
                'name' => [
                    'en' => 'url',
                    'ar' => ' رابط الزر ',
                ],
            ],
            [
                'type' => 'textarea',
                'key' => 'description_ar',
                'name' => [
                    'en' => 'description ar',
                    'ar' => 'المحتوى عربي',
                ],
            ],
            [
                'type' => 'textarea',
                'key' => 'description_en',
                'name' => [
                    'en' => 'description en',
                    'ar' => 'المحتوى انجليزي',
                ],
            ],
            [
                'type' => 'file',
                'key' => 'img',
                'name' => [
                    'en' => 'image',
                    'ar' => 'الصورة',
                ],
            ],
        ],

        "banner" => [

            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'height',
                'name' => [
                    'en' => 'height',
                    'ar' => ' الإرتفاع',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'background_color',
                'name' => [
                    'en' => 'background-color',
                    'ar' => ' لون الخلفية',
                ],
            ],
            [
                'type' => 'file',
                'key' => 'img',
                'name' => [
                    'en' => 'Background Image',
                    'ar' => 'الخلفية',
                ],
            ],
        ],

        "categories" => [
            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
            [
                'type' => 'textarea',
                'key' => 'description_ar',
                'name' => [
                    'en' => 'description ar',
                    'ar' => 'المحتوى عربي',
                ],
            ],
            [
                'type' => 'textarea',
                'key' => 'description_en',
                'name' => [
                    'en' => 'description en',
                    'ar' => 'المحتوى انجليزي',
                ],
            ],
        ],
        "child_categories" => [

            [
                'type' => 'text',
                'key' => 'btn_title_en',
                'name' => [
                    'en' => 'Button title en',
                    'ar' => ' عنوان الزر انجليزي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'btn_title_ar',
                'name' => [
                    'en' => 'Button title ar',
                    'ar' => 'عنوان الزر بالعربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'url',
                'name' => [
                    'en' => 'url',
                    'ar' => ' رابط الزر ',
                ],
            ],

            [
                'type' => 'file',
                'key' => 'img',
                'name' => [
                    'en' => 'image',
                    'ar' => 'الصورة',
                ],
            ],
        ],

        "breadcrumb" => [
            
        ],

        "child_breadcrumb" => [
            
            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'url',
                'name' => [
                    'en' => 'url',
                    'ar' => ' رابط الزر ',
                ],
            ],
        ],

        "description" => [
            [
                'type' => 'textarea',
                'key' => 'description_ar',
                'name' => [
                    'en' => 'description ar',
                    'ar' => 'المحتوى عربي',
                ],
            ],
            [
                'type' => 'textarea',
                'key' => 'description_en',
                'name' => [
                    'en' => 'description en',
                    'ar' => 'المحتوى انجليزي',
                ],
            ],
        ],

        "members-1" => [
            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
            [
                'type' => 'file',
                'key' => 'img',
                'name' => [
                    'en' => 'Background Image',
                    'ar' => 'الخلفية',
                ],
            ],
        ],

        "members-2" => [
            [
                'type' => 'file',
                'key' => 'img',
                'name' => [
                    'en' => 'image',
                    'ar' => 'الصورة',
                ],
            ],
        ],

        "child_members-2" => [
            [
                'type' => 'text',
                'key' => 'country_name_ar',
                'name' => [
                    'en' => 'country name ar',
                    'ar' => 'إسم الدلة عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'country_name_en',
                'name' => [
                    'en' => 'country name en',
                    'ar' => 'إسم الدلة انجليزي',
                ],
            ],

            [
                'type' => 'text',
                'key' => 'url',
                'name' => [
                    'en' => 'url',
                    'ar' => ' رابط الزر ',
                ],
            ],
            [
                'type' => 'file',
                'key' => 'img',
                'name' => [
                    'en' => 'image',
                    'ar' => 'الصورة',
                ],
            ],
        ],

        "line-data" => [],
        "child_line-data" => [

            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_two_ar',
                'name' => [
                    'en' => 'title two ar',
                    'ar' => 'العنوان الثاني عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_two_en',
                'name' => [
                    'en' => 'title two en',
                    'ar' => 'العنوان الثاني انجليزي',
                ],
            ],
            [
                'type' => 'file',
                'key' => 'img',
                'name' => [
                    'en' => 'Icon',
                    'ar' => 'الايكونة',
                ],
            ],
        ],

        "cards" => [],
        "child_cards" => [
            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
            [
                'type' => 'file',
                'key' => 'img',
                'name' => [
                    'en' => 'image',
                    'ar' => 'الصورة',
                ],
            ],
        ],

        "news-cards" => [],
        "child_news-cards" => [
            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'btn_title_en',
                'name' => [
                    'en' => 'Button title en',
                    'ar' => ' عنوان الزر انجليزي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'btn_title_ar',
                'name' => [
                    'en' => 'Button title ar',
                    'ar' => 'عنوان الزر بالعربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'url',
                'name' => [
                    'en' => 'url',
                    'ar' => ' رابط الزر ',
                ],
            ],
            [
                'type' => 'textarea',
                'key' => 'description_ar',
                'name' => [
                    'en' => 'description ar',
                    'ar' => 'المحتوى عربي',
                ],
            ],
            [
                'type' => 'textarea',
                'key' => 'description_en',
                'name' => [
                    'en' => 'description en',
                    'ar' => 'المحتوى انجليزي',
                ],
            ],
            [
                'type' => 'file',
                'key' => 'img',
                'name' => [
                    'en' => 'image',
                    'ar' => 'الصورة',
                ],
            ],
        ],
        "news-details" => [
            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
            [
                'type' => 'textarea',
                'key' => 'description_ar',
                'name' => [
                    'en' => 'description ar',
                    'ar' => 'المحتوى عربي',
                ],
            ],
            [
                'type' => 'textarea',
                'key' => 'description_en',
                'name' => [
                    'en' => 'description en',
                    'ar' => 'المحتوى انجليزي',
                ],
            ],
            [
                'type' => 'file',
                'key' => 'img',
                'name' => [
                    'en' => 'image',
                    'ar' => 'الصورة',
                ],
            ],
        ],
        "title" => [
            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
        ],
        "content" => [
            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
            [
                'type' => 'textarea',
                'key' => 'description_ar',
                'name' => [
                    'en' => 'description ar',
                    'ar' => 'المحتوى عربي',
                ],
            ],
            [
                'type' => 'textarea',
                'key' => 'description_en',
                'name' => [
                    'en' => 'description en',
                    'ar' => 'المحتوى انجليزي',
                ],
            ],
        ],
        "content-cards" => [],
        "child_content-cards" => [
            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'number',
                'name' => [
                    'en' => 'number',
                    'ar' => 'الرقم ',
                ],
            ],
        ],

        "content-colabs" => [],
        "child_content-colabs" => [
            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
            [
                'type' => 'textarea',
                'key' => 'description_ar',
                'name' => [
                    'en' => 'description ar',
                    'ar' => 'المحتوى عربي',
                ],
            ],
            [
                'type' => 'textarea',
                'key' => 'description_en',
                'name' => [
                    'en' => 'description en',
                    'ar' => 'المحتوى انجليزي',
                ],
            ],
        ],

        "content-icons" => [],
        "child_content-icons" => [
            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_two_ar',
                'name' => [
                    'en' => 'title two ar',
                    'ar' => 'العنوان الثاني عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_two_en',
                'name' => [
                    'en' => 'title two en',
                    'ar' => 'العنوان الثاني انجليزي',
                ],
            ],
            [
                'type' => 'file',
                'key' => 'img',
                'name' => [
                    'en' => 'Icon',
                    'ar' => 'الايكونة',
                ],
            ],
        ],

        "content-reviews" => [],
        "child_content-reviews" => [

            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'name',
                'name' => [
                    'en' => 'Reviewer name',
                    'ar' => 'إسم المعلق',
                ],
            ],
            [
                'type' => 'file',
                'key' => 'img',
                'name' => [
                    'en' => 'Reviewer',
                    'ar' => 'صورة المعلق',
                ],
            ],
        ],

        'about-cards' => [],

        'child_about-cards' => [
            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
            [
                'type' => 'textarea',
                'key' => 'description_ar',
                'name' => [
                    'en' => 'description ar',
                    'ar' => 'المحتوى عربي',
                ],
            ],
            [
                'type' => 'textarea',
                'key' => 'description_en',
                'name' => [
                    'en' => 'description en',
                    'ar' => 'المحتوى انجليزي',
                ],
            ],
            [
                'type' => 'file',
                'key' => 'img',
                'name' => [
                    'en' => 'Icon',
                    'ar' => 'الايكونة',
                ],
            ],
        ],

        'about-center-card' => [

            [
                'type' => 'text',
                'key' => 'description_ar',
                'name' => [
                    'en' => 'description ar',
                    'ar' => 'المحتوى عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'description_en',
                'name' => [
                    'en' => 'description en',
                    'ar' => 'المحتوى انجليزي',
                ],
            ],
            [
                'type' => 'file',
                'key' => 'img',
                'name' => [
                    'en' => 'Icon',
                    'ar' => 'الايكونة',
                ],
            ],
        ],

        'about-tabs' => [],

        'child_about-tabs' => [

            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'tab_key',
                'name' => [
                    'en' => 'Tab key',
                    'ar' => 'مفتاح المحتوي المطلوب عرضه عند الضغط علي التاب',
                ],
            ],
        ],


        'about-tabs-members' => [],
        'about-tabs-members-2' => [

            [
                'type' => 'file',
                'key' => 'img',
                'name' => [
                    'en' => 'Backgorund',
                    'ar' => 'الخلفية',
                ],
            ],
        ],

        'child_about-tabs-members' => [
            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'btn_title_en',
                'name' => [
                    'en' => 'Button title en',
                    'ar' => ' عنوان الزر انجليزي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'btn_title_ar',
                'name' => [
                    'en' => 'Button title ar',
                    'ar' => 'عنوان الزر بالعربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'url',
                'name' => [
                    'en' => 'url',
                    'ar' => ' رابط الزر ',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'description_ar',
                'name' => [
                    'en' => 'description ar',
                    'ar' => 'المحتوى عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'description_en',
                'name' => [
                    'en' => 'description en',
                    'ar' => 'المحتوى انجليزي',
                ],
            ],
            [
                'type' => 'file',
                'key' => 'img',
                'name' => [
                    'en' => 'image',
                    'ar' => 'الصورة',
                ],
            ],
        ],

        'child_about-tabs-members-2' => [
            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'description_ar',
                'name' => [
                    'en' => 'description ar',
                    'ar' => 'المحتوى عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'description_en',
                'name' => [
                    'en' => 'description en',
                    'ar' => 'المحتوى انجليزي',
                ],
            ],
            [
                'type' => 'file',
                'key' => 'img',
                'name' => [
                    'en' => 'image',
                    'ar' => 'الصورة',
                ],
            ],
        ],

        'about-accordion' => [
            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
        ],
        'child_about-accordion' => [
            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
            [
                'type' => 'textarea',
                'key' => 'description_ar',
                'name' => [
                    'en' => 'description ar',
                    'ar' => 'المحتوى عربي',
                ],
            ],
            [
                'type' => 'textarea',
                'key' => 'description_en',
                'name' => [
                    'en' => 'description en',
                    'ar' => 'المحتوى انجليزي',
                ],
            ],

        ],
        'conference-content' => [
            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'url',
                'name' => [
                    'en' => 'url',
                    'ar' => ' رابط الزر ',
                ],
            ],
            [
                'type' => 'textarea',
                'key' => 'description_ar',
                'name' => [
                    'en' => 'description ar',
                    'ar' => 'المحتوى عربي',
                ],
            ],
            [
                'type' => 'textarea',
                'key' => 'description_en',
                'name' => [
                    'en' => 'description en',
                    'ar' => 'المحتوى انجليزي',
                ],
            ],
        ],
        'new-news'=>[],
        'child_new-news'=>[
            [
                'type' => 'text',
                'key' => 'title_ar',
                'name' => [
                    'en' => 'title ar',
                    'ar' => 'العنوان عربي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'title_en',
                'name' => [
                    'en' => 'title en',
                    'ar' => 'العنوان انجليزي',
                ],
            ],
            [
                'type' => 'text',
                'key' => 'url',
                'name' => [
                    'en' => 'url',
                    'ar' => ' رابط الزر ',
                ],
            ],
            [
                'type' => 'textarea',
                'key' => 'description_ar',
                'name' => [
                    'en' => 'description ar',
                    'ar' => 'المحتوى عربي',
                ],
            ],
            [
                'type' => 'textarea',
                'key' => 'description_en',
                'name' => [
                    'en' => 'description en',
                    'ar' => 'المحتوى انجليزي',
                ],
            ],
            [
                'type' => 'file',
                'key' => 'img',
                'name' => [
                    'en' => 'image',
                    'ar' => 'الصورة',
                ],
            ],
        ],
        // "content-steps" => [],

        // "child_content-steps" => [
        //     [
        //         'type' => 'text',
        //         'key' => 'title_ar',
        //         'name' => [
        //             'en' => 'title ar',
        //             'ar' => 'العنوان عربي',
        //         ],
        //     ],
        //     [
        //         'type' => 'text',
        //         'key' => 'title_en',
        //         'name' => [
        //             'en' => 'title en',
        //             'ar' => 'العنوان انجليزي',
        //         ],
        //     ],
        //     [
        //         'type' => 'textarea',
        //         'key' => 'description_ar',
        //         'name' => [
        //             'en' => 'description ar',
        //             'ar' => 'المحتوى عربي',
        //         ],
        //     ],
        //     [
        //         'type' => 'textarea',
        //         'key' => 'description_en',
        //         'name' => [
        //             'en' => 'description en',
        //             'ar' => 'المحتوى انجليزي',
        //         ],
        //     ],
        // ],
    ];
    const VIEWS = [
        '1' => '2', '3' => '4', '5' => '6',
    ];

    static function buildSelect($array)
    {
        $reslut = [];

        foreach ($array as $index => $val) {
            $reslut[$index] = $val[locale()];
        }

        return $reslut;
    }
}
