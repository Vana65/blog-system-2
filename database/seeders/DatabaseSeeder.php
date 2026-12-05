<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
     public function run(): void
    {
        $users = User::factory(10)->create();

        $categories = Category::factory(10)->create();

        foreach ($users as $user) {

            $posts = Post::factory(5)
                ->for($user)
                ->create();

            foreach ($posts as $post) {
                $post->categories()->attach(
                    $categories->random(rand(1, 3))->modelKeys()
                );

            }
        }
    }
}
