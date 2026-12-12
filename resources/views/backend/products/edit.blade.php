@extends('layouts.admin')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3 card-header-responsive">
            <h6 class="m-0 font-weight-bold text-primary">تعديل المنتج: {{ $product->display_name }}</h6>
            <div class="card-header-actions ml-auto">
                <a href="{{ route('admin.products.index') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-boxes"></i> كل المنتجات
                </a>
            </div>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <h6 class="font-weight-bold text-dark border-bottom pb-2 mb-3">البيانات الأساسية</h6>
                <div class="row">
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="name">اسم المنتج <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name', $product->name ?? $product->product_name) }}" class="form-control" required>
                            @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="product_code">كود المنتج / SKU</label>
                            <input type="text" name="product_code" id="product_code" value="{{ old('product_code', $product->product_code) }}" class="form-control">
                            @error('product_code') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="product_category_id">الصنف</label>
                            <select name="product_category_id" id="product_category_id" class="form-control">
                                <option value="">اختر الصنف</option>
                                @foreach($categories as $mainCategory)
                                    <option value="{{ $mainCategory->id }}" {{ (string) old('product_category_id', $product->product_category_id) === (string) $mainCategory->id ? 'selected' : '' }}>
                                        {{ $mainCategory->name }}
                                    </option>
                                    @foreach($mainCategory->children as $childCategory)
                                        <option value="{{ $childCategory->id }}" {{ (string) old('product_category_id', $product->product_category_id) === (string) $childCategory->id ? 'selected' : '' }}>
                                            — {{ $childCategory->name }}
                                        </option>
                                    @endforeach
                                @endforeach
                            </select>
                            @error('product_category_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="product_type">نوع المنتج <span class="text-danger">*</span></label>
                            <select name="product_type" id="product_type" class="form-control" required>
                                @foreach($productTypes as $key => $label)
                                    <option value="{{ $key }}" {{ old('product_type', $product->product_type) === $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('product_type') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="price">السعر (ج.م) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="price" id="price" value="{{ old('price', $product->price) }}" class="form-control" required>
                            @error('price') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="discount_price">سعر بعد الخصم (ج.م)</label>
                            <input type="number" step="0.01" min="0" name="discount_price" id="discount_price" value="{{ old('discount_price', $product->discount_price) }}" class="form-control">
                            @error('discount_price') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="quantity">الكمية المتاحة <span class="text-danger">*</span></label>
                            <input type="number" min="0" name="quantity" id="quantity" value="{{ old('quantity', $product->quantity) }}" class="form-control" required>
                            @error('quantity') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="weight">الوزن (جرام)</label>
                            <input type="number" step="0.01" min="0" name="weight" id="weight" value="{{ old('weight', $product->weight) }}" class="form-control">
                            @error('weight') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="unit">الوحدة</label>
                            <input type="text" name="unit" id="unit" value="{{ old('unit', $product->unit) }}" class="form-control">
                            @error('unit') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="status">الحالة <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="1" {{ old('status', $product->status) == 1 ? 'selected' : '' }}>نشط</option>
                                <option value="0" {{ old('status', $product->status) == 0 ? 'selected' : '' }}>غير نشط</option>
                            </select>
                            @error('status') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4 d-flex align-items-center">
                        <div class="form-group mb-0 mt-sm-3">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="featured" name="featured" value="1" {{ old('featured', $product->featured) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="featured">عرض كمنتج مميز</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="cover">صورة المنتج</label>
                            @if($product->cover && file_exists(public_path($product->cover)))
                                <div class="mb-2">
                                    <img src="{{ asset($product->cover) }}" alt="{{ $product->display_name }}" class="rounded border" style="width: 80px; height: 80px; object-fit: cover;">
                                </div>
                            @endif
                            <input type="file" name="cover" id="cover" class="form-control-file" accept="image/*">
                            @error('cover') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <h6 class="font-weight-bold text-dark border-bottom pb-2 mt-3 mb-3">تفاصيل الكتب / العلامة التجارية</h6>
                <div class="row">
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="form-group">
                            <label for="brand_or_publisher">دار النشر / العلامة التجارية</label>
                            <input type="text" name="brand_or_publisher" id="brand_or_publisher" value="{{ old('brand_or_publisher', $product->brand_or_publisher) }}" class="form-control">
                            @error('brand_or_publisher') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="form-group">
                            <label for="author_or_origin">المؤلف / المنشأ / المكونات</label>
                            <input type="text" name="author_or_origin" id="author_or_origin" value="{{ old('author_or_origin', $product->author_or_origin) }}" class="form-control">
                            @error('author_or_origin') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="form-group">
                            <label for="stage_or_grade">المرحلة / الصف الدراسي (للكتب)</label>
                            <input type="text" name="stage_or_grade" id="stage_or_grade" value="{{ old('stage_or_grade', $product->stage_or_grade) }}" class="form-control">
                            @error('stage_or_grade') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="form-group">
                            <label for="subject">المادة الدراسية (للكتب)</label>
                            <input type="text" name="subject" id="subject" value="{{ old('subject', $product->subject) }}" class="form-control">
                            @error('subject') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <label for="description">وصف المنتج</label>
                            <textarea name="description" id="description" rows="3" class="form-control">{{ old('description', $product->description) }}</textarea>
                            @error('description') <span class="text-danger small">{{ $message }}</span> @enderror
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
