<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Show Register
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Register User
    public function register(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6|confirmed',
        'role_id' => 'required|exists:roles,id'
    ]);


    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
       'role_id' => $request->role_id,
    ]);

    return redirect()->route('login')->with('success', 'Registered Successfully');
}
    // Show Login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Login
    public function login(Request $request)
    {
        if (Auth::attempt($request->only('email', 'password'))) {

    $user = Auth::user();

    if ($user->role->name === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('home');
}}

    // Logout
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}