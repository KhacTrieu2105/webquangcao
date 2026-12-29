<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\AdvertisingBoard;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Wishlist;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function profile(): View
    {
        $user = Auth::user();
        return view('client.account.profile', compact('user'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'province' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);
        return back()->with('success', 'Cập nhật hồ sơ thành công.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        Auth::user()->update(['password' => Hash::make($request->password)]);
        return back()->with('success', 'Đổi mật khẩu thành công.');
    }

    public function orders(): View
    {
        $orders = Order::with('items.board')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('client.account.orders', compact('orders'));
    }

    public function showOrder(Order $order): View
    {
        $this->authorize('view', $order);
        $order->load(['items.board.images', 'payments']);

        return view('client.account.order-detail', compact('order'));
    }

    public function cancelOrder(Request $request, Order $order, OrderService $orderService): RedirectResponse
    {
        $this->authorize('cancel', $order);
        $orderService->cancelOrder($order, $request->input('reason', 'Khách hàng yêu cầu hủy đơn'));

        return back()->with('success', 'Đã hủy đơn hàng và giải phóng lịch đặt vị trí.');
    }

    public function payments(): View
    {
        $payments = Payment::with('order')
            ->whereHas('order', fn ($q) => $q->where('user_id', Auth::id()))
            ->latest()
            ->paginate(15);

        return view('client.account.payments', compact('payments'));
    }

    public function wishlist(): View
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => Auth::id()]);
        $items = $wishlist->items()->with('board.category', 'board.images')->latest()->paginate(12);

        return view('client.account.wishlist', compact('items'));
    }

    public function toggleWishlist(Request $request, AdvertisingBoard $board)
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => Auth::id()]);
        $existing = $wishlist->items()->where('board_id', $board->id)->first();

        if ($existing) {
            $existing->delete();
            $added = false;
        } else {
            $wishlist->items()->create(['board_id' => $board->id]);
            $added = true;
        }

        if ($request->expectsJson()) {
            return response()->json([
                'added' => $added,
                'message' => $added ? 'Đã thêm vào danh sách yêu thích.' : 'Đã bỏ khỏi danh sách yêu thích.',
            ]);
        }

        return back()->with('success', $added ? 'Đã thêm vào yêu thích.' : 'Đã xóa khỏi yêu thích.');
    }

    public function storeReview(Request $request, AdvertisingBoard $board): RedirectResponse
    {
        $data = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:5', 'max:2000'],
            'images.*' => ['nullable', 'image', 'max:2048'],
        ]);

        $order = Order::where('id', $data['order_id'])
            ->where('user_id', Auth::id())
            ->where('order_status', 'completed')
            ->whereHas('items', fn ($q) => $q->where('board_id', $board->id))
            ->first();

        if (!$order) {
            return back()->with('error', 'Bạn chỉ có thể đánh giá sau khi đơn hàng đã hoàn thành.');
        }

        $exists = Review::where('order_id', $order->id)
            ->where('board_id', $board->id)
            ->where('user_id', Auth::id())
            ->exists();

        if ($exists) {
            return back()->with('error', 'Bạn đã đánh giá vị trí này cho đơn hàng trên.');
        }

        $review = Review::create([
            'board_id' => $board->id,
            'user_id' => Auth::id(),
            'order_id' => $order->id,
            'rating' => $data['rating'],
            'comment' => $data['comment'],
            'is_approved' => true,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $review->images()->create(['image_path' => $file->store('reviews', 'public')]);
            }
        }

        return back()->with('success', 'Cảm ơn bạn đã gửi đánh giá!');
    }

    public function notifications(): View
    {
        $notifications = Auth::user()->notifications()->paginate(15);
        Auth::user()->unreadNotifications->markAsRead();

        return view('client.account.notifications', compact('notifications'));
    }
}
