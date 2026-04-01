<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi inputan yang masuk dari form register.blade.php
        $request->validate([
            'Username' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'NamaLengkap' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'Alamat' => ['required', 'string'],
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
        ]);

        // 2. Simpan data ke database tabel users
        $user = User::create([
            'Username' => $request->Username,
            'NamaLengkap' => $request->NamaLengkap,
            'email' => $request->email,
            'Alamat' => $request->Alamat,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => 'peminjam', // Setiap pendaftar baru otomatis menjadi peminjam
        ]);

        event(new \Illuminate\Auth\Events\Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
