@extends('layouts.admin')

@section('title', 'إدارة ومراقبة الإعلانات المنشورة')

@push('styles')
    @vite(['resources/css/admin/pharmacies.css'])
@endpush

@section('content')
<div class="container-fluid px-0">

    <!-- ================= 1. ترويسة الصفحة الأنيقة ================= -->
    <div class="tr-page-header-bar d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="tr-page-title-icon d-inline-flex align-items-center justify-content-center flex-shrink-0">
                <i class="bi bi-megaphone-fill"></i>
            </span>
            <h1 class="tr-page-title-text mb-0">إدارة ومراقبة الإعلانات المنشورة</h1>
        </div>

        <a href="{{ url('/admin/ads/payments') }}"
           class="btn btn-sm tr-btn-approved-nav rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2">
            <i class="bi bi-credit-card-2-front-fill text-success tr-nav-icon"></i>
            <span>المدفوعات والاشتراكات</span>
            <i class="bi bi-arrow-left-short fs-6"></i>
        </a>
    </div>

    <!-- ================= 2. بطاقات إحصائية مدمجة (3 Compact KPI Cards) ================= -->
    <section class="row g-3 mb-3">
        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">الإعلانات النشطة حالياً</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 fw-bolder text-success mb-0 font-monospace">24</h2>
                        <span class="text-success small fw-semibold">معروضة بالمنصة</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-broadcast fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">إجمالي المشاهدات والنقرات</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 tr-text-main fw-bolder mb-0 font-monospace">42,500</h2>
                        <span class="text-info small fw-bold font-monospace">• 1,890 نقرة</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-eye-fill fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">إعلانات موقوفة أو منتهية</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 fw-bolder text-warning mb-0 font-monospace">9</h2>
                        <span class="tr-text-muted small fw-semibold">3 موقوفة • 6 منتهية</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-pause-circle-fill fs-4"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 3. شريط البحث والفلترة في صف واحد متكامل ================= -->
    <section class="tr-pharma-card rounded-4 p-2 px-3 mb-4">
        <form action="#" method="GET" class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2">
            <div class="nav nav-pills tr-filter-pills p-1 rounded-pill d-inline-flex flex-nowrap align-items-center gap-1 flex-shrink-0 overflow-auto">
                <a href="?ad_status=" class="nav-link active rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    الكل <span class="badge rounded-pill bg-white text-success ms-1">33</span>
                </a>
                <a href="?ad_status=active" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    نشط <span class="badge rounded-pill bg-success bg-opacity-15 text-success ms-1">24</span>
                </a>
                <a href="?ad_status=paused" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    موقوف <span class="badge rounded-pill bg-warning bg-opacity-15 text-warning ms-1">3</span>
                </a>
                <a href="?ad_status=expired" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    منتهي <span class="badge rounded-pill bg-secondary bg-opacity-15 tr-text-muted ms-1">6</span>
                </a>
            </div>

            <div class="input-group input-group-sm flex-grow-1">
                <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                    <i class="bi bi-search tr-text-muted"></i>
                </span>
                <input type="text"
                       name="search"
                       class="form-control tr-field border-start-0 rounded-end-pill"
                       placeholder="ابحث بعنوان الإعلان أو اسم الصيدلية المعلنة...">
            </div>

            <button type="submit" class="btn btn-sm tr-btn-teal rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center justify-content-center gap-2 text-nowrap flex-shrink-0">
                <i class="bi bi-funnel-fill"></i>
                <span>تصفية</span>
            </button>
        </form>
    </section>

    <!-- ================= 4. شبكة بطاقات الإعلانات (Clean & Spacious Cards) ================= -->
    <section class="row g-4 mb-4">

        <!-- إعلان 1: نشط (active) -->
        <div class="col-12 col-md-6 col-xl-4">
            <article class="tr-pharma-card tr-pharma-card-hover rounded-4 overflow-hidden h-100 d-flex flex-column">
                <!-- معاينة البنر -->
                <div class="position-relative ratio ratio-21x9 bg-success bg-opacity-10">
                    <div class="d-flex flex-column align-items-center justify-content-center text-success p-3 text-center">
                        <i class="bi bi-image-fill fs-3 mb-1"></i>
                        <span class="fw-bold small text-truncate w-100 px-3">بنر عروض الفيتامينات والمكملات</span>
                    </div>

                    <div class="position-absolute top-0 start-0 p-2">
                        <span class="badge rounded-pill tr-badge-approved bg-body shadow-sm px-2 py-1 small fw-bold d-inline-flex align-items-center gap-1">
                            <i class="bi bi-circle-fill small"></i>
                            <span>نشط</span>
                        </span>
                    </div>
                </div>

                <!-- محتوى البطاقة -->
                <div class="p-4 flex-grow-1 d-flex flex-column">
                    <!-- اسم الصيدلية والعنوان -->
                    <div class="mb-2">
                        <span class="text-success small fw-bold d-inline-flex align-items-center gap-1 mb-1">
                            <i class="bi bi-shop-window"></i>
                            <span>صيدلية الشفاء الحديثة</span>
                        </span>
                        <h2 class="h6 tr-text-main fw-bolder mb-1 text-truncate" title="خصم 25% على جميع الفيتامينات والمكملات الغذائية">
                            خصم 25% على جميع الفيتامينات والمكملات الغذائية
                        </h2>
                        <p class="tr-text-muted small mb-0 text-truncate">
                            باقة الفيتامينات المتكاملة لتقوية المناعة بأسعار مخفضة طوال الشهر مع توصيل مجاني.
                        </p>
                    </div>

                    <!-- شريط إحصائيات بسيط بدون صناديق مزدحمة -->
                    <div class="d-flex align-items-center justify-content-between small tr-text-muted mt-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="tr-text-main fw-bold font-monospace" title="المشاهدات">
                                <i class="bi bi-eye text-info ms-1"></i>14,820
                            </span>
                            <span class="tr-text-main fw-bold font-monospace" title="النقرات">
                                <i class="bi bi-cursor-fill text-success ms-1"></i>642
                            </span>
                        </div>
                        <span class="font-monospace" title="تاريخ الانتهاء">
                            <i class="bi bi-calendar-event text-success ms-1"></i>2026-12-25
                        </span>
                    </div>

                    <hr class="tr-divider my-3">

                    <!-- أزرار التحكم المتوازنة -->
                    <div class="mt-auto d-flex align-items-center gap-2">
                        <button type="button"
                                class="btn btn-sm tr-btn-teal rounded-pill flex-grow-1 py-2 fw-bold"
                                data-bs-toggle="modal"
                                data-bs-target="#inspectAdModal-1">
                            <i class="bi bi-eye ms-1"></i> معاينة الإعلان
                        </button>

                        <button type="button"
                                class="btn btn-sm tr-btn-requests rounded-circle p-0 flex-shrink-0"
                                style="width: 34px; height: 34px;"
                                title="إيقاف مؤقت"
                                aria-label="إيقاف مؤقت">
                            <i class="bi bi-pause-fill"></i>
                        </button>

                        <button type="button"
                                class="btn btn-sm tr-btn-danger-soft rounded-circle p-0 flex-shrink-0"
                                style="width: 34px; height: 34px;"
                                title="حذف الإعلان"
                                aria-label="حذف الإعلان"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteAdModal-1">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </div>
                </div>
            </article>
        </div>

        <!-- إعلان 2: موقوف (paused) -->
        <div class="col-12 col-md-6 col-xl-4">
            <article class="tr-pharma-card tr-pharma-card-hover rounded-4 overflow-hidden h-100 d-flex flex-column">
                <div class="position-relative ratio ratio-21x9 bg-warning bg-opacity-10">
                    <div class="d-flex flex-column align-items-center justify-content-center text-warning p-3 text-center">
                        <i class="bi bi-image-fill fs-3 mb-1"></i>
                        <span class="fw-bold small text-truncate w-100 px-3">بنر أجهزة قياس السكر والضغط</span>
                    </div>

                    <div class="position-absolute top-0 start-0 p-2">
                        <span class="badge rounded-pill tr-badge-pending bg-body shadow-sm px-2 py-1 small fw-bold d-inline-flex align-items-center gap-1">
                            <i class="bi bi-pause-circle-fill"></i>
                            <span>موقوف</span>
                        </span>
                    </div>
                </div>

                <div class="p-4 flex-grow-1 d-flex flex-column">
                    <div class="mb-2">
                        <span class="text-success small fw-bold d-inline-flex align-items-center gap-1 mb-1">
                            <i class="bi bi-shop-window"></i>
                            <span>صيدلية النور الطبية</span>
                        </span>
                        <h2 class="h6 tr-text-main fw-bolder mb-1 text-truncate" title="فحص السكر والضغط مجاناً عند شراء أي جهاز قياس">
                            فحص السكر والضغط مجاناً عند شراء أي جهاز قياس
                        </h2>
                        <p class="tr-text-muted small mb-0 text-truncate">
                            تشكيلة واسعة من أجهزة فحص السكر وضغط الدم الألمانية المعتمدة بضمان عامين.
                        </p>
                    </div>

                    <div class="d-flex align-items-center justify-content-between small tr-text-muted mt-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="tr-text-main fw-bold font-monospace" title="المشاهدات">
                                <i class="bi bi-eye text-info ms-1"></i>8,310
                            </span>
                            <span class="tr-text-main fw-bold font-monospace" title="النقرات">
                                <i class="bi bi-cursor-fill text-success ms-1"></i>295
                            </span>
                        </div>
                        <span class="font-monospace" title="تاريخ الانتهاء">
                            <i class="bi bi-calendar-event text-warning ms-1"></i>2026-12-10
                        </span>
                    </div>

                    <hr class="tr-divider my-3">

                    <div class="mt-auto d-flex align-items-center gap-2">
                        <button type="button"
                                class="btn btn-sm tr-btn-subtle rounded-pill flex-grow-1 py-2 fw-bold"
                                data-bs-toggle="modal"
                                data-bs-target="#inspectAdModal-2">
                            <i class="bi bi-eye ms-1"></i> معاينة الإعلان
                        </button>

                        <button type="button"
                                class="btn btn-sm tr-btn-success-soft rounded-circle p-0 flex-shrink-0"
                                style="width: 34px; height: 34px;"
                                title="إعادة تفعيل الإعلان"
                                aria-label="إعادة تفعيل الإعلان">
                            <i class="bi bi-play-fill"></i>
                        </button>

                        <button type="button"
                                class="btn btn-sm tr-btn-danger-soft rounded-circle p-0 flex-shrink-0"
                                style="width: 34px; height: 34px;"
                                title="حذف الإعلان"
                                aria-label="حذف الإعلان"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteAdModal-2">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </div>
                </div>
            </article>
        </div>

        <!-- إعلان 3: منتهي (expired) -->
        <div class="col-12 col-md-6 col-xl-4">
            <article class="tr-pharma-card tr-pharma-card-hover rounded-4 overflow-hidden h-100 d-flex flex-column">
                <div class="position-relative ratio ratio-21x9 bg-secondary bg-opacity-10">
                    <div class="d-flex flex-column align-items-center justify-content-center tr-text-muted p-3 text-center">
                        <i class="bi bi-image fs-3 mb-1"></i>
                        <span class="fw-bold small text-truncate w-100 px-3">بنر حملة الوقاية من الإنفلونزا</span>
                    </div>

                    <div class="position-absolute top-0 start-0 p-2">
                        <span class="badge rounded-pill tr-badge-suspended bg-body shadow-sm px-2 py-1 small fw-bold d-inline-flex align-items-center gap-1">
                            <i class="bi bi-clock-history"></i>
                            <span>منتهي</span>
                        </span>
                    </div>
                </div>

                <div class="p-4 flex-grow-1 d-flex flex-column">
                    <div class="mb-2">
                        <span class="text-success small fw-bold d-inline-flex align-items-center gap-1 mb-1">
                            <i class="bi bi-shop-window"></i>
                            <span>صيدلية الساحل التخصصية</span>
                        </span>
                        <h2 class="h6 tr-text-main fw-bolder mb-1 text-truncate" title="توفر لقاح الإنفلونزا الموسمية الرباعي لعام 2026">
                            توفر لقاح الإنفلونزا الموسمية الرباعي لعام 2026
                        </h2>
                        <p class="tr-text-muted small mb-0 text-truncate">
                            احمِ عائلتك من نزلات البرد والإنفلونزا الموسمية مع توفر سلسلة التبريد المعتمدة.
                        </p>
                    </div>

                    <div class="d-flex align-items-center justify-content-between small tr-text-muted mt-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="tr-text-main fw-bold font-monospace" title="المشاهدات">
                                <i class="bi bi-eye text-info ms-1"></i>19,370
                            </span>
                            <span class="tr-text-main fw-bold font-monospace" title="النقرات">
                                <i class="bi bi-cursor-fill text-success ms-1"></i>953
                            </span>
                        </div>
                        <span class="font-monospace" title="تاريخ الانتهاء">
                            <i class="bi bi-calendar-x ms-1"></i>2026-11-20
                        </span>
                    </div>

                    <hr class="tr-divider my-3">

                    <div class="mt-auto d-flex align-items-center gap-2">
                        <button type="button"
                                class="btn btn-sm tr-btn-subtle rounded-pill flex-grow-1 py-2 fw-bold"
                                data-bs-toggle="modal"
                                data-bs-target="#inspectAdModal-1">
                            <i class="bi bi-eye ms-1"></i> معاينة الإعلان
                        </button>

                        <button type="button"
                                class="btn btn-sm tr-btn-danger-soft rounded-circle p-0 flex-shrink-0"
                                style="width: 34px; height: 34px;"
                                title="حذف الإعلان"
                                aria-label="حذف الإعلان"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteAdModal-1">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </div>
                </div>
            </article>
        </div>

    </section>

    <!-- ================= 5. شريط الترقيم (Pagination) ================= -->
    <section class="tr-pharma-card rounded-4 p-3 d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
        <div class="tr-text-muted small fw-semibold">
            عرض <span class="fw-bold tr-text-main">1</span> إلى <span class="fw-bold tr-text-main">3</span> من أصل <span class="fw-bold tr-text-main">33</span> إعلان منشور
        </div>

        <nav aria-label="ترقيم صفحات الإعلانات">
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
     النوافذ المنبثقة للمعاينة والإدارة (Modals)
     ========================================================================== -->

