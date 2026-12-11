<?php

namespace App\Http\Controllers;
 use App\Models\User;
 use Illuminate\Http\Request;
 use Illuminate\Support\Facades\Auth;
 class AuthController extends Controller {
     public function showLogin() { return view('auth.login'); }
     public function showRegister() { return view('auth.register'); }
     public function login(Request $request) {
         $input = $request->validate(['email' => ['required','email'], 'password' => ['required','string']]);
         if (!Auth::attempt($input)) {
             return back()->withErrors(['email' => 'Email or password is incorrect.'])->onlyInput('email');
         }
         $request->session()->regenerate();
         return to_route('courses.index');
     }
     public function register(Request $request) {
         $input = $request->validate([
             'name' => ['required','string','max:255'],
             'email' => ['required','email','max:255','unique:users,email'],
             'password' => ['required','string','min:8','confirmed'],
         ]);
         $account = new User($input);
         $account->role = 'user';
         $account->save();
         Auth::login($account);
         $request->session()->regenerate();
         return to_route('courses.index');
     }
     public function logout(Request $request) {
         Auth::logout();
         $request->session()->invalidate();
         $request->session()->regenerateToken();
         return to_route('login');
     }
 }
