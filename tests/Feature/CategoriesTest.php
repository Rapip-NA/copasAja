<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Snippet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CategoriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_page_can_be_rendered(): void
    {
        Category::create([
            'name' => 'Laravel',
            'description' => 'Eloquent ORM, routing, controllers.',
        ]);

        $response = $this->get('/categories');  

        $response->assertStatus(200);
        $response->assertSee('Categories');
        $response->assertSee('Laravel');
    }

    public function test_categories_search_filters_categories(): void
    {
        Category::create([
            'name' => 'Python',
            'description' => 'Automation and data parsing.',
        ]);

        Category::create([
            'name' => 'JavaScript',
            'description' => 'Modern DOM scripts.',
        ]);

        Livewire::test('pages::categories')
            ->set('search', 'Python')
            ->assertSee('Python')
            ->assertDontSee('JavaScript');
    }

    public function test_categories_shows_snippet_count(): void
    {
        $cat = Category::create([
            'name' => 'Go',
            'description' => 'Go backend utilities.',
        ]);

        Snippet::create([
            'category_id' => $cat->id,
            'title' => 'Go JWT',
            'language' => 'Go',
            'code' => 'func main() {}',
            'difficulty' => 'Intermediate',
            'is_published' => true,
        ]);

        Livewire::test('pages::categories')
            ->assertSee('Go')
            ->assertSee('1 Snippet');
    }
}
