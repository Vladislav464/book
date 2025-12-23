<?php

namespace Database\Factories;

use App\Models\Recipe;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class RecipeFactory extends Factory
{
    protected $model = Recipe::class;

    public function definition(): array
    {
        $difficulty = $this->faker->randomElement(['easy', 'medium', 'hard']);
        
        return [
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraphs(2, true),
            'ingredients' => $this->generateIngredients(),
            'instructions' => $this->generateInstructions(),
            'cooking_time' => $this->faker->numberBetween(10, 180),
            'servings' => $this->faker->numberBetween(1, 10),
            'difficulty' => $difficulty,
            'image' => null,
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'is_published' => true,
            'views' => $this->faker->numberBetween(0, 5000),
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }

    private function generateIngredients(): string
    {
        $ingredients = [
            'Мясо и птица' => ['Куриное филе', 'Говядина', 'Свинина', 'Индейка', 'Бекон'],
            'Овощи' => ['Лук', 'Чеснок', 'Морковь', 'Картофель', 'Помидоры', 'Болгарский перец', 'Кабачки'],
            'Молочные продукты' => ['Сыр', 'Сметана', 'Молоко', 'Сливочное масло', 'Творог'],
            'Крупы и макароны' => ['Рис', 'Гречка', 'Макароны', 'Спагетти', 'Булгур'],
            'Специи' => ['Соль', 'Перец', 'Паприка', 'Орегано', 'Базилик', 'Кориандр']
        ];

        $ingredientList = [];
        $count = $this->faker->numberBetween(5, 12);

        for ($i = 0; $i < $count; $i++) {
            $category = $this->faker->randomElement(array_keys($ingredients));
            $item = $this->faker->randomElement($ingredients[$category]);
            $amount = $this->faker->randomElement(['100 г', '200 г', '300 г', '1 шт.', '2 шт.', '3 шт.', '1 ст. ложка', '2 ст. ложки', 'по вкусу']);
            
            $ingredientList[] = "- {$amount} {$item}";
        }

        return implode("\n", $ingredientList);
    }

    private function generateInstructions(): string
    {
        $steps = [];
        $count = $this->faker->numberBetween(5, 10);

        $verbs = ['Нарежьте', 'Очистите', 'Помойте', 'Обжарьте', 'Потушите', 'Запеките', 'Взбейте', 'Смешайте', 'Добавьте', 'Посолите', 'Поперчите', 'Подавайте'];
        $ingredients = ['овощи', 'мясо', 'лук', 'чеснок', 'специи', 'соус', 'заправку', 'гарнир'];

        for ($i = 1; $i <= $count; $i++) {
            $verb = $this->faker->randomElement($verbs);
            $ingredient = $this->faker->randomElement($ingredients);
            $step = "{$verb} {$ingredient} {$this->faker->randomElement(['на среднем огне', 'в течение 10 минут', 'до золотистой корочки', 'до готовности', 'и оставьте настаиваться'])}";
            
            $steps[] = "{$i}. {$step}.";
        }

        return implode("\n", $steps);
    }
}
