<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Auth\Register\Register;
use App\Http\Requests\Admin\Auth\Register\WebView;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function index(WebView $request)
    {

        if(Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.register');

    }

    public function register(Register $request)
    {

        try {

            $requestData = $request->validated();

            $admin = Admin::create([
                'name' => $requestData['name'],
                'email' => $requestData['email'],
                'password' => Hash::make($requestData['password']),
            ]);

            Auth::guard('admin')->login($admin);

            return response()->json([
                'success' => true,
                'message'  => 'Registration successful.',
                'redirect' => route('admin.dashboard'),
            ]);

        } catch (\Throwable $e) {

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again later.',
            ], 500);

        }
    }
}
