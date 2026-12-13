@extends('layouts.admin')

@section('title', 'مركز الشكاوى والبلاغات')

@push('styles')
    @vite(['resources/css/admin/pharmacies.css'])
@endpush

@section('content')
<div class="container-fluid px-0">

    <!-- ================= 1. ترويسة الصفحة الأنيقة ================= -->
    <div class="tr-page-header-bar d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="tr-page-title-icon d-inline-flex align-items-center justify-content-center flex-shrink-0">
                <i class="bi bi-headset"></i>
            </span>
            <h1 class="tr-page-title-text mb-0">مركز الشكاوى والبلاغات</h1>
        </div>

       
    </div>

    <!-- ================= 2. بطاقات إحصائية مدمجة (4 Compact KPI Cards) ================= -->
    <section class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">بلاغات جديدة</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 fw-bolder text-danger mb-0 font-monospace">4</h2>
                        <span class="badge rounded-pill bg-danger bg-opacity-15 text-danger small fw-bold">عاجل</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-bell-fill fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">قيد المعالجة</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 fw-bolder text-warning mb-0 font-monospace">2</h2>
                        <span class="tr-text-muted small fw-semibold">جاري المتابعة</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-hourglass-split fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">تم حلها</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 fw-bolder text-success mb-0 font-monospace">89</h2>
                        <span class="text-success small fw-semibold">مكتملة</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-patch-check-fill fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">إجمالي البلاغات</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 tr-text-main fw-bolder mb-0 font-monospace">112</h2>
                        <span class="tr-text-muted small fw-semibold">السجل الكامل</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-inbox-fill fs-4"></i>
                </div>
            </div>
        </div>
    </section>

 <!-- ================= 3. شريط البحث والفلترة في صف واحد منسّق ================= -->
    <section class="tr-pharma-card rounded-4 p-2 px-3 mb-3">
        <form action="#" method="GET" class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2">
            <!-- أزرار الحالة الكبسولية -->
            <div class="nav nav-pills tr-filter-pills p-1 rounded-pill d-inline-flex flex-nowrap align-items-center gap-1 flex-shrink-0 overflow-auto">
                <a href="?status=" class="nav-link active rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    الكل <span class="badge rounded-pill bg-white text-success ms-1">112</span>
                </a>
                <a href="?status=open" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    جديدة <span class="badge rounded-pill bg-danger bg-opacity-15 text-danger ms-1">4</span>
                </a>
                <a href="?status=in_progress" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    قيد المعالجة <span class="badge rounded-pill bg-warning bg-opacity-15 text-warning ms-1">2</span>
                </a>
                <a href="?status=resolved" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    تم الحل
                </a>
            </div>

            <!-- قائمة التصنيف -->
            <div class="input-group input-group-sm flex-shrink-0 w-auto">
                <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                    <i class="bi bi-tags-fill text-success"></i>
                </span>
                <select name="category" class="form-select tr-field border-start-0 rounded-end-pill fw-semibold pe-4" aria-label="التصنيف">
                    <option value="" selected>كل التصنيفات</option>
                    <option value="تلاعب بالأسعار">تلاعب بالأسعار</option>
                    <option value="دواء منتهي الصلاحية">دواء منتهي</option>
                    <option value="تأخر خدمة">تأخر خدمة</option>
                    <option value="مشكلة تقنية">مشكلة تقنية</option>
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
                       placeholder="ابحث بالعنوان، الجهة، أو اسم المبلّغ...">
            </div>

            <!-- زر التصفية -->
            <button type="submit" class="btn btn-sm tr-btn-teal rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center justify-content-center gap-2 text-nowrap flex-shrink-0">
                <i class="bi bi-funnel-fill"></i>
                <span>تصفية</span>
            </button>
        </form>
    </section>

    <!-- ================= 4. شبكة بطاقات تذاكر الشكاوى المنظمة (Clean & Spacious Cards) ================= -->
    <section class="row g-3 mb-3">

        <!-- تذكرة 1: جديدة (open) -->
        <div class="col-12 col-md-6 col-xl-4">
            <article class="tr-pharma-card tr-pharma-card-hover rounded-4 overflow-hidden h-100 d-flex flex-column justify-content-between">
                <div class="p-3">
                    <!-- رأس البطاقة: التصنيف + المرفق + الحالة فقط -->
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <div class="d-flex align-items-center gap-2 small">
                            <span class="text-success fw-bold d-inline-flex align-items-center gap-1">
                                <i class="bi bi-tag-fill"></i>
                                <span>تلاعب بالأسعار</span>
                            </span>
                            <span class="text-info fw-semibold d-inline-flex align-items-center gap-1">
                                <i class="bi bi-paperclip"></i>
                                <span>مرفق</span>
                            </span>
                        </div>

                        <span class="badge rounded-pill tr-badge-suspended px-2 py-1 small fw-bold d-inline-flex align-items-center gap-1 flex-shrink-0">
                            <i class="bi bi-circle-fill small"></i>
                            <span>جديدة</span>
                        </span>
                    </div>

                    <!-- عنوان البلاغ -->
                    <h2 class="h6 tr-text-main fw-bolder mb-3 lh-base tr-line-clamp-2" title="بيع دواء Augmentin 1g بسعر أعلى من التسعيرة الرسمية المعتمدة في المنصة">
                        بيع دواء Augmentin 1g بسعر أعلى من التسعيرة الرسمية المعتمدة في المنصة
                    </h2>

                    <!-- صندوق الأطراف المدمج -->
                    <div class="tr-pharma-inner-box rounded-3 p-2 px-3 d-flex flex-column gap-2 small">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="tr-text-muted fw-semibold text-nowrap">
                                <i class="bi bi-person-circle text-info ms-1"></i>المبلّغ:
                            </span>
                            <span class="tr-text-main fw-bold text-truncate">خالد عبدالله الحميري</span>
                        </div>

                        <hr class="my-0 tr-divider opacity-50">

                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="tr-text-muted fw-semibold text-nowrap">
                                <i class="bi bi-shop-window text-danger ms-1"></i>الجهة:
                            </span>
                            <span class="text-danger fw-bold text-truncate">صيدلية الأمل الحديث</span>
                        </div>
                    </div>
                </div>

                <!-- تذييل البطاقة -->
                <div class="tr-card-footer px-3 py-2 border-top tr-divider d-flex align-items-center justify-content-between gap-2">
                    <span class="tr-text-muted small font-monospace">
                        <i class="bi bi-clock ms-1"></i>28 نوفمبر • 08:10 م
                    </span>

                    <button type="button"
                            class="btn btn-sm tr-btn-teal rounded-pill px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1 text-nowrap"
                            data-bs-toggle="modal"
                            data-bs-target="#ticketDetailsModal-1">
                        <i class="bi bi-shield-check"></i>
                        <span>معالجة البلاغ</span>
                    </button>
                </div>
            </article>
        </div>

        <!-- تذكرة 2: قيد المعالجة (in_progress) -->
        <div class="col-12 col-md-6 col-xl-4">
            <article class="tr-pharma-card tr-pharma-card-hover rounded-4 overflow-hidden h-100 d-flex flex-column justify-content-between">
                <div class="p-3">
                    <!-- رأس البطاقة: التصنيف + الحالة فقط -->
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="text-success small fw-bold d-inline-flex align-items-center gap-1">
                            <i class="bi bi-tag-fill"></i>
                            <span>مشكلة تقنية</span>
                        </span>

                        <span class="badge rounded-pill tr-badge-pending px-2 py-1 small fw-bold d-inline-flex align-items-center gap-1 flex-shrink-0">
                            <i class="bi bi-hourglass-split small"></i>
                            <span>قيد المعالجة</span>
                        </span>
                    </div>

                    <!-- عنوان البلاغ -->
                    <h2 class="h6 tr-text-main fw-bolder mb-3 lh-base tr-line-clamp-2" title="تأخر مزامنة كميات المخزون في نظام نقطة البيع عند إتمام طلبات التبادل B2B">
                        تأخر مزامنة كميات المخزون في نظام نقطة البيع عند إتمام طلبات التبادل B2B
                    </h2>

                    <!-- صندوق الأطراف المدمج -->
                    <div class="tr-pharma-inner-box rounded-3 p-2 px-3 d-flex flex-column gap-2 small">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="tr-text-muted fw-semibold text-nowrap">
                                <i class="bi bi-shop text-success ms-1"></i>المبلّغ:
                            </span>
                            <span class="tr-text-main fw-bold text-truncate">د. فاطمة حسن الوصابي</span>
                        </div>

                        <hr class="my-0 tr-divider opacity-50">

                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="tr-text-muted fw-semibold text-nowrap">
                                <i class="bi bi-cpu text-info ms-1"></i>الجهة:
                            </span>
                            <span class="tr-text-main fw-semibold text-truncate">الدعم التقني للمنصة</span>
                        </div>
                    </div>
                </div>

                <!-- تذييل البطاقة -->
                <div class="tr-card-footer px-3 py-2 border-top tr-divider d-flex align-items-center justify-content-between gap-2">
                    <span class="tr-text-muted small font-monospace">
                        <i class="bi bi-clock ms-1"></i>28 نوفمبر • 03:45 م
                    </span>

                    <button type="button"
                            class="btn btn-sm tr-btn-teal rounded-pill px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1 text-nowrap"
                            data-bs-toggle="modal"
                            data-bs-target="#ticketDetailsModal-2">
                        <i class="bi bi-chat-square-text-fill"></i>
                        <span>متابعة والرد</span>
                    </button>
                </div>
            </article>
        </div>

        <!-- تذكرة 3: تم الحل (resolved) -->
        <div class="col-12 col-md-6 col-xl-4">
            <article class="tr-pharma-card tr-pharma-card-hover rounded-4 overflow-hidden h-100 d-flex flex-column justify-content-between">
                <div class="p-3">
                    <!-- رأس البطاقة: التصنيف + الحالة فقط -->
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="text-success small fw-bold d-inline-flex align-items-center gap-1">
                            <i class="bi bi-tag-fill"></i>
                            <span>تأخر خدمة</span>
                        </span>

                        <span class="badge rounded-pill tr-badge-approved px-2 py-1 small fw-bold d-inline-flex align-items-center gap-1 flex-shrink-0">
                            <i class="bi bi-check-circle-fill small"></i>
                            <span>تم الحل</span>
                        </span>
                    </div>

                    <!-- عنوان البلاغ -->
                    <h2 class="h6 tr-text-main fw-bolder mb-3 lh-base tr-line-clamp-2" title="تأخر الرد على استفسار توفر بديل دوائي في المحادثة المباشرة">
                        تأخر الرد على استفسار توفر بديل دوائي في المحادثة المباشرة
                    </h2>

                    <!-- صندوق الأطراف المدمج -->
                    <div class="tr-pharma-inner-box rounded-3 p-2 px-3 d-flex flex-column gap-2 small">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="tr-text-muted fw-semibold text-nowrap">
                                <i class="bi bi-person-circle text-info ms-1"></i>المبلّغ:
                            </span>
                            <span class="tr-text-main fw-bold text-truncate">أمل سعيد المقطري</span>
                        </div>

                        <hr class="my-0 tr-divider opacity-50">

                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="tr-text-muted fw-semibold text-nowrap">
                                <i class="bi bi-shop-window text-success ms-1"></i>الجهة:
                            </span>
                            <span class="tr-text-main fw-semibold text-truncate">صيدلية النور الطبية</span>
                        </div>
                    </div>
                </div>

                <!-- تذييل البطاقة -->
                <div class="tr-card-footer px-3 py-2 border-top tr-divider d-flex align-items-center justify-content-between gap-2">
                    <span class="tr-text-muted small font-monospace">
                        <i class="bi bi-calendar-check ms-1"></i>27 نوفمبر • 11:20 ص
                    </span>

                    <button type="button"
                            class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1 text-nowrap"
                            data-bs-toggle="modal"
                            data-bs-target="#ticketDetailsModal-3">
                        <i class="bi bi-eye text-success"></i>
                        <span>عرض السجل</span>
                    </button>
                </div>
            </article>
        </div>

    </section>

    <!-- ================= 5. شريط الترقيم (Pagination) ================= -->
    <section class="tr-pharma-card rounded-4 p-3 d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
        <div class="tr-text-muted small fw-semibold">
            عرض <span class="fw-bold tr-text-main">1</span> إلى <span class="fw-bold tr-text-main">3</span> من أصل <span class="fw-bold tr-text-main">112</span> شكوى وبلاغ
        </div>

        <nav aria-label="ترقيم صفحات الشكاوى">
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
     نوافذ معالجة والرد على الشكاوى (Ticket Details Modals)
     ========================================================================== -->

