<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Buyer\UpdateAccountSettingsRequest;
use App\Http\Requests\Buyer\UpdatePasswordRequest;
use App\Services\AccountSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AccountSettingsController extends Controller
{
    public function edit(): View
    {
        return view('buyer.settings');
    }

    public function update(UpdateAccountSettingsRequest $request, AccountSettingsService $service): RedirectResponse
    {
        $service->update($request->user(), $request->validated());

        return redirect()->route('buyer.settings.edit')->with('status', 'Đã cập nhật thông tin tài khoản.');
    }
    public function updatePassword(UpdatePasswordRequest $request, AccountSettingsService $service): RedirectResponse
    {
        $service->updatePassword($request->user(), $request->validated('password'));

        return redirect()->route('buyer.settings.edit')->with('password_status', 'Đã đổi mật khẩu thành công.');
    }
}
