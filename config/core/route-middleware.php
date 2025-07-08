<?php

return [
    'dashboard' => [
        'auth' => [
            'web',
            'auth:admin',
            'localizationRedirect',
            'localeSessionRedirect',
            'localeViewPath',
            'localize',
            'check.permission',
        ],
        'guest' => [
            'web',
            'localizationRedirect',
            'localeSessionRedirect',
            'localeViewPath',
            'localize',
        ]
    ],
    'doctor' => [
        'auth' => [
            'web',
            'auth:doctor',
            'localizationRedirect',
            'localeSessionRedirect',
            'localeViewPath',
            'localize',
        ],
        'guest' => [
            'web',
            'localizationRedirect',
            'localeSessionRedirect',
            'localeViewPath',
            'localize',
            'guest:doctor',
        ]
    ],

    'frontend' => [
        'auth' => [
            'web',
            'localizationRedirect',
            'localeSessionRedirect',
            'localeViewPath',
        ],
        'guest' => [
            'web',
            'localizationRedirect',
            'localeSessionRedirect',
            'localeViewPath',
            'localize',
        ]
    ],

    'api' => [
        'auth' => [
            'api',
            'api.access',
            'auth:client'
        ],
        'guest' => [
            'api',
            'api.access'
        ]
    ],
];