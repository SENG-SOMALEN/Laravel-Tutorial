<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = [
            [
                'title'           => 'Make Model with Migration & Controller',
                'command'         => 'php artisan make:model Post -mrc',
                'image_url'       => 'https://res.cloudinary.com/demo/image/upload/v1/laravel_model.png',
                'image_public_id' => 'laravel_model_01',
            ],
            [
                'title'           => 'Create Database Seeder',
                'command'         => 'php artisan make:seeder PostSeeder',
                'image_url'       => 'https://res.cloudinary.com/demo/image/upload/v1/laravel_seeder.png',
                'image_public_id' => 'laravel_seeder_02',
            ],
            [
                'title'           => 'Run Database Migrations',
                'command'         => 'php artisan migrate',
                'image_url'       => 'https://res.cloudinary.com/demo/image/upload/v1/laravel_migrate.png',
                'image_public_id' => 'laravel_migrate_03',
            ],
            [
                'title'           => 'Run All Database Seeders',
                'command'         => 'php artisan db:seed',
                'image_url'       => 'https://res.cloudinary.com/demo/image/upload/v1/laravel_db_seed.png',
                'image_public_id' => 'laravel_db_seed_04',
            ],
            [
                'title'           => 'Start Laravel Local Server',
                'command'         => 'php artisan serve',
                'image_url'       => 'https://res.cloudinary.com/demo/image/upload/v1/laravel_serve.png',
                'image_public_id' => 'laravel_serve_05',
            ],
        ];

        foreach ($posts as $post) {
            Post::create($post);
        }
    }
}