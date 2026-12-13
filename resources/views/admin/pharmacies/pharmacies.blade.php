@extends('layouts.admin')

@section('title', 'إدارة الصيدليات المعتمدة')

@push('styles')
    @vite(['resources/css/admin/pharmacies.css'])
@endpush

@section('content')
<div class="container-fluid px-0">

    <!-- ================= 1. ترويسة الصفحة الأنيقة (اسم الصفحة + زر طلبات التسجيل) ================= -->
    <div class="tr-page-header-bar d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="tr-page-title-icon d-inline-flex align-items-center justify-content-center flex-shrink-0">
                <i class="bi bi-hospital-fill"></i>
            </span>
            <h1 class="tr-page-title-text mb-0">إدارة الصيدليات المعتمدة</h1>
        </div>

        <a href="{{ route('admin.pharmacies.requests') }}"
           class="btn btn-sm tr-btn-requests rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2">
            <i class="bi bi-hourglass-split text-warning tr-req-icon"></i>
            <span>طلبات التسجيل المعلقة</span>
            <span class="badge rounded-pill tr-req-badge px-2 py-1 font-monospace">4</span>
        </a>
    </div>

    <!-- ================= 2. بطاقات إحصائية مدمجة (3 Compact KPI Cards) ================= -->
    <section class="row g-3 mb-3">
        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">إجمالي الصيدليات المعتمدة</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 tr-text-main fw-bolder mb-0 font-monospace">126</h2>
                        <span class="text-success small fw-semibold">
                            <i class="bi bi-check2-all"></i> بالدليل الرسمي
                        </span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-shop-window fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">صيدليات نشطة حالياً</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 fw-bolder text-success mb-0 font-monospace">118</h2>
                        <span class="tr-text-muted small fw-semibold">93.6% نشطة</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-patch-check-fill fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">صيدليات محظورة / موقوفة</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 fw-bolder text-danger mb-0 font-monospace">8</h2>
                        <span class="text-danger small fw-semibold">موقوفة مؤقتاً</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-slash-circle-fill fs-4"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 3. شريط البحث والفلترة في صف واحد متكامل ================= -->
    <section class="tr-pharma-card rounded-4 p-2 px-3 mb-3">
        <form action="#" method="GET" class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2">
            <!-- أزرار الحالة الكبسولية -->
            <div class="nav nav-pills tr-filter-pills p-1 rounded-pill d-inline-flex flex-nowrap align-items-center gap-1 flex-shrink-0">
                <a href="?pharmacy_status=" class="nav-link active rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    الكل <span class="badge rounded-pill bg-white text-success ms-1">126</span>
                </a>
                <a href="?pharmacy_status=approved" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    نشط <span class="badge rounded-pill bg-success bg-opacity-15 text-success ms-1">118</span>
                </a>
                <a href="?pharmacy_status=suspended" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    محظور <span class="badge rounded-pill bg-danger bg-opacity-15 text-danger ms-1">8</span>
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

            <!-- حقل البحث يتمدد ليملأ المساحة المتبقية في نفس الصف -->
            <div class="input-group input-group-sm flex-grow-1">
                <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                    <i class="bi bi-search tr-text-muted"></i>
                </span>
                <input type="text"
                       name="search"
                       class="form-control tr-field border-start-0 rounded-end-pill"
                       placeholder="ابحث باسم الصيدلية أو رقم الترخيص...">
            </div>

            <!-- زر التصفية -->
            <button type="submit" class="btn btn-sm tr-btn-teal rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center justify-content-center gap-2 text-nowrap flex-shrink-0">
                <i class="bi bi-funnel-fill"></i>
                <span>تصفية</span>
            </button>
        </form>
    </section>

  <!-- ================= 4. شبكة بطاقات الصيدليات المنظمة (Clean SaaS Cards Grid) ================= -->
    <section class="row g-3 mb-3">

        <!-- البطاقة 1: صيدلية الشفاء الحديثة (معتمدة) -->
        <div class="col-12 col-md-6 col-xl-4">
            <article class="tr-pharma-card tr-pharma-card-hover rounded-4 p-4 h-100 d-flex flex-column">
                <!-- رأس البطاقة: الأيقونة + (الاسم ورقم الترخيص على خط واحد) + الموقع -->
                <header class="d-flex align-items-start gap-3 mb-3">
                    <span class="tr-pharma-avatar rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0">
                        <i class="bi bi-capsule-pill"></i>
                    </span>
                    <div class="flex-grow-1 min-w-0">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                            <h3 class="h6 tr-text-main fw-bolder mb-0 text-truncate" title="صيدلية الشفاء الحديثة">
                                صيدلية الشفاء الحديثة
                            </h3>
                            
                        </div>

                        <div class="d-flex align-items-center gap-2 small">
                            <span class="badge rounded-pill tr-badge-city px-2 py-0 fw-semibold">
                                <i class="bi bi-geo-alt-fill ms-1"></i>صنعاء
                            </span>
                            <span class="tr-text-muted text-truncate">شارع حدة</span>
                        </div>
                    </div>
                </header>

                <!-- بيانات التواصل السريعة -->
                <div class="small tr-text-muted d-flex align-items-center gap-2 mb-auto">
                    <i class="bi bi-telephone text-success"></i>
                    <span dir="ltr" class="font-monospace">+967 1 234 567</span>
                </div>

                <hr class="tr-divider my-3">

                <!-- تذييل البطاقة: الحالة + جميع الأزرار الثلاثة بجانب بعضها -->
                <footer class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <span class="badge rounded-pill tr-badge-approved px-2 py-1 d-inline-flex align-items-center gap-1">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>معتمدة</span>
                    </span>

                    <div class="d-flex align-items-center gap-1">
                        <button type="button"
                                class="btn btn-sm tr-btn-teal rounded-pill px-3 py-1 d-inline-flex align-items-center gap-1"
                                data-bs-toggle="modal"
                                data-bs-target="#viewPharmacyModal-1">
                            <i class="bi bi-eye"></i>
                            <span>التفاصيل</span>
                        </button>

                        <button type="button"
                                class="btn btn-sm tr-btn-subtle rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1"
                                data-bs-toggle="modal"
                                data-bs-target="#editPharmacyModal-1">
                            <i class="bi bi-pencil-square"></i>
                            <span>تعديل</span>
                        </button>

                        <button type="button"
                                class="btn btn-sm tr-btn-danger-soft rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1"
                                data-bs-toggle="modal"
                                data-bs-target="#banPharmacyModal-1">
                            <i class="bi bi-slash-circle"></i>
                            <span>حظر</span>
                        </button>
                    </div>
                </footer>
            </article>
        </div>

        <!-- البطاقة 2: صيدلية النور الطبية (معتمدة) -->
        <div class="col-12 col-md-6 col-xl-4">
            <article class="tr-pharma-card tr-pharma-card-hover rounded-4 p-4 h-100 d-flex flex-column">
                <header class="d-flex align-items-start gap-3 mb-3">
                    <span class="tr-pharma-avatar rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0">
                        <i class="bi bi-capsule-pill"></i>
                    </span>
                    <div class="flex-grow-1 min-w-0">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                            <h3 class="h6 tr-text-main fw-bolder mb-0 text-truncate" title="صيدلية النور الطبية">
                                صيدلية النور الطبية
                            </h3>

                        </div>

                        <div class="d-flex align-items-center gap-2 small">
                            <span class="badge rounded-pill tr-badge-city px-2 py-0 fw-semibold">
                                <i class="bi bi-geo-alt-fill ms-1"></i>عدن
                            </span>
                            <span class="tr-text-muted text-truncate">المنصورة</span>
                        </div>
                    </div>
                </header>

                <div class="small tr-text-muted d-flex align-items-center gap-2 mb-auto">
                    <i class="bi bi-telephone text-success"></i>
                    <span dir="ltr" class="font-monospace">+967 2 345 678</span>
                </div>

                <hr class="tr-divider my-3">

                <footer class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <span class="badge rounded-pill tr-badge-approved px-2 py-1 d-inline-flex align-items-center gap-1">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>معتمدة</span>
                    </span>

                    <div class="d-flex align-items-center gap-1">
                        <button type="button"
                                class="btn btn-sm tr-btn-teal rounded-pill px-3 py-1 d-inline-flex align-items-center gap-1"
                                data-bs-toggle="modal"
                                data-bs-target="#viewPharmacyModal-1">
                            <i class="bi bi-eye"></i>
                            <span>التفاصيل</span>
                        </button>

                        <button type="button"
                                class="btn btn-sm tr-btn-subtle rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1"
                                data-bs-toggle="modal"
                                data-bs-target="#editPharmacyModal-1">
                            <i class="bi bi-pencil-square"></i>
                            <span>تعديل</span>
                        </button>

                        <button type="button"
                                class="btn btn-sm tr-btn-danger-soft rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1"
                                data-bs-toggle="modal"
                                data-bs-target="#banPharmacyModal-1">
                            <i class="bi bi-slash-circle"></i>
                            <span>حظر</span>
                        </button>
                    </div>
                </footer>
            </article>
        </div>

        <!-- البطاقة 3: صيدلية الحياة التخصصية (محظورة) -->
        <div class="col-12 col-md-6 col-xl-4">
            <article class="tr-pharma-card tr-pharma-card-hover rounded-4 p-4 h-100 d-flex flex-column">
                <header class="d-flex align-items-start gap-3 mb-3">
                    <span class="tr-pharma-avatar tr-pharma-avatar-suspended rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0">
                        <i class="bi bi-capsule-pill"></i>
                    </span>
                    <div class="flex-grow-1 min-w-0">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                            <h3 class="h6 tr-text-main fw-bolder mb-0 text-truncate" title="صيدلية الحياة التخصصية">
                                صيدلية الحياة التخصصية
                            </h3>

                        </div>

                        <div class="d-flex align-items-center gap-2 small">
                            <span class="badge rounded-pill tr-badge-city px-2 py-0 fw-semibold">
                                <i class="bi bi-geo-alt-fill ms-1"></i>تعز
                            </span>
                            <span class="tr-text-muted text-truncate">شارع جمال</span>
                        </div>
                    </div>
                </header>

                <div class="small tr-text-muted d-flex align-items-center gap-2 mb-auto">
                    <i class="bi bi-telephone text-muted"></i>
                    <span dir="ltr" class="font-monospace">+967 4 456 789</span>
                </div>

                <hr class="tr-divider my-3">

                <footer class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <span class="badge rounded-pill tr-badge-suspended px-2 py-1 d-inline-flex align-items-center gap-1">
                        <i class="bi bi-x-circle-fill"></i>
                        <span>محظورة</span>
                    </span>

                    <div class="d-flex align-items-center gap-1">
                        <button type="button"
                                class="btn btn-sm tr-btn-teal rounded-pill px-3 py-1 d-inline-flex align-items-center gap-1"
                                data-bs-toggle="modal"
                                data-bs-target="#viewPharmacyModal-1">
                            <i class="bi bi-eye"></i>
                            <span>التفاصيل</span>
                        </button>

                        <button type="button"
                                class="btn btn-sm tr-btn-subtle rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1"
                                data-bs-toggle="modal"
                                data-bs-target="#editPharmacyModal-1">
                            <i class="bi bi-pencil-square"></i>
                            <span>تعديل</span>
                        </button>

                        <button type="button"
                                class="btn btn-sm tr-btn-success-soft rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1"
                                data-bs-toggle="modal"
                                data-bs-target="#banPharmacyModal-1">
                            <i class="bi bi-check-circle"></i>
                            <span>تفعيل</span>
                        </button>
                    </div>
                </footer>
            </article>
        </div>

    </section>

    <!-- ================= 5. شريط الترقيم (Pagination) ================= -->
    <section class="tr-pharma-card rounded-4 p-3 d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
        <div class="tr-text-muted small fw-semibold">
            عرض <span class="fw-bold tr-text-main">1</span> إلى <span class="fw-bold tr-text-main">3</span> من أصل <span class="fw-bold tr-text-main">126</span> صيدلية معتمدة
        </div>

        <nav aria-label="ترقيم صفحات الصيدليات">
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
     النوافذ المنبثقة (Modals)
     ========================================================================== -->

