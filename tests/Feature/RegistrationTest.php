<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_registration_ignores_role_from_form_and_hashes_password(): void
    {
        $this->post('/register', [
            'name' => 'Новий користувач', 'email' => 'new@example.test', 'role' => 'admin',
            'password' => 'Secret123!', 'password_confirmation' => 'Secret123!',
        ])->assertRedirect(route('home'));

        $user = User::where('email', 'new@example.test')->firstOrFail();
        $this->assertSame('user', $user->fresh()->role);
        $this->assertNotSame('Secret123!', $user->password);
        $this->assertTrue(Hash::check('Secret123!', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_logout_and_wrong_password(): void
    {
        $user = User::factory()->create(['password' => Hash::make('Secret123!')]);
        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', ['email' => $user->email, 'password' => 'Secret123!'])->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_duplicate_email_and_short_password_are_rejected(): void
    {
        $user = User::factory()->create();
        $this->post('/register', ['name' => 'X', 'email' => $user->email, 'password' => '123',
            'password_confirmation' => '321'])->assertSessionHasErrors(['email', 'password']);
        $this->assertSame(1, User::count());
    }

    public function test_csrf_token_is_required(): void
    {
        // Laravel не перевіряє CSRF у середовищі testing, тому для цього тесту змінюємо середовище
        $this->app['env'] = 'local';
        $this->post('/login', ['email' => 'a@example.test', 'password' => 'x'])->assertStatus(419);
        $this->assertGuest();
    }
}
