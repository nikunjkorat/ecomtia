<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Auth\Login\Login;
use App\Http\Requests\Admin\Auth\Login\WebView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index(WebView $request)
    {

        if(Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');

    }

    public function login(Login $request)
    {

        try {

            $credentials = $request->validated();

            if (Auth::guard('admin')->attempt($credentials)) {

                $request->session()->regenerate(); // security best practice

                return response()->json([
                    'success' => true,
                    'message'  => 'Login successful.',
                    'redirect' => route('admin.dashboard'),
                ]);

            }

            // Invalid credentials (NOT validation error)

            return response()->json([
                'success' => false,
                'errors'  => [
                    'email' => ['Invalid email or password.'],
                ],
            ], 422);

        } catch (\Throwable $e) {

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again later.',
            ], 500);

        }

    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        return redirect()->route('admin.login');
    }


}
