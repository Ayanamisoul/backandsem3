<?php
// Создаёт таблицу статей с заголовком, датой, путями изображений и двумя описаниями.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Применить миграцию.
     */
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('date');
            // Здесь хранятся имена файлов. Изображения лежат в public/images.
            $table->string('preview_image');
            $table->string('full_image');
            $table->string('shortDesc')->nullable();
            $table->text('desc');
            $table->timestamps();
        });
    }

    /**
     * Откатить миграцию.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};