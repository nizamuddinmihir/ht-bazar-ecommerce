<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SocialIconsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('social_icons')->insert([
            [
                'title' => 'Facebook',
                'icon' => 'fa-brands fa-facebook-f',
                'link' => 'https://facebook.com',
                'position' => 1,
                'status' => true,
            ],
            [
                'title' => 'Twitter',
                'icon' => 'fa-brands fa-twitter',
                'link' => 'https://twitter.com',
                'position' => 2,
                'status' => true,
            ],
            [
                'title' => 'LinkedIn',
                'icon' => 'fa-brands fa-linkedin-in',
                'link' => 'https://linkedin.com',
                'position' => 3,
                'status' => true,
            ],
            [
                'title' => 'Instagram',
                'icon' => 'fa-brands fa-instagram',
                'link' => 'https://instagram.com',
                'position' => 4,
                'status' => true,
            ],
        ]);
    }
}
