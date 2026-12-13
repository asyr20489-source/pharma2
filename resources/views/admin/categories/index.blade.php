@extends('layouts.admin')

@section('title', 'تصنيفات وأقسام الأدوية')

@push('styles')
    @vite(['resources/css/admin/pharmacies.css'])
@endpush

@section('content')
<div class="container-fluid px-0">

    <!-- ================= 1. ترويسة الصفحة الأنيقة (اسم الصفحة + أزرار الأدوية والإضافة) ================= -->
    <div class="tr-page-header-bar d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="tr-page-title-icon d-inline-flex align-items-center justify-content-center flex-shrink-0">
                <i class="bi bi-tags-fill"></i>
            </span>
            <h1 class="tr-page-title-text mb-0">تصنيفات وأقسام الأدوية</h1>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('admin.medicines.index') }}"
               class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2">
                <i class="bi bi-capsule text-success"></i>
                <span>قاعدة الأدوية</span>
            </a>

            <button type="button"
                    class="btn btn-sm tr-btn-teal rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2"
                    data-bs-toggle="modal"
                    data-bs-target="#createCategoryModal">
                <i class="bi bi-plus-circle-fill"></i>
                <span>إضافة تصنيف جديد</span>
            </button>
        </div>
    </div>

    <!-- ================= 2. بطاقات إحصائية مدمجة (3 Compact KPI Cards) ================= -->
    <section class="row g-3 mb-3">
        <!-- إجمالي التصنيفات الدوائية -->
        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">إجمالي التصنيفات الدوائية</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 tr-text-main fw-bolder mb-0 font-monospace">28</h2>
                        <span class="text-success small fw-semibold">قسم علاجي</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-grid-fill fs-4"></i>
                </div>
            </div>
        </div>

        <!-- إجمالي الأدوية المصنفة -->
        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">إجمالي الأدوية المصنفة</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 fw-bolder text-success mb-0 font-monospace">24,350</h2>
                        <span class="tr-text-muted small fw-semibold">مرتبطة بالأقسام</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-capsule fs-4"></i>
                </div>
            </div>
        </div>

        <!-- أكثر تصنيف نشاطاً -->
        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div class="overflow-hidden">
                    <span class="tr-text-muted small fw-bold d-block mb-1">أكثر تصنيف نشاطاً</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h6 tr-text-main fw-bolder mb-0 text-truncate">المسكنات وخافضات الحرارة</h2>
                        <span class="text-warning small fw-bold text-nowrap font-monospace">(1,420)</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-award-fill fs-4"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 3. شريط البحث والفرز في صف واحد متكامل ================= -->
    <section class="tr-pharma-card rounded-4 p-2 px-3 mb-3">
        <form action="#" method="GET" class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center gap-2">
            <!-- حقل البحث يتمدد لملء المساحة -->
            <div class="input-group input-group-sm flex-grow-1">
                <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                    <i class="bi bi-search tr-text-muted"></i>
                </span>
                <input type="text"
                       name="search"
                       class="form-control tr-field border-start-0 rounded-end-pill"
                       placeholder="ابحث باسم التصنيف أو الوصف الطبي...">
            </div>

            <!-- قائمة الفرز -->
            <div class="input-group input-group-sm flex-shrink-0 w-auto">
                <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                    <i class="bi bi-sort-down text-success"></i>
                </span>
                <select name="sort" class="form-select tr-field border-start-0 rounded-end-pill fw-semibold pe-4" aria-label="فرز التصنيفات">
                    <option value="latest" selected>الأحدث إضافة</option>
                    <option value="most_medicines">الأكثر أدوية</option>
                    <option value="alphabetical">الترتيب الأبجدي (أ - ي)</option>
                </select>
            </div>

            <!-- زر التصفية -->
            <button type="submit" class="btn btn-sm tr-btn-teal rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center justify-content-center gap-2 text-nowrap flex-shrink-0">
                <i class="bi bi-funnel-fill"></i>
                <span>تصفية</span>
            </button>
        </form>
    </section>

    <!-- ================= 4. شبكة بطاقات التصنيفات المنظمة ================= -->
    <section class="row g-3 mb-3">

        <!-- التصنيف 1 -->
        <div class="col-12 col-md-6 col-xl-4">
            <article class="tr-pharma-card tr-pharma-card-hover tr-card-status-approved rounded-4 overflow-hidden h-100 d-flex flex-column justify-content-between">
                <div class="p-3">
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <div class="tr-pharma-avatar-sm rounded-3 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                <i class="bi bi-thermometer-half"></i>
                            </div>
                            <div class="overflow-hidden">
                                <h3 class="h6 tr-text-main fw-bolder mb-0 text-truncate" title="المسكنات وخافضات الحرارة">
                                    المسكنات وخافضات الحرارة
                                </h3>
                                <span class="tr-text-muted small font-monospace">#CAT-01</span>
                            </div>
                        </div>

                        <div class="dropdown flex-shrink-0">
                            <button class="btn btn-sm tr-btn-subtle rounded-circle p-1" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="خيارات التصنيف">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end tr-dropdown shadow rounded-3 p-2">
                                <li>
                                    <button type="button"
                                            class="dropdown-item rounded-2 py-2 small fw-semibold"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editCategoryModal-1">
                                        <i class="bi bi-pencil-square text-primary ms-2"></i>تعديل التصنيف
                                    </button>
                                </li>
                                <li><hr class="dropdown-divider tr-divider my-1"></li>
                                <li>
                                    <button type="button"
                                            class="dropdown-item rounded-2 py-2 small fw-semibold text-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteCategoryModal-1">
                                        <i class="bi bi-trash3 ms-2"></i>حذف التصنيف
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <p class="tr-text-muted small mb-0 lh-base">
                        الأدوية المخصصة لتسكين الآلام الخفيفة والمتوسطة وخفض درجات الحرارة مثل الباراسيتامول ومضادات الالتهاب غير الستيرويدية.
                    </p>
                </div>

                <div class="tr-card-footer px-3 py-2 border-top tr-divider d-flex align-items-center justify-content-between">
                    <span class="badge rounded-pill tr-badge-approved px-2 py-1 small fw-bold d-inline-flex align-items-center gap-1">
                        <i class="bi bi-capsule-pill"></i>
                        <span>1,420 دواء</span>
                    </span>

                    <a href="{{ route('admin.medicines.index', ['category_id' => 1]) }}"
                       class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1">
                        <span>عرض الأدوية</span>
                        <i class="bi bi-arrow-left-short"></i>
                    </a>
                </div>
            </article>
        </div>

        <!-- التصنيف 2 -->
        <div class="col-12 col-md-6 col-xl-4">
            <article class="tr-pharma-card tr-pharma-card-hover tr-card-status-approved rounded-4 overflow-hidden h-100 d-flex flex-column justify-content-between">
                <div class="p-3">
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <div class="tr-pharma-avatar-sm rounded-3 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                <i class="bi bi-shield-plus"></i>
                            </div>
                            <div class="overflow-hidden">
                                <h3 class="h6 tr-text-main fw-bolder mb-0 text-truncate" title="المضادات الحيوية">
                                    المضادات الحيوية
                                </h3>
                                <span class="tr-text-muted small font-monospace">#CAT-02</span>
                            </div>
                        </div>

                        <div class="dropdown flex-shrink-0">
                            <button class="btn btn-sm tr-btn-subtle rounded-circle p-1" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="خيارات التصنيف">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end tr-dropdown shadow rounded-3 p-2">
                                <li>
                                    <button type="button"
                                            class="dropdown-item rounded-2 py-2 small fw-semibold"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editCategoryModal-2">
                                        <i class="bi bi-pencil-square text-primary ms-2"></i>تعديل التصنيف
                                    </button>
                                </li>
                                <li><hr class="dropdown-divider tr-divider my-1"></li>
                                <li>
                                    <button type="button"
                                            class="dropdown-item rounded-2 py-2 small fw-semibold text-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteCategoryModal-2">
                                        <i class="bi bi-trash3 ms-2"></i>حذف التصنيف
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <p class="tr-text-muted small mb-0 lh-base">
                        المستحضرات الدوائية المستخدمة لعلاج العدوى البكتيرية بأنواعها المختلفة، وتشمل البنسلينات والسيفالوسبورينات والماكروليدات.
                    </p>
                </div>

                <div class="tr-card-footer px-3 py-2 border-top tr-divider d-flex align-items-center justify-content-between">
                    <span class="badge rounded-pill tr-badge-approved px-2 py-1 small fw-bold d-inline-flex align-items-center gap-1">
                        <i class="bi bi-capsule-pill"></i>
                        <span>980 دواء</span>
                    </span>

                    <a href="{{ route('admin.medicines.index', ['category_id' => 2]) }}"
                       class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1">
                        <span>عرض الأدوية</span>
                        <i class="bi bi-arrow-left-short"></i>
                    </a>
                </div>
            </article>
        </div>

        <!-- التصنيف 3 -->
        <div class="col-12 col-md-6 col-xl-4">
            <article class="tr-pharma-card tr-pharma-card-hover tr-card-status-approved rounded-4 overflow-hidden h-100 d-flex flex-column justify-content-between">
                <div class="p-3">
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <div class="tr-pharma-avatar-sm rounded-3 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                <i class="bi bi-heart-pulse-fill"></i>
                            </div>
                            <div class="overflow-hidden">
                                <h3 class="h6 tr-text-main fw-bolder mb-0 text-truncate" title="أدوية القلب وضغط الدم">
                                    أدوية القلب وضغط الدم
                                </h3>
                                <span class="tr-text-muted small font-monospace">#CAT-03</span>
                            </div>
                        </div>

                        <div class="dropdown flex-shrink-0">
                            <button class="btn btn-sm tr-btn-subtle rounded-circle p-1" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="خيارات التصنيف">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end tr-dropdown shadow rounded-3 p-2">
                                <li>
                                    <button type="button"
                                            class="dropdown-item rounded-2 py-2 small fw-semibold"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editCategoryModal-3">
                                        <i class="bi bi-pencil-square text-primary ms-2"></i>تعديل التصنيف
                                    </button>
                                </li>
                                <li><hr class="dropdown-divider tr-divider my-1"></li>
                                <li>
                                    <button type="button"
                                            class="dropdown-item rounded-2 py-2 small fw-semibold text-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteCategoryModal-3">
                                        <i class="bi bi-trash3 ms-2"></i>حذف التصنيف
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <p class="tr-text-muted small mb-0 lh-base">
                        علاجات ارتفاع ضغط الدم، تنظيم ضربات القلب، مميعات الدم، وأدوية خفض الكوليسترول والدهون الثلاثية للأمراض المزمنة.
                    </p>
                </div>

                <div class="tr-card-footer px-3 py-2 border-top tr-divider d-flex align-items-center justify-content-between">
                    <span class="badge rounded-pill tr-badge-approved px-2 py-1 small fw-bold d-inline-flex align-items-center gap-1">
                        <i class="bi bi-capsule-pill"></i>
                        <span>765 دواء</span>
                    </span>

                    <a href="{{ route('admin.medicines.index', ['category_id' => 3]) }}"
                       class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1">
                        <span>عرض الأدوية</span>
                        <i class="bi bi-arrow-left-short"></i>
                    </a>
                </div>
            </article>
        </div>

    </section>

    <!-- ================= 5. شريط الترقيم (Pagination) ================= -->
    <section class="tr-pharma-card rounded-4 p-3 d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
        <div class="tr-text-muted small fw-semibold">
            عرض <span class="fw-bold tr-text-main">1</span> إلى <span class="fw-bold tr-text-main">3</span> من أصل <span class="fw-bold tr-text-main">28</span> تصنيف دوائي
        </div>

        <nav aria-label="ترقيم صفحات التصنيفات">
            <ul class="pagination pagination-sm tr-pagination mb-0">
                <li class="page-item disabled"><span class="page-link rounded-end-3">السابق</span></li>
                <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item"><a class="page-link rounded-start-3" href="#">التالي</a></li>
            </ul>
        </nav>
    </section>

