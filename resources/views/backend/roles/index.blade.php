@extends('layouts.admin')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 card-header-responsive">
        <h6 class="m-0 font-weight-bold text-primary">الأدوار</h6>
        <div class="card-header-actions ml-auto">
            <a href="{{ route('admin.roles.create') }}" class="btn btn-primary btn-sm">
                <i class="fa fa-plus"></i> إضافة دور
            </a>
        </div>
    </div>
    <div class="table-responsive table-responsive-cards">
        <table class="table table-bordered table-hover responsive-table mb-0">
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>الصلاحيات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roles as $role)
                    <tr>
                        <td class="no-wrap" data-label="الاسم">{{ $role->name }}</td>
                        <td data-label="الصلاحيات">
                            {{ implode(', ', $role->permissions->pluck('name')->toArray()) }}
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="2" class="text-center">لا توجد أدوار</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
