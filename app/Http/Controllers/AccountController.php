<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAccountRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Services\AccountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function edit(): View { return view('account.edit'); }

    public function update(UpdateAccountRequest $request, AccountService $service): RedirectResponse
    {
        $service->update($request->user(), $request->validated());
        return redirect()->route('account.edit')->with('status', 'Đã cập nhật thông tin tài khoản.');
    }

    public function updatePassword(UpdatePasswordRequest $request, AccountService $service): RedirectResponse
    {
        $service->updatePassword($request->user(), $request->validated('password'));

        return redirect()->route('account.edit')->with('status', 'Đã đổi mật khẩu.');
    }
}
