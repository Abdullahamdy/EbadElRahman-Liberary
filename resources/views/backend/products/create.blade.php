@extends('layouts.admin')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 card-header-responsive">
        <h6 class="mb-0 font-weight-bold text-primary">إضافة منتج جديد</h6>
        <div class="card-header-actions ml-auto">
            <a href="{{ route('admin.products.index') }}" class="btn btn-primary btn-sm">
                <i class="fa fa-boxes"></i> المنتجات
            </a>
        </div>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">

                @php
                    $fields = [
                        'product_code' => 'كود المنتج',
                        'product_name' => 'اسم المنتج',
                        'source' => 'المصدر',
                        'standard_size' => 'الحجم القياسي',
                        'sample_count' => 'عدد العينات',
                        'net_weight' => 'الوزن الصافي (جم)',
                        'pure_weight' => 'الوزن الصافي (كجم)',
                        'total_weight' => 'الوزن الإجمالي (كجم)',
                        'carton_name' => 'اسم الكرتونة',
                        'carton_size' => 'حجم الكرتونة',
                        'carton_weight' => 'وزن الكرتونة',
                        'carton_barcode' => 'باركود الكرتونة',
                        'product_material' => 'مادة المنتج',
                        'product_label_ar' => 'ملصق المنتج (عربي)',
                        'product_label_en' => 'ملصق المنتج (إنجليزي)',
                        'wrapper_material' => 'مادة التغليف',
                        'wrapper_barcode' => 'باركود التغليف',
                        'wrapper_size' => 'حجم التغليف',
                        'wrapper_weight' => 'وزن التغليف',
                        'samples_per_bundle' => 'عدد العينات في الربطة',
                        'bundles_per_carton' => 'عدد الربطات في الكرتونة',
                        'carton_layers' => 'طبقات الكرتونة',
                        'product_thickness' => 'سُمك المنتج',
                        'sheet_width' => 'عرض الشيت',
                        'cartons_per_palette' => 'عدد الكراتين في الطبلية',
                        'stock_percentage' => 'نسبة الهادر/المخزون',
                    ];
                @endphp

                @foreach($fields as $name => $label)
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="{{ $name }}">{{ $label }}</label>
                            <input type="text" name="{{ $name }}" value="{{ old($name) }}" class="form-control">
                            @error($name) <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                @endforeach

            </div>

            <div class="mt-3 form-actions-responsive">
                <button type="submit" class="btn btn-success">
                    <i class="fa fa-save"></i> حفظ
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
