<?php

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

        DB::table('users')->whereNull('role_id')->update([
            'role_id' => DB::table('roles')->where('name', 'reader')->value('id'),
        ]);
    }

    public function down(): void
    {
        // Readers assigned before this migration keep their role on rollback.
    }
};
