<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\AdvertisingAvailability;
use App\Models\AdvertisingBoard;
use App\Models\AdvertisingImage;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SellerBoardController extends Controller
{
    public function index(): View
    {
        $boards = AdvertisingBoard::with(['category', 'images'])
            ->where('seller_id', Auth::id())
            ->latest()
            ->paginate(12);

        return view('seller.boards.index', compact('boards'));
    }

    public function create(): View
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return view('seller.boards.form', ['board' => new AdvertisingBoard(), 'categories' => $categories]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateBoard($request);
        $data['seller_id'] = Auth::id();
        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(5));
        $data['code'] = 'ADM-' . strtoupper(Str::random(6));
        $data['area'] = round((float) $data['width'] * (float) $data['height'], 2);
        $data['approval_status'] = 'pending';

        $board = AdvertisingBoard::create($data);
        $this->handleImages($request, $board);

        return redirect()->route('seller.boards.index')->with('success', 'Đăng biển quảng cáo thành công! Sản phẩm đang chờ Admin phê duyệt.');
    }

    public function edit(AdvertisingBoard $board): View
    {
        $this->authorize('update', $board);
        $board->load(['images', 'prices', 'availabilities']);
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return view('seller.boards.form', compact('board', 'categories'));
    }

    public function update(Request $request, AdvertisingBoard $board): RedirectResponse
    {
        $this->authorize('update', $board);
        $data = $this->validateBoard($request);
        $data['area'] = round((float) $data['width'] * (float) $data['height'], 2);

        $board->update($data);
        $this->handleImages($request, $board);

        return redirect()->route('seller.boards.index')->with('success', 'Cập nhật biển quảng cáo thành công.');
    }

    public function destroy(AdvertisingBoard $board): RedirectResponse
    {
        $this->authorize('delete', $board);
        $board->delete();
        return back()->with('success', 'Đã xóa biển quảng cáo.');
    }

    public function deleteImage(AdvertisingImage $image): RedirectResponse
    {
        $this->authorize('update', $image->board);
        $image->delete();
        return back()->with('success', 'Đã xóa hình ảnh.');
    }

    public function addAvailabilityBlock(Request $request, AdvertisingBoard $board): RedirectResponse
    {
        $this->authorize('update', $board);
        $data = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        AdvertisingAvailability::create([
            'board_id' => $board->id,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'status' => 'blocked',
            'note' => $data['note'] ?? 'Người bán khóa lịch bảo trì',
        ]);

        return back()->with('success', 'Đã thêm lịch khóa / bảo trì.');
    }

    protected function validateBoard(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'address' => ['required', 'string', 'max:500'],
            'province' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'ward' => ['nullable', 'string', 'max:100'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'width' => ['required', 'numeric', 'min:0.5'],
            'height' => ['required', 'numeric', 'min:0.5'],
            'direction' => ['nullable', 'string', 'max:100'],
            'traffic_volume' => ['nullable', 'integer', 'min:0'],
            'lighting' => ['nullable', 'string', 'max:100'],
            'installation_position' => ['nullable', 'string', 'max:150'],
            'base_price' => ['required', 'numeric', 'min:10000'],
            'price_unit' => ['required', 'in:day,week,month,year'],
            'minimum_rental_days' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:available,booked,pending,inactive'],
            'images.*' => ['nullable', 'image', 'max:4096'],
        ]);
    }

    protected function handleImages(Request $request, AdvertisingBoard $board): void
    {
        if (!$request->hasFile('images')) {
            return;
        }
        $hasPrimary = $board->images()->where('is_primary', true)->exists();
        foreach ($request->file('images') as $index => $file) {
            $path = $file->store('boards', 'public');
            $board->images()->create([
                'image_path' => $path,
                'is_primary' => !$hasPrimary && $index === 0,
                'sort_order' => $index,
            ]);
        }
    }
}
