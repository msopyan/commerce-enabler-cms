<?php

namespace Database\Seeders;

use App\Models\ArticleCategory;
use Illuminate\Database\Seeder;

class ArticleCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Company Updates',
                'slug' => 'company-updates',
                'description' => 'News, announcements, and updates from Auctus.',
            ],
            [
                'name' => 'Insights',
                'slug' => 'insights',
                'description' => 'Industry insights, trends, and perspectives.',
            ],
            [
                'name' => 'Playbooks',
                'slug' => 'playbooks',
                'description' => 'Practical guides, strategies, and best practices.',
            ],
        ];

        foreach ($categories as $category) {
            ArticleCategory::updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
