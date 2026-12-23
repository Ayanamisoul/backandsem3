<?php
// Проверяет повторный запуск сидера, подсказки на странице новостей и переход к исходному изображению.

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseNewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_repeating_the_seed_keeps_existing_news_and_demo_accounts(): void
    {
        $this->seed();
        $article = Article::query()->oldest('id')->firstOrFail();
        $article->update(['name' => 'My edited news']);
        $moderator = User::where('email', 'moderator@example.com')->firstOrFail();

        $this->seed();

        $this->assertDatabaseCount('users', 4);
        $this->assertDatabaseCount('articles', 10);
        $this->assertDatabaseCount('comments', 5);
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'name' => 'My edited news']);
        $this->assertDatabaseHas('users', ['id' => $moderator->id, 'email' => 'moderator@example.com']);

        $this->actingAs($moderator)->get('/articles')
            ->assertOk()
            ->assertSee('Создать новость');
    }

    public function test_empty_news_explains_how_to_add_demo_data(): void
    {
        $this->get('/articles')
            ->assertOk()
            ->assertSee('Новостей пока нет.');
    }

    public function test_guests_can_find_the_login_for_news_management(): void
    {
        $this->get('/articles')
            ->assertOk()
            ->assertSee('Войти для управления новостями')
            ->assertDontSee('Создать новость');
    }

    public function test_readers_can_open_full_image_from_the_article_card(): void
    {
        $article = Article::factory()->create(['full_image' => 'full.jpeg']);

        $this->get('/articles/'.$article->id)
            ->assertOk()
            ->assertSeeInOrder([
                'href="'.asset('images/full.jpeg').'"',
                'src="'.asset('images/full.jpeg').'"',
            ], false);
    }
}
