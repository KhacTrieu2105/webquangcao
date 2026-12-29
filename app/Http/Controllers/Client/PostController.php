<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $categories = PostCategory::withCount('posts')->get();
        $featuredPosts = Post::where('status', 'published')->where('is_featured', true)->latest('published_at')->take(3)->get();

        $posts = Post::with(['category', 'author'])
            ->where('status', 'published')
            ->when($request->q, fn ($q) => $q->where('title', 'like', '%' . $request->q . '%'))
            ->when($request->category, fn ($q) => $q->whereHas('category', fn ($cq) => $cq->where('slug', $request->category)))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('client.posts.index', compact('posts', 'categories', 'featuredPosts'));
    }

    public function show(string $slug): View
    {
        $post = Post::with(['category', 'author'])->where('slug', $slug)->where('status', 'published')->firstOrFail();
        $post->increment('views_count');

        $relatedPosts = Post::where('status', 'published')
            ->where('id', '!=', $post->id)
            ->where('post_category_id', $post->post_category_id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('client.posts.show', compact('post', 'relatedPosts'));
    }
}
