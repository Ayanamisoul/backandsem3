<?php
// Проверяет права авторов, повторную модерацию изменённого текста и обновление кэша карточки.

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_other_readers_cannot_manage_a_comment_and_the_author_can_delete_it(): void
    {
        $readerRole = Role::where('name', 'reader')->firstOrFail();
        $author = User::factory()->for($readerRole)->create();
        $otherReader = User::factory()->for($readerRole)->create();
        $comment = Comment::factory()->for($author)
            ->create(['body' => 'Комментарий автора для проверки прав', 'confirmed' => false]);

        // Гость сначала проходит проверку входа. Для другого читателя ниже проверяем отказ в правах.
        $this->get(route('comments.edit', $comment))->assertRedirect(route('login'));

        $this->actingAs($otherReader)
            ->get(route('comments.mine'))
            ->assertOk()
            ->assertDontSee($comment->body);
        $this->get(route('comments.edit', $comment))->assertForbidden();
        $this->patch(route('comments.update', $comment), ['body' => 'Чужое изменение'])->assertForbidden();
        $this->delete(route('comments.destroy', $comment), ['from' => 'mine'])->assertForbidden();

        $this->actingAs($author)
            ->get(route('comments.mine'))
            ->assertOk()
            ->assertSee($comment->body)
            ->assertSee(route('comments.edit', $comment));

        $this->delete(route('comments.destroy', $comment), ['from' => 'mine'])
            ->assertRedirect(route('comments.mine'));

        $this->assertModelMissing($comment);
    }

    public function test_editing_requires_fresh_moderation_and_invalidates_the_cached_article(): void
    {
        $readerRole = Role::where('name', 'reader')->firstOrFail();
        $author = User::factory()->for($readerRole)->create();
        $moderator = User::factory()->for(Role::create(['name' => 'moderator']))->create();
        $article = Article::factory()->create();
        $original = 'Опубликованный текст для проверки кэша';
        $edited = 'Изменённый текст для повторной модерации';
        $comment = Comment::factory()->for($author)->for($article)
            ->create(['body' => $original, 'confirmed' => true]);
        $articlePage = route('articles.show', $article);

        // Открываем карточку заранее, чтобы проверить сброс уже заполненного кэша после правки.
        $this->get($articlePage)->assertOk()->assertSee($original);

        $this->actingAs($author)
            ->get(route('comments.edit', $comment))
            ->assertOk()
            ->assertSee($original);
        $this->from(route('comments.edit', $comment))
            ->patch(route('comments.update', $comment), ['body' => 'x'])
            ->assertSessionHasErrors('body');
        $this->patch(route('comments.update', $comment), ['body' => $edited])
            ->assertRedirect($articlePage);

        $this->assertFalse($comment->refresh()->confirmed);
        $this->get($articlePage)->assertOk()->assertDontSee($original)->assertDontSee($edited);

        $this->actingAs($moderator)
            ->get(route('comments.edit', $comment))
            ->assertOk();
        $this->post(route('comments.accept', $comment), ['revision' => hash('sha256', $original)])
            ->assertRedirect(route('comments.index'));
        $this->assertFalse($comment->refresh()->confirmed);
        $this->post(route('comments.reject', $comment), ['revision' => hash('sha256', $original)])
            ->assertRedirect(route('comments.index'));
        $this->assertModelExists($comment);

        $this->post(route('comments.accept', $comment), ['revision' => hash('sha256', $edited)])
            ->assertRedirect(route('comments.index'));
        $this->get($articlePage)->assertOk()->assertSee($edited);

        $this->delete(route('comments.destroy', $comment))->assertRedirect($articlePage);
        $this->get($articlePage)->assertOk()->assertDontSee($edited);
    }
}
