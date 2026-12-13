@extends('layouts.admin')

@section('title', 'تصنيفات وأقسام الأدوية')

@push('styles')
    @vite(['resources/css/admin/pharmacies.css'])
@endpush

@section('content')
<div class="container-fluid px-0">

    <!-- ================= 1. رأس الصفحة المدمج (Sleek Page Hero Header) ================= -->
    <section class="tr-pharma-hero rounded-4 p-3 p-xl-4 mb-4">
        <div class="row g-3 align-items-center justify-content-between">
            <div class="col-12 col-lg-8">
                <div class="d-flex align-items-center gap-3">
                    <div class="tr-pharma-avatar rounded-4 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                        <i class="bi bi-tags-fill"></i>
                    </div>
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <h1 class="h5 tr-text-main fw-bolder mb-0">تصنيفات وأقسام الأدوية</h1>
                            <span class="badge rounded-pill tr-badge-approved px-3 py-1 fw-bold">
                                الدليل المركزي
                            </span>
                        </div>
                        <p class="tr-text-muted small mb-0">
                            تنظيم الفهرس الدوائي للمنصة وتقسيم المستحضرات الطبية لتسهيل البحث والربط مع الصيدليات
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="d-flex align-items-center justify-content-lg-end">
                    <button type="button"
                            class="btn tr-btn-teal rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2"
                            data-bs-toggle="offcanvas"
                            data-bs-target="#addCategoryOffcanvas"
                            aria-controls="addCategoryOffcanvas">
                        <i class="bi bi-plus-circle-fill"></i>
                        <span>إضافة تصنيف جديد</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 2. بطاقات إحصائية مصغّرة (Mini KPIs Row) ================= -->
    <section class="row g-3 mb-4">
        <!-- إجمالي التصنيفات الدوائية -->
        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 p-xl-4 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">إجمالي التصنيفات الدوائية</span>
                    <h2 class="h3 tr-text-main fw-bolder mb-1">28</h2>
                    <span class="text-success small fw-semibold">
                        <i class="bi bi-diagram-3-fill ms-1"></i>قسم علاجي معتمد
                    </span>
                </div>
                <div class="rounded-4 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center p-3">
                    <i class="bi bi-grid-fill fs-2"></i>
                </div>
            </div>
        </div>

        <!-- إجمالي الأدوية المصنفة -->
        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 p-xl-4 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">إجمالي الأدوية المصنفة</span>
                    <h2 class="h3 fw-bolder text-success mb-1">24,350</h2>
                    <span class="tr-text-muted small fw-semibold d-inline-flex align-items-center gap-1">
                        <i class="bi bi-check-circle-fill text-success small"></i> مرتبطة بالتصنيفات
                    </span>
                </div>
                <div class="rounded-4 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center p-3">
                    <i class="bi bi-capsule fs-2"></i>
                </div>
            </div>
        </div>

        <!-- أكثر تصنيف نشاطاً -->
        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 p-xl-4 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">أكثر تصنيف نشاطاً</span>
                    <h2 class="h5 tr-text-main fw-bolder mb-1">المسكنات وخافضات الحرارة</h2>
                    <span class="text-info small fw-bold">
                        <i class="bi bi-fire ms-1"></i>1,420 دواء مسجّل
                    </span>
                </div>
                <div class="rounded-4 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center p-3 flex-shrink-0">
                    <i class="bi bi-award-fill fs-2"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 3. شريط البحث والفرز السريع (Filter & Search Bar) ================= -->
    <section class="tr-pharma-card rounded-4 p-3 mb-4">
        <form action="#" method="GET" class="row g-2 align-items-center justify-content-between">
            <!-- حقل البحث الكبسولي -->
            <div class="col-12 col-md-6 col-xl-5">
                <div class="input-group">
                    <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                        <i class="bi bi-search tr-text-muted"></i>
                    </span>
                    <input type="text"
                           name="search"
                           class="form-control tr-field border-start-0 rounded-end-pill"
                           placeholder="ابحث باسم التصنيف أو الوصف الطبي...">
                </div>
            </div>

            <!-- قائمة الفرز السريع وزر التطبيق -->
            <div class="col-12 col-md-6 col-xl-5">
                <div class="row g-2 align-items-center justify-content-md-end">
                    <div class="col-12 col-sm-7 col-md-8">
                        <div class="input-group">
                            <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                                <i class="bi bi-sort-down text-success"></i>
                            </span>
                            <select name="sort" class="form-select tr-field border-start-0 rounded-end-pill fw-semibold" aria-label="فرز التصنيفات">
                                <option value="latest" selected>الأحدث إضافة</option>
                                <option value="most_medicines">الأكثر أدوية</option>
                                <option value="alphabetical">الترتيب الأبجدي (أ - ي)</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12 col-sm-5 col-md-4">
                        <button type="submit" class="btn tr-btn-teal rounded-pill px-4 py-2 fw-bold w-100 d-inline-flex align-items-center justify-content-center gap-2 text-nowrap">
                            <i class="bi bi-funnel-fill"></i>
                            <span>تصفية</span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </section>

 <!-- ================= 4. شبكة بطاقات التصنيفات العصرية (زر عرض الأدوية مكان التاريخ) ================= -->
    <section class="row g-3 g-xl-4 mb-4">

        <!-- التصنيف 1 -->
        <div class="col-12 col-md-6 col-xl-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-4 bg-success bg-opacity-10 text-success border border-success border-opacity-25 d-flex align-items-center justify-content-center p-3 flex-shrink-0">
                                <i class="bi bi-thermometer-half fs-4"></i>
                            </div>
                            <div>
                                <h3 class="h6 tr-text-main fw-bolder mb-1">المسكنات وخافضات الحرارة</h3>
                                <span class="tr-text-muted small font-monospace">#CAT-01</span>
                            </div>
                        </div>

                        <div class="dropdown">
                            <button class="btn btn-sm tr-btn-subtle rounded-circle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="خيارات التصنيف">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end tr-dropdown shadow rounded-3 p-2">
                                <li>
                                    <button type="button" class="dropdown-item rounded-2 py-2 small fw-semibold" data-bs-toggle="offcanvas" data-bs-target="#editCategoryOffcanvas-1">
                                        <i class="bi bi-pencil-square text-primary ms-2"></i>تعديل التصنيف
                                    </button>
                                </li>
                                <li><hr class="dropdown-divider tr-divider my-1"></li>
                                <li>
                                    <button type="button" class="dropdown-item rounded-2 py-2 small fw-semibold text-danger" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal-1">
                                        <i class="bi bi-trash3 ms-2"></i>حذف التصنيف
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <p class="tr-text-muted small mb-4 lh-base">
                        الأدوية المخصصة لتسكين الآلام الخفيفة والمتوسطة وخفض درجات الحرارة مثل الباراسيتامول ومضادات الالتهاب غير الستيرويدية.
                    </p>
                </div>

                <!-- أسفل البطاقة: عدد الأدوية + زر عرض الأدوية مكان التاريخ -->
                <div class="d-flex align-items-center justify-content-between pt-3 border-top tr-divider mt-auto">
                    <span class="badge rounded-pill tr-badge-approved px-3 py-2 fw-bold d-inline-flex align-items-center gap-1">
                        <i class="bi bi-capsule-pill"></i>
                        <span>1,420 دواء</span>
                    </span>

                    <a href="{{ url('/admin/medicines?category_id=1') }}" class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-1 fw-bold d-inline-flex align-items-center gap-1">
                        <span>عرض الأدوية</span>
                        <i class="bi bi-arrow-left-short"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- التصنيف 2 -->
        <div class="col-12 col-md-6 col-xl-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-4 bg-success bg-opacity-10 text-success border border-success border-opacity-25 d-flex align-items-center justify-content-center p-3 flex-shrink-0">
                                <i class="bi bi-shield-plus fs-4"></i>
                            </div>
                            <div>
                                <h3 class="h6 tr-text-main fw-bolder mb-1">المضادات الحيوية</h3>
                                <span class="tr-text-muted small font-monospace">#CAT-02</span>
                            </div>
                        </div>

                        <div class="dropdown">
                            <button class="btn btn-sm tr-btn-subtle rounded-circle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="خيارات التصنيف">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end tr-dropdown shadow rounded-3 p-2">
                                <li>
                                    <button type="button" class="dropdown-item rounded-2 py-2 small fw-semibold" data-bs-toggle="offcanvas" data-bs-target="#editCategoryOffcanvas-2">
                                        <i class="bi bi-pencil-square text-primary ms-2"></i>تعديل التصنيف
                                    </button>
                                </li>
                                <li><hr class="dropdown-divider tr-divider my-1"></li>
                                <li>
                                    <button type="button" class="dropdown-item rounded-2 py-2 small fw-semibold text-danger" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal-2">
                                        <i class="bi bi-trash3 ms-2"></i>حذف التصنيف
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <p class="tr-text-muted small mb-4 lh-base">
                        المستحضرات الدوائية المستخدمة لعلاج العدوى البكتيرية بأنواعها المختلفة، وتشمل البنسلينات والسيفالوسبورينات والماكروليدات.
                    </p>
                </div>

                <div class="d-flex align-items-center justify-content-between pt-3 border-top tr-divider mt-auto">
                    <span class="badge rounded-pill tr-badge-approved px-3 py-2 fw-bold d-inline-flex align-items-center gap-1">
                        <i class="bi bi-capsule-pill"></i>
                        <span>980 دواء</span>
                    </span>

                    <a href="{{ url('/admin/medicines?category_id=2') }}" class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-1 fw-bold d-inline-flex align-items-center gap-1">
                        <span>عرض الأدوية</span>
                        <i class="bi bi-arrow-left-short"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- التصنيف 3 -->
        <div class="col-12 col-md-6 col-xl-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-4 bg-success bg-opacity-10 text-success border border-success border-opacity-25 d-flex align-items-center justify-content-center p-3 flex-shrink-0">
                                <i class="bi bi-heart-pulse-fill fs-4"></i>
                            </div>
                            <div>
                                <h3 class="h6 tr-text-main fw-bolder mb-1">أدوية القلب وضغط الدم</h3>
                                <span class="tr-text-muted small font-monospace">#CAT-03</span>
                            </div>
                        </div>

                        <div class="dropdown">
                            <button class="btn btn-sm tr-btn-subtle rounded-circle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="خيارات التصنيف">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end tr-dropdown shadow rounded-3 p-2">
                                <li>
                                    <button type="button" class="dropdown-item rounded-2 py-2 small fw-semibold" data-bs-toggle="offcanvas" data-bs-target="#editCategoryOffcanvas-3">
                                        <i class="bi bi-pencil-square text-primary ms-2"></i>تعديل التصنيف
                                    </button>
                                </li>
                                <li><hr class="dropdown-divider tr-divider my-1"></li>
                                <li>
                                    <button type="button" class="dropdown-item rounded-2 py-2 small fw-semibold text-danger" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal-3">
                                        <i class="bi bi-trash3 ms-2"></i>حذف التصنيف
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <p class="tr-text-muted small mb-4 lh-base">
                        علاجات ارتفاع ضغط الدم، تنظيم ضربات القلب، مميعات الدم، وأدوية خفض الكوليسترول والدهون الثلاثية للأمراض المزمنة.
                    </p>
                </div>

                <div class="d-flex align-items-center justify-content-between pt-3 border-top tr-divider mt-auto">
                    <span class="badge rounded-pill tr-badge-approved px-3 py-2 fw-bold d-inline-flex align-items-center gap-1">
                        <i class="bi bi-capsule-pill"></i>
                        <span>765 دواء</span>
                    </span>

                    <a href="{{ url('/admin/medicines?category_id=3') }}" class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-1 fw-bold d-inline-flex align-items-center gap-1">
                        <span>عرض الأدوية</span>
                        <i class="bi bi-arrow-left-short"></i>
                    </a>
                </div>
            </div>
        </div>

    </section>

    <!-- ================= 5. شريط الترقيم (Pagination) ================= -->
    <section class="tr-pharma-card rounded-4 p-3 px-4 d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
        <div class="tr-text-muted small fw-semibold">
            عرض <span class="fw-bold tr-text-main">1</span> إلى <span class="fw-bold tr-text-main">6</span> من أصل <span class="fw-bold tr-text-main">28</span> تصنيف دوائي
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

