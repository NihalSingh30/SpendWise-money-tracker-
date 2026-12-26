<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = config('spendwise.admin');

        if (! $admin['email'] || strlen((string) $admin['password']) < 8) {
            $this->command?->warn('Akun admin dilewati: isi ADMIN_EMAIL dan ADMIN_PASSWORD (minimal 8 karakter) di .env.');

            return;
        }

        $user = User::firstOrNew(['email' => mb_strtolower($admin['email'])]);

        if ($user->exists) {
            return;
        }

        $user->name = $admin['name'];
        $user->password = $admin['password'];
        $user->role = 'admin';
        $user->save();
    }
}
