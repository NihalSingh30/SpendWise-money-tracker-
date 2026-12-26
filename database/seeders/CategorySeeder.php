<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $expenses = ['Makanan', 'Transportasi', 'Pendidikan', 'Hiburan', 'Belanja', 'Tagihan', 'Kesehatan', 'Lainnya'];
        $incomes = ['Uang Saku', 'Penghasilan', 'Bonus/Hadiah', 'Lainnya'];

        // firstOrCreate: aman dijalankan ulang tanpa menimpa perubahan admin.
        foreach ($expenses as $name) {
            Category::firstOrCreate(
                ['name' => $name, 'type' => 'expense', 'user_id' => null],
                ['is_fixed' => $name === 'Tagihan'],
            );
        }

        foreach ($incomes as $name) {
            Category::firstOrCreate(['name' => $name, 'type' => 'income', 'user_id' => null]);
        }
    }
}
