<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\AdvertisingBoard;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Post;
use App\Models\Review;
use App\Services\BoardService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(BoardService $boardService): View
    {
        $banners = Banner::where('is_active', true)->where('position', 'hero')->orderBy('sort_order')->get();

        $categories = Category::where('is_active', true)
            ->withCount(['advertisingBoards as boards_count' => fn ($q) => $q->where('approval_status', 'approved')->where('status', '!=', 'inactive')])
            ->orderBy('sort_order')
            ->get();

        $featuredBoards = AdvertisingBoard::with(['category', 'images'])
            ->publicVisible()
            ->where('is_featured', true)
            ->latest()
            ->take(8)
            ->get();

        $latestBoards = AdvertisingBoard::with(['category', 'images'])
            ->publicVisible()
            ->latest()
            ->take(8)
            ->get();

        $mostViewedBoards = AdvertisingBoard::with(['category', 'images'])
            ->publicVisible()
            ->orderByDesc('views_count')
            ->take(4)
            ->get();

        $provinceStats = AdvertisingBoard::publicVisible()
            ->selectRaw('province, count(*) as total')
            ->groupBy('province')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        $testimonials = Review::with(['user', 'board'])
            ->where('is_approved', true)
            ->where('rating', '>=', 4)
            ->latest()
            ->take(6)
            ->get();

        $posts = Post::with('category')
            ->where('status', 'published')
            ->latest('published_at')
            ->take(3)
            ->get();

        $provinces = $boardService->getProvinces();

        return view('client.home', compact(
            'banners',
            'categories',
            'featuredBoards',
            'latestBoards',
            'mostViewedBoards',
            'provinceStats',
            'testimonials',
            'posts',
            'provinces'
        ));
    }
}
