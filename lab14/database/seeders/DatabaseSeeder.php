<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Заполнить базу тестовыми данными.
     */
    public function run(): void
    {
        // Заполнение таблицы ролей с помощью seeder
        $this->call(RoleSeeder::class);

        $moderatorRole = Role::where('name', 'moderator')->first();
        $readerRole = Role::where('name', 'reader')->first();

        // Модератор
        $moderator = User::factory()->create([
            'name'     => 'Модератор',
            'email'    => 'moderator@example.com',
            'password' => 'password',
            'role_id'  => $moderatorRole->id,
        ]);

        // Читатели
        $reader1 = User::factory()->create([
            'name'    => 'Читатель 1',
            'email'   => 'reader@example.com',
            'password' => 'password',
            'role_id' => $readerRole->id,
        ]);

        User::factory(2)->create(['role_id' => $readerRole->id]);

        // Новости
        $articles = Article::factory(10)->create();

        // Комментарии читателя к первым двум новостям
        Comment::factory(3)->create([
            'article_id' => $articles[0]->id,
            'user_id'    => $reader1->id,
        ]);
        Comment::factory(2)->create([
            'article_id' => $articles[1]->id,
            'user_id'    => $reader1->id,
        ]);
    }
}