<!-- ==========================================================================
     اللوحات الجانبية المنزلقة (Offcanvas) والنوافذ المنبثقة (Modals)
     ========================================================================== -->

<!-- 1. لوحة إضافة تصنيف جديد (#addCategoryOffcanvas) -->
<div class="offcanvas offcanvas-end tr-modal border-0 shadow" tabindex="-1" id="addCategoryOffcanvas" aria-labelledby="addCategoryOffcanvasLabel">
    <div class="offcanvas-header border-bottom tr-divider px-4 py-3">
        <div class="d-flex align-items-center gap-2">
            <span class="rounded-3 bg-success bg-opacity-10 text-success p-2 d-inline-flex">
                <i class="bi bi-plus-circle-fill fs-5"></i>
            </span>
            <div>
                <h5 class="offcanvas-title tr-text-main fw-bolder mb-0" id="addCategoryOffcanvasLabel">إضافة تصنيف دوائي جديد</h5>
                <small class="tr-text-muted">جدول Medicine_Categories</small>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="إغلاق"></button>
    </div>

    <div class="offcanvas-body p-4 d-flex flex-column">
        <form action="#" method="POST" class="d-flex flex-column flex-grow-1">
            @csrf
            <div class="mb-3">
                <label for="add_category_name" class="form-label tr-text-main fw-bold small">
                    اسم التصنيف الدوائي (category_name) <span class="text-danger">*</span>
                </label>
                <input type="text"
                       id="add_category_name"
                       name="category_name"
                       class="form-control tr-field rounded-3"
                       placeholder="مثال: المضادات الحيوية"
                       required>
            </div>

            <div class="mb-4">
                <label for="add_description" class="form-label tr-text-main fw-bold small">
                    وصف التصنيف (description)
                </label>
                <textarea id="add_description"
                          name="description"
                          rows="5"
                          class="form-control tr-field rounded-3"
                          placeholder="اكتب وصفاً موجزاً يوضح أنواع الأدوية والمستحضرات التي تندرج ضمن هذا التصنيف..."></textarea>
            </div>

            <div class="mt-auto pt-3 border-top tr-divider d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="offcanvas">إلغاء</button>
                <button type="submit" class="btn tr-btn-teal rounded-pill px-4 fw-bold flex-grow-1">
                    <i class="bi bi-check2-circle ms-1"></i> حفظ التصنيف
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 2. لوحة تعديل التصنيف (#editCategoryOffcanvas-1) -->
<div class="offcanvas offcanvas-end tr-modal border-0 shadow" tabindex="-1" id="editCategoryOffcanvas-1" aria-labelledby="editCategoryOffcanvasLabel-1">
    <div class="offcanvas-header border-bottom tr-divider px-4 py-3">
        <div class="d-flex align-items-center gap-2">
            <span class="rounded-3 bg-primary bg-opacity-10 text-primary p-2 d-inline-flex">
                <i class="bi bi-pencil-square fs-5"></i>
            </span>
            <div>
                <h5 class="offcanvas-title tr-text-main fw-bolder mb-0" id="editCategoryOffcanvasLabel-1">تعديل بيانات التصنيف</h5>
                <small class="tr-text-muted">معرّف التصنيف: #CAT-01</small>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="إغلاق"></button>
    </div>

    <div class="offcanvas-body p-4 d-flex flex-column">
        <form action="#" method="POST" class="d-flex flex-column flex-grow-1">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="edit_category_name_1" class="form-label tr-text-main fw-bold small">
                    اسم التصنيف الدوائي (category_name) <span class="text-danger">*</span>
                </label>
                <input type="text"
                       id="edit_category_name_1"
                       name="category_name"
                       class="form-control tr-field rounded-3"
                       value="المسكنات وخافضات الحرارة"
                       required>
            </div>

            <div class="mb-4">
                <label for="edit_description_1" class="form-label tr-text-main fw-bold small">
                    وصف التصنيف (description)
                </label>
                <textarea id="edit_description_1"
                          name="description"
                          rows="5"
                          class="form-control tr-field rounded-3">الأدوية المخصصة لتسكين الآلام الخفيفة والمتوسطة وخفض درجات الحرارة مثل الباراسيتامول ومضادات الالتهاب غير الستيرويدية.</textarea>
            </div>

            <div class="tr-pharma-inner-box rounded-3 p-3 mb-4 small">
                <div class="d-flex justify-content-between mb-1">
                    <span class="tr-text-muted">تاريخ الإنشاء:</span>
                    <span class="tr-text-main fw-semibold font-monospace">2026-01-10</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="tr-text-muted">آخر تحديث:</span>
                    <span class="tr-text-main fw-semibold font-monospace">2026-11-20</span>
                </div>
            </div>

            <div class="mt-auto pt-3 border-top tr-divider d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="offcanvas">إلغاء</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold flex-grow-1">
                    <i class="bi bi-save ms-1"></i> حفظ التعديلات
                </button>
            </div>
        </form>
    </div>
</div>

<!-- لوحة تعديل التصنيف الثاني (#editCategoryOffcanvas-2) -->
<div class="offcanvas offcanvas-end tr-modal border-0 shadow" tabindex="-1" id="editCategoryOffcanvas-2" aria-labelledby="editCategoryOffcanvasLabel-2">
    <div class="offcanvas-header border-bottom tr-divider px-4 py-3">
        <div class="d-flex align-items-center gap-2">
            <span class="rounded-3 bg-primary bg-opacity-10 text-primary p-2 d-inline-flex">
                <i class="bi bi-pencil-square fs-5"></i>
            </span>
            <div>
                <h5 class="offcanvas-title tr-text-main fw-bolder mb-0" id="editCategoryOffcanvasLabel-2">تعديل بيانات التصنيف</h5>
                <small class="tr-text-muted">معرّف التصنيف: #CAT-02</small>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="إغلاق"></button>
    </div>

    <div class="offcanvas-body p-4 d-flex flex-column">
        <form action="#" method="POST" class="d-flex flex-column flex-grow-1">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="edit_category_name_2" class="form-label tr-text-main fw-bold small">
                    اسم التصنيف الدوائي <span class="text-danger">*</span>
                </label>
                <input type="text"
                       id="edit_category_name_2"
                       name="category_name"
                       class="form-control tr-field rounded-3"
                       value="المضادات الحيوية"
                       required>
            </div>

            <div class="mb-4">
                <label for="edit_description_2" class="form-label tr-text-main fw-bold small">
                    وصف التصنيف
                </label>
                <textarea id="edit_description_2"
                          name="description"
                          rows="5"
                          class="form-control tr-field rounded-3">المستحضرات الدوائية المستخدمة لعلاج العدوى البكتيرية بأنواعها المختلفة، وتشمل البنسلينات والسيفالوسبورينات والماكروليدات.</textarea>
            </div>

            <div class="mt-auto pt-3 border-top tr-divider d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="offcanvas">إلغاء</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold flex-grow-1">
                    <i class="bi bi-save ms-1"></i> حفظ التعديلات
                </button>
            </div>
        </form>
    </div>
</div>

<!-- لوحة تعديل التصنيف الثالث (#editCategoryOffcanvas-3) -->
<div class="offcanvas offcanvas-end tr-modal border-0 shadow" tabindex="-1" id="editCategoryOffcanvas-3" aria-labelledby="editCategoryOffcanvasLabel-3">
    <div class="offcanvas-header border-bottom tr-divider px-4 py-3">
        <div class="d-flex align-items-center gap-2">
            <span class="rounded-3 bg-primary bg-opacity-10 text-primary p-2 d-inline-flex">
                <i class="bi bi-pencil-square fs-5"></i>
            </span>
            <div>
                <h5 class="offcanvas-title tr-text-main fw-bolder mb-0" id="editCategoryOffcanvasLabel-3">تعديل بيانات التصنيف</h5>
                <small class="tr-text-muted">معرّف التصنيف: #CAT-03</small>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="إغلاق"></button>
    </div>

    <div class="offcanvas-body p-4 d-flex flex-column">
        <form action="#" method="POST" class="d-flex flex-column flex-grow-1">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="edit_category_name_3" class="form-label tr-text-main fw-bold small">
                    اسم التصنيف الدوائي <span class="text-danger">*</span>
                </label>
                <input type="text"
                       id="edit_category_name_3"
                       name="category_name"
                       class="form-control tr-field rounded-3"
                       value="أدوية القلب وضغط الدم"
                       required>
            </div>

            <div class="mb-4">
                <label for="edit_description_3" class="form-label tr-text-main fw-bold small">
                    وصف التصنيف
                </label>
                <textarea id="edit_description_3"
                          name="description"
                          rows="5"
                          class="form-control tr-field rounded-3">علاجات ارتفاع ضغط الدم، تنظيم ضربات القلب، مميعات الدم، وأدوية خفض الكوليسترول والدهون الثلاثية للأمراض المزمنة.</textarea>
            </div>

            <div class="mt-auto pt-3 border-top tr-divider d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="offcanvas">إلغاء</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold flex-grow-1">
                    <i class="bi bi-save ms-1"></i> حفظ التعديلات
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 3. نافذة تأكيد الحذف (#deleteCategoryModal-1 - تصنيف يحتوي على أدوية مرتبطة) -->
<div class="modal fade" id="deleteCategoryModal-1" tabindex="-1" aria-labelledby="deleteCategoryModalLabel-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-danger mb-0" id="deleteCategoryModalLabel-1">
                    <i class="bi bi-exclamation-triangle-fill ms-1"></i> تأكيد حذف التصنيف الدوائي
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body p-4 text-center">
                    <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-inline-flex align-items-center justify-content-center p-3 mb-3">
                        <i class="bi bi-trash3-fill fs-1"></i>
                    </div>
                    <h6 class="tr-text-main fw-bolder mb-2">
                        هل أنت متأكد من حذف تصنيف <span class="text-danger">"المسكنات وخافضات الحرارة"</span>؟
                    </h6>

                    <div class="alert alert-warning border-0 rounded-3 text-end small py-2 px-3 mb-0">
                        <i class="bi bi-info-circle-fill ms-1"></i>
                        <strong>تنبيه:</strong> يوجد حالياً <strong>1,420 دواء</strong> مرتبطاً بهذا التصنيف في الفهرس المركزي. يُرجى نقل الأدوية إلى تصنيف آخر أو تأكيد الحذف بحذر.
                    </div>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">تراجع</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold">
                        <i class="bi bi-trash3 ms-1"></i> نعم، احذف التصنيف
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- نافذة تأكيد الحذف للتصنيف الثاني (#deleteCategoryModal-2) -->
<div class="modal fade" id="deleteCategoryModal-2" tabindex="-1" aria-labelledby="deleteCategoryModalLabel-2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-danger mb-0" id="deleteCategoryModalLabel-2">
                    <i class="bi bi-exclamation-triangle-fill ms-1"></i> تأكيد حذف التصنيف الدوائي
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body p-4 text-center">
                    <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-inline-flex align-items-center justify-content-center p-3 mb-3">
                        <i class="bi bi-trash3-fill fs-1"></i>
                    </div>
                    <h6 class="tr-text-main fw-bolder mb-2">
                        هل أنت متأكد من حذف تصنيف <span class="text-danger">"المضادات الحيوية"</span>؟
                    </h6>

                    <div class="alert alert-warning border-0 rounded-3 text-end small py-2 px-3 mb-0">
                        <i class="bi bi-info-circle-fill ms-1"></i>
                        <strong>تنبيه:</strong> يوجد حالياً <strong>980 دواء</strong> مرتبطاً بهذا التصنيف. لا يمكن التراجع بعد تنفيذ الحذف.
                    </div>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">تراجع</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold">
                        <i class="bi bi-trash3 ms-1"></i> نعم، احذف التصنيف
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- نافذة تأكيد الحذف للتصنيف الثالث (#deleteCategoryModal-3) -->
<div class="modal fade" id="deleteCategoryModal-3" tabindex="-1" aria-labelledby="deleteCategoryModalLabel-3" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-danger mb-0" id="deleteCategoryModalLabel-3">
                    <i class="bi bi-exclamation-triangle-fill ms-1"></i> تأكيد حذف التصنيف الدوائي
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body p-4 text-center">
                    <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-inline-flex align-items-center justify-content-center p-3 mb-3">
                        <i class="bi bi-trash3-fill fs-1"></i>
                    </div>
                    <h6 class="tr-text-main fw-bolder mb-2">
                        هل أنت متأكد من حذف تصنيف <span class="text-danger">"أدوية القلب وضغط الدم"</span>؟
                    </h6>

                    <div class="alert alert-warning border-0 rounded-3 text-end small py-2 px-3 mb-0">
                        <i class="bi bi-info-circle-fill ms-1"></i>
                        <strong>تنبيه:</strong> يوجد حالياً <strong>765 دواء</strong> مرتبطاً بهذا التصنيف في قاعدة البيانات.
                    </div>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">تراجع</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold">
                        <i class="bi bi-trash3 ms-1"></i> نعم، احذف التصنيف
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection