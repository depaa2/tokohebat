<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class LoginControllerBug extends Controller
{
    public function showForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // ❌ BUG: Query manual, password dibandingkan langsung
        $user = User::where('email', $request->email)
                    ->where('password', $request->password)
                    ->first();

        if ($user) {
            session(['user_id' => $user->id]);
            return redirect('/dashboard');
        }

        return back()->with('error', 'Login gagal!');
    }

    public function logout()
    {
        session()->forget('user_id');
        return redirect('/');
    }
}