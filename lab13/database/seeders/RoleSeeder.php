<?php
// Добавляет роли moderator и reader, повторно используя существующие записи.

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Заполнение таблицы ролей
     */
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'moderator']);
        Role::firstOrCreate(['name' => 'reader']);
    }
}
