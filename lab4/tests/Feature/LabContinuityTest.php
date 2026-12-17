<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LabContinuityTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_form_is_reachable_from_the_database_news_page(): void
    {
        $this->get(route('articles'))
            ->assertOk()
            ->assertSee('href="'.route('signin').'"', false);

        $this->get(route('signin'))
            ->assertOk()
            ->assertSee('action="'.route('signin.submit').'" method="POST"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false);
    }

    public function test_registration_validates_input_and_returns_the_lab_three_json(): void
    {
        $this->postJson(route('signin.submit'), [
            'name' => 'A',
            'email' => 'invalid',
            'password' => 'abc',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'password']);

        $this->post(route('signin.submit'), [
            'name' => 'Test Student',
            'email' => 'student@example.test',
            'password' => 'long-password',
        ])->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data', [
                'name' => 'Test Student',
                'email' => 'student@example.test',
            ]);

        $this->assertDatabaseMissing('users', ['email' => 'student@example.test']);
    }

    public function test_database_news_preview_opens_the_full_image(): void
    {
        Article::factory()->create([
            'preview_image' => 'preview.jpg',
            'full_image' => 'full.jpeg',
        ]);

        $this->get(route('articles'))
            ->assertOk()
            ->assertSeeInOrder([
                'href="'.asset('images/full.jpeg').'"',
                'src="'.asset('images/preview.jpg').'"',
            ], false);
    }
}
