<?php

use App\Enums\Gender;
use App\Enums\Status;
use App\Enums\TodoStatus;

return [

    'gender' => [
        Gender::OTHERS->value   => 'others',
        Gender::MALE->value     => 'male',
        Gender::FEMALE->value   => 'female',
    ],

    'status' => [

        'default' => [
            Status::INACTIVE->value  => 'inactive',
            Status::ACTIVE->value    => 'active',
        ],

        'Todo' => [
            TodoStatus::PENDING->value      => 'pending',
            TodoStatus::PROCESSING->value   => 'processing',
            TodoStatus::COMPLETED->value    => 'complete',
        ],
    ],

    'translations' => [
        'alert'         => 'Alert',
        'label'         => 'Label',
        'language'      => 'Language',
        'menus'         => 'Menus',
        'permissions'   => 'Permissions',
        'placeholder'   => 'Placeholder',
    ],

    'date_format' => ['M j, Y', 'F d, Y', 'j F Y', 'm.d.y', 'd-m-Y', 'd/m/Y', 'D M j Y', 'jS F, Y (l)', 'l, jS F Y',],

    'time_format' => ['g:i a', 'h:i:s A', 'H:i:s',],

    'social_icons' => [
        'facebook.com'  => 'fa-brands fa-facebook-f',
        'twitter.com'   => 'fa-brands fa-twitter',
        'instagram.com' => 'fa-brands fa-instagram',
        'linkedin.com'  => 'fa-brands fa-linkedin',
        'youtube.com'   => 'fa-brands fa-youtube',
        'pinterest.com' => 'fa-brands fa-pinterest',
        'snapchat.com'  => 'fa-brands fa-snapchat-ghost',
        'reddit.com'    => 'fa-brands fa-reddit-alien',
        'whatsapp.com'  => 'fa-brands fa-whatsapp',
        'trustpilot.com' => 'fa-solid fa-star',
    ],

    'months' => [
        '01' => 'January',
        '02' => 'February',
        '03' => 'March',
        '04' => 'April',
        '05' => 'May',
        '06' => 'June',
        '07' => 'July',
        '08' => 'August',
        '09' => 'September',
        '10' => 'October',
        '11' => 'November',
        '12' => 'December',
    ],
];