<!-- 1. نافذة معاينة الترخيص والموقع (#viewPharmacyModal-1) -->
<div class="modal fade" id="viewPharmacyModal-1" tabindex="-1" aria-labelledby="viewPharmacyModalLabel-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-info bg-opacity-10 text-info p-2 d-inline-flex">
                        <i class="bi bi-file-earmark-medical-fill fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="viewPharmacyModalLabel-1">معاينة وثيقة الترخيص وبيانات الصيدلية</h5>
                        <small class="tr-text-muted">معرّف الصيدلية: #1 | آخر تحديث: 2026-11-26</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <div class="modal-body p-4">
                <div class="row g-4 align-items-center">
                    <div class="col-12 col-md-6">
                        <div class="tr-pharma-inner-box rounded-4 p-3 text-center">
                            <div class="rounded-3 bg-success bg-opacity-10 text-success p-5 mb-2">
                                <i class="bi bi-file-earmark-check-fill display-3"></i>
                                <div class="fw-bold small mt-2">وثيقة ترخيص مزاولة مهنة الصيدلة</div>
                                <div class="font-monospace small tr-text-muted">LIC-90841.jpg</div>
                            </div>
                            <a href="#" target="_blank" class="btn btn-sm tr-btn-subtle rounded-pill px-3 fw-bold">
                                <i class="bi bi-arrows-fullscreen ms-1"></i> فتح الوثيقة بالحجم الكامل
                            </a>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted small">اسم الصيدلية:</span>
                                <span class="tr-text-main fw-bold small">صيدلية الشفاء الحديثة</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted small">رقم الترخيص:</span>
                                <span class="badge tr-badge-approved font-monospace">LIC-90841</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted small">المدينة:</span>
                                <span class="tr-text-main fw-bold small">صنعاء</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2">
                                <span class="tr-text-muted small d-block mb-1">العنوان التفصيلي:</span>
                                <span class="tr-text-main fw-semibold small">شارع حدة، جوار برج الشفاء الطبي، الدور الأرضي</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted small">الإحداثيات (Lat, Lng):</span>
                                <span class="tr-text-main font-monospace small" dir="ltr">15.3256, 44.2014</span>
                            </li>
                            <li class="list-group-item bg-transparent px-0 py-2 d-flex justify-content-between align-items-center">
                                <span class="tr-text-muted small">حالة الاعتماد:</span>
                                <span class="badge rounded-pill tr-badge-approved px-3 py-1 fw-bold">معتمدة (approved)</span>
                            </li>
                        </ul>

                        <div class="mt-3">
                            <a href="https://maps.google.com/?q=15.3256,44.2014"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn tr-btn-teal rounded-pill w-100 fw-bold">
                                <i class="bi bi-geo-alt-fill ms-1"></i> فتح الموقع الجغرافي في خرائط جوجل
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. نافذة تعديل بيانات الصيدلية (#editPharmacyModal-1) -->
<div class="modal fade" id="editPharmacyModal-1" tabindex="-1" aria-labelledby="editPharmacyModalLabel-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-primary bg-opacity-10 text-primary p-2 d-inline-flex">
                        <i class="bi bi-pencil-square fs-5"></i>
                    </span>
                    <h5 class="modal-title tr-text-main fw-bolder mb-0" id="editPharmacyModalLabel-1">تعديل بيانات صيدلية الشفاء الحديثة</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="edit_pharmacy_name_1" class="form-label tr-text-main fw-bold small">اسم الصيدلية <span class="text-danger">*</span></label>
                            <input type="text" id="edit_pharmacy_name_1" name="pharmacy_name" class="form-control tr-field rounded-3" value="صيدلية الشفاء الحديثة" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="edit_license_number_1" class="form-label tr-text-main fw-bold small">رقم الترخيص <span class="text-danger">*</span></label>
                            <input type="text" id="edit_license_number_1" name="license_number" class="form-control tr-field rounded-3 font-monospace" value="LIC-90841" dir="ltr" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="edit_city_id_1" class="form-label tr-text-main fw-bold small">المدينة <span class="text-danger">*</span></label>
                            <select id="edit_city_id_1" name="city_id" class="form-select tr-field rounded-3" required>
                                <option value="1" selected>صنعاء</option>
                                <option value="2">عدن</option>
                                <option value="3">تعز</option>
                                <option value="4">الحديدة</option>
                                <option value="5">إب</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="edit_pharmacy_status_1" class="form-label tr-text-main fw-bold small">حالة الصيدلية <span class="text-danger">*</span></label>
                            <select id="edit_pharmacy_status_1" name="pharmacy_status" class="form-select tr-field rounded-3" required>
                                <option value="approved" selected>معتمدة ونشطة (approved)</option>
                                <option value="suspended">محظورة / موقوفة (suspended)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="edit_address_1" class="form-label tr-text-main fw-bold small">العنوان التفصيلي <span class="text-danger">*</span></label>
                            <input type="text" id="edit_address_1" name="address" class="form-control tr-field rounded-3" value="شارع حدة، جوار برج الشفاء الطبي، الدور الأرضي" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="edit_latitude_1" class="form-label tr-text-main fw-bold small">خط العرض (Latitude) <span class="text-danger">*</span></label>
                            <input type="number" step="any" id="edit_latitude_1" name="latitude" class="form-control tr-field rounded-3 font-monospace" value="15.3256" dir="ltr" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="edit_longitude_1" class="form-label tr-text-main fw-bold small">خط الطول (Longitude) <span class="text-danger">*</span></label>
                            <input type="number" step="any" id="edit_longitude_1" name="longitude" class="form-control tr-field rounded-3 font-monospace" value="44.2014" dir="ltr" required>
                        </div>

                        <div class="col-12">
                            <label for="edit_license_image_1" class="form-label tr-text-main fw-bold small">تحديث صورة الترخيص (اختياري)</label>
                            <input type="file" id="edit_license_image_1" name="license_image" class="form-control tr-field rounded-3" accept="image/*,.pdf">
                        </div>
                    </div>
                </div>

                <div class="modal-footer tr-divider px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                        <i class="bi bi-save ms-1"></i> حفظ التعديلات
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 3. نافذة تأكيد الحظر أو إعادة التفعيل (#banPharmacyModal-1) -->
<div class="modal fade" id="banPharmacyModal-1" tabindex="-1" aria-labelledby="banPharmacyModalLabel-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-danger mb-0" id="banPharmacyModalLabel-1">
                    <i class="bi bi-exclamation-triangle-fill ms-1"></i> تأكيد تغيير حالة الصيدلية
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="pharmacy_status" value="suspended">

                <div class="modal-body p-4 text-center">
                    <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-inline-flex align-items-center justify-content-center p-3 mb-3">
                        <i class="bi bi-slash-circle-fill fs-1"></i>
                    </div>
                    <h6 class="tr-text-main fw-bolder mb-2">هل أنت متأكد من حظر وإيقاف "صيدلية الشفاء الحديثة"؟</h6>
                    <p class="tr-text-muted small mb-3">
                        سيؤدي تحويل الحالة إلى <code class="text-danger">suspended</code> إلى إخفاء الصيدلية من نتائج بحث المرضى وإيقاف عمليات نقطة البيع والتبادل B2B مؤقتاً.
                    </p>
                    <div class="text-end">
                        <label for="ban_reason_1" class="form-label tr-text-main fw-bold small">سبب الحظر / الإيقاف (اختياري)</label>
                        <textarea id="ban_reason_1" name="reason" rows="2" class="form-control tr-field rounded-3" placeholder="مثال: انتهاء صلاحية الترخيص أو مخالفة التسعيرة الرسمية..."></textarea>
                    </div>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">تراجع</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold">
                        <i class="bi bi-slash-circle ms-1"></i> تأكيد الحظر
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection