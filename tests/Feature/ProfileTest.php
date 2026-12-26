<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_the_profile(): void
    {
        $this->get('/profile')->assertRedirect(route('login'));
        $this->put('/profile', [])->assertRedirect(route('login'));
    }

    public function test_user_can_change_name_and_email_but_not_role(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/profile')->assertOk()->assertSee($user->email)
            ->assertSee('Bergabung sejak '.$user->created_at->translatedFormat('j F Y'))
            ->assertSee('Keluar dari akun')
            ->assertSee('data-theme-toggle', false)
            ->assertSee('images/logo.png', false);
        $this->put('/profile', ['name' => 'Nama Baru', 'email' => 'Baru@kampus.ac.id', 'role' => 'admin'])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('status');

        $user->refresh();
        $this->assertSame(['Nama Baru', 'baru@kampus.ac.id', 'user'], [$user->name, $user->email, $user->role]);
    }

    public function test_email_can_stay_the_same_but_not_match_another_account(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($user)->put('/profile', ['name' => 'Raka', 'email' => $user->email])->assertSessionHasNoErrors();
        $this->put('/profile', ['name' => 'Raka', 'email' => $other->email])->assertSessionHasErrors('email');
    }

    public function test_password_change_needs_the_current_password(): void
    {
        $user = User::factory()->create(['password' => 'rahasia-lama']);
        $form = ['password' => 'rahasia-baru', 'password_confirmation' => 'rahasia-baru'];

        $this->actingAs($user)->put('/profile/password', $form + ['current_password' => 'salah'])
            ->assertSessionHasErrors(['current_password' => 'Kata sandi saat ini salah.']);
        $this->assertTrue(Hash::check('rahasia-lama', $user->fresh()->password));

        $this->put('/profile/password', $form + ['current_password' => 'rahasia-lama'])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('rahasia-baru', $user->fresh()->password));
    }
}
