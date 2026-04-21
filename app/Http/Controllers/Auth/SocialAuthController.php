<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function redirectGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle()
    {
        $googleUser = Socialite::driver('google')->user();

        // Tìm user theo email
        $user = User::where('email', $googleUser->getEmail())->first();

        // Nếu chưa có thì tạo mới
        if (!$user) {
            $user = User::create([
                'full_name' => $googleUser->getName() ?? 'Google User',
                'email' => $googleUser->getEmail(),
                'phone_number' => null,
                'password' => Hash::make(Str::random(16)),
            ]);
        }

        // Đăng nhập
        Auth::login($user, true);

        return redirect()->route('dashboard');
    }
}