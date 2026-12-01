<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{   

    /*================== REGISTER ====================*/
    public function registerForm(){
        return view('auth.register');
    }

    public function register(Request $request){
        $request->validate([
            'name' => 'required|string|min:3',
            'email' => 'required|email|',
            'password' => 'required|string',
            'role' => 'required'
        ]);

        try {
            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role
            ]);

            return redirect()->route('loginForm')
                            ->with('success', 'Register Successfully')
                            ->with('email', $request->email)
                            ->with('password', $request->password);
                            
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /*================== LOGIN ====================*/
    public function loginForm(){
        return view('auth.login');
    }
    public function login(Request $request){
        $credentail = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentail)) {
            $request->session()->regenerate();
            $user = Auth::user();

            return redirect()->intended(
                $user->role === 'admin' ? route('admin.dashboard') : route('client.index')
            );
        }
    }

    /*================== LOGOUT ====================*/
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('loginForm');
    }
}
