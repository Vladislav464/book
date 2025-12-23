<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password'), // Все пользователи с паролем 'password'
            'remember_token' => Str::random(10),
            'is_admin' => false,
            'avatar' => null,
            'bio' => $this->faker->paragraph(),
            'website' => $this->faker->url(),
            'social_links' => json_encode([
                'twitter' => $this->faker->userName(),
                'instagram' => $this->faker->userName(),
            ]),
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }

    public function admin(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'name' => 'Администратор',
                'email' => 'admin@tastybook.ru',
                'is_admin' => true,
            ];
        });
    }
}
