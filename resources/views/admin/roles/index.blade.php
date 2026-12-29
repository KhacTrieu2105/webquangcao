@extends('layouts.dashboard')
@section('title', 'Phân quyền hệ thống - Admin')
@section('panel_badge', 'ADMIN')
@section('page_title', 'Phân quyền & Vai trò')
@section('sidebar') @include('admin._sidebar') @endsection

@section('content')
<div class="row g-4">
    @foreach($roles as $role)
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 p-4 h-100">
            <h6 class="fw-bold text-navy">{{ $role->name }} ({{ $role->slug }})</h6>
            <p class="small text-muted">{{ $role->description }}</p>
            <form method="POST" action="{{ route('admin.roles.permissions', $role) }}">
                @csrf
                @foreach($permissions as $group => $perms)
                    <div class="small fw-semibold text-uppercase text-muted mt-2">{{ $group }}</div>
                    @foreach($perms as $perm)
                        <div class="form-check small">
                            <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" class="form-check-input" id="r{{ $role->id }}p{{ $perm->id }}" {{ $role->permissions->contains($perm->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="r{{ $role->id }}p{{ $perm->id }}">{{ $perm->name }}</label>
                        </div>
                    @endforeach
                @endforeach
                <button class="btn btn-sm btn-primary mt-3 w-100">Lưu quyền</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endsection
