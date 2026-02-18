<?php

namespace App\Http\Controllers\Auth;

use App\Models\Setting;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    private $settings;

    public function __construct()
    {
        $this->settings = Setting::first();
    }


    //show login form
    public function showLoginForm()
    {
        $data['webName'] = $this->settings->title;
        $data['infos'] = $this->settings;
        $data['pageTitle'] = "Login";
        return view('auth.login', $data);
    }


    //log user in
    public function login(Request $request)
    {
        // Validate the request
        $request->validate([
            'phone' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('phone', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();
            return redirect()->route(
                $user->role === 'admin' ? 'admin.dashboard' : 'user.dashboard'
            );
        }

        return back()->withErrors([
            'phone' => 'Invalid credentials'
        ])->withInput($request->only('phone'));
    }


    //logout user
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.form');
    }
}
