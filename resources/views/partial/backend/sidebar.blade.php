<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <div class="d-flex align-items-center justify-content-between px-2 px-md-0">
        <a class="sidebar-brand d-flex align-items-center justify-content-center flex-grow-1" href="{{ route('admin.index') }}">
            <div class="sidebar-brand-icon rotate-n-15">
                <i class="fas fa-laugh-wink"></i>
            </div>
            <div class="sidebar-brand-text mx-3">{{ config('app.name') }}</div>
        </a>
        <button id="sidebarCloseMobile" type="button" class="btn btn-link text-white d-md-none p-2" aria-label="إغلاق القائمة">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <hr class="sidebar-divider my-0">

    {{-- الأصناف --}}
    @canany(['عرض الأصناف', 'إنشاء الأصناف', 'تعديل الأصناف', 'حذف الأصناف'])
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseCategories"
               aria-expanded="false" aria-controls="collapseCategories">
                <i class="fas fa-tags"></i>
                <span>الأصناف</span>
            </a>
            <div id="collapseCategories" class="collapse" aria-labelledby="headingCategories" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('admin.product_categories.index') }}">كل الأصناف</a>
                    @can('إنشاء الأصناف')
                        <a class="collapse-item" href="{{ route('admin.product_categories.create') }}">إضافة صنف جديد</a>
                    @endcan
                </div>
            </div>
        </li>
    @endcanany

    {{-- المنتجات --}}
    @canany(['عرض المنتجات', 'إنشاء المنتجات', 'تعديل المنتجات', 'حذف المنتجات'])
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseProducts"
               aria-expanded="false" aria-controls="collapseProducts">
                <i class="fas fa-box"></i>
                <span>المنتجات</span>
            </a>
            <div id="collapseProducts" class="collapse" aria-labelledby="headingProducts" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('admin.products.index') }}">كل المنتجات</a>
                    @can('إنشاء المنتجات')
                        <a class="collapse-item" href="{{ route('admin.products.create') }}">إضافة منتج جديد</a>
                    @endcan
                </div>
            </div>
        </li>
    @endcanany

    {{-- أوامر التصنيع --}}
    @canany(['عرض أوامر التصنيع', 'إنشاء أوامر التصنيع', 'تعديل أوامر التصنيع', 'حذف أوامر التصنيع'])
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseOrders"
               aria-expanded="false" aria-controls="collapseOrders">
                <i class="fas fa-industry"></i>
                <span>طلبات التصنيع</span>
            </a>
            <div id="collapseOrders" class="collapse" aria-labelledby="headingOrders" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('admin.manufacturing-order.index') }}">كل الطلبات</a>
                </div>
            </div>
        </li>
    @endcanany

    {{-- الأدوار والصلاحيات --}}
    @canany(['عرض الأدوار', 'إنشاء الأدوار', 'تعديل الأدوار', 'حذف الأدوار'])
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseRoles"
               aria-expanded="false" aria-controls="collapseRoles">
                <i class="fas fa-user-shield"></i>
                <span>الأدوار والصلاحيات</span>
            </a>
            <div id="collapseRoles" class="collapse" aria-labelledby="headingRoles" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('admin.roles.index') }}">إدارة الأدوار</a>
                </div>
            </div>
        </li>
    @endcanany

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle" type="button" aria-label="تصغير القائمة"></button>
    </div>

</ul>
