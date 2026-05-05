<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function __construct(private ApiService $api) {}

    public function showLogin()
    {
        // dd('showLogin reached');
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $result = $this->api->post('auth/login', $request->only('email', 'password'));

        if ($result['status'] === 200 && $result['body']['status']) {
            Session::put('jwt_token', $result['body']['data']['token']);
            Session::put('user', $result['body']['data']['user']);
            return redirect()->route('dashboard')->with('success', 'Welcome back!');
        }

        $errorMessage = $result['body']['message'] ?? 'Login gagal.';
        return back()->withErrors(['email' => $errorMessage])->withInput();
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email',
            'password'              => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required',
        ]);

        $result = $this->api->post('auth/register', $request->only(
            'name',
            'email',
            'password',
            'password_confirmation'
        ));

        if (in_array($result['status'], [200, 201]) && $result['body']['status']) {
            Session::put('jwt_token', $result['body']['data']['token']);
            Session::put('user', $result['body']['data']['user']);
            return redirect()->route('dashboard')->with('success', 'Akun berhasil dibuat!');
        }

        $errors = $result['body']['errors'] ?? [];
        $message = $result['body']['message'] ?? 'Registrasi gagal.';
        return back()->withErrors($errors ?: ['email' => $message])->withInput();
    }

    public function logout(Request $request)
    {
        $this->api->post('auth/logout');
        Session::flush();
        return redirect()->route('login')->with('success', 'Anda berhasil logout.');
    }
}
