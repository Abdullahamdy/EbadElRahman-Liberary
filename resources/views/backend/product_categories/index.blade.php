@extends('layouts.admin')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3 card-header-responsive">
            <h6 class="m-0 font-weight-bold text-primary">الأصناف والتصنيفات</h6>
            <div class="card-header-actions ml-auto">
                @can('إنشاء الأصناف')
                    <a class="btn btn-primary btn-sm" href="{{ route('admin.product_categories.create') }}">
                        <span class="icon text-white-50"><i class="fa fa-plus"></i></span>
                        <span class="text">إضافة صنف جديد</span>
                    </a>
                @endcan
            </div>
        </div>

        <div class="card-body border-bottom bg-light py-3">
            <form method="GET" action="{{ route('admin.product_categories.index') }}">
                <div class="row align-items-end">
                    <div class="col-12 col-sm-6 col-lg-4 mb-2 mb-lg-0">
                        <label class="small font-weight-bold mb-1">بحث بالاسم</label>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="ابحث عن صنف...">
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3 mb-2 mb-lg-0">
                        <label class="small font-weight-bold mb-1">التصنيف الأب</label>
                        <select name="parent_id" class="form-control form-control-sm">
                            <option value="">الكل</option>
                            <option value="main" {{ request('parent_id') === 'main' ? 'selected' : '' }}>الأقسام الرئيسية فقط</option>
                            @foreach($mainCategories as $mainCategory)
                                <option value="{{ $mainCategory->id }}" {{ (string) request('parent_id') === (string) $mainCategory->id ? 'selected' : '' }}>
                                    {{ $mainCategory->name }}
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
                    <div class="col-12 col-sm-6 col-lg-3 d-flex" style="gap: 0.5rem;">
                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                            <i class="fa fa-search"></i> بحث
                        </button>
                        <a href="{{ route('admin.product_categories.index') }}" class="btn btn-outline-secondary btn-sm">
                            إعادة ضبط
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
                        <th>اسم الصنف</th>
                        <th>التصنيف الرئيسي</th>
                        <th>الأقسام الفرعية</th>
                        <th>المنتجات</th>
                        <th>الترتيب</th>
                        <th>الحالة</th>
                        <th class="text-center" style="width: 120px;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td data-label="الصورة">
                                @if($category->cover && file_exists(public_path($category->cover)))
                                    <img src="{{ asset($category->cover) }}" alt="{{ $category->name }}" class="rounded" style="width: 44px; height: 44px; object-fit: cover;">
                                @else
                                    <span class="d-inline-flex align-items-center justify-content-center rounded bg-light text-primary border" style="width: 44px; height: 44px;">
                                        <i class="fas fa-tags"></i>
                                    </span>
                                @endif
                            </td>
                            <td data-label="اسم الصنف">
                                <a href="{{ route('admin.product_categories.show', $category->id) }}" class="font-weight-bold text-dark">
                                    {{ $category->name }}
                                </a>
                            </td>
                            <td data-label="التصنيف الرئيسي">
                                @if($category->parent)
                                    <span class="badge badge-light border">{{ $category->parent->name }}</span>
                                @else
                                    <span class="badge badge-info">رئيسي</span>
                                @endif
                            </td>
                            <td data-label="الأقسام الفرعية">{{ $category->children_count }}</td>
                            <td data-label="المنتجات">{{ $category->products_count }}</td>
                            <td data-label="الترتيب">{{ $category->sort_order }}</td>
                            <td data-label="الحالة">
                                <span class="badge {{ $category->status ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $category->statusLabel() }}
                                </span>
                            </td>
                            <td class="text-md-center" data-label="الإجراءات">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.product_categories.show', $category->id) }}" class="btn btn-info" aria-label="عرض">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    @can('تعديل الأصناف')
                                        <a href="{{ route('admin.product_categories.edit', $category->id) }}" class="btn btn-primary" aria-label="تعديل">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                    @endcan
                                    @can('حذف الأصناف')
                                        <a href="javascript:void(0);"
                                           onclick="if(confirm('هل أنت متأكد من حذف هذا الصنف؟')) {
                                               document.getElementById('delete_category-{{ $category->id }}').submit();
                                           } else {
                                               return false;
                                           }"
                                           class="btn btn-danger" aria-label="حذف">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        <form method="post" class="d-none" id="delete_category-{{ $category->id }}"
                                              action="{{ route('admin.product_categories.destroy', $category->id) }}">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-row">
                            <td colspan="8" class="text-center">لا توجد أصناف مسجلة</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($categories->hasPages())
            <div class="card-footer bg-white d-flex justify-content-center justify-content-md-end pagination-wrapper">
                {!! $categories->appends(request()->all())->links() !!}
            </div>
        @endif
    </div>
@endsection
