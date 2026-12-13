@extends('layouts.admin')

@section('title', 'طلبات تسجيل الصيدليات والتراخيص')

@push('styles')
    @vite(['resources/css/admin/pharmacies.css'])
@endpush

@section('content')
<div class="container-fluid px-0">

    <!-- ================= 1. ترويسة الصفحة الأنيقة (اسم الصفحة + زر الصيدليات المعتمدة) ================= -->
    <div class="tr-page-header-bar d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="tr-page-title-icon d-inline-flex align-items-center justify-content-center flex-shrink-0">
                <i class="bi bi-file-earmark-check-fill"></i>
            </span>
            <h1 class="tr-page-title-text mb-0">طلبات تسجيل الصيدليات والتراخيص</h1>
        </div>

        <a href="{{ route('admin.pharmacies.pharmacies') }}"
           class="btn btn-sm tr-btn-approved-nav rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2">
            <i class="bi bi-hospital-fill text-success tr-nav-icon"></i>
            <span>الصيدليات المعتمدة</span>
            <i class="bi bi-arrow-left-short fs-6"></i>
        </a>
    </div>

    <!-- ================= 2. بطاقات إحصائية مدمجة (3 Compact KPI Cards) ================= -->
    <section class="row g-3 mb-3">
        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">طلبات قيد المراجعة</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 fw-bolder text-warning mb-0 font-monospace">4</h2>
                        <span class="tr-text-muted small fw-semibold">بانتظار التدقيق</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-hourglass-split fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">تم اعتمادها هذا الشهر</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 fw-bolder text-success mb-0 font-monospace">18</h2>
                        <span class="text-success small fw-semibold">مفعّلة بالدليل</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-shield-fill-check fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">طلبات مرفوضة</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 fw-bolder text-danger mb-0 font-monospace">3</h2>
                        <span class="text-danger small fw-semibold">نقص في الوثائق</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-x-octagon-fill fs-4"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 3. شريط البحث والفلترة في صف واحد متكامل ================= -->
    <section class="tr-pharma-card rounded-4 p-2 px-3 mb-3">
        <form action="#" method="GET" class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2">
            <!-- أزرار التصفية الكبسولية -->
            <div class="nav nav-pills tr-filter-pills p-1 rounded-pill d-inline-flex flex-nowrap align-items-center gap-1 flex-shrink-0">
                <a href="?pharmacy_status=pending" class="nav-link active rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    قيد المراجعة <span class="badge rounded-pill bg-white text-success ms-1">4</span>
                </a>
                <a href="?pharmacy_status=approved" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    مقبولة
                </a>
                <a href="?pharmacy_status=rejected" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    مرفوضة
                </a>
                <a href="?pharmacy_status=" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    الكل
                </a>
            </div>

            <!-- قائمة المدن -->
            <div class="input-group input-group-sm flex-shrink-0 w-auto">
                <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                    <i class="bi bi-geo-alt-fill text-success"></i>
                </span>
                <select name="city_id" class="form-select tr-field border-start-0 rounded-end-pill fw-semibold pe-4" aria-label="الفلترة حسب المدينة">
                    <option value="" selected>جميع المدن</option>
                    <option value="1">صنعاء</option>
                    <option value="2">عدن</option>
                    <option value="3">تعز</option>
                    <option value="4">الحديدة</option>
                    <option value="5">إب</option>
                </select>
            </div>

            <!-- حقل البحث -->
            <div class="input-group input-group-sm flex-grow-1">
                <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                    <i class="bi bi-search tr-text-muted"></i>
                </span>
                <input type="text"
                       name="search"
                       class="form-control tr-field border-start-0 rounded-end-pill"
                       placeholder="اسم الصيدلية، رقم الترخيص، أو اسم المالك...">
            </div>

            <!-- زر التصفية -->
            <button type="submit" class="btn btn-sm tr-btn-teal rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center justify-content-center gap-2 text-nowrap flex-shrink-0">
                <i class="bi bi-funnel-fill"></i>
                <span>تصفية</span>
            </button>
        </form>
    </section>

    <!-- ================= 4. شبكة بطاقات طلبات التسجيل النظيفة والواضحة ================= -->
    <section class="row g-3 mb-3">

        <!-- الطلب 1: قيد المراجعة (pending) -->
        <div class="col-12 col-md-6 col-xl-4">
            <article class="tr-pharma-card tr-pharma-card-hover tr-card-status-pending rounded-4 overflow-hidden h-100 d-flex flex-column justify-content-between">
                <div class="p-3">
                    <!-- رأس البطاقة: أيقونة الصيدلية + الاسم + المدينة + شارة الحالة -->
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <div class="tr-pharma-avatar-sm rounded-3 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                <i class="bi bi-shop"></i>
                            </div>
                            <div class="overflow-hidden">
                                <h2 class="h6 tr-text-main fw-bolder mb-1 text-truncate" title="صيدلية الأمل الحديث">
                                    صيدلية الأمل الحديث
                                </h2>
                                <span class="badge rounded-pill tr-badge-city px-2 py-0 small fw-semibold">
                                    <i class="bi bi-geo-alt-fill ms-1"></i>صنعاء
                                </span>
                            </div>
                        </div>

                        <span class="badge rounded-pill tr-badge-pending px-2 py-1 small fw-bold d-inline-flex align-items-center gap-1 flex-shrink-0">
                            <i class="bi bi-clock-fill small"></i>
                            <span>قيد المراجعة</span>
                        </span>
                    </div>

                    <!-- بيانات المالك والترخيص بوضوح وتنظيم -->
                    <div class="tr-pharma-inner-box rounded-3 p-2 px-3 d-flex flex-column gap-2">
                        <!-- اسم المالك / مقدم الطلب -->
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="tr-text-muted small fw-semibold text-nowrap">
                                <i class="bi bi-person-badge-fill text-success ms-1"></i>مقدم الطلب
                            </span>
                            <span class="tr-text-main small fw-bold text-truncate" title="د. عبدالرحمن يحيى السقاف">
                                د. عبدالرحمن يحيى السقاف
                            </span>
                        </div>

                        <hr class="my-0 tr-divider opacity-50">

                        <!-- رقم الترخيص -->
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="tr-text-muted small fw-semibold text-nowrap">
                                <i class="bi bi-award-fill text-warning ms-1"></i>رقم الترخيص
                            </span>
                            <span class="badge tr-badge-approved font-monospace px-2 py-1 fw-bold">
                                LIC-2026-8841
                            </span>
                        </div>
                    </div>
                </div>

                <!-- تذييل البطاقة: تاريخ التقديم + زر واحد فقط للمراجعة وفحص الوثيقة -->
                <div class="tr-card-footer px-3 py-2 border-top tr-divider d-flex align-items-center justify-content-between gap-2">
                    <span class="tr-text-muted small fw-semibold">
                        <i class="bi bi-calendar3 ms-1"></i>منذ ساعتين
                    </span>

                    <button type="button"
                            class="btn btn-sm tr-btn-teal rounded-pill px-3 py-1 small fw-bold d-inline-flex align-items-center gap-2 text-nowrap"
                            data-bs-toggle="modal"
                            data-bs-target="#inspectLicenseModal-1">
                        <i class="bi bi-file-earmark-check"></i>
                        <span>مراجعة وفحص الطلب</span>
                    </button>
                </div>
            </article>
        </div>

        <!-- الطلب 2: قيد المراجعة (pending) -->
        <div class="col-12 col-md-6 col-xl-4">
            <article class="tr-pharma-card tr-pharma-card-hover tr-card-status-pending rounded-4 overflow-hidden h-100 d-flex flex-column justify-content-between">
                <div class="p-3">
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <div class="tr-pharma-avatar-sm rounded-3 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                <i class="bi bi-shop"></i>
                            </div>
                            <div class="overflow-hidden">
                                <h2 class="h6 tr-text-main fw-bolder mb-1 text-truncate" title="صيدلية بلقيس المركزية">
                                    صيدلية بلقيس المركزية
                                </h2>
                                <span class="badge rounded-pill tr-badge-city px-2 py-0 small fw-semibold">
                                    <i class="bi bi-geo-alt-fill ms-1"></i>تعز
                                </span>
                            </div>
                        </div>

                        <span class="badge rounded-pill tr-badge-pending px-2 py-1 small fw-bold d-inline-flex align-items-center gap-1 flex-shrink-0">
                            <i class="bi bi-clock-fill small"></i>
                            <span>قيد المراجعة</span>
                        </span>
                    </div>

                    <div class="tr-pharma-inner-box rounded-3 p-2 px-3 d-flex flex-column gap-2">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="tr-text-muted small fw-semibold text-nowrap">
                                <i class="bi bi-person-badge-fill text-success ms-1"></i>مقدم الطلب
                            </span>
                            <span class="tr-text-main small fw-bold text-truncate" title="د. سميرة محمد الحداد">
                                د. سميرة محمد الحداد
                            </span>
                        </div>

                        <hr class="my-0 tr-divider opacity-50">

                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="tr-text-muted small fw-semibold text-nowrap">
                                <i class="bi bi-award-fill text-warning ms-1"></i>رقم الترخيص
                            </span>
                            <span class="badge tr-badge-approved font-monospace px-2 py-1 fw-bold">
                                LIC-2026-7390
                            </span>
                        </div>
                    </div>
                </div>

                <div class="tr-card-footer px-3 py-2 border-top tr-divider d-flex align-items-center justify-content-between gap-2">
                    <span class="tr-text-muted small fw-semibold">
                        <i class="bi bi-calendar3 ms-1"></i>أمس 05:15 م
                    </span>

                    <button type="button"
                            class="btn btn-sm tr-btn-teal rounded-pill px-3 py-1 small fw-bold d-inline-flex align-items-center gap-2 text-nowrap"
                            data-bs-toggle="modal"
                            data-bs-target="#inspectLicenseModal-2">
                        <i class="bi bi-file-earmark-check"></i>
                        <span>مراجعة وفحص الطلب</span>
                    </button>
                </div>
            </article>
        </div>

        <!-- الطلب 3: مرفوض (rejected) -->
        <div class="col-12 col-md-6 col-xl-4">
            <article class="tr-pharma-card tr-pharma-card-hover tr-card-status-suspended rounded-4 overflow-hidden h-100 d-flex flex-column justify-content-between">
                <div class="p-3">
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <div class="tr-pharma-avatar-sm tr-pharma-avatar-suspended rounded-3 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                <i class="bi bi-shop"></i>
                            </div>
                            <div class="overflow-hidden">
                                <h2 class="h6 tr-text-main fw-bolder mb-1 text-truncate" title="صيدلية الفجر الجديد">
                                    صيدلية الفجر الجديد
                                </h2>
                                <span class="badge rounded-pill tr-badge-city px-2 py-0 small fw-semibold">
                                    <i class="bi bi-geo-alt-fill ms-1"></i>إب
                                </span>
                            </div>
                        </div>

                        <span class="badge rounded-pill tr-badge-suspended px-2 py-1 small fw-bold d-inline-flex align-items-center gap-1 flex-shrink-0">
                            <i class="bi bi-circle-fill small"></i>
                            <span>مرفوض</span>
                        </span>
                    </div>

                    <div class="tr-pharma-inner-box rounded-3 p-2 px-3 d-flex flex-column gap-2">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="tr-text-muted small fw-semibold text-nowrap">
                                <i class="bi bi-person-badge-fill text-muted ms-1"></i>مقدم الطلب
                            </span>
                            <span class="tr-text-main small fw-bold text-truncate" title="د. طارق عبدالله المقطري">
                                د. طارق عبدالله المقطري
                            </span>
                        </div>

                        <hr class="my-0 tr-divider opacity-50">

                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="tr-text-muted small fw-semibold text-nowrap">
                                <i class="bi bi-award-fill text-danger ms-1"></i>رقم الترخيص
                            </span>
                            <span class="badge tr-badge-suspended font-monospace px-2 py-1 fw-bold">
                                LIC-2024-1102
                            </span>
                        </div>
                    </div>
                </div>

                <div class="tr-card-footer px-3 py-2 border-top tr-divider d-flex align-items-center justify-content-between gap-2">
                    <span class="tr-text-muted small fw-semibold">
                        <i class="bi bi-calendar3 ms-1"></i>27 نوفمبر 2026
                    </span>

                    <button type="button"
                            class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-1 small fw-bold d-inline-flex align-items-center gap-2 text-nowrap"
                            data-bs-toggle="modal"
                            data-bs-target="#inspectLicenseModal-1">
                        <i class="bi bi-eye text-success"></i>
                        <span>تفاصيل الطلب</span>
                    </button>
                </div>
            </article>
        </div>

    </section>

    <!-- ================= 5. شريط الترقيم (Pagination) ================= -->
    <section class="tr-pharma-card rounded-4 p-3 d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
        <div class="tr-text-muted small fw-semibold">
            عرض <span class="fw-bold tr-text-main">1</span> إلى <span class="fw-bold tr-text-main">3</span> من أصل <span class="fw-bold tr-text-main">4</span> طلبات تسجيل
        </div>

        <nav aria-label="ترقيم صفحات طلبات التسجيل">
            <ul class="pagination pagination-sm tr-pagination mb-0">
                <li class="page-item disabled"><span class="page-link rounded-end-3">السابق</span></li>
                <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                <li class="page-item disabled"><span class="page-link rounded-start-3">التالي</span></li>
            </ul>
        </nav>
    </section>

