<?php
// Даёт роль читателя существующим пользователям, у которых ещё нет роли.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('roles')->insertOrIgnore([
            'name' => 'reader',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Назначаем роль только записям без роли. Уже назначенные права сохраняются.
        DB::table('users')->whereNull('role_id')->update([
            'role_id' => DB::table('roles')->where('name', 'reader')->value('id'),
        ]);
    }

    public function down(): void
    {
        // При откате пользователи сохраняют назначенную роль читателя.
    }
};
