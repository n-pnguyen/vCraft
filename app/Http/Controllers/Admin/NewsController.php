<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreNewsRequest;
use App\Http\Requests\Admin\UpdateNewsRequest;
use App\Models\News;
use App\Services\NewsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// CRUD tin tức cộng đồng (C02, C03). Resource bỏ show: xem tin ở trang công khai news.show (D18, D26)
class NewsController extends Controller
{
    public const STATUS_FILTERS = [
        'da-cong-bo' => 'Đã công bố',
        'nhap' => 'Bản nháp',
    ];

    public function __construct(private NewsService $news) {}

    public function index(Request $request): View
    {
        $category = $request->query('chuyen-muc');
        $status = $request->query('trang-thai');
        $keyword = trim((string) $request->query('q'));

        // Giá trị lọc lạ thì bỏ qua; LIKE dùng tham số ràng buộc
        $items = News::query()
            ->with(['images', 'author:id,name'])
            ->when(isset(News::CATEGORY_LABELS[$category]), fn ($q) => $q->where('category', $category))
            ->when($status === 'da-cong-bo', fn ($q) => $q->whereNotNull('published_at'))
            ->when($status === 'nhap', fn ($q) => $q->whereNull('published_at'))
            ->when($keyword !== '', fn ($q) => $q->where('title', 'like', "%{$keyword}%"))
            ->latest()
            ->paginate(24)
            ->withQueryString();

        return view('admin.news.index', [
            'items' => $items,
            'filters' => ['category' => $category, 'status' => $status, 'q' => $keyword],
            'categoryLabels' => News::CATEGORY_LABELS,
            'statusFilters' => self::STATUS_FILTERS,
        ]);
    }

    public function create(): View
    {
        return view('admin.news.create', [
            'news' => new News(['category' => News::CATEGORY_GIA_NGUYEN_LIEU]),
            'categoryLabels' => News::CATEGORY_LABELS,
        ]);
    }

    // Post–Redirect–Get
    public function store(StoreNewsRequest $request): RedirectResponse
    {
        $news = $this->news->create($request->user(), $request->validated());

        return redirect()->route('admin.news.index')->with('status', "Đã tạo tin \"{$news->title}\".");
    }

    public function edit(News $news): View
    {
        $news->load('images');

        return view('admin.news.edit', [
            'news' => $news,
            'categoryLabels' => News::CATEGORY_LABELS,
        ]);
    }

    public function update(UpdateNewsRequest $request, News $news): RedirectResponse
    {
        $this->news->update($news, $request->validated());

        return redirect()->route('admin.news.index')->with('status', "Đã cập nhật tin \"{$news->title}\".");
    }

    public function destroy(News $news): RedirectResponse
    {
        $title = $news->title;
        $this->news->delete($news);

        return redirect()->route('admin.news.index')->with('status', "Đã xóa tin \"{$title}\".");
    }
}
