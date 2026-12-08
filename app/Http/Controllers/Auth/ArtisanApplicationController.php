<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ArtisanApplicationRequest;
use App\Models\Category;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

// Đơn đăng ký hộ sản xuất: tạo user pending + workshop chờ duyệt (A08, docs/04 mục 8.3)
class ArtisanApplicationController extends Controller
{
    public function create(): View
    {
        return view('auth.register-artisan', [
            'categories' => Category::orderBy('sort_order')->get(['id', 'name']),
            'openingTimes' => ArtisanApplicationRequest::openingTimes(),
            'openingDays' => ArtisanApplicationRequest::OPENING_DAYS,
        ]);
    }

    public function store(ArtisanApplicationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $proofPath = null;

        try {
            // GT 7.3.7: user + workshop + tệp giấy xác nhận cùng thành công hoặc cùng hủy
            DB::transaction(function () use ($data, $request, &$proofPath) {
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'password' => Hash::make($data['password']),   // GT 8.2.4
                    'role' => User::ROLE_ARTISAN,
                    'status' => User::STATUS_PENDING,
                ]);

                $workshop = $user->workshop()->create([
                    'name' => $data['workshop_name'],
                    'slug' => $this->uniqueSlug($data['workshop_name']),
                    'owner_name' => $data['name'],
                    'style' => $data['style'],
                    'short_intro' => $data['short_intro'],
                    'family_history' => $data['family_history'],
                    'founded_year' => $data['founded_year'] ?? null,
                    'generations' => $data['generations'] ?? null,
                    'address' => $data['address'],
                    'opening_hours' => $data['opening_hours'] ?? null,
                    'latitude' => $data['latitude'],
                    'longitude' => $data['longitude'],
                ]);

                $workshop->categories()->sync($data['categories']);

                // D16: giấy tờ cá nhân lưu disk local (storage/app/private/proofs/...), không qua ImageService
                $proofPath = $request->file('membership_proof')->store("proofs/{$workshop->id}", 'local');
                if ($proofPath === false) {
                    throw new \RuntimeException('Không lưu được ảnh giấy xác nhận.');
                }
                $workshop->update(['membership_proof_path' => $proofPath]);
            });
        } catch (Throwable $e) {
            // Giao tác lỗi: xóa tệp đã lưu để không còn tệp mồ côi
            if ($proofPath) {
                Storage::disk('local')->delete($proofPath);
            }
            report($e);

            return back()->withInput($request->except('password', 'password_confirmation', 'membership_proof'))
                ->withErrors(['form' => 'Không gửi được đơn đăng ký, vui lòng thử lại.']);
        }

        return redirect()->route('login')
            ->with('status', 'Đã gửi đơn đăng ký. Tài khoản đang chờ Ban quản lý duyệt.');
    }

    // Slug duy nhất: lo-gom-co-ba-xoan, lo-gom-co-ba-xoan-2, ...
    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'ho-san-xuat';
        $slug = $base;
        $i = 2;

        while (Workshop::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