</div>

<!-- ================= تضمين صفحات الموديول المستقلة ================= -->
@include('admin.categories.partials.create_modal')

@include('admin.categories.partials.edit_modal', [
    'id' => 1,
    'category_name' => 'المسكنات وخافضات الحرارة',
    'description' => 'الأدوية المخصصة لتسكين الآلام الخفيفة والمتوسطة وخفض درجات الحرارة مثل الباراسيتامول ومضادات الالتهاب غير الستيرويدية.',
    'created_at' => '2026-01-10',
    'updated_at' => '2026-11-20'
])
@include('admin.categories.partials.delete_modal', [
    'id' => 1,
    'category_name' => 'المسكنات وخافضات الحرارة',
    'medicines_count' => '1,420'
])

@include('admin.categories.partials.edit_modal', [
    'id' => 2,
    'category_name' => 'المضادات الحيوية',
    'description' => 'المستحضرات الدوائية المستخدمة لعلاج العدوى البكتيرية بأنواعها المختلفة، وتشمل البنسلينات والسيفالوسبورينات والماكروليدات.',
    'created_at' => '2026-01-12',
    'updated_at' => '2026-11-22'
])
@include('admin.categories.partials.delete_modal', [
    'id' => 2,
    'category_name' => 'المضادات الحيوية',
    'medicines_count' => '980'
])

@include('admin.categories.partials.edit_modal', [
    'id' => 3,
    'category_name' => 'أدوية القلب وضغط الدم',
    'description' => 'علاجات ارتفاع ضغط الدم، تنظيم ضربات القلب، مميعات الدم، وأدوية خفض الكوليسترول والدهون الثلاثية للأمراض المزمنة.',
    'created_at' => '2026-02-05',
    'updated_at' => '2026-11-25'
])
@include('admin.categories.partials.delete_modal', [
    'id' => 3,
    'category_name' => 'أدوية القلب وضغط الدم',
    'medicines_count' => '765'
])
@endsection