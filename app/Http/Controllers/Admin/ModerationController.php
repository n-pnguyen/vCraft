<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductionLot;
use App\Services\ModerationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModerationController extends Controller
{
    public function __construct(private readonly ModerationService $moderation) {}

    public function index(Request $request): View
    {
        $type = $request->query('type', 'san-pham');
        abort_unless(in_array($type, ['san-pham', 'lo'], true), 404);
        $keyword = trim((string) $request->query('q', ''));
        $query = ($type === 'lo' ? ProductionLot::query() : Product::query())->with('workshop');
        if ($keyword !== '') {
            $query->where(function ($query) use ($keyword, $type) {
                $query->where('name', 'like', "%{$keyword}%");
                if ($type === 'lo') {
                    $query->orWhere('code', 'like', "%{$keyword}%");
                } else {
                    $query->orWhere('slug', 'like', "%{$keyword}%");
                }
            });
        }
        return view('admin.moderation.index', ['items' => $query->latest()->paginate(24)->withQueryString(), 'type' => $type, 'keyword' => $keyword]);
    }

    public function hide(string $type, int $id): RedirectResponse
    {
        $this->moderation->change($type, $id, true);
        return back()->with('status', 'Đã ẩn nội dung.');
    }

    public function unhide(string $type, int $id): RedirectResponse
    {
        $this->moderation->change($type, $id, false);
        return back()->with('status', 'Đã hiện nội dung.');
    }
}
