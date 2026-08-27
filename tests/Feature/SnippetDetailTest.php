<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Snippet;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class SnippetDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_snippet_uses_uuid_as_primary_key(): void
    {
        $snippet = Snippet::create([
            'title' => 'UUID Test Snippet',
            'language' => 'PHP',
            'code' => 'echo "uuid";',
            'difficulty' => 'Beginner',
            'is_published' => true,
        ]);

        $this->assertTrue(Str::isUuid($snippet->id));
        $this->assertIsString($snippet->id);
    }

    public function test_snippet_detail_page_can_be_rendered(): void
    {
        $cat = Category::create([
            'name' => 'Laravel',
            'description' => 'Laravel framework utilities',
        ]);

        $snippet = Snippet::create([
            'category_id' => $cat->id,
            'title' => 'Custom Blade Directive Format Date',
            'language' => 'Laravel',
            'description' => 'Formats carbon dates easily in Blade.',
            'code' => 'Blade::directive("formatDate", function($e) { return "<?php echo date(\'d/m/Y\', strtotime($e)); ?>"; });',
            'difficulty' => 'Intermediate',
            'copies_count' => 10,
            'is_published' => true,
        ]);

        $tag = Tag::create(['name' => 'blade']);
        $snippet->tags()->attach($tag->id);

        $response = $this->get("/snippets/{$snippet->id}");

        $response->assertStatus(200);
        $response->assertSee('Custom Blade Directive Format Date');
        $response->assertSee('Formats carbon dates easily in Blade.');
        $response->assertSee('Laravel');
        $response->assertSee('Intermediate');
        $response->assertSee('#blade');
    }

    public function test_snippet_copy_increments_copies_count(): void
    {
        $snippet = Snippet::create([
            'title' => 'Copy Test Snippet',
            'language' => 'PHP',
            'code' => 'echo "copy test";',
            'difficulty' => 'Beginner',
            'copies_count' => 5,
            'is_published' => true,
        ]);

        Livewire::test('pages::snippet-detail', ['id' => $snippet->id])
            ->call('incrementCopy');

        $this->assertEquals(6, $snippet->fresh()->copies_count);
    }

    public function test_snippet_detail_shows_related_snippets(): void
    {
        $snippet1 = Snippet::create([
            'title' => 'Main JavaScript Snippet',
            'language' => 'JavaScript',
            'code' => 'const a = 1;',
            'difficulty' => 'Beginner',
            'is_published' => true,
        ]);

        $snippet2 = Snippet::create([
            'title' => 'Related JavaScript Snippet',
            'language' => 'JavaScript',
            'code' => 'const b = 2;',
            'difficulty' => 'Intermediate',
            'is_published' => true,
        ]);

        Livewire::test('pages::snippet-detail', ['id' => $snippet1->id])
            ->assertSee('Snippet Terkait Lainnya')
            ->assertSee('Related JavaScript Snippet');
    }

    public function test_snippet_detail_returns_404_for_invalid_id(): void
    {
        $response = $this->get('/snippets/' . Str::uuid());

        $response->assertStatus(404);
    }
}
