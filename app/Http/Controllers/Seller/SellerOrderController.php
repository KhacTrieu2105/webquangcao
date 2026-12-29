<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\AdvertisingAvailability;
use App\Models\OrderItem;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SellerOrderController extends Controller
{
    public function index(): View
    {
        $items = OrderItem::with(['order.user', 'board'])
            ->where('seller_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('seller.orders.index', compact('items'));
    }

    public function confirm(OrderItem $item, OrderService $orderService): RedirectResponse
    {
        if ($item->seller_id !== Auth::id()) {
            abort(403);
        }

        $orderService->confirmOrder($item->order);
        return back()->with('success', "Đã xác nhận đơn hàng {$item->order->order_code}.");
    }

    public function reject(OrderItem $item): RedirectResponse
    {
        if ($item->seller_id !== Auth::id()) {
            abort(403);
        }

        $item->update(['item_status' => 'rejected']);
        $item->order->update(['order_status' => 'rejected']);
        AdvertisingAvailability::where('order_id', $item->order_id)->where('board_id', $item->board_id)->delete();

        return back()->with('success', 'Đã từ chối đơn đặt thuê.');
    }
}
