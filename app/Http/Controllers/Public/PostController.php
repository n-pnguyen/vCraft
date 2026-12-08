<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\View\View;

class PostController extends Controller
{
    public function show(Post $post, PostService $service): View
    {
        return view('public.posts.show', ['post' => $service->findPublished($post)]);
    }
}
