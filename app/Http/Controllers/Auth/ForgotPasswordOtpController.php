<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetOtpMail;
use App\Models\PasswordResetOtp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ForgotPasswordOtpController extends Controller
{
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendOtp(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Email này chưa tồn tại trong hệ thống.',
            ])->withInput();
        }

        PasswordResetOtp::where('email', $validated['email'])->delete();

        $otp = (string) random_int(100000, 999999);

        PasswordResetOtp::create([
            'email' => $validated['email'],
            'otp' => $otp,
            'expires_at' => now()->addMinutes(10),
        ]);

        Mail::to($validated['email'])->send(new PasswordResetOtpMail($otp, $validated['email']));

        return redirect()->route('password.otp.form', ['email' => $validated['email']])
            ->with('success', 'Mã OTP đã được gửi tới email của bạn.');
    }

    public function showOtpForm(Request $request)
    {
        $email = $request->query('email');

        if (!$email) {
            return redirect()->route('password.request');
        }

        return view('auth.verify-otp', compact('email'));
    }

    public function verifyOtp(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
        ], [
            'email.required' => 'Thiếu email.',
            'email.email' => 'Email không đúng định dạng.',
            'otp.required' => 'Vui lòng nhập mã OTP.',
            'otp.digits' => 'Mã OTP phải gồm 6 số.',
        ]);

        $record = PasswordResetOtp::where('email', $validated['email'])
            ->where('otp', $validated['otp'])
            ->latest()
            ->first();

        if (!$record) {
            return back()->withErrors([
                'otp' => 'Mã OTP không đúng.',
            ])->withInput();
        }

        if ($record->expires_at->isPast()) {
            return back()->withErrors([
                'otp' => 'Mã OTP đã hết hạn.',
            ])->withInput();
        }

        $record->update([
            'verified_at' => now(),
        ]);

        return redirect()->route('password.reset.form', [
            'email' => $validated['email'],
            'token' => $record->id . '_' . Str::random(12),
        ]);
    }

    public function showResetForm(Request $request)
    {
        $email = $request->query('email');

        if (!$email) {
            return redirect()->route('password.request');
        }

        $record = PasswordResetOtp::where('email', $email)
            ->whereNotNull('verified_at')
            ->latest()
            ->first();

        if (!$record) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Bạn cần xác minh OTP trước.']);
        }

        return view('auth.reset-password-otp', compact('email'));
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ], [
            'email.required' => 'Thiếu email.',
            'email.email' => 'Email không đúng định dạng.',
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.min' => 'Mật khẩu mới phải từ 8 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        $record = PasswordResetOtp::where('email', $validated['email'])
            ->whereNotNull('verified_at')
            ->latest()
            ->first();

        if (!$record) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Phiên đặt lại mật khẩu không hợp lệ.']);
        }

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Tài khoản không tồn tại.']);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
            'remember_token' => Str::random(60),
        ]);

        PasswordResetOtp::where('email', $validated['email'])->delete();

        return redirect()->route('login')->with('success', 'Mật khẩu đã được đặt lại thành công.');
    }

    public function resendOtp(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return redirect()->route('password.request');
        }

        PasswordResetOtp::where('email', $validated['email'])->delete();

        $otp = (string) random_int(100000, 999999);

        PasswordResetOtp::create([
            'email' => $validated['email'],
            'otp' => $otp,
            'expires_at' => now()->addMinutes(10),
        ]);

        Mail::to($validated['email'])->send(new PasswordResetOtpMail($otp, $validated['email']));

        return back()->with('success', 'Mã OTP mới đã được gửi lại.');
    }
}