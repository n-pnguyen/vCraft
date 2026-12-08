<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Artisan\StorePostRequest;
use App\Http\Requests\Artisan\UpdatePostRequest;
use App\Models\Post;
use App\Models\Workshop;
use App\Services\PostService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = $this->workshop($request)->posts()
            ->with(['images' => fn ($query) => $query->orderBy('sort_order')->limit(1)])
            ->latest()
            ->paginate(24);

        return view('artisan.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('artisan.posts.create');
    }

    public function store(StorePostRequest $request, PostService $service): RedirectResponse
    {
        $post = $service->create($this->workshop($request), $request->validated());

        return to_route('artisan.posts.edit', $post)
            ->with('success', 'Đã tạo bài viết. Bạn có thể tải ảnh minh họa lên.');
    }

    public function edit(Request $request, Post $post): View
    {
        $this->authorizeOwner($request, $post);

        return view('artisan.posts.edit', ['post' => $post->load('images')]);
    }

    public function update(UpdatePostRequest $request, Post $post, PostService $service): RedirectResponse
    {
        $this->authorizeOwner($request, $post);
        $service->update($post, $request->validated());

        return to_route('artisan.posts.edit', $post)->with('success', 'Đã cập nhật bài viết.');
    }

    public function destroy(Request $request, Post $post, PostService $service): RedirectResponse
    {
        $this->authorizeOwner($request, $post);
        $service->delete($post);

        return to_route('artisan.posts.index')->with('success', 'Đã xóa bài viết.');
    }

    private function workshop(Request $request): Workshop
    {
        return $request->user()->workshop()->firstOrFail();
    }

    private function authorizeOwner(Request $request, Post $post): void
    {
        abort_unless($post->workshop_id === $this->workshop($request)->id, 403);
    }
}