<!-- 1. نافذة معالجة البلاغ الأول (#ticketDetailsModal-1) -->
<div class="modal fade" id="ticketDetailsModal-1" tabindex="-1" aria-labelledby="ticketDetailsModalLabel-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-danger bg-opacity-10 text-danger p-2 d-inline-flex">
                        <i class="bi bi-shield-exclamation fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="ticketDetailsModalLabel-1">معالجة البلاغ</h5>
                        <small class="tr-text-muted">التصنيف: تلاعب بالأسعار | التاريخ: 2026-11-28 (08:10 م)</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <div class="tr-pharma-inner-box rounded-3 p-3 h-100 small">
                                <span class="tr-text-muted d-block mb-1">مقدم البلاغ:</span>
                                <div class="tr-text-main fw-bold">خالد عبدالله الحميري <span class="badge bg-info bg-opacity-10 text-info ms-1">مريض</span></div>
                                <div class="tr-text-muted font-monospace mt-1" dir="ltr">+967 771 889 432</div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="tr-pharma-inner-box rounded-3 p-3 h-100 small">
                                <span class="tr-text-muted d-block mb-1">الجهة المشتكى عليها:</span>
                                <div class="text-danger fw-bold">صيدلية الأمل الحديث - صنعاء</div>
                                <div class="tr-text-muted mt-1">رقم الترخيص: <span class="font-monospace">LIC-2026-8841</span></div>
                            </div>
                        </div>
                    </div>

                    <div class="tr-pharma-inner-box rounded-3 p-3 mb-3">
                        <h6 class="tr-text-main fw-bolder small mb-2">
                            <i class="bi bi-chat-left-quote-fill text-success ms-1"></i>بيع دواء Augmentin 1g بسعر أعلى من التسعيرة الرسمية المعتمدة في المنصة
                        </h6>
                        <p class="tr-text-muted small mb-0 lh-base">
                            قمت بالبحث عن الدواء عبر منصة ترياق وكان السعر المعروض 4,800 ريال يمني، وعند التوجه إلى صيدلية الأمل الحديث لشراء الدواء تم احتسابه بمبلغ 6,200 ريال يمني دون مبرر، وقد قمت بتصوير فاتورة الشراء وإرفاقها مع هذا البلاغ لاتخاذ اللازم وضبط التسعيرة.
                        </p>
                    </div>

                    <div class="tr-pharma-inner-box rounded-3 p-3 mb-4 d-flex align-items-center justify-content-between gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 bg-info bg-opacity-10 text-info p-2 d-flex align-items-center justify-content-center">
                                <i class="bi bi-file-earmark-image fs-3"></i>
                            </div>
                            <div>
                                <div class="tr-text-main fw-bold small">مرفق إثبات البلاغ (صورة الفاتورة)</div>
                                <div class="tr-text-muted small font-monospace">invoice_cmp_104.jpg</div>
                            </div>
                        </div>

                        <a href="#" target="_blank" rel="noopener noreferrer" class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-1">
                            <i class="bi bi-arrows-fullscreen text-success"></i>
                            <span>معاينة المرفق</span>
                        </a>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-5">
                            <label for="status_1" class="form-label tr-text-main fw-bold small">
                                تحديث حالة التذكرة <span class="text-danger">*</span>
                            </label>
                            <select id="status_1" name="status" class="form-select tr-field rounded-3" required>
                                <option value="open">جديدة (open)</option>
                                <option value="in_progress" selected>قيد المعالجة (in_progress)</option>
                                <option value="resolved">تم الحل (resolved)</option>
                                <option value="closed">مغلقة (closed)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="admin_reply_1" class="form-label tr-text-main fw-bold small">
                                الرد الرسمي للإدارة <span class="text-danger">*</span>
                            </label>
                            <textarea id="admin_reply_1"
                                      name="admin_reply"
                                      rows="3"
                                      class="form-control tr-field rounded-3"
                                      placeholder="اكتب رد الإدارة الرسمي والإجراء المتخذ ليتم إرساله إلى مقدم البلاغ..."
                                      required></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer tr-divider px-4 py-3 d-flex align-items-center justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">إغلاق</button>
                    <button type="submit" class="btn tr-btn-teal rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-send-check-fill"></i>
                        <span>حفظ الحالة وإرسال الرد</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 2. نافذة متابعة والرد على البلاغ الثاني (#ticketDetailsModal-2) -->
<div class="modal fade" id="ticketDetailsModal-2" tabindex="-1" aria-labelledby="ticketDetailsModalLabel-2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-warning bg-opacity-10 text-warning p-2 d-inline-flex">
                        <i class="bi bi-hourglass-split fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="ticketDetailsModalLabel-2">معالجة البلاغ</h5>
                        <small class="tr-text-muted">التصنيف: مشكلة تقنية | التاريخ: 2026-11-28 (03:45 م)</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="tr-pharma-inner-box rounded-3 p-3 mb-3 small">
                        <span class="tr-text-muted d-block mb-1">مقدم البلاغ:</span>
                        <div class="tr-text-main fw-bold">د. فاطمة حسن الوصابي <span class="badge tr-badge-approved ms-1">صيدلية الشفاء - تعز</span></div>
                    </div>

                    <div class="tr-pharma-inner-box rounded-3 p-3 mb-4">
                        <h6 class="tr-text-main fw-bolder small mb-2">
                            تأخر مزامنة كميات المخزون في نظام نقطة البيع عند إتمام طلبات التبادل B2B
                        </h6>
                        <p class="tr-text-muted small mb-0 lh-base">
                            نواجه أحياناً تأخراً لعدة دقائق في تحديث رصيد الأصناف الموردة من صيدلية شريكة بعد تأكيد استلام الطلب في الفاتورة، نرجو مراجعة عملية المزامنة الفورية.
                        </p>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-5">
                            <label for="status_2" class="form-label tr-text-main fw-bold small">
                                تحديث حالة التذكرة <span class="text-danger">*</span>
                            </label>
                            <select id="status_2" name="status" class="form-select tr-field rounded-3" required>
                                <option value="in_progress">قيد المعالجة (in_progress)</option>
                                <option value="resolved" selected>تم الحل (resolved)</option>
                                <option value="closed">مغلقة (closed)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="admin_reply_2" class="form-label tr-text-main fw-bold small">
                                الرد الرسمي للإدارة <span class="text-danger">*</span>
                            </label>
                            <textarea id="admin_reply_2"
                                      name="admin_reply"
                                      rows="3"
                                      class="form-control tr-field rounded-3"
                                      placeholder="اكتب رد الإدارة الرسمي..."
                                      required>تم تحديث خدمة المزامنة الفورية لطلبات التبادل B2B بنجاح، ويمكنكم الآن تحديث الصفحة والتحقق من ظهور الكميات مباشرة.</textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer tr-divider px-4 py-3 d-flex align-items-center justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">إغلاق</button>
                    <button type="submit" class="btn tr-btn-teal rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-send-check-fill"></i>
                        <span>حفظ الحالة وإرسال الرد</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 3. نافذة عرض سجل والرد على البلاغ المحلول (#ticketDetailsModal-3) -->
<div class="modal fade" id="ticketDetailsModal-3" tabindex="-1" aria-labelledby="ticketDetailsModalLabel-3" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-success bg-opacity-10 text-success p-2 d-inline-flex">
                        <i class="bi bi-patch-check-fill fs-5"></i>
                    </span>
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h5 class="modal-title tr-text-main fw-bolder mb-0" id="ticketDetailsModalLabel-3">سجل البلاغ</h5>
                            <span class="badge rounded-pill tr-badge-approved small fw-bold">تم الحل</span>
                        </div>
                        <small class="tr-text-muted">التصنيف: تأخر خدمة | التاريخ: 2026-11-27</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <div class="modal-body p-4">
                <div class="tr-pharma-inner-box rounded-3 p-3 mb-3">
                    <h6 class="tr-text-main fw-bolder small mb-2">تفاصيل البلاغ الوارد من: أمل سعيد المقطري (مريض)</h6>
                    <p class="tr-text-muted small mb-0 lh-base">
                        تم إرسال وصفة طبية عبر الدردشة وتأخر الرد لأكثر من نصف ساعة، نرجو متابعة سرعة استجابة الصيدليات المناوبة.
                    </p>
                </div>

                <div class="rounded-3 p-3 bg-success bg-opacity-10 border border-success border-opacity-25">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-success fw-bolder small">
                            <i class="bi bi-shield-fill-check ms-1"></i>الرد الرسمي لإدارة منصة ترياق:
                        </span>
                        <span class="tr-text-muted small font-monospace">2026-11-27 | 11:45 ص</span>
                    </div>
                    <p class="tr-text-main small mb-0 lh-base">
                        نعتذر عن هذا التأخير، تم التواصل مع إدارة صيدلية النور الطبية وتنبيه الفريق المناوب لضمان الرد الفوري على استفسارات المرضى خلال دقائق معدودة. نشكركم على مساهمتكم في تحسين جودة الخدمة.
                    </p>
                </div>
            </div>

            <div class="modal-footer tr-divider px-4 py-3">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>
@endsection