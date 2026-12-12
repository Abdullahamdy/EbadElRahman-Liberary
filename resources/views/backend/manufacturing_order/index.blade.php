@extends('layouts.admin')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3 card-header-responsive">
            <h6 class="m-0 font-weight-bold text-primary">طلبات التصنيع</h6>
            <div class="card-header-actions ml-auto">
                <a class="btn btn-primary btn-sm" href="{{ route('admin.manufacturing-order.create') }}">
                    <span class="icon text-white-50">
                        <i class="fa fa-plus"></i>
                    </span>
                    <span class="text">إضافة أمر تصنيع جديد</span>
                </a>
            </div>
        </div>

        {{-- هنا يمكنك تضمين فلتر إن احتجت --}}
        {{-- @include('backend.manufacturing_orders.filter') --}}

        <div class="table-responsive table-responsive-cards">
            <table class="table table-hover responsive-table">
                <thead>
                <tr>
                    <th>رقم الأمر</th>
                    <th>تاريخ الطلب</th>
                    <th>اسم المنتج</th>
                    <th>كود المنتج</th>
                    <th>الكمية المطلوبة (كرتونة)</th>
                    <th>الكمية المطلوبة (كجم)</th>
                    <th>الوزن الصافي</th>
                    <th class="text-center" style="width: 90px;">الإجراءات</th>
                </tr>
                </thead>
                <tbody>
                @forelse($manufacturing_orders as $order)
                    <tr>
                        <td class="no-wrap" data-label="رقم الأمر">{{ $order->order_number }}</td>
                        <td class="no-wrap" data-label="تاريخ الطلب">{{ $order->order_date }}</td>
                        <td data-label="اسم المنتج">{{ $order->product_name }}</td>
                        <td class="no-wrap" data-label="كود المنتج">{{ $order->product_code }}</td>
                        <td data-label="الكمية المطلوبة (كرتونة)">{{ $order->required_quantity_cartons }}</td>
                        <td data-label="الكمية المطلوبة (كجم)">{{ $order->required_quantity_kg }}</td>
                        <td data-label="الوزن الصافي">{{ $order->unit_weight_kg }}</td>
                        <td class="text-md-center" data-label="الإجراءات">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.manufacturing-order.edit', $order->id) }}" class="btn btn-primary" aria-label="تعديل">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <a href="javascript:void(0);"
                                   onclick="if(confirm('هل أنت متأكد من حذف هذا الطلب؟')) {
                                       document.getElementById('delete_order-{{ $order->id }}').submit();
                                   } else {
                                       return false;
                                   }"
                                   class="btn btn-danger" aria-label="حذف">
                                    <i class="fa fa-trash"></i>
                                </a>
                                <form method="post" class="d-none" id="delete_order-{{ $order->id }}"
                                      action="{{ route('admin.manufacturing-order.destroy', $order->id) }}">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="8" class="text-center">لا توجد طلبات تصنيع</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($manufacturing_orders->hasPages())
            <div class="card-footer bg-white d-flex justify-content-center justify-content-md-end pagination-wrapper">
                {!! $manufacturing_orders->appends(request()->all())->links() !!}
            </div>
        @endif
    </div>
@endsection

@section('script')
<script>
    // تحديد الكل
    $(function () {
        $('#checkAll').click(function () {
            var selected = this.checked;
            $(':checkbox').each(function () {
                this.checked = selected;
            });
        });
    });

</script>
@endsection
