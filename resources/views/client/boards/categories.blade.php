@extends('layouts.app')
@section('title', 'Danh mục biển quảng cáo - ADMARKET')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <h1 class="h3 fw-bold text-navy">Danh mục biển quảng cáo ngoài trời</h1>
        <p class="text-muted">Chọn hình thức quảng cáo phù hợp với chiến dịch truyền thông của doanh nghiệp</p>
    </div>

    <div class="row g-4">
        @foreach($categories as $category)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="rounded-3 bg-light p-3 text-primary">
                                <i data-lucide="{{ $category->icon ?? 'layers' }}" style="width:28px;height:28px;"></i>
                            </div>
                            <span class="badge bg-primary rounded-pill">{{ $category->boards_count }} vị trí</span>
                        </div>
                        <h5 class="fw-bold text-navy">{{ $category->name }}</h5>
                        <p class="small text-muted mb-4">{{ $category->description }}</p>
                        <a href="{{ route('boards.index', ['category_id' => $category->id]) }}" class="btn btn-outline-primary btn-sm">
                            Xem vị trí thuộc danh mục &rarr;
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
