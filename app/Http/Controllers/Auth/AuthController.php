<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request, CartService $cartService): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (!Auth::attempt($credentials, $remember)) {
            return back()->withErrors(['email' => 'Email hoặc mật khẩu không chính xác.'])->onlyInput('email');
        }

        $user = Auth::user();
        if (!$user->isActive()) {
            Auth::logout();
            return back()->withErrors(['email' => 'Tài khoản của bạn đã bị khóa.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user->update(['last_login_at' => now()]);
        $cartService->getOrCreateCart();
        ActivityLog::record('auth.login', 'Đăng nhập hệ thống', $user);

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }
        if ($user->hasRole('seller')) {
            return redirect()->intended(route('seller.dashboard'));
        }
        return redirect()->intended(route('home'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request, CartService $cartService): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'account_type' => ['nullable', 'in:customer,seller'],
        ]);

        $roleSlug = ($data['account_type'] ?? 'customer') === 'seller' ? 'seller' : 'customer';
        $role = Role::where('slug', $roleSlug)->first();

        $user = User::create([
            'role_id' => $role?->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'status' => 'active',
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $cartService->getOrCreateCart();
        ActivityLog::record('auth.register', 'Đăng ký tài khoản mới', $user);

        if ($roleSlug === 'seller') {
            return redirect()->route('seller.profile')->with('success', 'Đăng ký thành công! Vui lòng hoàn thiện hồ sơ doanh nghiệp đối tác.');
        }

        return redirect()->route('home')->with('success', 'Chào mừng bạn đến với ADMARKET!');
    }

    public function logout(Request $request): RedirectResponse
    {
        ActivityLog::record('auth.logout', 'Đăng xuất hệ thống', Auth::user());
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'Đã đăng xuất thành công.');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email', 'exists:users,email']]);
        return back()->with('success', 'Yêu cầu đặt lại mật khẩu đã được ghi nhận. Vui lòng kiểm tra email của bạn (hoặc liên hệ hotline nếu chưa cấu hình SMTP).');
    }
}
