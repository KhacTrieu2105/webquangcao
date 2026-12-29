<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Coupon;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Review;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminContentController extends Controller
{
    public function categories(): View
    {
        $categories = Category::withCount('advertisingBoards')->orderBy('sort_order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer'],
        ]);
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = true;
        Category::create($data);
        return back()->with('success', 'Đã thêm danh mục.');
    }

    public function deleteCategory(Category $category): RedirectResponse
    {
        if ($category->advertisingBoards()->exists()) {
            return back()->with('error', 'Không thể xóa danh mục đang có biển quảng cáo.');
        }
        $category->delete();
        return back()->with('success', 'Đã xóa danh mục.');
    }

    public function coupons(): View
    {
        $coupons = Coupon::latest()->paginate(15);
        return view('admin.coupons.index', compact('coupons'));
    }

    public function storeCoupon(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:coupons,code'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:percent,fixed'],
            'value' => ['required', 'numeric', 'min:1'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'max_discount_amount' => ['nullable', 'numeric', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date'],
        ]);
        $data['code'] = strtoupper($data['code']);
        $data['is_active'] = true;
        Coupon::create($data);
        return back()->with('success', 'Đã tạo mã khuyến mãi.');
    }

    public function toggleCoupon(Coupon $coupon): RedirectResponse
    {
        $coupon->update(['is_active' => !$coupon->is_active]);
        return back()->with('success', 'Đã cập nhật trạng thái mã khuyến mãi.');
    }

    public function reviews(): View
    {
        $reviews = Review::with(['board', 'user'])->latest()->paginate(15);
        return view('admin.reviews.index', compact('reviews'));
    }

    public function toggleReview(Review $review): RedirectResponse
    {
        $review->update(['is_approved' => !$review->is_approved]);
        return back()->with('success', 'Đã cập nhật trạng thái đánh giá.');
    }

    public function posts(): View
    {
        $posts = Post::with(['category', 'author'])->latest()->paginate(15);
        $categories = PostCategory::all();
        return view('admin.posts.index', compact('posts', 'categories'));
    }

    public function storePost(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'post_category_id' => ['required', 'exists:post_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('posts', 'public');
        }
        $data['author_id'] = Auth::id();
        $data['slug'] = Str::slug($data['title']) . '-' . Str::lower(Str::random(4));
        $data['status'] = 'published';
        $data['published_at'] = now();
        $data['is_featured'] = $request->boolean('is_featured');

        Post::create($data);
        return back()->with('success', 'Đã xuất bản bài viết.');
    }

    public function deletePost(Post $post): RedirectResponse
    {
        $post->delete();
        return back()->with('success', 'Đã xóa bài viết.');
    }

    public function banners(): View
    {
        $banners = Banner::orderBy('sort_order')->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function storeBanner(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'link_url' => ['nullable', 'string', 'max:255'],
            'position' => ['required', 'in:hero,promo,sidebar'],
            'image' => ['required', 'image', 'max:4096'],
        ]);
        $data['image_path'] = $request->file('image')->store('banners', 'public');
        $data['is_active'] = true;
        Banner::create($data);
        return back()->with('success', 'Đã thêm banner.');
    }

    public function deleteBanner(Banner $banner): RedirectResponse
    {
        $banner->delete();
        return back()->with('success', 'Đã xóa banner.');
    }

    public function contacts(): View
    {
        $contacts = Contact::latest()->paginate(15);
        return view('admin.contacts.index', compact('contacts'));
    }

    public function replyContact(Request $request, Contact $contact): RedirectResponse
    {
        $request->validate(['admin_reply' => ['required', 'string']]);
        $contact->update([
            'admin_reply' => $request->admin_reply,
            'status' => 'resolved',
            'replied_at' => now(),
        ]);
        return back()->with('success', 'Đã phản hồi liên hệ.');
    }

    public function settings(): View
    {
        $settings = Setting::pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        foreach ($request->except('_token') as $key => $value) {
            Setting::setValue($key, $value);
        }
        return back()->with('success', 'Đã lưu cài đặt hệ thống.');
    }
}
