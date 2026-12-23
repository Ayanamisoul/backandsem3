<?php
// Готовит учебного пользователя и десять статей. Повторный запуск сохраняет существующие записи.

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            User::firstOrCreate(
                ['email' => 'test@example.com'],
                ['name' => 'Test User', 'password' => 'password'],
            );

            // При повторном запуске оставляем существующие статьи.
            if (Article::query()->doesntExist()) {
                Article::factory(10)->create();
            }
        });
    }
}
