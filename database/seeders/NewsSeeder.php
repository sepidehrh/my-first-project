<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\News;
use Faker\Factory as Faker;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $faker = Faker::create('fa_IR');

        // یک حلقه برای ایجاد 10 خبر نمونه.
        for ($i = 0; $i < 10; $i++) {
            News::create([
                // از Faker برای تولید یک عنوان تصادفی استفاده می‌کنیم.
                'title' => $faker->sentence(mt_rand(4, 8)),
                // از Faker برای تولید چند پاراگراف محتوای تصادفی استفاده می‌کنیم.
                'content' => $faker->paragraphs(mt_rand(3, 5), true),
                // برای عکس، یک نام موقت قرار می‌دهیم.
                'picture' => 'placeholder.jpg',
            ]);
        }
    }
}
