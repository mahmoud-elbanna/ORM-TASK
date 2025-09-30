<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    public function definition()
    {
        return [
            'title' => $this->faker->sentence(),
            'content' => $this->faker->paragraph(5),
            'user_id' => User::factory(), // بيربط البوست مع يوزر
            'created_at' => $this->faker->dateTimeBetween('-2 months', 'now'), // تاريخ عشوائي آخر شهرين
        ];
    }
}
