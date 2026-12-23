<?php
// Генерирует текст тестового комментария и связывает запись со статьёй и пользователем.

namespace Database\Factories;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Атрибуты модели, которые фабрика задаёт по умолчанию.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'article_id' => Article::factory(),
            'user_id'    => User::factory(),
            'body'       => $this->faker->sentence(8),
        ];
    }
}
