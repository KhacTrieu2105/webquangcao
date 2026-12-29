<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\AdvertisingBoard;
use App\Models\OrderItem;
use App\Models\Review;
use App\Models\Role;
use App\Models\SellerProfile;
use App\Models\SellerTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SellerDashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $totalBoards = AdvertisingBoard::where('seller_id', $user->id)->count();
        $approvedBoards = AdvertisingBoard::where('seller_id', $user->id)->where('approval_status', 'approved')->count();
        $totalViews = AdvertisingBoard::where('seller_id', $user->id)->sum('views_count');
        $totalOrders = OrderItem::where('seller_id', $user->id)->count();
        $pendingOrders = OrderItem::where('seller_id', $user->id)->where('item_status', 'pending')->count();
        $totalRevenue = SellerTransaction::where('seller_id', $user->id)->where('type', 'earning')->where('status', 'completed')->sum('amount');

        $recentOrders = OrderItem::with(['order.user', 'board'])
            ->where('seller_id', $user->id)
            ->latest()
            ->take(8)
            ->get();

        $monthlyRevenue = SellerTransaction::where('seller_id', $user->id)
            ->where('type', 'earning')
            ->where('status', 'completed')
            ->where('created_at', '>=', now()->subMonths(6))
            ->orderBy('created_at')
            ->get(['created_at', 'amount'])
            ->groupBy(fn ($tx) => $tx->created_at->format('Y-m'))
            ->map(fn ($group) => $group->sum('amount'));

        return view('seller.dashboard', compact(
            'totalBoards',
            'approvedBoards',
            'totalViews',
            'totalOrders',
            'pendingOrders',
            'totalRevenue',
            'recentOrders',
            'monthlyRevenue'
        ));
    }

    public function profile(): View
    {
        $user = Auth::user();
        $profile = $user->sellerProfile;
        return view('seller.profile', compact('user', 'profile'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'tax_code' => ['nullable', 'string', 'max:50'],
            'representative_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'bank_name' => ['nullable', 'string', 'max:100'],
            'bank_account_number' => ['nullable', 'string', 'max:50'],
            'bank_account_name' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('sellers', 'public');
        }

        SellerProfile::updateOrCreate(['user_id' => $user->id], $data);

        if ($user->hasRole('customer')) {
            $sellerRole = Role::where('slug', 'seller')->first();
            if ($sellerRole) {
                $user->update(['role_id' => $sellerRole->id]);
            }
        }

        return back()->with('success', 'Đã lưu thông tin đối tác bán hàng.');
    }

    public function revenue(): View
    {
        $user = Auth::user();
        $transactions = SellerTransaction::with('order')
            ->where('seller_id', $user->id)
            ->latest()
            ->paginate(15);

        $totalEarning = SellerTransaction::where('seller_id', $user->id)->where('type', 'earning')->sum('amount');
        $totalPayout = SellerTransaction::where('seller_id', $user->id)->where('type', 'payout')->sum('amount');

        return view('seller.revenue', compact('transactions', 'totalEarning', 'totalPayout'));
    }

    public function reviews(): View
    {
        $reviews = Review::with(['board', 'user'])
            ->whereHas('board', fn ($q) => $q->where('seller_id', Auth::id()))
            ->latest()
            ->paginate(15);

        return view('seller.reviews', compact('reviews'));
    }

    public function replyReview(Request $request, Review $review): RedirectResponse
    {
        if ($review->board->seller_id !== Auth::id()) {
            abort(403);
        }
        $request->validate(['seller_reply' => ['required', 'string', 'max:1000']]);
        $review->update([
            'seller_reply' => $request->seller_reply,
            'replied_at' => now(),
        ]);

        return back()->with('success', 'Đã gửi phản hồi đánh giá.');
    }
}
