<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class RegisterControllerBug extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // ❌ BUG: Password PLAINTEXT!
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password  // LANGSUNG, TIDAK DI-HASH!
        ]);

        session(['user_id' => $user->id]);

        return redirect('/dashboard')->with('success', 'Registrasi berhasil!');
    }
}