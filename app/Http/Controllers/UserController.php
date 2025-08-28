<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function prosesData(request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Email tidak valid',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter'
        ]);

        $checkLogin = [
            'email' => $request->email,
            'password' => $request->password
        ];

        if (Auth::attempt($checkLogin)) {
            $role = Auth::user()->role;
            if ($role == 'admin') {
                return redirect()->route('admin.dashboard');
            } else if ($role == 'kasir') {
                return redirect()->route('kasir.dashboard');
            } else if ($role == 'owner') {
                return redirect()->route('owner.dashboard');
            }
        } else {
            return redirect()->back()->with('error', 'Email atau Password salah');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('index')->with('success', 'Anda telah berhasil logout');
    }
}
