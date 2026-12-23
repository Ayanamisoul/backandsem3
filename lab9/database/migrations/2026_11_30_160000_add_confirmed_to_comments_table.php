<?php
// Добавляет флаг модерации. Комментарии из прежней версии остаются опубликованными.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Поле подтверждения модерации в таблице комментариев
     */
    public function up(): void
    {
        $lastPublishedCommentId = DB::table('comments')->max('id');

        Schema::table('comments', function (Blueprint $table) {
            $table->boolean('confirmed')->default(false)->after('body');
        });

        // Сохраняем видимость комментариев, опубликованных до появления модерации.
        if ($lastPublishedCommentId !== null) {
            DB::table('comments')->where('id', '<=', $lastPublishedCommentId)->update(['confirmed' => true]);
        }
    }

    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropColumn('confirmed');
        });
    }
};
