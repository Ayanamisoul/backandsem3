<?php
// Проверяет, что миграция сохраняет опубликованные комментарии и отправляет новые на модерацию.

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentModerationMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_upgrade_keeps_published_comments_visible_and_moderates_new_comments(): void
    {
        $article = Article::factory()->create();
        $reader = User::factory()->create();
        $migration = require database_path('migrations/2026_11_30_160000_add_confirmed_to_comments_table.php');

        $migration->down();
        $previousComment = Comment::factory()->create([
            'article_id' => $article->id,
            'user_id' => $reader->id,
            'body' => 'Comment previously visible in lab 8',
        ]);
        $migration->up();

        $this->actingAs($reader)
            ->post(route('comments.store', $article), ['body' => 'Comment waiting for moderation'])
            ->assertRedirect(route('articles.show', $article));

        $this->assertDatabaseHas('comments', [
            'id' => $previousComment->id,
            'confirmed' => true,
        ]);
        $this->assertDatabaseHas('comments', [
            'body' => 'Comment waiting for moderation',
            'confirmed' => false,
        ]);

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee($previousComment->body)
            ->assertDontSee('Comment waiting for moderation');
    }
}
