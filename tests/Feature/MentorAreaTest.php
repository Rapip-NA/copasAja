<?php

namespace Tests\Feature;

use App\Models\Snippet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MentorAreaTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_access_mentor_dashboard(): void
    {
        $response = $this->get('/mentor/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_mentor_can_view_mentor_dashboard(): void
    {
        $response = $this->withSession(['is_mentor' => true])->get('/mentor/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Mentor Dashboard');
        $response->assertSee('Snippet Paling Sering Dibuka / Disalin');
        // Ensure public navbar is not present
        $response->assertDontSee('Favorites');
    }

    public function test_mentor_can_view_and_submit_create_snippet_page(): void
    {
        $response = $this->withSession(['is_mentor' => true])->get('/mentor/create');
        $response->assertStatus(200);
        $response->assertSee('Tambah Snippet Baru');

        session(['is_mentor' => true]);

        Livewire::test('pages::mentor.create-snippet')
            ->set('title', 'Laravel Blade Directive')
            ->set('language', 'Laravel')
            ->set('description', 'Custom directive demo')
            ->set('code', 'Blade::directive("datetime", function() {});')
            ->set('difficulty', 'Intermediate')
            ->set('tags', 'laravel, blade')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect('/mentor/list-snippet');

        $this->assertDatabaseHas('snippets', [
            'title' => 'Laravel Blade Directive',
            'language' => 'Laravel',
        ]);
    }

    public function test_mentor_can_view_and_manage_list_snippet_page(): void
    {
        $snippet = Snippet::create([
            'title' => 'Sample Snippet In Table',
            'language' => 'PHP',
            'code' => 'echo "hello";',
            'difficulty' => 'Beginner',
            'is_published' => true,
        ]);

        $response = $this->withSession(['is_mentor' => true])->get('/mentor/list-snippet');
        $response->assertStatus(200);
        $response->assertSee('Daftar');
        $response->assertSee('Kelola Snippet');
        $response->assertSee('Sample Snippet In Table');

        session(['is_mentor' => true]);

        Livewire::test('pages::mentor.list-snippet')
            ->call('deleteSnippet', $snippet->id);

        $this->assertDatabaseMissing('snippets', [
            'id' => $snippet->id,
        ]);
    }

    public function test_mentor_can_edit_snippet_on_edit_page(): void
    {
        $snippet = Snippet::create([
            'title' => 'Old Title Snippet',
            'language' => 'JavaScript',
            'code' => 'console.log(1);',
            'difficulty' => 'Beginner',
            'is_published' => true,
        ]);

        $response = $this->withSession(['is_mentor' => true])->get("/mentor/edit/{$snippet->id}");
        $response->assertStatus(200);
        $response->assertSee("Edit Snippet #{$snippet->id}");

        session(['is_mentor' => true]);

        Livewire::test('pages::mentor.edit-snippet', ['id' => $snippet->id])
            ->set('title', 'Brand New Title')
            ->call('update')
            ->assertHasNoErrors()
            ->assertRedirect('/mentor/list-snippet');

        $this->assertDatabaseHas('snippets', [
            'id' => $snippet->id,
            'title' => 'Brand New Title',
        ]);
    }

    public function test_mentor_can_logout_via_route(): void
    {
        $response = $this->withSession(['is_mentor' => true])->post('/logout-mentor');

        $response->assertRedirect('/');
        $this->assertNull(session('is_mentor'));
    }
}
