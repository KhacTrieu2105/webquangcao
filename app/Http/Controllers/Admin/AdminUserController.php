<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Models\SellerProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function customers(Request $request): View
    {
        $users = User::with('role')
            ->whereHas('role', fn ($q) => $q->where('slug', 'customer'))
            ->when($request->q, fn ($q) => $q->where('name', 'like', '%' . $request->q . '%')->orWhere('email', 'like', '%' . $request->q . '%'))
            ->latest()
            ->paginate(15);

        $roles = Role::all();
        return view('admin.users.index', ['users' => $users, 'roles' => $roles, 'title' => 'Quản lý khách hàng']);
    }

    public function sellers(Request $request): View
    {
        $users = User::with(['role', 'sellerProfile'])
            ->whereHas('role', fn ($q) => $q->where('slug', 'seller'))
            ->when($request->q, fn ($q) => $q->where('name', 'like', '%' . $request->q . '%')->orWhere('email', 'like', '%' . $request->q . '%'))
            ->latest()
            ->paginate(15);

        $roles = Role::all();
        return view('admin.users.sellers', compact('users', 'roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'role_id' => ['required', 'exists:roles,id'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['status'] = 'active';
        User::create($data);

        return back()->with('success', 'Đã tạo tài khoản mới.');
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Không thể tự khóa tài khoản của chính mình.');
        }

        $user->update(['status' => $user->status === 'active' ? 'locked' : 'active']);
        return back()->with('success', 'Đã cập nhật trạng thái tài khoản.');
    }

    public function verifySeller(SellerProfile $profile, Request $request): RedirectResponse
    {
        $status = $request->input('status', 'approved');
        $profile->update([
            'verification_status' => $status,
            'verified_at' => $status === 'approved' ? now() : null,
        ]);
        return back()->with('success', 'Đã cập nhật trạng thái xác minh đối tác.');
    }

    public function roles(): View
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all()->groupBy('group');
        return view('admin.roles.index', compact('roles', 'permissions'));
    }

    public function syncPermissions(Request $request, Role $role): RedirectResponse
    {
        $role->permissions()->sync($request->input('permissions', []));
        return back()->with('success', "Đã cập nhật quyền cho vai trò {$role->name}.");
    }
}
