@extends('layouts.admin')

@section('title', 'مركز الإشعارات والتعميمات')

@push('styles')
    @vite(['resources/css/admin/pharmacies.css'])
@endpush

@section('content')
<div class="container-fluid px-0">

    <!-- ================= 1. ترويسة الصفحة الأنيقة (اسم الصفحة + زر إرسال إشعار جديد) ================= -->
    <div class="tr-page-header-bar d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="tr-page-title-icon d-inline-flex align-items-center justify-content-center flex-shrink-0">
                <i class="bi bi-broadcast"></i>
            </span>
            <h1 class="tr-page-title-text mb-0">مركز الإشعارات والتعميمات</h1>
        </div>

        <button type="button"
                class="btn btn-sm tr-btn-teal rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2"
                data-bs-toggle="modal"
                data-bs-target="#createNotificationModal">
            <i class="bi bi-send-plus-fill"></i>
            <span>إرسال تعميم / إشعار جديد</span>
        </button>
    </div>

    <!-- ================= 2. بطاقات إحصائية مدمجة (3 Compact KPI Cards) ================= -->
    <section class="row g-3 mb-3">
        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">إجمالي الإشعارات المرسلة</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 tr-text-main fw-bolder mb-0 font-monospace">46</h2>
                        <span class="text-success small fw-semibold">هذا الشهر</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-send-check-fill fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">تعميمات موجهة للصيدليات</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 tr-text-main fw-bolder mb-0 font-monospace">19</h2>
                        <span class="text-info small fw-semibold">إدارية وتنظيمية</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-shop-window fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">تنبيهات موجهة للمرضى</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 fw-bolder text-success mb-0 font-monospace">27</h2>
                        <span class="tr-text-muted small fw-semibold">إرشادات صحية</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-person-heart fs-4"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 3. شريط البحث والفلترة في صف واحد متكامل ================= -->
    <section class="tr-pharma-card rounded-4 p-2 px-3 mb-3">
        <form action="#" method="GET" class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2">
            <!-- أزرار الفئة المستهدفة الكبسولية -->
            <div class="nav nav-pills tr-filter-pills p-1 rounded-pill d-inline-flex flex-nowrap align-items-center gap-1 flex-shrink-0 overflow-auto">
                <a href="?target_audience=" class="nav-link active rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    الكل <span class="badge rounded-pill bg-white text-success ms-1">46</span>
                </a>
                <a href="?target_audience=pharmacies" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    الصيدليات
                </a>
                <a href="?target_audience=patients" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    المرضى
                </a>
                <a href="?target_audience=specific_user" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    مخصص
                </a>
            </div>

            <!-- حقل البحث يتمدد لملء المساحة -->
            <div class="input-group input-group-sm flex-grow-1">
                <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                    <i class="bi bi-search tr-text-muted"></i>
                </span>
                <input type="text"
                       name="search"
                       class="form-control tr-field border-start-0 rounded-end-pill"
                       placeholder="ابحث بعنوان الإشعار، المحتوى، أو اسم المشرف المرسل...">
            </div>

            <!-- زر التصفية -->
            <button type="submit" class="btn btn-sm tr-btn-teal rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center justify-content-center gap-2 text-nowrap flex-shrink-0">
                <i class="bi bi-funnel-fill"></i>
                <span>تصفية</span>
            </button>
        </form>
    </section>

    <!-- ================= 4. شبكة بطاقات الإشعارات والتعميمات (نصوص مريحة وغير متزاحمة) ================= -->
    <section class="row g-3 mb-3">

        <!-- إشعار 1: تعميم إداري للصيدليات -->
        <div class="col-12 col-md-6 col-xl-4">
            <article class="tr-pharma-card tr-pharma-card-hover rounded-4 overflow-hidden h-100 d-flex flex-column justify-content-between">
                <div class="p-4 pb-3">
                    <!-- رأس البطاقة: نوع الإشعار + عدد المستلمين -->
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <span class="badge rounded-pill tr-badge-approved px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1">
                            <i class="bi bi-megaphone-fill"></i>
                            <span>تعميم إداري</span>
                        </span>

                        <span class="tr-text-muted small fw-semibold font-monospace">
                            <i class="bi bi-people-fill text-success ms-1"></i>126 مستلم
                        </span>
                    </div>

                    <!-- العنوان والمحتوى بمسافات مريحة -->
                    <div class="mb-4">
                        <h2 class="h6 tr-text-main fw-bolder mb-2 lh-base tr-line-clamp-2" title="تعميم إداري بشأن الالتزام بالتسعيرة الدوائية الرسمية">
                            تعميم إداري بشأن الالتزام بالتسعيرة الدوائية الرسمية
                        </h2>
                        <p class="tr-text-muted small mb-0 tr-line-clamp-2 lh-lg">
                            نؤكد على جميع الصيدليات المعتمدة في المنصة ضرورة الالتزام التام بالتسعيرة الرسمية المحدثة في الفهرس المركزي وتحديث المخزون دورياً.
                        </p>
                    </div>

                    <!-- المستهدف والمرسل بوضوح بدون صندوق داخلي مزدحم -->
                    <div class="d-flex flex-column gap-2 small pt-2 border-top tr-divider">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="tr-text-muted">المستهدف:</span>
                            <span class="tr-text-main fw-bold text-truncate">جميع الصيدليات المعتمدة</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="tr-text-muted">المرسل:</span>
                            <span class="tr-text-main fw-semibold text-truncate">أ. محمد صالح العولقي</span>
                        </div>
                    </div>
                </div>

                <!-- تذييل البطاقة -->
                <div class="tr-card-footer px-4 py-2 border-top tr-divider d-flex align-items-center justify-content-between gap-2">
                    <span class="tr-text-muted small font-monospace">
                        <i class="bi bi-clock ms-1"></i>28 نوفمبر • 05:30 م
                    </span>

                    <div class="d-flex align-items-center gap-1">
                        <button type="button"
                                class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-success"
                                title="إعادة إرسال التعميم">
                            <i class="bi bi-arrow-repeat"></i>
                        </button>
                        <button type="button"
                                class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-danger"
                                title="حذف من السجل"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteNotificationModal-1">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </div>
                </div>
            </article>
        </div>

        <!-- إشعار 2: تنبيه هام للمرضى -->
        <div class="col-12 col-md-6 col-xl-4">
            <article class="tr-pharma-card tr-pharma-card-hover rounded-4 overflow-hidden h-100 d-flex flex-column justify-content-between">
                <div class="p-4 pb-3">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <span class="badge rounded-pill tr-badge-suspended px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <span>تنبيه هام</span>
                        </span>

                        <span class="tr-text-muted small fw-semibold font-monospace">
                            <i class="bi bi-people-fill text-success ms-1"></i>3,285 مستلم
                        </span>
                    </div>

                    <div class="mb-4">
                        <h2 class="h6 tr-text-main fw-bolder mb-2 lh-base tr-line-clamp-2" title="تنبيه هام حول عدم صرف المضادات الحيوية بدون وصفة طبية">
                            تنبيه هام حول عدم صرف المضادات الحيوية بدون وصفة طبية
                        </h2>
                        <p class="tr-text-muted small mb-0 tr-line-clamp-2 lh-lg">
                            حرصاً على سلامتكم، تُذكّر منصة ترياق بأن الأدوية المصنفة ضمن المضادات الحيوية تتطلب إرفاق وصفة طبية معتمدة عند الطلب.
                        </p>
                    </div>

                    <div class="d-flex flex-column gap-2 small pt-2 border-top tr-divider">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="tr-text-muted">المستهدف:</span>
                            <span class="tr-text-main fw-bold text-truncate">جميع المرضى المسجلين</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="tr-text-muted">المرسل:</span>
                            <span class="tr-text-main fw-semibold text-truncate">م. سارة عبدالله الحميري</span>
                        </div>
                    </div>
                </div>

                <div class="tr-card-footer px-4 py-2 border-top tr-divider d-flex align-items-center justify-content-between gap-2">
                    <span class="tr-text-muted small font-monospace">
                        <i class="bi bi-clock ms-1"></i>26 نوفمبر • 01:15 م
                    </span>

                    <div class="d-flex align-items-center gap-1">
                        <button type="button"
                                class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-success"
                                title="إعادة إرسال التنبيه">
                            <i class="bi bi-arrow-repeat"></i>
                        </button>
                        <button type="button"
                                class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-danger"
                                title="حذف من السجل"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteNotificationModal-2">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </div>
                </div>
            </article>
        </div>

        <!-- إشعار 3: إشعار مخصص لصيدلية محددة -->
        <div class="col-12 col-md-6 col-xl-4">
            <article class="tr-pharma-card tr-pharma-card-hover rounded-4 overflow-hidden h-100 d-flex flex-column justify-content-between">
                <div class="p-4 pb-3">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <span class="badge rounded-pill tr-badge-pending px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1">
                            <i class="bi bi-person-check-fill"></i>
                            <span>إشعار مخصص</span>
                        </span>

                        <span class="tr-text-muted small fw-semibold font-monospace">
                            <i class="bi bi-person-fill text-success ms-1"></i>1 مستلم
                        </span>
                    </div>

                    <div class="mb-4">
                        <h2 class="h6 tr-text-main fw-bolder mb-2 lh-base tr-line-clamp-2" title="تذكير بتجديد وثيقة ترخيص مزاولة المهنة">
                            تذكير بتجديد وثيقة ترخيص مزاولة المهنة
                        </h2>
                        <p class="tr-text-muted small mb-0 tr-line-clamp-2 lh-lg">
                            نود تنبيهكم بقرب انتهاء صلاحية ترخيص الصيدلية المسجل لدينا، يُرجى رفع النسخة المجددة عبر إعدادات الصيدلية لضمان استمرار ظهوركم.
                        </p>
                    </div>

                    <div class="d-flex flex-column gap-2 small pt-2 border-top tr-divider">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="tr-text-muted">المستهدف:</span>
                            <span class="tr-text-main fw-bold text-truncate">صيدلية الشفاء الحديثة</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="tr-text-muted">المرسل:</span>
                            <span class="tr-text-main fw-semibold text-truncate">أ. محمد صالح العولقي</span>
                        </div>
                    </div>
                </div>

                <div class="tr-card-footer px-4 py-2 border-top tr-divider d-flex align-items-center justify-content-between gap-2">
                    <span class="tr-text-muted small font-monospace">
                        <i class="bi bi-clock ms-1"></i>24 نوفمبر • 09:00 م
                    </span>

                    <div class="d-flex align-items-center gap-1">
                        <button type="button"
                                class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-success"
                                title="إعادة إرسال الإشعار">
                            <i class="bi bi-arrow-repeat"></i>
                        </button>
                        <button type="button"
                                class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-danger"
                                title="حذف من السجل"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteNotificationModal-3">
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
            عرض <span class="fw-bold tr-text-main">1</span> إلى <span class="fw-bold tr-text-main">3</span> من أصل <span class="fw-bold tr-text-main">46</span> إشعار
        </div>

        <nav aria-label="ترقيم سجل الإشعارات">
            <ul class="pagination pagination-sm tr-pagination mb-0">
                <li class="page-item disabled"><span class="page-link rounded-end-3">السابق</span></li>
                <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link rounded-start-3" href="#">التالي</a></li>
            </ul>
        </nav>
    </section>

</div>

<!-- ================= تضمين صفحات الموديول المستقلة ================= -->
@include('admin.notifications.partials.create_notification_modal')

@include('admin.notifications.partials.delete_notification_modal', [
    'id' => 1,
    'title' => 'تعميم إداري بشأن الالتزام بالتسعيرة الدوائية الرسمية'
])

@include('admin.notifications.partials.delete_notification_modal', [
    'id' => 2,
    'title' => 'تنبيه هام حول عدم صرف المضادات الحيوية بدون وصفة طبية'
])

@include('admin.notifications.partials.delete_notification_modal', [
    'id' => 3,
    'title' => 'تذكير بتجديد وثيقة ترخيص مزاولة المهنة'
])
@endsection