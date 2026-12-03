<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\BuyerRegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

// Người mua tự đăng ký, kích hoạt ngay (B06)
class BuyerRegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register-buyer');
    }

    public function store(BuyerRegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'phone' => $request->validated('phone'),
            'password' => Hash::make($request->validated('password')),   // GT 8.2.4
            'role' => User::ROLE_BUYER,
            'status' => User::STATUS_ACTIVE,
        ]);

        Auth::login($user);
        $request->session()->regenerate();   // GT 8.1.2

        return redirect()->intended(route('home'))
            ->with('status', 'Đăng ký thành công. Chào mừng bạn đến với vCraft!');
    }
}
