@extends('layouts.admin')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3 card-header-responsive">
            <h6 class="mb-0 font-weight-bold text-primary">تعديل أمر التصنيع: {{ $manufacturing_order->order_number }}</h6>
            <div class="card-header-actions ml-auto">
                <a href="{{ route('admin.manufacturing-order.index') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-home"></i>
                    <span class="text">طلبات التصنيع</span>
                </a>
            </div>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.manufacturing-order.update', $manufacturing_order->id) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="row">
                    {{-- رقم الأمر --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="order_number">رقم أمر التصنيع</label>
                            <input type="text" name="order_number" class="form-control"
                                value="{{ old('order_number', $manufacturing_order->order_number) }}">
                            @error('order_number')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- تاريخ الأمر --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="order_date">تاريخ الأمر</label>
                            <input type="date" name="order_date" class="form-control"
                                value="{{ old('order_date', is_string($manufacturing_order->order_date) ? $manufacturing_order->order_date : $manufacturing_order->order_date?->format('Y-m-d')) }}">
                            @error('order_date')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- اسم المنتج --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="product_name">اسم المنتج</label>
                            <input type="text" name="product_name" class="form-control"
                                value="{{ old('product_name', $manufacturing_order->product_name) }}">
                            @error('product_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- كود المنتج --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="product_code">كود المنتج</label>
                            <input type="text" name="product_code" class="form-control"
                                value="{{ old('product_code', $manufacturing_order->product_code) }}">
                            @error('product_code')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- الكمية المطلوبة بالكرتونة --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="required_quantity_cartons">الكمية المطلوبة (كرتونة)</label>
                            <input type="number" name="required_quantity_cartons" class="form-control"
                                value="{{ old('required_quantity_cartons', $manufacturing_order->required_quantity_cartons) }}">
                            @error('required_quantity_cartons')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- الكمية المطلوبة بالكجم --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="required_quantity_kg">الكمية المطلوبة (كجم)</label>
                            <input type="number" step="0.01" name="required_quantity_kg" class="form-control"
                                value="{{ old('required_quantity_kg', $manufacturing_order->required_quantity_kg) }}">
                            @error('required_quantity_kg')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- كمية المنصرف بالكجم --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="available_quantity_kg">كمية المنصرف (كجم)</label>
                            <input type="number" step="0.01" name="available_quantity_kg" class="form-control"
                                value="{{ old('available_quantity_kg', $manufacturing_order->available_quantity_kg) }}">
                            @error('available_quantity_kg')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- الوزن الصافي بالكجم --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="unit_weight_kg">الوزن الصافي (كجم)</label>
                            <input type="number" step="0.01" name="unit_weight_kg" class="form-control"
                                value="{{ old('unit_weight_kg', $manufacturing_order->unit_weight_kg) }}">
                            @error('unit_weight_kg')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- التعبئة --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="packaging">التعبئة</label>
                            <input type="text" name="packaging" class="form-control"
                                value="{{ old('packaging', $manufacturing_order->packaging) }}">
                            @error('packaging')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- الكرتونة --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="carton_type">الكرتونة</label>
                            <input type="text" name="carton_type" class="form-control"
                                value="{{ old('carton_type', $manufacturing_order->carton_type) }}">
                            @error('carton_type')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- الربطة --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="wrapping">الربطة</label>
                            <input type="text" name="wrapping" class="form-control"
                                value="{{ old('wrapping', $manufacturing_order->wrapping) }}">
                            @error('wrapping')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- الطبلية --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="label">الطبلية</label>
                            <input type="text" name="label" class="form-control"
                                value="{{ old('label', $manufacturing_order->label) }}">
                            @error('label')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- المسافة --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="space">المسافة</label>
                            <input type="text" name="space" class="form-control"
                                value="{{ old('space', $manufacturing_order->space) }}">
                            @error('space')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- العرض --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="width">العرض</label>
                            <input type="text" name="width" class="form-control"
                                value="{{ old('width', $manufacturing_order->width) }}">
                            @error('width')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- حجم الفلاف --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="flap_size">حجم الفلاف</label>
                            <input type="text" name="flap_size" class="form-control"
                                value="{{ old('flap_size', $manufacturing_order->flap_size) }}">
                            @error('flap_size')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- الحجم العام --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="general_size">الحجم العام</label>
                            <input type="text" name="general_size" class="form-control"
                                value="{{ old('general_size', $manufacturing_order->general_size) }}">
                            @error('general_size')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- الكمية الكلية --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="total_quantity">الكمية الكلية</label>
                            <input type="number" name="total_quantity" class="form-control"
                                value="{{ old('total_quantity', $manufacturing_order->total_quantity) }}">
                            @error('total_quantity')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- اللون --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="color">اللون</label>
                            <input type="text" name="color" class="form-control"
                                value="{{ old('color', $manufacturing_order->color) }}">
                            @error('color')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- المطبعة --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="printer">المطبعة</label>
                            <input type="text" name="printer" class="form-control"
                                value="{{ old('printer', $manufacturing_order->printer) }}">
                            @error('printer')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- عدد الاكلايش --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="clash_number">عدد الاكلايش</label>
                            <input type="text" name="clash_number" class="form-control"
                                value="{{ old('clash_number', $manufacturing_order->clash_number) }}">
                            @error('clash_number')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- المرفقات --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="attachments">المرفقات</label>
                            <input type="text" name="attachments" class="form-control"
                                value="{{ old('attachments', $manufacturing_order->attachments) }}">
                            @error('attachments')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- الحالة --}}
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="status">الحالة</label>
                            <select name="status" class="form-control">
                                <option value="1"
                                    {{ old('status', $manufacturing_order->status) == 1 ? 'selected' : '' }}>نشط</option>
                                <option value="0"
                                    {{ old('status', $manufacturing_order->status) == 0 ? 'selected' : '' }}>غير نشط
                                </option>
                            </select>
                            @error('status')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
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
