@extends('layouts.admin')

@section('title', 'مراجعة المدفوعات وتفعيل الاشتراكات')

@push('styles')
    @vite(['resources/css/admin/pharmacies.css'])
@endpush

@section('content')
<div class="container-fluid px-0">

    <!-- ================= 1. ترويسة الصفحة الأنيقة (اسم الصفحة + زر الباقات الإعلانية) ================= -->
    <div class="tr-page-header-bar d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="tr-page-title-icon d-inline-flex align-items-center justify-content-center flex-shrink-0">
                <i class="bi bi-credit-card-2-front-fill"></i>
            </span>
            <h1 class="tr-page-title-text mb-0">مراجعة المدفوعات وتفعيل الاشتراكات</h1>
        </div>

        <a href="{{ url('/admin/ads/packages') }}"
           class="btn btn-sm tr-btn-approved-nav rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2">
            <i class="bi bi-box-seam-fill text-success tr-nav-icon"></i>
            <span>الباقات الإعلانية</span>
            <i class="bi bi-arrow-left-short fs-6"></i>
        </a>
    </div>

    <!-- ================= 2. بطاقات إحصائية مالية مدمجة (3 Compact KPI Cards) ================= -->
    <section class="row g-3 mb-3">
        <!-- مدفوعات بانتظار المراجعة -->
        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">مدفوعات بانتظار المراجعة</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 fw-bolder text-warning mb-0 font-monospace">3</h2>
                        <span class="tr-text-muted small fw-semibold">إيصالات معلقة</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-hourglass-split fs-4"></i>
                </div>
            </div>
        </div>

        <!-- إجمالي الإيرادات المعتمدة -->
        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">إجمالي الإيرادات المعتمدة</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 fw-bolder text-success mb-0 font-monospace">450,000</h2>
                        <span class="text-success small fw-bold">ر.ي</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-wallet2 fs-4"></i>
                </div>
            </div>
        </div>

        <!-- الاشتراكات النشطة حالياً -->
        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">الاشتراكات النشطة حالياً</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 tr-text-main fw-bolder mb-0 font-monospace">28</h2>
                        <span class="text-info small fw-semibold">اشتراكاً سارياً</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-shield-fill-check fs-4"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 3. شريط البحث والفلترة في صف واحد متكامل ================= -->
    <section class="tr-pharma-card rounded-4 p-2 px-3 mb-3">
        <form action="#" method="GET" class="d-flex flex-column flex-xl-row align-items-stretch align-items-xl-center gap-2">
            <!-- أزرار الفلترة الكبسولية -->
            <div class="nav nav-pills tr-filter-pills p-1 rounded-pill d-inline-flex flex-nowrap align-items-center gap-1 flex-shrink-0 overflow-auto">
                <a href="?payment_status=pending" class="nav-link active rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    قيد المراجعة <span class="badge rounded-pill bg-white text-success ms-1">3</span>
                </a>
                <a href="?payment_status=approved" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    مقبولة
                </a>
                <a href="?payment_status=rejected" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    مرفوضة
                </a>
                <a href="?payment_status=" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    الكل
                </a>
            </div>

            <!-- وسيلة الدفع -->
            <div class="input-group input-group-sm flex-shrink-0 w-auto">
                <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                    <i class="bi bi-wallet-fill text-success"></i>
                </span>
                <select name="payment_method" class="form-select tr-field border-start-0 rounded-end-pill fw-semibold pe-4" aria-label="وسيلة الدفع">
                    <option value="" selected>كل المحافظ</option>
                    <option value="kuraimi">كريمي (موبايل)</option>
                    <option value="jaib">محفظة جيب</option>
                    <option value="onecash">ون كاش (OneCash)</option>
                    <option value="flousk">فلوسك (Floosak)</option>
                    <option value="cash">محفظة كاش (Cash)</option>
                </select>
            </div>

            <!-- حقل البحث يتمدد لملء المساحة -->
            <div class="input-group input-group-sm flex-grow-1">
                <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                    <i class="bi bi-search tr-text-muted"></i>
                </span>
                <input type="text"
                       name="search"
                       class="form-control tr-field border-start-0 rounded-end-pill"
                       placeholder="ابحث باسم الصيدلية أو اسم الباقة...">
            </div>

            <!-- زر التصفية -->
            <button type="submit" class="btn btn-sm tr-btn-teal rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center justify-content-center gap-2 text-nowrap flex-shrink-0">
                <i class="bi bi-funnel-fill"></i>
                <span>تصفية</span>
            </button>
        </form>
    </section>

    <!-- ================= 4. شبكة بطاقات تدقيق الحوالات والإيصالات (مدمجة وبدون تكرار) ================= -->
    <section class="row g-3 mb-3">

        <!-- عملية 1: بانتظار المراجعة (pending) - كريمي -->
        <div class="col-12 col-md-6">
            <article class="tr-pharma-card tr-pharma-card-hover tr-card-status-pending rounded-4 overflow-hidden h-100 d-flex flex-column justify-content-between">
                <div class="p-3">
                    <!-- أعلى البطاقة: اسم الصيدلية + الباقة بدون إطار + حالة الدفع -->
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <div class="tr-pharma-avatar-sm rounded-3 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                <i class="bi bi-receipt-cutoff"></i>
                            </div>
                            <div class="overflow-hidden">
                                <h2 class="h6 tr-text-main fw-bolder mb-1 text-truncate">صيدلية الشفاء الحديثة</h2>
                                <div class="d-flex align-items-center gap-1 small tr-text-muted text-truncate">
                                    <i class="bi bi-star-fill text-warning"></i>
                                    <span class="fw-semibold tr-text-main">الباقة الذهبية الشهرية</span>
                                    <span>• 30 يوم</span>
                                </div>
                            </div>
                        </div>

                        <span class="badge rounded-pill tr-badge-pending px-2 py-1 small fw-bold d-inline-flex align-items-center gap-1 flex-shrink-0">
                            <i class="bi bi-clock-fill small"></i>
                            <span>قيد المراجعة</span>
                        </span>
                    </div>

                    <!-- تفاصيل الحوالة المالية المدمجة (بدون رقم الحوالة) -->
                    <div class="tr-pharma-inner-box rounded-3 p-2 px-3 d-flex flex-column gap-2 small">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="tr-text-muted fw-semibold">المبلغ المدفوع:</span>
                            <span class="tr-text-main fw-bolder font-monospace">35,000 ر.ي</span>
                        </div>

                        <hr class="my-0 tr-divider opacity-50">

                        <div class="d-flex align-items-center justify-content-between">
                            <span class="tr-text-muted fw-semibold">وسيلة التحويل:</span>
                            <span class="fw-bold text-primary">
                                <i class="bi bi-phone-fill ms-1"></i>كريمي (موبايل)
                            </span>
                        </div>
                    </div>
                </div>

                <!-- تذييل البطاقة: وقت الإرسال + زر واحد للمراجعة وفحص الإيصال -->
                <div class="tr-card-footer px-3 py-2 border-top tr-divider d-flex align-items-center justify-content-between gap-2">
                    <span class="tr-text-muted small font-monospace">
                        <i class="bi bi-calendar3 ms-1"></i>2026-11-28 | 06:15 م
                    </span>

                    <button type="button"
                            class="btn btn-sm tr-btn-teal rounded-pill px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1 text-nowrap"
                            data-bs-toggle="modal"
                            data-bs-target="#inspectReceiptModal-1">
                        <i class="bi bi-receipt"></i>
                        <span>فحص الإيصال والاعتماد</span>
                    </button>
                </div>
            </article>
        </div>

        <!-- عملية 2: بانتظار المراجعة (pending) - محفظة جيب -->
        <div class="col-12 col-md-6">
            <article class="tr-pharma-card tr-pharma-card-hover tr-card-status-pending rounded-4 overflow-hidden h-100 d-flex flex-column justify-content-between">
                <div class="p-3">
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <div class="tr-pharma-avatar-sm rounded-3 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                <i class="bi bi-receipt-cutoff"></i>
                            </div>
                            <div class="overflow-hidden">
                                <h2 class="h6 tr-text-main fw-bolder mb-1 text-truncate">صيدلية النور الطبية</h2>
                                <div class="d-flex align-items-center gap-1 small tr-text-muted text-truncate">
                                    <i class="bi bi-box-seam text-success"></i>
                                    <span class="fw-semibold tr-text-main">الباقة الأساسية</span>
                                    <span>• 15 يوم</span>
                                </div>
                            </div>
                        </div>

                        <span class="badge rounded-pill tr-badge-pending px-2 py-1 small fw-bold d-inline-flex align-items-center gap-1 flex-shrink-0">
                            <i class="bi bi-clock-fill small"></i>
                            <span>قيد المراجعة</span>
                        </span>
                    </div>

                    <div class="tr-pharma-inner-box rounded-3 p-2 px-3 d-flex flex-column gap-2 small">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="tr-text-muted fw-semibold">المبلغ المدفوع:</span>
                            <span class="tr-text-main fw-bolder font-monospace">15,000 ر.ي</span>
                        </div>

                        <hr class="my-0 tr-divider opacity-50">

                        <div class="d-flex align-items-center justify-content-between">
                            <span class="tr-text-muted fw-semibold">وسيلة التحويل:</span>
                            <span class="fw-bold text-danger">
                                <i class="bi bi-wallet2 ms-1"></i>محفظة جيب (Jaib)
                            </span>
                        </div>
                    </div>
                </div>

                <div class="tr-card-footer px-3 py-2 border-top tr-divider d-flex align-items-center justify-content-between gap-2">
                    <span class="tr-text-muted small font-monospace">
                        <i class="bi bi-calendar3 ms-1"></i>2026-11-28 | 04:40 م
                    </span>

                    <button type="button"
                            class="btn btn-sm tr-btn-teal rounded-pill px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1 text-nowrap"
                            data-bs-toggle="modal"
                            data-bs-target="#inspectReceiptModal-2">
                        <i class="bi bi-receipt"></i>
                        <span>فحص الإيصال والاعتماد</span>
                    </button>
                </div>
            </article>
        </div>

        <!-- عملية 3: معتمدة مسبقاً (approved) - ون كاش -->
        <div class="col-12 col-md-6">
            <article class="tr-pharma-card tr-pharma-card-hover tr-card-status-approved rounded-4 overflow-hidden h-100 d-flex flex-column justify-content-between">
                <div class="p-3">
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <div class="tr-pharma-avatar-sm rounded-3 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                <i class="bi bi-patch-check-fill"></i>
                            </div>
                            <div class="overflow-hidden">
                                <h2 class="h6 tr-text-main fw-bolder mb-1 text-truncate">صيدلية الساحل التخصصية</h2>
                                <div class="d-flex align-items-center gap-1 small tr-text-muted text-truncate">
                                    <i class="bi bi-gem text-info"></i>
                                    <span class="fw-semibold tr-text-main">الباقة البلاتينية</span>
                                    <span>• 90 يوم</span>
                                </div>
                            </div>
                        </div>

                        <span class="badge rounded-pill tr-badge-approved px-2 py-1 small fw-bold d-inline-flex align-items-center gap-1 flex-shrink-0">
                            <i class="bi bi-circle-fill small"></i>
                            <span>معتمد</span>
                        </span>
                    </div>

                    <div class="tr-pharma-inner-box rounded-3 p-2 px-3 d-flex flex-column gap-2 small">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="tr-text-muted fw-semibold">المبلغ المدفوع:</span>
                            <span class="tr-text-main fw-bolder font-monospace">90,000 ر.ي</span>
                        </div>

                        <hr class="my-0 tr-divider opacity-50">

                        <div class="d-flex align-items-center justify-content-between">
                            <span class="tr-text-muted fw-semibold">وسيلة التحويل:</span>
                            <span class="fw-bold text-info">
                                <i class="bi bi-wallet2 ms-1"></i>ون كاش (OneCash)
                            </span>
                        </div>

                        <hr class="my-0 tr-divider opacity-50">

                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-success fw-semibold">سريان الاشتراك:</span>
                            <span class="tr-text-main fw-bold font-monospace">2026-11-25 ← 2027-02-23</span>
                        </div>
                    </div>
                </div>

                <div class="tr-card-footer px-3 py-2 border-top tr-divider d-flex align-items-center justify-content-between gap-2">
                    <span class="text-success small fw-bold">
                        <i class="bi bi-check2-all ms-1"></i>تم التفعيل
                    </span>

                    <button type="button"
                            class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1 text-nowrap"
                            data-bs-toggle="modal"
                            data-bs-target="#inspectReceiptModal-1">
                        <i class="bi bi-eye text-success"></i>
                        <span>عرض الإيصال</span>
                    </button>
                </div>
            </article>
        </div>

        <!-- عملية 4: مرفوضة (rejected) - فلوسك -->
        <div class="col-12 col-md-6">
            <article class="tr-pharma-card tr-pharma-card-hover tr-card-status-suspended rounded-4 overflow-hidden h-100 d-flex flex-column justify-content-between">
                <div class="p-3">
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <div class="tr-pharma-avatar-sm tr-pharma-avatar-suspended rounded-3 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                <i class="bi bi-receipt"></i>
                            </div>
                            <div class="overflow-hidden">
                                <h2 class="h6 tr-text-main fw-bolder mb-1 text-truncate">صيدلية الحياة التخصصية</h2>
                                <div class="d-flex align-items-center gap-1 small tr-text-muted text-truncate">
                                    <i class="bi bi-star-fill text-warning"></i>
                                    <span class="fw-semibold tr-text-main">الباقة الذهبية الشهرية</span>
                                    <span>• 30 يوم</span>
                                </div>
                            </div>
                        </div>

                        <span class="badge rounded-pill tr-badge-suspended px-2 py-1 small fw-bold d-inline-flex align-items-center gap-1 flex-shrink-0">
                            <i class="bi bi-circle-fill small"></i>
                            <span>مرفوض</span>
                        </span>
                    </div>

                    <div class="tr-pharma-inner-box rounded-3 p-2 px-3 d-flex flex-column gap-2 small">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="tr-text-muted fw-semibold">المبلغ المدفوع:</span>
                            <span class="tr-text-main fw-bolder font-monospace">35,000 ر.ي</span>
                        </div>

                        <hr class="my-0 tr-divider opacity-50">

                        <div class="d-flex align-items-center justify-content-between">
                            <span class="tr-text-muted fw-semibold">وسيلة التحويل:</span>
                            <span class="fw-bold text-warning">
                                <i class="bi bi-wallet2 ms-1"></i>فلوسك (Floosak)
                            </span>
                        </div>

                        <hr class="my-0 tr-divider opacity-50">

                        <div class="text-danger fw-semibold text-truncate" title="صورة الإيصال المرفقة غير واضحة ولا تطابق قيمة الباقة.">
                            <i class="bi bi-exclamation-circle-fill ms-1"></i>سبب الرفض: صورة الإيصال غير واضحة
                        </div>
                    </div>
                </div>

                <div class="tr-card-footer px-3 py-2 border-top tr-divider d-flex align-items-center justify-content-between gap-2">
                    <span class="tr-text-muted small font-monospace">
                        <i class="bi bi-calendar3 ms-1"></i>2026-11-22 | 09:10 م
                    </span>

                    <button type="button"
                            class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1 text-nowrap"
                            data-bs-toggle="modal"
                            data-bs-target="#inspectReceiptModal-1">
                        <i class="bi bi-eye"></i>
                        <span>معاينة الإيصال</span>
                    </button>
                </div>
            </article>
        </div>

    </section>

    <!-- ================= 5. شريط الترقيم (Pagination) ================= -->
    <section class="tr-pharma-card rounded-4 p-3 d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
        <div class="tr-text-muted small fw-semibold">
            عرض <span class="fw-bold tr-text-main">1</span> إلى <span class="fw-bold tr-text-main">4</span> من أصل <span class="fw-bold tr-text-main">32</span> عملية سداد
        </div>

        <nav aria-label="ترقيم صفحات المدفوعات">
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
     النوافذ المنبثقة للتدقيق والاعتماد (Modals)
     ========================================================================== -->

