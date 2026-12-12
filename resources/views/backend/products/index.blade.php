@extends('layouts.admin')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3 card-header-responsive">
            <h6 class="m-0 font-weight-bold text-primary">المنتجات</h6>
            <div class="card-header-actions ml-auto">
                @can('إنشاء المنتجات')
                    <a class="btn btn-primary btn-sm" href="{{ route('admin.products.create') }}">
                        <span class="icon text-white-50"><i class="fa fa-plus"></i></span>
                        <span class="text">إضافة منتج جديد</span>
                    </a>
                @endcan
            </div>
        </div>

        <div class="card-body border-bottom bg-light py-3">
            <form method="GET" action="{{ route('admin.products.index') }}">
                <div class="row align-items-end">
                    <div class="col-12 col-sm-6 col-lg-3 mb-2 mb-lg-0">
                        <label class="small font-weight-bold mb-1">بحث</label>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="الاسم، الكود، دار النشر...">
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3 mb-2 mb-lg-0">
                        <label class="small font-weight-bold mb-1">الصنف</label>
                        <select name="category_id" class="form-control form-control-sm">
                            <option value="">كل الأصناف</option>
                            @foreach($categories as $mainCategory)
                                <option value="{{ $mainCategory->id }}" {{ (string) request('category_id') === (string) $mainCategory->id ? 'selected' : '' }}>
                                    {{ $mainCategory->name }}
                                </option>
                                @foreach($mainCategory->children as $childCategory)
                                    <option value="{{ $childCategory->id }}" {{ (string) request('category_id') === (string) $childCategory->id ? 'selected' : '' }}>
                                        — {{ $childCategory->name }}
                                    </option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-2 mb-2 mb-lg-0">
                        <label class="small font-weight-bold mb-1">نوع المنتج</label>
                        <select name="product_type" class="form-control form-control-sm">
                            <option value="">الكل</option>
                            @foreach($productTypes as $key => $label)
                                <option value="{{ $key }}" {{ request('product_type') === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-2 mb-2 mb-lg-0">
                        <label class="small font-weight-bold mb-1">الحالة</label>
                        <select name="status" class="form-control form-control-sm">
                            <option value="">الكل</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>نشط</option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>غير نشط</option>
                        </select>
                    </div>
                    <div class="col-12 col-lg-2 d-flex" style="gap: 0.5rem;">
                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                            <i class="fa fa-search"></i> بحث
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">
                            مسح
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <div class="table-responsive table-responsive-cards">
            <table class="table table-hover responsive-table mb-0">
                <thead>
                    <tr>
                        <th>الصورة</th>
                        <th>الكود</th>
                        <th>اسم المنتج</th>
                        <th>الصنف</th>
                        <th>النوع</th>
                        <th>السعر</th>
                        <th>الكمية</th>
                        <th>الحالة</th>
                        <th class="text-center" style="width: 120px;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td data-label="الصورة">
                                @if($product->cover && file_exists(public_path($product->cover)))
                                    <img src="{{ asset($product->cover) }}" alt="{{ $product->display_name }}" class="rounded" style="width: 44px; height: 44px; object-fit: cover;">
                                @else
                                    <span class="d-inline-flex align-items-center justify-content-center rounded bg-light text-primary border" style="width: 44px; height: 44px;">
                                        <i class="fas fa-box"></i>
                                    </span>
                                @endif
                            </td>
                            <td class="no-wrap" data-label="الكود">{{ $product->product_code ?? '—' }}</td>
                            <td data-label="اسم المنتج">
                                <a href="{{ route('admin.products.show', $product->id) }}" class="font-weight-bold text-dark">
                                    {{ $product->display_name }}
                                </a>
                                @if($product->featured)
                                    <span class="badge badge-warning text-dark">مميز</span>
                                @endif
                                @if($product->brand_or_publisher)
                                    <div class="small text-muted">{{ $product->brand_or_publisher }}</div>
                                @endif
                            </td>
                            <td data-label="الصنف">{{ $product->category?->name ?? '—' }}</td>
                            <td data-label="النوع">
                                <span class="badge badge-light border">{{ $product->productTypeLabel() }}</span>
                            </td>
                            <td class="no-wrap" data-label="السعر">
                                @if($product->discount_price)
                                    <span class="font-weight-bold text-success">{{ number_format($product->discount_price, 2) }} ج.م</span>
                                    <small class="text-muted text-decoration-line-through d-block" style="text-decoration: line-through;">{{ number_format($product->price, 2) }} ج.م</small>
                                @else
                                    <span class="font-weight-bold">{{ number_format($product->price, 2) }} ج.م</span>
                                @endif
                            </td>
                            <td data-label="الكمية">
                                <span class="badge {{ $product->quantity > 0 ? 'badge-info' : 'badge-danger' }}">
                                    {{ $product->quantity }} {{ $product->unit ?? '' }}
                                </span>
                            </td>
                            <td data-label="الحالة">
                                <span class="badge {{ $product->status ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $product->statusLabel() }}
                                </span>
                            </td>
                            <td class="text-md-center" data-label="الإجراءات">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.products.show', $product->id) }}" class="btn btn-info" aria-label="عرض">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    @can('تعديل المنتجات')
                                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary" aria-label="تعديل">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                    @endcan
                                    @can('حذف المنتجات')
                                        <a href="javascript:void(0);"
                                           onclick="if(confirm('هل أنت متأكد من حذف هذا المنتج؟')) {
                                               document.getElementById('delete_product-{{ $product->id }}').submit();
                                           } else {
                                               return false;
                                           }"
                                           class="btn btn-danger" aria-label="حذف">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        <form method="post" class="d-none" id="delete_product-{{ $product->id }}"
                                              action="{{ route('admin.products.destroy', $product->id) }}">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-row">
                            <td colspan="9" class="text-center">لا توجد منتجات</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="card-footer bg-white d-flex justify-content-center justify-content-md-end pagination-wrapper">
                {!! $products->appends(request()->all())->links() !!}
            </div>
        @endif
    </div>
@endsection
