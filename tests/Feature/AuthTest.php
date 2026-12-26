<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private array $form = [
        'name' => 'Raka Aditya',
        'email' => 'raka@kampus.ac.id',
        'password' => 'rahasia-test',
        'password_confirmation' => 'rahasia-test',
    ];

    public function test_register_creates_a_user_and_goes_to_login(): void
    {
        $this->post('/register', $this->form)
            ->assertRedirect(route('login'))
            ->assertSessionHas('status')
            ->assertSessionHas('_old_input.email', 'raka@kampus.ac.id')
            ->assertSessionMissing('_old_input.password');

        $user = User::firstWhere('email', 'raka@kampus.ac.id');
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('rahasia-test', $user->password));
        $this->assertGuest();
    }

    public function test_register_cannot_create_an_admin(): void
    {
        $this->post('/register', $this->form + ['role' => 'admin']);

        $this->assertSame('user', User::sole()->role);
    }

    public function test_register_rejects_invalid_input_in_indonesian(): void
    {
        $this->from('/register')->post('/register', [])
            ->assertRedirect('/register')
            ->assertSessionHasErrors([
                'name' => 'Nama wajib diisi.',
                'email' => 'Email wajib diisi.',
                'password' => 'Kata sandi wajib diisi.',
            ]);

        $this->post('/register', ['password' => 'pendek', 'password_confirmation' => 'pendek'] + $this->form)
            ->assertSessionHasErrors(['password' => 'Kata sandi minimal 8 karakter.']);
        $this->post('/register', ['password_confirmation' => 'berbeda'] + $this->form)
            ->assertSessionHasErrors(['password' => 'Konfirmasi kata sandi tidak sama.']);
        $this->assertSame(0, User::count());
    }

    public function test_email_must_be_unique_regardless_of_letter_case(): void
    {
        User::factory()->create(['email' => 'raka@kampus.ac.id']);

        $this->post('/register', ['email' => 'Raka@Kampus.ac.id'] + $this->form)
            ->assertSessionHasErrors(['email' => 'Email sudah terdaftar.']);
    }

    public function test_user_can_login_with_any_email_letter_case_and_logout(): void
    {
        $user = User::factory()->create(['email' => 'raka@kampus.ac.id', 'password' => 'rahasia-test']);

        $this->post('/login', ['email' => 'RAKA@kampus.ac.id', 'password' => 'rahasia-test'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_lands_on_the_admin_page(): void
    {
        $admin = User::factory()->create(['password' => 'rahasia-test'])->forceFill(['role' => 'admin']);
        $admin->save();

        $this->post('/login', ['email' => $admin->email, 'password' => 'rahasia-test'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_wrong_password_and_unknown_email_give_the_same_message(): void
    {
        User::factory()->create(['email' => 'raka@kampus.ac.id']);

        foreach (['raka@kampus.ac.id', 'tidakada@kampus.ac.id'] as $email) {
            $this->from('/login')->post('/login', ['email' => $email, 'password' => 'salah-sekali'])
                ->assertRedirect('/login')
                ->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.'])
                ->assertSessionMissing('_old_input.password');
        }
        $this->assertGuest();
    }

    public function test_login_is_blocked_after_five_failures(): void
    {
        $user = User::factory()->create(['password' => 'rahasia-test']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'salah-sekali']);
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'rahasia-test'])->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak percobaan', session('errors')->first('email'));
        $this->assertGuest();

        $this->travel(61)->seconds();
        $this->post('/login', ['email' => $user->email, 'password' => 'rahasia-test'])->assertRedirect(route('dashboard'));
    }

    public function test_email_sent_as_an_array_is_rejected(): void
    {
        $this->post('/login', ['email' => ['a'], 'password' => 'rahasia-test'])->assertSessionHasErrors('email');
        $this->post('/register', ['email' => ['a']] + $this->form)->assertSessionHasErrors('email');
    }
}
