@extends('layouts.admin')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3 card-header-responsive">
            <h6 class="m-0 font-weight-bold text-primary">المنتجات</h6>
            <div class="card-header-actions ml-auto">
                <a class="btn btn-primary btn-sm" href="{{ route('admin.products.create') }}">
                    <span class="icon text-white-50">
                        <i class="fa fa-plus"></i>
                    </span>
                    <span class="text">إضافة منتج جديد</span>
                </a>
            </div>
        </div>


        <div class="table-responsive table-responsive-cards">
            <table class="table table-hover responsive-table">
                <thead>
                <tr>
                    <th>كود المنتج</th>
                    <th>اسم المنتج</th>
                    <th>المصدر</th>
                    <th>الحجم القياسي</th>
                    <th>الوزن الصافي (كجم)</th>
                    <th>الوزن الإجمالي (كجم)</th>
                    <th class="text-center" style="width: 90px;">الإجراءات</th>
                </tr>
                </thead>
                <tbody>
                @forelse($products as $product)
                    <tr>
                        <td class="no-wrap" data-label="كود المنتج">{{ $product->product_code }}</td>
                        <td data-label="اسم المنتج">{{ $product->product_name }}</td>
                        <td data-label="المصدر">{{ $product->source }}</td>
                        <td data-label="الحجم القياسي">{{ $product->standard_size }}</td>
                        <td data-label="الوزن الصافي (كجم)">{{ $product->pure_weight }}</td>
                        <td data-label="الوزن الإجمالي (كجم)">{{ $product->total_weight }}</td>
                        <td class="text-md-center" data-label="الإجراءات">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary" aria-label="تعديل">
                                    <i class="fa fa-edit"></i>
                                </a>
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
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="7" class="text-center">لا توجد منتجات</td>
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
