<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MentorLoginTest extends TestCase
{
    use RefreshDatabase;
    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Login Mentor');
    }

    public function test_mentor_can_login_with_correct_password(): void
    {
        Livewire::test('pages::login')
            ->set('password', 'RnA190507')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect('/mentor');

        $this->assertTrue(session('is_mentor'));
    }

    public function test_mentor_cannot_login_with_incorrect_password(): void
    {
        Livewire::test('pages::login')
            ->set('password', 'wrongpassword')
            ->call('login')
            ->assertHasErrors(['password']);

        $this->assertNull(session('is_mentor'));
    }
}
