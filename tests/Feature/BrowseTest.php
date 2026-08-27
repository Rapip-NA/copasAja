<?php

namespace Tests\Feature;

use App\Models\Snippet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BrowseTest extends TestCase
{
    use RefreshDatabase;

    public function test_browse_page_can_be_rendered(): void
    {
        $response = $this->get('/browse');

        $response->assertStatus(200);
        $response->assertSee('Browse Snippets');
    }

    public function test_browse_search_filters_snippets(): void
    {
        Snippet::create([
            'title' => 'Debounce Function Helper',
            'language' => 'JavaScript',
            'code' => 'const debounce = () => {};',
            'difficulty' => 'Intermediate',
            'is_published' => true,
        ]);

        Snippet::create([
            'title' => 'Python File Reader',
            'language' => 'Python',
            'code' => 'with open("test.txt"): pass',
            'difficulty' => 'Beginner',
            'is_published' => true,
        ]);

        Livewire::test('pages::browse')
            ->set('search', 'Debounce')
            ->assertSee('Debounce Function Helper')
            ->assertDontSee('Python File Reader');
    }

    public function test_browse_language_filter(): void
    {
        Snippet::create([
            'title' => 'CSS Flexbox Align',
            'language' => 'CSS',
            'code' => '.flex { display: flex; }',
            'difficulty' => 'Beginner',
            'is_published' => true,
        ]);

        Snippet::create([
            'title' => 'PHP Array Map',
            'language' => 'PHP',
            'code' => 'array_map(fn($x) => $x, []);',
            'difficulty' => 'Beginner',
            'is_published' => true,
        ]);

        Livewire::test('pages::browse')
            ->set('language', 'CSS')
            ->assertSee('CSS Flexbox Align')
            ->assertDontSee('PHP Array Map');
    }

    public function test_browse_difficulty_filter(): void
    {
        Snippet::create([
            'title' => 'Basic HTML Boilerplate',
            'language' => 'HTML',
            'code' => '<!DOCTYPE html>',
            'difficulty' => 'Beginner',
            'is_published' => true,
        ]);

        Snippet::create([
            'title' => 'Advanced JWT Auth Flow',
            'language' => 'Go',
            'code' => 'func Auth() {}',
            'difficulty' => 'Advanced',
            'is_published' => true,
        ]);

        Livewire::test('pages::browse')
            ->set('difficulty', 'Advanced')
            ->assertSee('Advanced JWT Auth Flow')
            ->assertDontSee('Basic HTML Boilerplate');
    }

    public function test_browse_reset_filters(): void
    {
        Livewire::test('pages::browse')
            ->set('search', 'nonexistent')
            ->set('language', 'Go')
            ->set('difficulty', 'Advanced')
            ->call('resetFilters')
            ->assertSet('search', '')
            ->assertSet('language', 'all')
            ->assertSet('difficulty', 'all');
    }
}
