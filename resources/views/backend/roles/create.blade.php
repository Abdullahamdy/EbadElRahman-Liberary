@extends('layouts.admin')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 card-header-responsive">
        <h6 class="m-0 font-weight-bold text-primary">إنشاء دور جديد</h6>
        <div class="card-header-actions ml-auto">
            <a href="{{ route('admin.roles.index') }}" class="btn btn-primary btn-sm">
                <i class="fa fa-home"></i>
                <span>الأدوار</span>
            </a>
        </div>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.roles.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>اسم الدور</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="form-group">
                <label>الصلاحيات</label>
                <div class="row">
                    @foreach($permissions as $permission)
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-2">
                            <label>
                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}">
                                {{ $permission->name }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-3 form-actions-responsive">
                <button type="submit" class="btn btn-success">حفظ</button>
            </div>
        </form>
    </div>
</div>
@endsection
