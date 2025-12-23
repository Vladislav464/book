<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        $users = DB::table('users')->pluck('id');
        $categories = DB::table('categories')->pluck('id');

        if ($users->isEmpty() || $categories->isEmpty()) {
            $this->command->error('❌ Нет пользователей или категорий для создания рецептов!');
            $this->command->info('Запустите сначала UserSeeder и CategorySeeder');
            return;
        }

        $recipes = [
            [
                'title' => 'Сырники с малиновым соусом',
                'description' => 'Нежные сырники, которые тают во рту, с ароматным малиновым соусом.',
                'ingredients' => "- 500 г творога\n- 2 яйца\n- 4 ст. ложки муки\n- 3 ст. ложки сахара\n- Щепотка соли\n- Ванилин\n- 200 г малины\n- 2 ст. ложки сахара для соуса",
                'instructions' => "1. Творог протереть через сито.\n2. Добавить яйца, муку, сахар, соль и ванилин.\n3. Замесить тесто.\n4. Сформировать сырники и обжарить на среднем огне.\n5. Для соуса размять малину с сахаром.\n6. Подавать сырники с соусом.",
                'cooking_time' => 30,
                'servings' => 4,
                'difficulty' => 'easy',
            ],
            [
                'title' => 'Борщ с говядиной',
                'description' => 'Наваристый классический борщ с мясом и сметаной.',
                'ingredients' => "- 500 г говядины\n- 3 картофелины\n- 1 свекла\n- 1 морковь\n- 1 луковица\n- 300 г капусты\n- 2 ст. ложки томатной пасты\n- Соль, перец, лавровый лист\n- Сметана для подачи",
                'instructions' => "1. Варить говядину 1,5 часа.\n2. Нарезать овощи.\n3. Обжарить лук, морковь и свеклу.\n4. Добавить томатную пасту.\n5. В бульон добавить картофель, затем капусту.\n6. Добавить зажарку и варить 15 минут.\n7. Подавать со сметаной.",
                'cooking_time' => 120,
                'servings' => 6,
                'difficulty' => 'medium',
            ],
            [
                'title' => 'Шоколадный торт',
                'description' => 'Невероятно вкусный и влажный шоколадный торт.',
                'ingredients' => "- 200 г муки\n- 200 г сахара\n- 4 яйца\n- 200 г сливочного масла\n- 200 г темного шоколада\n- 1 ч. ложка разрыхлителя\n- Щепотка соли",
                'instructions' => "1. Растопить шоколад с маслом.\n2. Взбить яйца с сахаром.\n3. Смешать муку с разрыхлителем.\n4. Соединить все ингредиенты.\n5. Выпекать 40 минут при 180°C.\n6. Дать остыть перед подачей.",
                'cooking_time' => 60,
                'servings' => 8,
                'difficulty' => 'medium',
            ],
        ];

        foreach ($recipes as $recipeData) {
            DB::table('recipes')->insert(array_merge($recipeData, [
                'user_id' => $users->random(),
                'category_id' => $categories->random(),
                'is_published' => true,
                'views' => rand(100, 1000),
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // Создаем еще 10 случайных рецептов
        for ($i = 1; $i <= 10; $i++) {
            DB::table('recipes')->insert([
                'title' => "Вкусный рецепт $i",
                'description' => "Описание вкусного рецепта номер $i. Это блюдо порадует вашу семью!",
                'ingredients' => "- Ингредиент 1\n- Ингредиент 2\n- Ингредиент 3\n- Ингредиент 4\n- Специи по вкусу",
                'instructions' => "1. Подготовьте все ингредиенты.\n2. Начните готовить.\n3. Добавьте специи.\n4. Подавайте горячим.",
                'cooking_time' => rand(15, 120),
                'servings' => rand(2, 8),
                'difficulty' => ['easy', 'medium', 'hard'][rand(0, 2)],
                'user_id' => $users->random(),
                'category_id' => $categories->random(),
                'is_published' => true,
                'views' => rand(0, 500),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('✅ Рецепты созданы успешно!');
    }
}