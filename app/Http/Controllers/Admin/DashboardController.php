<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\StatsRepository;
use Illuminate\View\View;

// Dashboard quản trị (C06): số liệu lấy từ StatsRepository (PDO, GT 7.3)
class DashboardController extends Controller
{
    public function index(StatsRepository $stats): View
    {
        $failedLogins = $stats->failedLoginsLast24h();

        return view('admin.dashboard', [
            'workshops' => $stats->workshopsByStatus(),
            'quotes' => $stats->quotesByStatus(),
            'products' => $stats->productsByCategory(),
            'failedLogins' => $failedLogins,
            // Cảnh báo quản trị viên khi đăng nhập sai bất thường (GT 8.2.3)
            'loginAlert' => $failedLogins > StatsRepository::FAILED_LOGIN_ALERT,
            'alertThreshold' => StatsRepository::FAILED_LOGIN_ALERT,
        ]);
    }
}
