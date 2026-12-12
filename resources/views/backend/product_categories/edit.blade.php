@extends('layouts.admin')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3 card-header-responsive">
            <h6 class="m-0 font-weight-bold text-primary">تعديل الصنف: {{ $category->name }}</h6>
            <div class="card-header-actions ml-auto">
                <a href="{{ route('admin.product_categories.index') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-tags"></i> كل الأصناف
                </a>
            </div>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.product_categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <div class="row">
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="name">اسم الصنف <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" class="form-control" required>
                            @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <label for="parent_id">التصنيف الرئيسي</label>
                            <select name="parent_id" id="parent_id" class="form-control">
                                <option value="">تصنيف رئيسي (بدون أب)</option>
                                @foreach($mainCategories as $mainCategory)
                                    <option value="{{ $mainCategory->id }}" {{ (string) old('parent_id', $category->parent_id) === (string) $mainCategory->id ? 'selected' : '' }}>
                                        {{ $mainCategory->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('parent_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-2">
                        <div class="form-group">
                            <label for="status">الحالة <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="1" {{ old('status', $category->status) == 1 ? 'selected' : '' }}>نشط</option>
                                <option value="0" {{ old('status', $category->status) == 0 ? 'selected' : '' }}>غير نشط</option>
                            </select>
                            @error('status') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-2">
                        <div class="form-group">
                            <label for="sort_order">الترتيب</label>
                            <input type="number" min="0" name="sort_order" id="sort_order" value="{{ old('sort_order', $category->sort_order) }}" class="form-control">
                            @error('sort_order') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="cover">صورة الصنف</label>
                            @if($category->cover && file_exists(public_path($category->cover)))
                                <div class="mb-2">
                                    <img src="{{ asset($category->cover) }}" alt="{{ $category->name }}" class="rounded border" style="width: 80px; height: 80px; object-fit: cover;">
                                </div>
                            @endif
                            <input type="file" name="cover" id="cover" class="form-control-file" accept="image/*">
                            @error('cover') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <label for="description">الوصف</label>
                            <textarea name="description" id="description" rows="3" class="form-control">{{ old('description', $category->description) }}</textarea>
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
