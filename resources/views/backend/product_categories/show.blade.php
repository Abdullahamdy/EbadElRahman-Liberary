@extends('layouts.admin')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3 card-header-responsive">
            <h6 class="m-0 font-weight-bold text-primary">تفاصيل الصنف: {{ $category->name }}</h6>
            <div class="card-header-actions ml-auto d-flex" style="gap: 0.5rem;">
                @can('تعديل الأصناف')
                    <a href="{{ route('admin.product_categories.edit', $category->id) }}" class="btn btn-info btn-sm">
                        <i class="fa fa-edit"></i> تعديل
                    </a>
                @endcan
                <a href="{{ route('admin.product_categories.index') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-tags"></i> كل الأصناف
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-12 col-md-3 mb-3 text-center">
                    @if($category->cover && file_exists(public_path($category->cover)))
                        <img src="{{ asset($category->cover) }}" alt="{{ $category->name }}" class="img-fluid rounded border" style="max-height: 180px; object-fit: cover;">
                    @else
                        <div class="border rounded bg-light d-flex align-items-center justify-content-center mx-auto" style="width: 140px; height: 140px;">
                            <i class="fas fa-tags fa-3x text-primary"></i>
                        </div>
                    @endif
                </div>
                <div class="col-12 col-md-9">
                    <div class="row">
                        <div class="col-12 col-sm-6 mb-3">
                            <div class="small text-muted">اسم الصنف</div>
                            <div class="font-weight-bold text-dark">{{ $category->name }}</div>
                        </div>
                        <div class="col-12 col-sm-6 mb-3">
                            <div class="small text-muted">التصنيف الرئيسي</div>
                            <div class="font-weight-bold text-dark">{{ $category->parent?->name ?? 'تصنيف رئيسي' }}</div>
                        </div>
                        <div class="col-12 col-sm-4 mb-3">
                            <div class="small text-muted">الحالة</div>
                            <span class="badge {{ $category->status ? 'badge-success' : 'badge-secondary' }}">
                                {{ $category->statusLabel() }}
                            </span>
                        </div>
                        <div class="col-12 col-sm-4 mb-3">
                            <div class="small text-muted">الأقسام الفرعية</div>
                            <div class="font-weight-bold">{{ $category->children_count }}</div>
                        </div>
                        <div class="col-12 col-sm-4 mb-3">
                            <div class="small text-muted">عدد المنتجات</div>
                            <div class="font-weight-bold">{{ $category->products_count }}</div>
                        </div>
                        @if($category->description)
                            <div class="col-12">
                                <div class="small text-muted">الوصف</div>
                                <p class="mb-0 text-dark">{{ $category->description }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            @if($category->children->isNotEmpty())
                <hr>
                <h6 class="font-weight-bold text-primary mb-3">الأقسام الفرعية</h6>
                <div class="d-flex flex-wrap" style="gap: 0.5rem;">
                    @foreach($category->children as $child)
                        <a href="{{ route('admin.product_categories.show', $child->id) }}" class="badge badge-light border p-2 text-dark">
                            {{ $child->name }}
                        </a>
                    @endforeach
                </div>
            @endif

            @if($category->products->isNotEmpty())
                <hr>
                <h6 class="font-weight-bold text-primary mb-3">المنتجات في هذا الصنف</h6>
                <div class="table-responsive table-responsive-cards">
                    <table class="table table-sm table-hover responsive-table mb-0">
                        <thead>
                            <tr>
                                <th>الكود</th>
                                <th>اسم المنتج</th>
                                <th>النوع</th>
                                <th>السعر</th>
                                <th>الكمية</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($category->products as $product)
                                <tr>
                                    <td class="no-wrap" data-label="الكود">{{ $product->product_code ?? '—' }}</td>
                                    <td data-label="اسم المنتج">
                                        <a href="{{ route('admin.products.show', $product->id) }}">{{ $product->display_name }}</a>
                                    </td>
                                    <td data-label="النوع">{{ $product->productTypeLabel() }}</td>
                                    <td class="no-wrap" data-label="السعر">{{ number_format($product->discount_price ?? $product->price, 2) }} ج.م</td>
                                    <td data-label="الكمية">{{ $product->quantity }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
