<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\AdvertisingBoard;
use App\Models\Category;
use App\Repositories\BoardRepository;
use App\Services\BoardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BoardController extends Controller
{
    public function __construct(
        protected BoardRepository $boardRepository,
        protected BoardService $boardService
    ) {
    }

    public function index(Request $request)
    {
        $filters = $request->all();
        $boards = $this->boardRepository->filter($filters, 12);
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $provinces = $this->boardService->getProvinces();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('client.boards._list', compact('boards'))->render(),
                'total' => $boards->total(),
            ]);
        }

        return view('client.boards.index', compact('boards', 'categories', 'provinces', 'filters'));
    }

    public function categories(): View
    {
        $categories = Category::where('is_active', true)
            ->withCount(['advertisingBoards as boards_count' => fn ($q) => $q->where('approval_status', 'approved')->where('status', '!=', 'inactive')])
            ->orderBy('sort_order')
            ->get();

        return view('client.boards.categories', compact('categories'));
    }

    public function map(Request $request): View
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $provinces = $this->boardService->getProvinces();
        $filters = $request->all();

        return view('client.map.index', compact('categories', 'provinces', 'filters'));
    }

    public function show(string $slug): View
    {
        $board = AdvertisingBoard::with([
            'category',
            'images',
            'prices' => fn ($q) => $q->where('is_active', true)->orderBy('duration_days'),
            'seller.sellerProfile',
            'availabilities' => fn ($q) => $q->where('end_date', '>=', now()->toDateString())->orderBy('start_date'),
            'reviews.user',
            'reviews.images',
        ])
            ->where('slug', $slug)
            ->where('approval_status', 'approved')
            ->firstOrFail();

        $board->increment('views_count');

        $similarBoards = AdvertisingBoard::with(['category', 'images'])
            ->publicVisible()
            ->where('id', '!=', $board->id)
            ->where(function ($q) use ($board) {
                $q->where('category_id', $board->category_id)
                    ->orWhere('province', $board->province);
            })
            ->take(4)
            ->get();

        $isWishlisted = auth()->check() && auth()->user()->wishlist?->items()->where('board_id', $board->id)->exists();

        return view('client.boards.show', compact('board', 'similarBoards', 'isWishlisted'));
    }
}
