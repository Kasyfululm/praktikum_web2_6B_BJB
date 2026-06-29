<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginView()
    {
        return view('welcome');
    }

    public function loginStore(Request $request)
    {
        $credentials = $request->only('username', 'password');

        if (auth()->attempt($credentials)) {
            return redirect()->route('home');
        }

        return redirect()->back()->with(
            'error','Username atau Password salah!'
        );
    }

    public function registerView()
    {
        return view('register');
    }

    public function registerStore(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required',
            'password' => 'required',
        ]);

        \App\Models\User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('auth.loginView')->with('success','Registrasi berhasil! Silakan login.');
    }

    public function Logout(Request $request)
    {
        auth()->logout();

        return redirect()->route('auth.loginView')->with('success','Logout berhasil!');
    }
}
