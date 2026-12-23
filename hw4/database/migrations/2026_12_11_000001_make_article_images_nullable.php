<?php
// Разрешает сохранять новости с пустыми полями изображений.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table): void {
            // Приводим схему БД в соответствие с формой, в которой изображения необязательны.
            $table->string('preview_image')->nullable()->change();
            $table->string('full_image')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('articles')->whereNull('preview_image')->update(['preview_image' => '']);
        DB::table('articles')->whereNull('full_image')->update(['full_image' => '']);

        Schema::table('articles', function (Blueprint $table): void {
            $table->string('preview_image')->nullable(false)->change();
            $table->string('full_image')->nullable(false)->change();
        });
    }
};
