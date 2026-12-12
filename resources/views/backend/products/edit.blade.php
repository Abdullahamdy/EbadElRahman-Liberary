@extends('layouts.admin')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 card-header-responsive">
        <h6 class="mb-0 font-weight-bold text-primary">تعديل المنتج: {{ $product->product_name }}</h6>
        <div class="card-header-actions ml-auto">
            <a href="{{ route('admin.products.index') }}" class="btn btn-primary btn-sm">
                <i class="fa fa-home"></i>
                <span>كل المنتجات</span>
            </a>
        </div>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="row">
                @php
                    $fields = [
                        'product_code' => 'كود المنتج',
                        'product_name' => 'اسم المنتج',
                        'source' => 'المصدر',
                        'standard_size' => 'المقاس القياسي',
                        'sample_count' => 'عدد العينات',
                        'net_weight' => 'وزن المنتج بالجرام',
                        'pure_weight' => 'الوزن الصافي بالكيلوجرام',
                        'total_weight' => 'الوزن الإجمالي بالكيلوجرام',
                        'carton_name' => 'اسم الكرتونة',
                        'carton_size' => 'حجم الكرتونة',
                        'carton_weight' => 'وزن الكرتونة',
                        'carton_barcode' => 'باركود الكرتونة',
                        'product_material' => 'مادة المنتج',
                        'product_label_ar' => 'ليبل المنتج (عربي)',
                        'product_label_en' => 'ليبل المنتج (إنجليزي)',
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
                        'stock_percentage' => 'نسبة المخزون',
                    ];
                @endphp

                @foreach($fields as $field => $label)
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="{{ $field }}">{{ $label }}</label>
                            <input
                                type="{{ in_array($field, ['net_weight', 'pure_weight', 'total_weight', 'carton_weight', 'wrapper_weight', 'stock_percentage']) ? 'number' : 'text' }}"
                                step="0.01"
                                name="{{ $field }}"
                                id="{{ $field }}"
                                class="form-control"
                                value="{{ old($field, $product->$field) }}"
                            >
                            @error($field)
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-3 form-actions-responsive">
                <button type="submit" class="btn btn-success">
                    <i class="fa fa-save"></i> حفظ التعديلات
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
