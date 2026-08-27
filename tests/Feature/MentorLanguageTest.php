<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class MentorLanguageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_languages_page(): void
    {
        $response = $this->get('/mentor/languages');

        $response->assertRedirect('/login');
    }

    public function test_mentor_can_view_languages_page(): void
    {
        $response = $this->withSession(['is_mentor' => true])->get('/mentor/languages');

        $response->assertStatus(200);
        $response->assertSee('Kelola Bahasa Pemrograman');
    }

    public function test_mentor_can_create_new_language(): void
    {
        session(['is_mentor' => true]);

        Livewire::test('pages::mentor.languages')
            ->set('name', 'Rust')
            ->set('icon', 'memory')
            ->set('description', 'Sistem pemrograman memori aman dan performa tinggi.')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('name', '')
            ->assertSet('editingId', null);

        $this->assertDatabaseHas('categories', [
            'name' => 'Rust',
            'icon' => 'memory',
            'slug' => 'rust',
        ]);
    }

    public function test_mentor_can_create_language_with_uploaded_icon(): void
    {
        Storage::fake('public');
        session(['is_mentor' => true]);

        $file = UploadedFile::fake()->image('vue_logo.png');

        Livewire::test('pages::mentor.languages')
            ->set('name', 'Vue.js')
            ->set('iconType', 'upload')
            ->set('iconFile', $file)
            ->set('description', 'Progressive JavaScript Framework.')
            ->call('save')
            ->assertHasNoErrors();

        $category = Category::where('name', 'Vue.js')->first();
        $this->assertNotNull($category);
        $this->assertNotNull($category->icon_image);
        Storage::disk('public')->assertExists($category->icon_image);
    }

    public function test_mentor_can_edit_language(): void
    {
        $category = Category::create([
            'name' => 'Kotlin',
            'icon' => 'code',
            'slug' => 'kotlin',
            'description' => 'Bahasa Android modern.',
        ]);

        session(['is_mentor' => true]);

        Livewire::test('pages::mentor.languages')
            ->call('edit', $category->id)
            ->assertSet('name', 'Kotlin')
            ->assertSet('editingId', $category->id)
            ->set('description', 'Bahasa Android & multiplatform modern.')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Kotlin',
            'description' => 'Bahasa Android & multiplatform modern.',
        ]);
    }

    public function test_mentor_can_delete_language(): void
    {
        $category = Category::create([
            'name' => 'Ruby',
            'icon' => 'code',
            'slug' => 'ruby',
        ]);

        session(['is_mentor' => true]);

        Livewire::test('pages::mentor.languages')
            ->call('delete', $category->id);

        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }

    public function test_language_name_must_be_unique(): void
    {
        Category::create([
            'name' => 'Go',
            'slug' => 'go',
        ]);

        session(['is_mentor' => true]);

        Livewire::test('pages::mentor.languages')
            ->set('name', 'Go')
            ->call('save')
            ->assertHasErrors(['name' => 'unique']);
    }
}
