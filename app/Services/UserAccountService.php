<?php

namespace App\Services;

use App\Models\User;
use App\Models\Workshop;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

// Quản lý tài khoản ở khu Admin (C01, docs/04 mục 8.3 bước 5–6)
class UserAccountService
{
    public function __construct(private ActivityLogger $logger) {}

    /**
     * BQL cấp tài khoản hộ: user active + workshop đã duyệt, không có giấy xác nhận.
     *
     * @return array{user: User, password: string} mật khẩu tạm, chỉ hiện 1 lần
     */
    public function createArtisan(array $data, User $admin): array
    {
        $password = Str::password(12, symbols: false);

        // GT 7.3.7: user + workshop + danh mục cùng thành công hoặc cùng hủy
        $user = DB::transaction(function () use ($data, $admin, $password) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => $password,               // cast 'hashed' băm bcrypt (GT 8.2.4)
                'role' => User::ROLE_ARTISAN,
                'status' => User::STATUS_ACTIVE,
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
                'membership_proof_path' => null,       // Admin tạo thẳng (docs/03)
                'approved_by' => $admin->id,
                'approved_at' => now(),
            ]);

            $workshop->categories()->sync($data['categories']);

            return $user;
        });

        return ['user' => $user, 'password' => $password];
    }

    // Khóa: chỉ tài khoản đang active, không tự khóa mình; ghi user_locked
    public function lock(User $target, User $admin): User
    {
        if ($target->is($admin)) {
            throw new ConflictHttpException('Bạn không thể tự khóa tài khoản của mình.');
        }

        return DB::transaction(function () use ($target, $admin) {
            $user = User::whereKey($target->id)->lockForUpdate()->firstOrFail();

            if ($user->status !== User::STATUS_ACTIVE) {
                throw new ConflictHttpException('Chỉ khóa được tài khoản đang hoạt động.');
            }

            $user->status = User::STATUS_LOCKED;
            $user->save();

            $this->logger->log('user_locked', $user, ['role' => $user->role], $admin);

            return $user;
        });
    }

    // Mở khóa: locked → active, xóa bộ đếm đăng nhập sai; ghi user_unlocked (D20)
    public function unlock(User $target, User $admin): User
    {
        return DB::transaction(function () use ($target, $admin) {
            $user = User::whereKey($target->id)->lockForUpdate()->firstOrFail();

            if ($user->status !== User::STATUS_LOCKED) {
                throw new ConflictHttpException('Tài khoản này không ở trạng thái bị khóa.');
            }

            $user->forceFill([
                'status' => User::STATUS_ACTIVE,
                'failed_logins' => 0,
                'locked_until' => null,
            ])->save();

            $this->logger->log('user_unlocked', $user, ['role' => $user->role], $admin);

            return $user;
        });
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