<!-- 1. نافذة فحص صورة الإيصال (#inspectReceiptModal-1) -->
<div class="modal fade" id="inspectReceiptModal-1" tabindex="-1" aria-labelledby="inspectReceiptModalLabel-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-info bg-opacity-10 text-info p-2 d-inline-flex">
                        <i class="bi bi-receipt-cutoff fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="inspectReceiptModalLabel-1">فحص ومطابقة صورة إيصال التحويل</h5>
                        <small class="tr-text-muted">معرّف الدفع: #PAY-101 | صيدلية الشفاء الحديثة</small>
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
                                <div class="fw-bolder mt-2">سند تحويل إلكتروني — كريمي</div>
                                <div class="font-monospace small tr-text-muted mt-1">receipt_884920.jpg</div>
                            </div>
                            <a href="#" target="_blank" rel="noopener noreferrer" class="btn btn-sm tr-btn-subtle rounded-pill px-4 fw-bold">
                                <i class="bi bi-arrows-fullscreen ms-1"></i> فتح الإيصال بالحجم الكامل
                            </a>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <h6 class="fw-bolder mb-3 text-success">
                            <i class="bi bi-clipboard2-check-fill ms-1"></i>بيانات المطابقة المالية
                        </h6>
                        <ul class="list-group list-group-flush small">
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">اسم الصيدلية:</span>
                                <span class="fw-bold tr-text-main">صيدلية الشفاء الحديثة</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">الباقة المطلوبة:</span>
                                <span class="fw-bold tr-text-main">الباقة الذهبية الشهرية</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">مدة الاشتراك:</span>
                                <span class="fw-bold text-success">30 يوماً</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">المبلغ المستحق والمدفوع:</span>
                                <span class="fw-bolder tr-text-main font-monospace fs-6">35,000 ر.ي</span>
                            </li>
                            <li class="list-group-item bg-transparent px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">وسيلة التحويل:</span>
                                <span class="fw-bold text-primary">كريمي (موبايل)</span>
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
                            data-bs-target="#rejectPaymentModal-1">
                        <i class="bi bi-x-circle ms-1"></i> رفض الإيصال
                    </button>
                    <button type="button"
                            class="btn tr-btn-teal rounded-pill px-4 fw-bold"
                            data-bs-toggle="modal"
                            data-bs-target="#approvePaymentModal-1">
                        <i class="bi bi-check-circle-fill ms-1"></i> اعتماد وتفعيل الباقة
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- نافذة فحص صورة الإيصال الثانية (#inspectReceiptModal-2) -->
<div class="modal fade" id="inspectReceiptModal-2" tabindex="-1" aria-labelledby="inspectReceiptModalLabel-2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-info bg-opacity-10 text-info p-2 d-inline-flex">
                        <i class="bi bi-receipt-cutoff fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="inspectReceiptModalLabel-2">فحص ومطابقة صورة إيصال التحويل</h5>
                        <small class="tr-text-muted">معرّف الدفع: #PAY-102 | صيدلية النور الطبية</small>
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
                                <div class="fw-bolder mt-2">سند تحويل إلكتروني — محفظة جيب</div>
                                <div class="font-monospace small tr-text-muted mt-1">jaib_550918.jpg</div>
                            </div>
                            <a href="#" target="_blank" rel="noopener noreferrer" class="btn btn-sm tr-btn-subtle rounded-pill px-4 fw-bold">
                                <i class="bi bi-arrows-fullscreen ms-1"></i> فتح الإيصال بالحجم الكامل
                            </a>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <h6 class="fw-bolder mb-3 text-success">
                            <i class="bi bi-clipboard2-check-fill ms-1"></i>بيانات المطابقة المالية
                        </h6>
                        <ul class="list-group list-group-flush small">
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">اسم الصيدلية:</span>
                                <span class="fw-bold tr-text-main">صيدلية النور الطبية</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">الباقة المطلوبة:</span>
                                <span class="fw-bold tr-text-main">الباقة الأساسية</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">مدة الاشتراك:</span>
                                <span class="fw-bold text-success">15 يوماً</span>
                            </li>
                            <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">المبلغ المستحق والمدفوع:</span>
                                <span class="fw-bolder tr-text-main font-monospace fs-6">15,000 ر.ي</span>
                            </li>
                            <li class="list-group-item bg-transparent px-0 py-2 d-flex justify-content-between">
                                <span class="tr-text-muted">وسيلة التحويل:</span>
                                <span class="fw-bold text-danger">محفظة جيب (Jaib)</span>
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
                            data-bs-target="#rejectPaymentModal-2">
                        <i class="bi bi-x-circle ms-1"></i> رفض الإيصال
                    </button>
                    <button type="button"
                            class="btn tr-btn-teal rounded-pill px-4 fw-bold"
                            data-bs-toggle="modal"
                            data-bs-target="#approvePaymentModal-2">
                        <i class="bi bi-check-circle-fill ms-1"></i> اعتماد وتفعيل الباقة
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. نافذة تأكيد الاعتماد وتفعيل الاشتراك (#approvePaymentModal-1) -->
<div class="modal fade" id="approvePaymentModal-1" tabindex="-1" aria-labelledby="approvePaymentModalLabel-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-success mb-0" id="approvePaymentModalLabel-1">
                    <i class="bi bi-patch-check-fill ms-1"></i> تأكيد اعتماد الدفع وتفعيل الاشتراك
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="payment_status" value="approved">

                <div class="modal-body p-4 text-center">
                    <div class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center p-3 mb-3">
                        <i class="bi bi-check2-circle fs-1"></i>
                    </div>
                    <h6 class="tr-text-main fw-bolder mb-2">
                        اعتماد حوالة "صيدلية الشفاء الحديثة" بمبلغ <span class="text-success font-monospace">35,000 ر.ي</span>؟
                    </h6>
                    <p class="tr-text-muted small mb-0">
                        سيتم تحديث حالة الدفع إلى <code class="text-success">approved</code> وتفعيل اشتراك <strong>الباقة الذهبية الشهرية</strong> تلقائياً لمدة <strong>30 يوماً</strong> بدءاً من اليوم.
                    </p>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">تراجع</button>
                    <button type="submit" class="btn tr-btn-teal rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-shield-check"></i>
                        <span>نعم، اعتمد وفعّل الاشتراك</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- نافذة تأكيد الاعتماد الثانية (#approvePaymentModal-2) -->
<div class="modal fade" id="approvePaymentModal-2" tabindex="-1" aria-labelledby="approvePaymentModalLabel-2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-success mb-0" id="approvePaymentModalLabel-2">
                    <i class="bi bi-patch-check-fill ms-1"></i> تأكيد اعتماد الدفع وتفعيل الاشتراك
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="payment_status" value="approved">

                <div class="modal-body p-4 text-center">
                    <div class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center p-3 mb-3">
                        <i class="bi bi-check2-circle fs-1"></i>
                    </div>
                    <h6 class="tr-text-main fw-bolder mb-2">
                        اعتماد حوالة "صيدلية النور الطبية" بمبلغ <span class="text-success font-monospace">15,000 ر.ي</span>؟
                    </h6>
                    <p class="tr-text-muted small mb-0">
                        سيتم تحديث حالة الدفع إلى <code class="text-success">approved</code> وتفعيل اشتراك <strong>الباقة الأساسية</strong> تلقائياً لمدة <strong>15 يوماً</strong> بدءاً من اليوم.
                    </p>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">تراجع</button>
                    <button type="submit" class="btn tr-btn-teal rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-shield-check"></i>
                        <span>نعم، اعتمد وفعّل الاشتراك</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 3. نافذة رفض الإيصال (#rejectPaymentModal-1) -->
<div class="modal fade" id="rejectPaymentModal-1" tabindex="-1" aria-labelledby="rejectPaymentModalLabel-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-danger mb-0" id="rejectPaymentModalLabel-1">
                    <i class="bi bi-x-octagon-fill ms-1"></i> رفض إيصال الدفع
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="payment_status" value="rejected">

                <div class="modal-body p-4">
                    <div class="text-center mb-3">
                        <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-inline-flex align-items-center justify-content-center p-3 mb-2">
                            <i class="bi bi-receipt-cutoff fs-1"></i>
                        </div>
                        <h6 class="tr-text-main fw-bolder mb-1">رفض إيصال "صيدلية الشفاء الحديثة"</h6>
                        <p class="tr-text-muted small mb-0">
                            سيتم تحويل حالة العملية إلى <code class="text-danger">rejected</code> وإرسال سبب الرفض لإدارة الصيدلية.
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
                                  placeholder="مثال: المبلغ المحوّل أقل من قيمة الباقة، أو صورة الإيصال غير واضحة..."
                                  required></textarea>
                    </div>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-send-x"></i>
                        <span>تأكيد الرفض وإبلاغ الصيدلية</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- نافذة رفض الإيصال الثانية (#rejectPaymentModal-2) -->
<div class="modal fade" id="rejectPaymentModal-2" tabindex="-1" aria-labelledby="rejectPaymentModalLabel-2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-danger mb-0" id="rejectPaymentModalLabel-2">
                    <i class="bi bi-x-octagon-fill ms-1"></i> رفض إيصال الدفع
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="payment_status" value="rejected">

                <div class="modal-body p-4">
                    <div class="text-center mb-3">
                        <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-inline-flex align-items-center justify-content-center p-3 mb-2">
                            <i class="bi bi-receipt-cutoff fs-1"></i>
                        </div>
                        <h6 class="tr-text-main fw-bolder mb-1">رفض إيصال "صيدلية النور الطبية"</h6>
                        <p class="tr-text-muted small mb-0">
                            سيتم تحويل حالة العملية إلى <code class="text-danger">rejected</code> وإرسال سبب الرفض لإدارة الصيدلية.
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
                                  placeholder="مثال: المبلغ المحوّل أقل من قيمة الباقة، أو صورة الإيصال غير واضحة..."
                                  required></textarea>
                    </div>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-send-x"></i>
                        <span>تأكيد الرفض وإبلاغ الصيدلية</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection