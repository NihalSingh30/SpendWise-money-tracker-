<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        return view('profile', compact('user'));
    }

    public function update(Request $request)
    {
        $this->lowercaseEmail($request);

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($request->user())],
        ]);

        $request->user()->update($data);

        return redirect()->route('profile.edit')->with('status', 'Profil berhasil disimpan.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|string|current_password',
            'password' => 'required|string|min:8|max:72|confirmed',
        ]);

        $request->user()->update(['password' => $data['password']]);

        return redirect()->route('profile.edit')->with('status', 'Kata sandi berhasil diganti.');
    }
}
