<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAccountRequest;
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
}
