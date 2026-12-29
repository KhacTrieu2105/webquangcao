<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AdvertisingAvailability;
use App\Models\AdvertisingBoard;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminBoardController extends Controller
{
    public function index(Request $request): View
    {
        $boards = AdvertisingBoard::with(['category', 'seller', 'images'])
            ->when($request->q, fn ($q) => $q->where('name', 'like', '%' . $request->q . '%')->orWhere('code', 'like', '%' . $request->q . '%'))
            ->when($request->approval_status, fn ($q) => $q->where('approval_status', $request->approval_status))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.boards.index', compact('boards'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('sort_order')->get();
        $sellers = User::whereHas('role', fn ($q) => $q->whereIn('slug', ['seller', 'admin']))->get();
        return view('admin.boards.form', ['board' => new AdvertisingBoard(), 'categories' => $categories, 'sellers' => $sellers]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateBoard($request);
        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(5));
        $data['code'] = 'ADM-' . strtoupper(Str::random(6));
        $data['area'] = round((float) $data['width'] * (float) $data['height'], 2);
        $data['is_featured'] = $request->boolean('is_featured');

        $board = AdvertisingBoard::create($data);
        $this->uploadImages($request, $board);
        ActivityLog::record('admin.board.create', "Admin tạo biển {$board->code}", $board);

        return redirect()->route('admin.boards.index')->with('success', 'Đã thêm biển quảng cáo mới.');
    }

    public function edit(AdvertisingBoard $board): View
    {
        $board->load('images');
        $categories = Category::orderBy('sort_order')->get();
        $sellers = User::whereHas('role', fn ($q) => $q->whereIn('slug', ['seller', 'admin']))->get();
        return view('admin.boards.form', compact('board', 'categories', 'sellers'));
    }

    public function update(Request $request, AdvertisingBoard $board): RedirectResponse
    {
        $data = $this->validateBoard($request);
        $data['area'] = round((float) $data['width'] * (float) $data['height'], 2);
        $data['is_featured'] = $request->boolean('is_featured');

        $board->update($data);
        $this->uploadImages($request, $board);
        ActivityLog::record('admin.board.update', "Admin cập nhật biển {$board->code}", $board);

        return redirect()->route('admin.boards.index')->with('success', 'Đã cập nhật biển quảng cáo.');
    }

    public function approve(AdvertisingBoard $board): RedirectResponse
    {
        $board->update(['approval_status' => 'approved', 'rejection_reason' => null]);
        ActivityLog::record('admin.board.approve', "Duyệt biển {$board->code}", $board);
        return back()->with('success', "Đã duyệt biển {$board->name}.");
    }

    public function reject(Request $request, AdvertisingBoard $board): RedirectResponse
    {
        $board->update([
            'approval_status' => 'rejected',
            'rejection_reason' => $request->input('reason', 'Thông tin chưa đạt yêu cầu'),
        ]);
        ActivityLog::record('admin.board.reject', "Từ chối biển {$board->code}", $board);
        return back()->with('success', "Đã từ chối biển {$board->name}.");
    }

    public function destroy(AdvertisingBoard $board): RedirectResponse
    {
        $board->delete();
        return back()->with('success', 'Đã xóa biển quảng cáo.');
    }

    public function mapManager(): View
    {
        $boards = AdvertisingBoard::with('category')->latest()->get();
        return view('admin.boards.map', compact('boards'));
    }

    public function updateCoordinates(Request $request, AdvertisingBoard $board): RedirectResponse
    {
        $data = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);
        $board->update($data);
        return back()->with('success', "Đã cập nhật tọa độ cho {$board->code}.");
    }

    public function availabilities(): View
    {
        $availabilities = AdvertisingAvailability::with(['board', 'order'])
            ->latest()
            ->paginate(20);
        return view('admin.boards.availabilities', compact('availabilities'));
    }

    protected function validateBoard(Request $request): array
    {
        return $request->validate([
            'seller_id' => ['required', 'exists:users,id'],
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
            'approval_status' => ['required', 'in:pending,approved,rejected'],
            'images.*' => ['nullable', 'image', 'max:4096'],
        ]);
    }

    protected function uploadImages(Request $request, AdvertisingBoard $board): void
    {
        if (!$request->hasFile('images')) {
            return;
        }
        $hasPrimary = $board->images()->where('is_primary', true)->exists();
        foreach ($request->file('images') as $index => $file) {
            $board->images()->create([
                'image_path' => $file->store('boards', 'public'),
                'is_primary' => !$hasPrimary && $index === 0,
                'sort_order' => $index,
            ]);
        }
    }
}
