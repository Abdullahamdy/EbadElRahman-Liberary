@extends('layouts.admin')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3 card-header-responsive">
            <h6 class="m-0 font-weight-bold text-primary">تفاصيل المنتج: {{ $product->display_name }}</h6>
            <div class="card-header-actions ml-auto d-flex" style="gap: 0.5rem;">
                @can('تعديل المنتجات')
                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-info btn-sm">
                        <i class="fa fa-edit"></i> تعديل
                    </a>
                @endcan
                <a href="{{ route('admin.products.index') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-boxes"></i> كل المنتجات
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-12 col-md-3 mb-3 text-center">
                    @if($product->cover && file_exists(public_path($product->cover)))
                        <img src="{{ asset($product->cover) }}" alt="{{ $product->display_name }}" class="img-fluid rounded border" style="max-height: 200px; object-fit: cover;">
                    @else
                        <div class="border rounded bg-light d-flex align-items-center justify-content-center mx-auto" style="width: 150px; height: 150px;">
                            <i class="fas fa-box fa-3x text-primary"></i>
                        </div>
                    @endif
                </div>
                <div class="col-12 col-md-9">
                    <div class="row">
                        <div class="col-12 col-sm-6 col-lg-4 mb-3">
                            <div class="small text-muted">اسم المنتج</div>
                            <div class="font-weight-bold text-dark">{{ $product->display_name }}</div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4 mb-3">
                            <div class="small text-muted">كود المنتج</div>
                            <div class="font-weight-bold">{{ $product->product_code ?? '—' }}</div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4 mb-3">
                            <div class="small text-muted">الصنف</div>
                            <div>
                                @if($product->category)
                                    <a href="{{ route('admin.product_categories.show', $product->category->id) }}">{{ $product->category->name }}</a>
                                @else
                                    —
                                @endif
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4 mb-3">
                            <div class="small text-muted">نوع المنتج</div>
                            <span class="badge badge-light border">{{ $product->productTypeLabel() }}</span>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4 mb-3">
                            <div class="small text-muted">السعر</div>
                            @if($product->discount_price)
                                <span class="font-weight-bold text-success">{{ number_format($product->discount_price, 2) }} ج.م</span>
                                <small class="text-muted" style="text-decoration: line-through;">{{ number_format($product->price, 2) }} ج.م</small>
                            @else
                                <span class="font-weight-bold">{{ number_format($product->price, 2) }} ج.م</span>
                            @endif
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4 mb-3">
                            <div class="small text-muted">الكمية المتاحة</div>
                            <span class="badge {{ $product->quantity > 0 ? 'badge-info' : 'badge-danger' }}">
                                {{ $product->quantity }} {{ $product->unit ?? '' }}
                            </span>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4 mb-3">
                            <div class="small text-muted">دار النشر / العلامة التجارية</div>
                            <div>{{ $product->brand_or_publisher ?? '—' }}</div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4 mb-3">
                            <div class="small text-muted">المؤلف / المنشأ</div>
                            <div>{{ $product->author_or_origin ?? '—' }}</div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4 mb-3">
                            <div class="small text-muted">الوزن</div>
                            <div>{{ $product->weight ? $product->weight . ' جم' : '—' }}</div>
                        </div>
                        @if($product->stage_or_grade || $product->subject)
                            <div class="col-12 col-sm-6 col-lg-4 mb-3">
                                <div class="small text-muted">المرحلة / الصف الدراسي</div>
                                <div>{{ $product->stage_or_grade ?? '—' }}</div>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-4 mb-3">
                                <div class="small text-muted">المادة</div>
                                <div>{{ $product->subject ?? '—' }}</div>
                            </div>
                        @endif
                        <div class="col-12 col-sm-6 col-lg-4 mb-3">
                            <div class="small text-muted">الحالة</div>
                            <span class="badge {{ $product->status ? 'badge-success' : 'badge-secondary' }}">
                                {{ $product->statusLabel() }}
                            </span>
                            @if($product->featured)
                                <span class="badge badge-warning text-dark">مميز</span>
                            @endif
                        </div>
                        @if($product->description)
                            <div class="col-12 mt-2">
                                <div class="small text-muted">الوصف</div>
                                <p class="mb-0 text-dark">{{ $product->description }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
