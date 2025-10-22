<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\WelcomeUser;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\ResetPasswordLink;
use App\Mail\LoginNotificationMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\PasswordResetSuccessMail;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    // =========================
    // SHOW VIEWS
    // =========================
    public function showLoginForm()
    {
        return view('auths.Login');
    }

    public function showRegisterForm()
    {
        return view('auths.Register');
    }

    public function showForgotPasswordForm()
    {
        return view('auths.ForgotPassword');
    }

    public function showResetPasswordForm($token, Request $request)
    {
         return view('auths.ResetPassword', [
        'token' => $token,
        'email' => $request->query('email'),
        ]);
    }

    // =========================
    // REGISTER (Form)
    // =========================

    public function register(Request $request)
    {


        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);


        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // dd($request->all());

        // ✅ Send welcome email via Mailable
        Mail::to($user->email)->send(new WelcomeUser($user->name));

        return redirect()->route('login.form')->with('success', 'Account created successfully! Please login.');
    }

    // =========================
    // LOGIN (Form)
    // =========================
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();
            $loginTime = now()->format('l, F j, Y \a\t g:i A');

            // ✅ Send login notification email
            Mail::to($user->email)->send(new LoginNotificationMail($user->name, $loginTime));

            return redirect()->route('dashboard')->with('success', 'Welcome back!');
        }

        return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
    }

    // =========================
    // FORGOT PASSWORD (Form)
    // =========================
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'We can’t find a user with that email address.']);
        }

        // Generate token
        $token = Password::createToken($user);

        // Create reset link
        $resetUrl = url("/reset-password/{$token}?email={$user->email}");

        // Send custom reset link email
        Mail::to($user->email)->send(new ResetPasswordLink($user->name, $resetUrl));

        return back()->with('success', 'Password reset link sent to your email!');
    }


    // =========================
    // RESET PASSWORD (Form)
    // =========================

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();

                // ✅ Send confirmation email
                $resetTime = now()->format('l, F j, Y \a\t g:i A');
                Mail::to($user->email)->send(new PasswordResetSuccessMail($user->name, $resetTime));
            }
        );

        return $status == Password::PASSWORD_RESET
            ? redirect()->route('login.form')->with('success', 'Password reset successful! You can now log in.')
            : back()->withErrors(['email' => [__($status)]]);
    }





    public function logout(Request $request)
    {

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success', 'Logged out successfully.');

    }



}
