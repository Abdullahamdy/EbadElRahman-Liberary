@extends('layouts.admin')

@section('content')
   <div class="card shadow mb-4">
       <div class="card-header py-3 card-header-responsive">
           <h6 class="mb-0 font-weight-bold text-primary">إنشاء أمر تصنيع جديد</h6>

           <div class="card-header-actions ml-auto">
               <a href="{{ route('admin.manufacturing-order.index') }}" class="btn btn-primary btn-sm">
                   <span><i class="fa fa-home"></i></span>
                   <span class="text">طلبات التصنيع</span>
               </a>
           </div>
       </div>

       <div class="card-body">
           <form action="{{ route('admin.manufacturing-order.store') }}" method="POST" enctype="multipart/form-data">
               @csrf
               <div class="row">

                   {{-- رقم أمر التصنيع --}}
                   <div class="col-12 col-sm-6 col-lg-4">
                       <div class="form-group">
                           <label for="order_number">رقم أمر التصنيع</label>
                           <input type="text" name="order_number" value="{{ old('order_number') }}" class="form-control">
                           @error('order_number') <span class="text-danger">{{ $message }}</span> @enderror
                       </div>
                   </div>

                   {{-- تاريخ الأمر --}}
                   <div class="col-12 col-sm-6 col-lg-4">
                       <div class="form-group">
                           <label for="order_date">تاريخ الأمر</label>
                           <input type="date" name="order_date" value="{{ old('order_date') }}" class="form-control">
                           @error('order_date') <span class="text-danger">{{ $message }}</span> @enderror
                       </div>
                   </div>

                   {{-- اسم المنتج --}}
                   <div class="col-12 col-sm-6 col-lg-4">
                       <div class="form-group">
                           <label for="product_name">اسم المنتج</label>
                           <input type="text" name="product_name" value="{{ old('product_name') }}" class="form-control">
                           @error('product_name') <span class="text-danger">{{ $message }}</span> @enderror
                       </div>
                   </div>

                   {{-- كود المنتج --}}
                   <div class="col-12 col-sm-6 col-lg-4">
                       <div class="form-group">
                           <label for="product_code">كود المنتج</label>
                           <input type="text" name="product_code" value="{{ old('product_code') }}" class="form-control">
                           @error('product_code') <span class="text-danger">{{ $message }}</span> @enderror
                       </div>
                   </div>

                   {{-- الكمية المطلوبة (كرتونة) --}}
                   <div class="col-12 col-sm-6 col-lg-4">
                       <div class="form-group">
                           <label for="required_quantity_cartons">الكمية المطلوبة (كرتونة)</label>
                           <input type="number" name="required_quantity_cartons" value="{{ old('required_quantity_cartons') }}" class="form-control">
                           @error('required_quantity_cartons') <span class="text-danger">{{ $message }}</span> @enderror
                       </div>
                   </div>

                   {{-- الكمية المطلوبة (كجم) --}}
                   <div class="col-12 col-sm-6 col-lg-4">
                       <div class="form-group">
                           <label for="required_quantity_kg">الكمية المطلوبة (كجم)</label>
                           <input type="number" step="0.01" name="required_quantity_kg" value="{{ old('required_quantity_kg') }}" class="form-control">
                           @error('required_quantity_kg') <span class="text-danger">{{ $message }}</span> @enderror
                       </div>
                   </div>

                   {{-- الوزن الصافي (كجم) --}}
                   <div class="col-12 col-sm-6 col-lg-4">
                       <div class="form-group">
                           <label for="unit_weight_kg">الوزن الصافي (كجم)</label>
                           <input type="number" step="0.01" name="unit_weight_kg" value="{{ old('unit_weight_kg') }}" class="form-control">
                           @error('unit_weight_kg') <span class="text-danger">{{ $message }}</span> @enderror
                       </div>
                   </div>

                   {{-- التعبئة --}}
                   <div class="col-12 col-sm-6 col-lg-4">
                       <div class="form-group">
                           <label for="packaging">التعبئة</label>
                           <input type="text" name="packaging" value="{{ old('packaging') }}" class="form-control">
                           @error('packaging') <span class="text-danger">{{ $message }}</span> @enderror
                       </div>
                   </div>

                   {{-- الكرتونة --}}
                   <div class="col-12 col-sm-6 col-lg-4">
                       <div class="form-group">
                           <label for="carton_type">الكرتونة</label>
                           <input type="text" name="carton_type" value="{{ old('carton_type') }}" class="form-control">
                           @error('carton_type') <span class="text-danger">{{ $message }}</span> @enderror
                       </div>
                   </div>

                   {{-- الربطة --}}
                   <div class="col-12 col-sm-6 col-lg-4">
                       <div class="form-group">
                           <label for="wrapping">الربطة</label>
                           <input type="text" name="wrapping" value="{{ old('wrapping') }}" class="form-control">
                           @error('wrapping') <span class="text-danger">{{ $message }}</span> @enderror
                       </div>
                   </div>

                   {{-- الطبلية --}}
                   <div class="col-12 col-sm-6 col-lg-4">
                       <div class="form-group">
                           <label for="label">الطبلية</label>
                           <input type="text" name="label" value="{{ old('label') }}" class="form-control">
                           @error('label') <span class="text-danger">{{ $message }}</span> @enderror
                       </div>
                   </div>

                   {{-- المسافة --}}
                   <div class="col-12 col-sm-6 col-lg-4">
                       <div class="form-group">
                           <label for="space">المسافة</label>
                           <input type="text" name="space" value="{{ old('space') }}" class="form-control">
                           @error('space') <span class="text-danger">{{ $message }}</span> @enderror
                       </div>
                   </div>

                   {{-- العرض --}}
                   <div class="col-12 col-sm-6 col-lg-4">
                       <div class="form-group">
                           <label for="width">العرض</label>
                           <input type="text" name="width" value="{{ old('width') }}" class="form-control">
                           @error('width') <span class="text-danger">{{ $message }}</span> @enderror
                       </div>
                   </div>

                   {{-- حجم الفلاف --}}
                   <div class="col-12 col-sm-6 col-lg-4">
                       <div class="form-group">
                           <label for="flap_size">حجم الفلاف</label>
                           <input type="text" name="flap_size" value="{{ old('flap_size') }}" class="form-control">
                           @error('flap_size') <span class="text-danger">{{ $message }}</span> @enderror
                       </div>
                   </div>

                   {{-- الحجم العام --}}
                   <div class="col-12 col-sm-6 col-lg-4">
                       <div class="form-group">
                           <label for="general_size">الحجم العام</label>
                           <input type="text" name="general_size" value="{{ old('general_size') }}" class="form-control">
                           @error('general_size') <span class="text-danger">{{ $message }}</span> @enderror
                       </div>
                   </div>

                   {{-- الكمية الكلية --}}
                   <div class="col-12 col-sm-6 col-lg-4">
                       <div class="form-group">
                           <label for="total_quantity">الكمية الكلية</label>
                           <input type="number" name="total_quantity" value="{{ old('total_quantity') }}" class="form-control">
                           @error('total_quantity') <span class="text-danger">{{ $message }}</span> @enderror
                       </div>
                   </div>

                   {{-- اللون --}}
                   <div class="col-12 col-sm-6 col-lg-4">
                       <div class="form-group">
                           <label for="color">اللون</label>
                           <input type="text" name="color" value="{{ old('color') }}" class="form-control">
                           @error('color') <span class="text-danger">{{ $message }}</span> @enderror
                       </div>
                   </div>

                   {{-- المطبعة --}}
                   <div class="col-12 col-sm-6 col-lg-4">
                       <div class="form-group">
                           <label for="printer">المطبعة</label>
                           <input type="text" name="printer" value="{{ old('printer') }}" class="form-control">
                           @error('printer') <span class="text-danger">{{ $message }}</span> @enderror
                       </div>
                   </div>

                   {{-- عدد الاكلايش --}}
                   <div class="col-12 col-sm-6 col-lg-4">
                       <div class="form-group">
                           <label for="clash_number">عدد الاكلايش</label>
                           <input type="text" name="clash_number" value="{{ old('clash_number') }}" class="form-control">
                           @error('clash_number') <span class="text-danger">{{ $message }}</span> @enderror
                       </div>
                   </div>

                   {{-- المرفقات --}}
                   <div class="col-12 col-sm-6 col-lg-4">
                       <div class="form-group">
                           <label for="attachments">المرفقات</label>
                           <input type="text" name="attachments" value="{{ old('attachments') }}" class="form-control">
                           @error('attachments') <span class="text-danger">{{ $message }}</span> @enderror
                       </div>
                   </div>

                   {{-- الحالة --}}
                   <div class="col-12 col-sm-6 col-lg-4">
                       <div class="form-group">
                           <label for="status">الحالة</label>
                           <select name="status" class="form-control">
                               <option value="">اختر الحالة</option>
                               <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>نشط</option>
                               <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>غير نشط</option>
                           </select>
                           @error('status') <span class="text-danger">{{ $message }}</span> @enderror
                       </div>
                   </div>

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
