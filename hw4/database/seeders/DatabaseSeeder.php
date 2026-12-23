<?php
// Создаёт учебные аккаунты с ролями и заполняет пустой список статьями и комментариями.

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $this->call(RoleSeeder::class);

            $moderator = Role::where('name', 'moderator')->firstOrFail();
            $reader = Role::where('name', 'reader')->firstOrFail();

            // Создаём недостающие учебные аккаунты, сохраняя данные существующих пользователей.
            User::firstOrCreate(
                ['email' => 'moderator@example.com'],
                ['name' => 'Модератор', 'password' => 'password', 'role_id' => $moderator->id],
            );

            $demoReader = User::firstOrCreate(
                ['email' => 'reader@example.com'],
                ['name' => 'Читатель 1', 'password' => 'password', 'role_id' => $reader->id],
            );

            if ($demoReader->wasRecentlyCreated) {
                User::factory(2)->create(['role_id' => $reader->id]);
            }

            // Учебные статьи и их комментарии добавляем только к пустому списку.
            if (Article::query()->exists()) {
                return;
            }

            $articles = Article::factory(10)->create();

            Comment::factory(3)->create([
                'article_id' => $articles[0]->id,
                'user_id' => $demoReader->id,
            ]);
            Comment::factory(2)->create([
                'article_id' => $articles[1]->id,
                'user_id' => $demoReader->id,
            ]);
        });
    }
}
