<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ActivityLogFilterRequest;
use App\Models\ActivityLog;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

// Nhật ký hoạt động (C06, GT 8.2.3): lọc theo hành động và khoảng ngày, phân trang 24
class ActivityLogController extends Controller
{
    public function index(ActivityLogFilterRequest $request): View
    {
        $filters = [
            'action' => $request->validated('hanh-dong'),
            'from' => $request->validated('tu-ngay'),
            'to' => $request->validated('den-ngay'),
        ];

        // Ngày theo múi giờ app (Asia/Ho_Chi_Minh), cùng múi giờ lúc ghi created_at.
        // "Đến ngày" tính hết cả ngày: created_at < (đến ngày + 1) 00:00
        $logs = ActivityLog::query()
            ->with('user:id,name,email,role')
            ->when($filters['action'], fn ($q, $action) => $q->where('action', $action))
            ->when($filters['from'], fn ($q, $from) => $q->where('created_at', '>=', Carbon::parse($from)->startOfDay()))
            ->when($filters['to'], fn ($q, $to) => $q->where('created_at', '<', Carbon::parse($to)->addDay()->startOfDay()))
            ->latest('created_at')
            ->latest('id')
            ->paginate(24)
            ->withQueryString();

        return view('admin.logs.index', [
            'logs' => $logs,
            'filters' => $filters,
            'actionLabels' => ActivityLog::ACTIONS,
        ]);
    }
}