<!-- 1. نافذة المعاينة الكاملة للإعلان (#inspectAdModal-1) -->
<div class="modal fade" id="inspectAdModal-1" tabindex="-1" aria-labelledby="inspectAdModalLabel-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-info bg-opacity-10 text-info p-2 d-inline-flex">
                        <i class="bi bi-megaphone-fill fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="inspectAdModalLabel-1">المعاينة الكاملة للبنر الإعلاني</h5>
                        <small class="tr-text-muted">معرّف الإعلان: #AD-201 | صيدلية الشفاء الحديثة</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <div class="modal-body p-4">
                <div class="tr-pharma-inner-box rounded-4 p-3 mb-4 text-center">
                    <div class="ratio ratio-16x9 rounded-3 bg-success bg-opacity-10 text-success overflow-hidden">
                        <div class="d-flex flex-column align-items-center justify-content-center p-4">
                            <i class="bi bi-image-fill display-1 mb-2"></i>
                            <div class="fw-bolder fs-5">خصم 25% على جميع الفيتامينات والمكملات الغذائية</div>
                            <div class="font-monospace small tr-text-muted mt-1">banner_alshifa_vitamins.jpg</div>
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-7">
                        <h6 class="tr-text-main fw-bolder mb-1">خصم 25% على جميع الفيتامينات والمكملات الغذائية</h6>
                        <p class="tr-text-muted small mb-3 lh-base">
                            احصل على باقة الفيتامينات المتكاملة لتقوية المناعة بأسعار مخفضة طوال الشهر مع خدمة التوصيل المجاني داخل صنعاء. يسري العرض حتى نفاد الكمية.
                        </p>

                        <div class="tr-pharma-inner-box rounded-3 p-2 px-3 small d-flex align-items-center justify-content-between gap-2">
                            <span class="tr-text-muted text-nowrap">رابط التوجيه:</span>
                            <a href="#" target="_blank" rel="noopener noreferrer" class="text-success fw-bold text-truncate font-monospace" dir="ltr">
                                https://teryaq.ye/pharmacies/alshifa/offers
                            </a>
                        </div>
                    </div>

                    <div class="col-12 col-md-5">
                        <ul class="list-group list-group-flush small">
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">الصيدلية المعلنة:</span>
                                <span class="fw-bold tr-text-main">صيدلية الشفاء الحديثة</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">إجمالي المشاهدات:</span>
                                <span class="fw-bolder text-info font-monospace">14,820 مشاهدة</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">إجمالي النقرات:</span>
                                <span class="fw-bolder text-success font-monospace">642 نقرة</span>
                            </li>
                            <li class="list-group-item bg-transparent px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">فترة العرض:</span>
                                <span class="fw-semibold tr-text-main font-monospace">11-25 إلى 12-25</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="modal-footer tr-divider px-4 py-3 justify-content-between">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">إغلاق</button>
                <div class="d-flex gap-2">
                    <button type="button"
                            class="btn btn-outline-danger rounded-pill px-4 fw-bold"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteAdModal-1">
                        <i class="bi bi-trash3 ms-1"></i> إيقاف / حذف الإعلان
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- نافذة المعاينة الكاملة الثانية (#inspectAdModal-2) -->
<div class="modal fade" id="inspectAdModal-2" tabindex="-1" aria-labelledby="inspectAdModalLabel-2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-info bg-opacity-10 text-info p-2 d-inline-flex">
                        <i class="bi bi-megaphone-fill fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="inspectAdModalLabel-2">المعاينة الكاملة للبنر الإعلاني</h5>
                        <small class="tr-text-muted">معرّف الإعلان: #AD-202 | صيدلية النور الطبية</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <div class="modal-body p-4">
                <div class="tr-pharma-inner-box rounded-4 p-3 mb-4 text-center">
                    <div class="ratio ratio-16x9 rounded-3 bg-warning bg-opacity-10 text-warning overflow-hidden">
                        <div class="d-flex flex-column align-items-center justify-content-center p-4">
                            <i class="bi bi-image-fill display-1 mb-2"></i>
                            <div class="fw-bolder fs-5">فحص السكر والضغط مجاناً عند شراء أي جهاز قياس</div>
                            <div class="font-monospace small tr-text-muted mt-1">banner_alnoor_devices.jpg</div>
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-7">
                        <h6 class="tr-text-main fw-bolder mb-1">فحص السكر والضغط مجاناً عند شراء أي جهاز قياس</h6>
                        <p class="tr-text-muted small mb-3 lh-base">
                            تشكيلة واسعة من أجهزة فحص السكر وضغط الدم الألمانية المعتمدة بضمان شامل لمدة عامين لدى فرع المنصورة.
                        </p>

                        <div class="tr-pharma-inner-box rounded-3 p-2 px-3 small d-flex align-items-center justify-content-between gap-2">
                            <span class="tr-text-muted text-nowrap">رابط التوجيه:</span>
                            <a href="#" target="_blank" rel="noopener noreferrer" class="text-success fw-bold text-truncate font-monospace" dir="ltr">
                                https://teryaq.ye/pharmacies/alnoor/devices
                            </a>
                        </div>
                    </div>

                    <div class="col-12 col-md-5">
                        <ul class="list-group list-group-flush small">
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">الصيدلية المعلنة:</span>
                                <span class="fw-bold tr-text-main">صيدلية النور الطبية</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">إجمالي المشاهدات:</span>
                                <span class="fw-bolder text-info font-monospace">8,310 مشاهدة</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">إجمالي النقرات:</span>
                                <span class="fw-bolder text-success font-monospace">295 نقرة</span>
                            </li>
                            <li class="list-group-item bg-transparent px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">فترة العرض:</span>
                                <span class="fw-semibold tr-text-main font-monospace">11-10 إلى 12-10</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="modal-footer tr-divider px-4 py-3 justify-content-between">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">إغلاق</button>
                <div class="d-flex gap-2">
                    <button type="button"
                            class="btn btn-outline-danger rounded-pill px-4 fw-bold"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteAdModal-2">
                        <i class="bi bi-trash3 ms-1"></i> إيقاف / حذف الإعلان
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. نافذة تأكيد إيقاف أو حذف الإعلان (#deleteAdModal-1) -->
<div class="modal fade" id="deleteAdModal-1" tabindex="-1" aria-labelledby="deleteAdModalLabel-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-danger mb-0" id="deleteAdModalLabel-1">
                    <i class="bi bi-exclamation-triangle-fill ms-1"></i> إيقاف أو حذف الإعلان المخالف
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body p-4">
                    <div class="text-center mb-3">
                        <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-inline-flex align-items-center justify-content-center p-3 mb-2">
                            <i class="bi bi-megaphone-fill fs-1"></i>
                        </div>
                        <h6 class="tr-text-main fw-bolder mb-1">إجراء رقابي على إعلان "صيدلية الشفاء الحديثة"</h6>
                        <p class="tr-text-muted small mb-0">
                            يمكنك تعليق ظهور الإعلان مؤقتاً أو حذفه نهائياً مع إرسال إشعار بالمخالفة لإدارة الصيدلية.
                        </p>
                    </div>

                    <div class="mb-3">
                        <label for="ad_action_1" class="form-label tr-text-main fw-bold small">
                            نوع الإجراء الرقابي <span class="text-danger">*</span>
                        </label>
                        <select id="ad_action_1" name="ad_status" class="form-select tr-field rounded-3" required>
                            <option value="paused" selected>تعليق الإعلان مؤقتاً (paused)</option>
                            <option value="rejected">رفض وحذف الإعلان نهائياً (rejected)</option>
                        </select>
                    </div>

                    <div>
                        <label for="violation_reason_1" class="form-label tr-text-main fw-bold small">
                            سبب الإيقاف أو المخالفة لإبلاغ الصيدلية <span class="text-danger">*</span>
                        </label>
                        <textarea id="violation_reason_1"
                                  name="violation_reason"
                                  rows="3"
                                  class="form-control tr-field rounded-3"
                                  placeholder="مثال: الترويج لأدوية وصفية بدون ترخيص إعلاني، أو وجود معلومات طبية غير دقيقة..."
                                  required></textarea>
                    </div>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">تراجع</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-shield-exclamation"></i>
                        <span>تأكيد الإجراء وإبلاغ الصيدلية</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- نافذة تأكيد إيقاف أو حذف الإعلان الثانية (#deleteAdModal-2) -->
<div class="modal fade" id="deleteAdModal-2" tabindex="-1" aria-labelledby="deleteAdModalLabel-2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-danger mb-0" id="deleteAdModalLabel-2">
                    <i class="bi bi-exclamation-triangle-fill ms-1"></i> إيقاف أو حذف الإعلان المخالف
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body p-4">
                    <div class="text-center mb-3">
                        <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-inline-flex align-items-center justify-content-center p-3 mb-2">
                            <i class="bi bi-megaphone-fill fs-1"></i>
                        </div>
                        <h6 class="tr-text-main fw-bolder mb-1">إجراء رقابي على إعلان "صيدلية النور الطبية"</h6>
                        <p class="tr-text-muted small mb-0">
                            يمكنك تعليق ظهور الإعلان مؤقتاً أو حذفه نهائياً مع إرسال إشعار بالمخالفة لإدارة الصيدلية.
                        </p>
                    </div>

                    <div class="mb-3">
                        <label for="ad_action_2" class="form-label tr-text-main fw-bold small">
                            نوع الإجراء الرقابي <span class="text-danger">*</span>
                        </label>
                        <select id="ad_action_2" name="ad_status" class="form-select tr-field rounded-3" required>
                            <option value="paused">تعليق الإعلان مؤقتاً (paused)</option>
                            <option value="rejected" selected>رفض وحذف الإعلان نهائياً (rejected)</option>
                        </select>
                    </div>

                    <div>
                        <label for="violation_reason_2" class="form-label tr-text-main fw-bold small">
                            سبب الإيقاف أو المخالفة لإبلاغ الصيدلية <span class="text-danger">*</span>
                        </label>
                        <textarea id="violation_reason_2"
                                  name="violation_reason"
                                  rows="3"
                                  class="form-control tr-field rounded-3"
                                  placeholder="مثال: الترويج لأدوية وصفية بدون ترخيص إعلاني، أو وجود معلومات طبية غير دقيقة..."
                                  required></textarea>
                    </div>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">تراجع</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-shield-exclamation"></i>
                        <span>تأكيد الإجراء وإبلاغ الصيدلية</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection