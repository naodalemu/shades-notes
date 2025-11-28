<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function Register(Request $request)
    {
        // dd($request->all());

        $validatedData = $request->validate([
            "name" => "required|string|max:255",
            "email" => "required|email|unique:users,email",
            "password" => "required|confirmed",
        ]);

        $user = User::create($validatedData);

        Auth::login($user);

        return redirect("/dashboard");
    }

    public function Login(Request $request)
    {
        $validatedData = $request->validate([
            "email" => "required|email|exists:users,email",
            "password" => "required",
        ]);

        if (!Auth::attempt($validatedData)) {
            throw ValidationException::withMessages([
                "email" => ["The provided credentials are incorrect."]
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended("/dashboard");
    }

    public function LogOut(Request $request) {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect("/dashboard");
    }
}
