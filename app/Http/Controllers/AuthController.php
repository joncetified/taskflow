<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Auth\Events\Registered;

class AuthController extends Controller
{
    protected function shouldValidateCaptcha(Request $request): bool
    {
        if (app()->environment(['local', 'testing'])) {
            return false;
        }

        return !($request->has('g-recaptcha-response') && !empty($request->input('g-recaptcha-response')));
    }

    public function showLogin()
    {
        $num1 = rand(1, 9);
        $num2 = rand(1, 9);
        session(['captcha_answer' => $num1 + $num2]);
        $math_captcha = "$num1 + $num2 = ?";

        return view('auth.login', compact('math_captcha'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if ($this->shouldValidateCaptcha($request)) {
            $request->validate(['captcha' => 'required|numeric']);
            if ($request->captcha != session('captcha_answer')) {
                throw ValidationException::withMessages(['captcha' => 'Jawaban captcha (matematika) salah.']);
            }
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        throw ValidationException::withMessages([
            'email' => 'Kredensial yang diberikan tidak cocok dengan data kami.',
        ]);
    }

    public function showRegister()
    {
        $num1 = rand(1, 9);
        $num2 = rand(1, 9);
        session(['captcha_answer' => $num1 + $num2]);
        $math_captcha = "$num1 + $num2 = ?";

        return view('auth.register', compact('math_captcha'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if ($this->shouldValidateCaptcha($request)) {
            $request->validate(['captcha' => 'required|numeric']);
            if ($request->captcha != session('captcha_answer')) {
                return back()->withInput()->withErrors(['captcha' => 'Jawaban captcha (matematika) salah.']);
            }
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user', // Default role
        ]);

        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function showVerifyNotice()
    {
        return view('auth.verify-email');
    }

    public function verifyEmail(EmailVerificationRequest $request)
    {
        $request->fulfill();
        return redirect()->intended('/');
    }

    public function resendVerification(Request $request)
    {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('message', 'Tautan verifikasi telah dikirim ke email Anda!');
    }
}