</div>

<!-- ==========================================================================
     النوافذ المنبثقة للتدقيق واتخاذ القرار (الاعتماد والرفض هنا بعد فحص الوثيقة)
     ========================================================================== -->

<!-- 1. نافذة التفاصيل وفحص وثيقة الترخيص (#inspectLicenseModal-1) -->
<div class="modal fade" id="inspectLicenseModal-1" tabindex="-1" aria-labelledby="inspectLicenseModalLabel-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-info bg-opacity-10 text-info p-2 d-inline-flex">
                        <i class="bi bi-file-earmark-medical-fill fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="inspectLicenseModalLabel-1">تفاصيل الطلب وفحص وثيقة الترخيص</h5>
                        <small class="tr-text-muted">طلب تسجيل رقم #1 — صيدلية الأمل الحديث</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <div class="modal-body p-4">
                <div class="row g-4 align-items-center">
                    <div class="col-12 col-md-6">
                        <div class="tr-pharma-inner-box rounded-4 p-3 text-center">
                            <div class="rounded-3 bg-success bg-opacity-10 text-success p-5 mb-3">
                                <i class="bi bi-file-earmark-check-fill display-2"></i>
                                <div class="fw-bolder mt-2">صورة ترخيص مزاولة مهنة الصيدلة</div>
                                <div class="font-monospace small tr-text-muted mt-1">license_8841.jpg</div>
                            </div>
                            <a href="#" target="_blank" rel="noopener noreferrer" class="btn btn-sm tr-btn-subtle rounded-pill px-4 fw-bold">
                                <i class="bi bi-box-arrow-up-left ms-1"></i> فتح الصورة بالحجم الكامل
                            </a>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <ul class="list-group list-group-flush small">
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">اسم الصيدلية:</span>
                                <span class="fw-bold tr-text-main">صيدلية الأمل الحديث</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">رقم الترخيص:</span>
                                <span class="badge tr-badge-approved font-monospace">LIC-2026-8841</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">اسم المالك / مقدم الطلب:</span>
                                <span class="fw-bold tr-text-main">د. عبدالرحمن يحيى السقاف</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">رقم الهاتف:</span>
                                <span class="fw-semibold tr-text-main font-monospace" dir="ltr">+967 777 451 890</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">البريد الإلكتروني:</span>
                                <span class="fw-semibold tr-text-main" dir="ltr">a.alsaggaf@alamal-pharma.ye</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2">
                                <span class="tr-text-muted d-block mb-1">المدينة والعنوان:</span>
                                <span class="fw-semibold tr-text-main">صنعاء — شارع الستين الجنوبي، جوار جولة المصباحي</span>
                            </li>
                            <li class="list-group-item bg-transparent px-0 py-2 d-flex justify-content-between align-items-center">
                                <span class="tr-text-muted">الموقع الجغرافي:</span>
                                <a href="https://maps.google.com/?q=15.3184,44.1952" target="_blank" rel="noopener noreferrer" class="text-success fw-bold text-decoration-none font-monospace" dir="ltr">
                                    15.3184, 44.1952 <i class="bi bi-geo-alt-fill"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="modal-footer tr-divider px-4 py-3 justify-content-between">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">إغلاق</button>
                <div class="d-flex gap-2">
                    <button type="button"
                            class="btn btn-outline-danger rounded-pill px-4 fw-bold"
                            data-bs-toggle="modal"
                            data-bs-target="#rejectRequestModal-1">
                        <i class="bi bi-x-circle ms-1"></i> رفض الطلب
                    </button>
                    <button type="button"
                            class="btn tr-btn-teal rounded-pill px-4 fw-bold"
                            data-bs-toggle="modal"
                            data-bs-target="#approveRequestModal-1">
                        <i class="bi bi-check-circle-fill ms-1"></i> اعتماد الصيدلية
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- نافذة التفاصيل وفحص وثيقة الترخيص للطلب الثاني (#inspectLicenseModal-2) -->
<div class="modal fade" id="inspectLicenseModal-2" tabindex="-1" aria-labelledby="inspectLicenseModalLabel-2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-info bg-opacity-10 text-info p-2 d-inline-flex">
                        <i class="bi bi-file-earmark-medical-fill fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="inspectLicenseModalLabel-2">تفاصيل الطلب وفحص وثيقة الترخيص</h5>
                        <small class="tr-text-muted">طلب تسجيل رقم #2 — صيدلية بلقيس المركزية</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <div class="modal-body p-4">
                <div class="row g-4 align-items-center">
                    <div class="col-12 col-md-6">
                        <div class="tr-pharma-inner-box rounded-4 p-3 text-center">
                            <div class="rounded-3 bg-success bg-opacity-10 text-success p-5 mb-3">
                                <i class="bi bi-file-earmark-check-fill display-2"></i>
                                <div class="fw-bolder mt-2">صورة ترخيص مزاولة مهنة الصيدلة</div>
                                <div class="font-monospace small tr-text-muted mt-1">license_7390.jpg</div>
                            </div>
                            <a href="#" target="_blank" rel="noopener noreferrer" class="btn btn-sm tr-btn-subtle rounded-pill px-4 fw-bold">
                                <i class="bi bi-box-arrow-up-left ms-1"></i> فتح الصورة بالحجم الكامل
                            </a>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <ul class="list-group list-group-flush small">
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">اسم الصيدلية:</span>
                                <span class="fw-bold tr-text-main">صيدلية بلقيس المركزية</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">رقم الترخيص:</span>
                                <span class="badge tr-badge-approved font-monospace">LIC-2026-7390</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">اسم المالك / مقدم الطلب:</span>
                                <span class="fw-bold tr-text-main">د. سميرة محمد الحداد</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">رقم الهاتف:</span>
                                <span class="fw-semibold tr-text-main font-monospace" dir="ltr">+967 733 902 114</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">البريد الإلكتروني:</span>
                                <span class="fw-semibold tr-text-main" dir="ltr">samira@balqis-pharma.ye</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2">
                                <span class="tr-text-muted d-block mb-1">المدينة والعنوان:</span>
                                <span class="fw-semibold tr-text-main">تعز — شارع جمال، جوار مستشفى الثورة العام</span>
                            </li>
                            <li class="list-group-item bg-transparent px-0 py-2 d-flex justify-content-between align-items-center">
                                <span class="tr-text-muted">الموقع الجغرافي:</span>
                                <a href="https://maps.google.com/?q=13.5812,44.0185" target="_blank" rel="noopener noreferrer" class="text-success fw-bold text-decoration-none font-monospace" dir="ltr">
                                    13.5812, 44.0185 <i class="bi bi-geo-alt-fill"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="modal-footer tr-divider px-4 py-3 justify-content-between">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">إغلاق</button>
                <div class="d-flex gap-2">
                    <button type="button"
                            class="btn btn-outline-danger rounded-pill px-4 fw-bold"
                            data-bs-toggle="modal"
                            data-bs-target="#rejectRequestModal-2">
                        <i class="bi bi-x-circle ms-1"></i> رفض الطلب
                    </button>
                    <button type="button"
                            class="btn tr-btn-teal rounded-pill px-4 fw-bold"
                            data-bs-toggle="modal"
                            data-bs-target="#approveRequestModal-2">
                        <i class="bi bi-check-circle-fill ms-1"></i> اعتماد الصيدلية
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. نافذة تأكيد الاعتماد (#approveRequestModal-1) -->
<div class="modal fade" id="approveRequestModal-1" tabindex="-1" aria-labelledby="approveRequestModalLabel-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-success mb-0" id="approveRequestModalLabel-1">
                    <i class="bi bi-patch-check-fill ms-1"></i> تأكيد اعتماد الصيدلية
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="pharmacy_status" value="approved">

                <div class="modal-body p-4 text-center">
                    <div class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center p-3 mb-3">
                        <i class="bi bi-shield-fill-check fs-1"></i>
                    </div>
                    <h6 class="tr-text-main fw-bolder mb-2">هل أنت متأكد من اعتماد "صيدلية الأمل الحديث"؟</h6>
                    <p class="tr-text-muted small mb-0">
                        سيتم تغيير حالة الصيدلية إلى <code class="text-success">approved</code>، وتفعيل حساب الصيدلية للمالك <strong>د. عبدالرحمن يحيى السقاف</strong> مع إرسال إشعار تلقائي بالقبول.
                    </p>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">تراجع</button>
                    <button type="submit" class="btn tr-btn-teal rounded-pill px-4 fw-bold">
                        <i class="bi bi-check2-circle ms-1"></i> نعم، اعتمد الصيدلية الآن
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- نافذة تأكيد الاعتماد للطلب الثاني (#approveRequestModal-2) -->
<div class="modal fade" id="approveRequestModal-2" tabindex="-1" aria-labelledby="approveRequestModalLabel-2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-success mb-0" id="approveRequestModalLabel-2">
                    <i class="bi bi-patch-check-fill ms-1"></i> تأكيد اعتماد الصيدلية
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="pharmacy_status" value="approved">

                <div class="modal-body p-4 text-center">
                    <div class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center p-3 mb-3">
                        <i class="bi bi-shield-fill-check fs-1"></i>
                    </div>
                    <h6 class="tr-text-main fw-bolder mb-2">هل أنت متأكد من اعتماد "صيدلية بلقيس المركزية"؟</h6>
                    <p class="tr-text-muted small mb-0">
                        سيتم تغيير حالة الصيدلية إلى <code class="text-success">approved</code>، وتفعيل حساب الصيدلية للمالكة <strong>د. سميرة محمد الحداد</strong> مع إرسال إشعار تلقائي بالقبول.
                    </p>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">تراجع</button>
                    <button type="submit" class="btn tr-btn-teal rounded-pill px-4 fw-bold">
                        <i class="bi bi-check2-circle ms-1"></i> نعم، اعتمد الصيدلية الآن
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 3. نافذة رفض الطلب (#rejectRequestModal-1) -->
<div class="modal fade" id="rejectRequestModal-1" tabindex="-1" aria-labelledby="rejectRequestModalLabel-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-danger mb-0" id="rejectRequestModalLabel-1">
                    <i class="bi bi-x-octagon-fill ms-1"></i> رفض طلب تسجيل الصيدلية
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="pharmacy_status" value="rejected">

                <div class="modal-body p-4">
                    <div class="text-center mb-3">
                        <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-inline-flex align-items-center justify-content-center p-3 mb-2">
                            <i class="bi bi-file-earmark-x-fill fs-1"></i>
                        </div>
                        <h6 class="tr-text-main fw-bolder mb-1">رفض طلب "صيدلية الأمل الحديث"</h6>
                        <p class="tr-text-muted small mb-0">
                            سيتم تحويل حالة الطلب إلى <code class="text-danger">rejected</code> وإرسال سبب الرفض لمقدم الطلب.
                        </p>
                    </div>

                    <div>
                        <label for="rejection_reason_1" class="form-label tr-text-main fw-bold small">
                            سبب الرفض <span class="text-danger">*</span>
                        </label>
                        <textarea id="rejection_reason_1"
                                  name="rejection_reason"
                                  rows="3"
                                  class="form-control tr-field rounded-3"
                                  placeholder="مثال: صورة الترخيص غير واضحة، أو رقم الترخيص غير مطابق للسجل الرسمي..."
                                  required></textarea>
                    </div>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold">
                        <i class="bi bi-send-x ms-1"></i> تأكيد الرفض وإرسال السبب
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- نافذة رفض الطلب للطلب الثاني (#rejectRequestModal-2) -->
<div class="modal fade" id="rejectRequestModal-2" tabindex="-1" aria-labelledby="rejectRequestModalLabel-2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-danger mb-0" id="rejectRequestModalLabel-2">
                    <i class="bi bi-x-octagon-fill ms-1"></i> رفض طلب تسجيل الصيدلية
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="pharmacy_status" value="rejected">

                <div class="modal-body p-4">
                    <div class="text-center mb-3">
                        <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-inline-flex align-items-center justify-content-center p-3 mb-2">
                            <i class="bi bi-file-earmark-x-fill fs-1"></i>
                        </div>
                        <h6 class="tr-text-main fw-bolder mb-1">رفض طلب "صيدلية بلقيس المركزية"</h6>
                        <p class="tr-text-muted small mb-0">
                            سيتم تحويل حالة الطلب إلى <code class="text-danger">rejected</code> وإرسال سبب الرفض لمقدم الطلب.
                        </p>
                    </div>

                    <div>
                        <label for="rejection_reason_2" class="form-label tr-text-main fw-bold small">
                            سبب الرفض <span class="text-danger">*</span>
                        </label>
                        <textarea id="rejection_reason_2"
                                  name="rejection_reason"
                                  rows="3"
                                  class="form-control tr-field rounded-3"
                                  placeholder="مثال: صورة الترخيص غير واضحة، أو رقم الترخيص غير مطابق للسجل الرسمي..."
                                  required></textarea>
                    </div>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold">
                        <i class="bi bi-send-x ms-1"></i> تأكيد الرفض وإرسال السبب
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection