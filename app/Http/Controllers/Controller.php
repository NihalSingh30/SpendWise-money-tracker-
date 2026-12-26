<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    // PostgreSQL membedakan huruf besar dan kecil, jadi email selalu disimpan dengan huruf kecil.
    protected function lowercaseEmail(Request $request): void
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => mb_strtolower($request->input('email'))]);
        }
    }

    // Form menampilkan "25.000", sedangkan database menyimpan 25000.
    protected function plainAmount(Request $request, string $field = 'amount'): void
    {
        $amount = $request->input($field);

        if (is_string($amount) && preg_match('/^\d{1,3}(\.\d{3})+$/', $amount)) {
            $request->merge([$field => str_replace('.', '', $amount)]);
        }
    }
}
