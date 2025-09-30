<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;



class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // نعمل 100 يوزر
        User::factory(100)->create()->each(function ($user) {
            // لكل يوزر نعمل من 5 لـ 100 Post
            Post::factory(rand(5, 100))->create([
                'user_id' => $user->id,
            ]);
        });
    }
}
