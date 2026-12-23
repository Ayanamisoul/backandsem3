<?php
// Проверяет, что вошедший пользователь может обновить статью через PATCH и изменение сохраняется в базе.

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_signed_in_user_can_still_update_an_article_with_patch(): void
    {
        $user = User::factory()->create();
        $article = Article::factory()->create();

        $this->actingAs($user)
            ->patch(route('articles.update', $article), [
                'name' => 'Updated article',
                'date' => '2026-10-12',
                'shortDesc' => 'Summary',
                'desc' => 'Full text',
            ])
            ->assertRedirect(route('articles.show', $article));

        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'name' => 'Updated article',
        ]);
    }
}
