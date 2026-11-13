<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Software Development',
                'slug' => 'software-development',
                'description' => 'Pelajari pemrograman, pengembangan web, mobile, dan perangkat lunak dari dasar hingga mahir.',
            ],
            [
                'name' => 'Computer Networking',
                'slug' => 'computer-networking',
                'description' => 'Kuasai jaringan komputer, administrasi server, keamanan jaringan, dan infrastruktur IT.',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
