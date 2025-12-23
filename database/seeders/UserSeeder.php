<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Администратор
        User::create([
            'name' => 'Администратор',
            'email' => 'admin@tastybook.ru',
            'password' => Hash::make('password'),
            'is_admin' => true,
            'email_verified_at' => now(),
            'bio' => 'Главный администратор проекта Вкусная книга',
        ]);

        // Обычные пользователи
        $users = [
            [
                'name' => 'Анна Кулинарова',
                'email' => 'anna@example.com',
                'password' => Hash::make('password'),
                'bio' => 'Люблю готовить и делиться рецептами',
            ],
            [
                'name' => 'Иван Поваров',
                'email' => 'ivan@example.com',
                'password' => Hash::make('password'),
                'bio' => 'Профессиональный повар с 10-летним опытом',
            ],
            [
                'name' => 'Мария Вкуснова',
                'email' => 'maria@example.com',
                'password' => Hash::make('password'),
                'bio' => 'Кондитер, автор кулинарного блога',
            ],
            [
                'name' => 'Сергей Рецептов',
                'email' => 'sergey@example.com',
                'password' => Hash::make('password'),
                'bio' => 'Любитель экспериментов на кухне',
            ],
            [
                'name' => 'Ольга Столова',
                'email' => 'olga@example.com',
                'password' => Hash::make('password'),
                'bio' => 'Диетолог, автор полезных рецептов',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        // Дополнительные случайные пользователи через фабрику
        User::factory()->count(10)->create();
    }
}