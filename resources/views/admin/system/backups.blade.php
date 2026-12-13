@extends('layouts.admin')

@section('title', 'النسخ الاحتياطي واستعادة البيانات')

@push('styles')
    @vite(['resources/css/admin/pharmacies.css'])
@endpush

@section('content')
<div class="container-fluid px-0">

    <!-- ================= 1. ترويسة الصفحة الأنيقة (اسم الصفحة + زر إنشاء نسخة فورية) ================= -->
    <div class="tr-page-header-bar d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="tr-page-title-icon d-inline-flex align-items-center justify-content-center flex-shrink-0">
                <i class="bi bi-database-fill-check"></i>
            </span>
            <h1 class="tr-page-title-text mb-0">النسخ الاحتياطي واستعادة البيانات</h1>
        </div>

        <button type="button"
                class="btn btn-sm tr-btn-teal rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2"
                data-bs-toggle="modal"
                data-bs-target="#createBackupModal">
            <i class="bi bi-cloud-arrow-up-fill fs-6"></i>
            <span>إنشاء نسخة احتياطية فورية</span>
        </button>
    </div>

    <!-- ================= 2. بطاقات إحصائية مدمجة (3 Compact KPI Cards) ================= -->
    <section class="row g-3 mb-3">
        <!-- 1. آخر نسخة احتياطية ناجحة -->
        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">آخر نسخة احتياطية ناجحة</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h6 tr-text-main fw-bolder mb-0 font-monospace">2026-11-28 • 03:00 ص</h2>
                        <span class="text-success small fw-bold font-monospace">(48.5 MB)</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-shield-fill-check fs-4"></i>
                </div>
            </div>
        </div>

        <!-- 2. إجمالي النسخ المحفوظة والحجم الكلي -->
        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">إجمالي النسخ المحفوظة</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 tr-text-main fw-bolder mb-0 font-monospace">14</h2>
                        <span class="text-info small fw-bold font-monospace">نسخة • 640 MB</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-archive-fill fs-4"></i>
                </div>
            </div>
        </div>

        <!-- 3. حالة النسخ التلقائي المجدول -->
        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">النسخ التلقائي المجدول</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h6 fw-bolder text-success mb-0">مفعّل — يومياً 03:00 ص</h2>
                        <a href="#autoScheduleBar" class="text-success small fw-bold text-decoration-none">تعديل</a>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-clock-history fs-4"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 3. شريط إعدادات الجدولة التلقائية في صف واحد متكامل ================= -->
    <section class="tr-pharma-card rounded-4 p-2 px-3 mb-3" id="autoScheduleBar">
        <form action="#" method="POST" class="d-flex flex-column flex-xl-row align-items-stretch align-items-xl-center justify-content-between gap-2">
            @csrf
            @method('PUT')

            <!-- مفتاح تفعيل/إيقاف النسخ التلقائي -->
            <div class="d-flex align-items-center gap-2 py-1">
                <span class="rounded-3 bg-success bg-opacity-10 text-success p-2 d-inline-flex flex-shrink-0">
                    <i class="bi bi-calendar2-check-fill"></i>
                </span>
                <div class="form-check form-switch mb-0">
                    <input class="form-check-input" type="checkbox" role="switch" id="autoBackupEnabled" name="auto_backup_enabled" value="1" checked>
                    <label class="form-check-label tr-text-main fw-bolder small" for="autoBackupEnabled">
                        تفعيل النسخ الاحتياطي التلقائي المجدول
                    </label>
                </div>
            </div>

            <!-- خيارات التكرار ومكان الحفظ وزر الحفظ في نفس الصف -->
            <div class="d-flex flex-wrap flex-sm-nowrap align-items-center gap-2">
                <div class="input-group input-group-sm">
                    <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3 fw-bold">التكرار</span>
                    <select name="schedule_frequency" class="form-select tr-field border-start-0 rounded-end-pill fw-semibold pe-4" aria-label="تكرار النسخ التلقائي">
                        <option value="daily" selected>يومياً (03:00 ص)</option>
                        <option value="weekly">أسبوعياً (الجمعة)</option>
                        <option value="monthly">شهرياً (يوم 1)</option>
                    </select>
                </div>

                <div class="input-group input-group-sm">
                    <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3 fw-bold">التخزين</span>
                    <select name="storage_disk" class="form-select tr-field border-start-0 rounded-end-pill fw-semibold pe-4" aria-label="مكان الحفظ">
                        <option value="cloud" selected>التخزين السحابي (Cloud)</option>
                        <option value="local">الخادم المحلي (Local)</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-sm tr-btn-teal rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center justify-content-center gap-1 text-nowrap flex-shrink-0">
                    <i class="bi bi-save"></i>
                    <span>حفظ</span>
                </button>
            </div>
        </form>
    </section>

    <!-- ================= 4. جدول أرشيف النسخ الاحتياطية المنظم ================= -->
    <section class="tr-pharma-card rounded-4 overflow-hidden">
        <div class="p-3 px-4 border-bottom tr-divider d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="rounded-3 bg-info bg-opacity-10 text-info p-2 d-inline-flex">
                    <i class="bi bi-server"></i>
                </span>
                <div>
                    <h2 class="h6 tr-text-main fw-bolder mb-0">أرشيف النسخ الاحتياطية المحفوظة</h2>
                    <small class="tr-text-muted">مرتبة من الأحدث إلى الأقدم</small>
                </div>
            </div>
            <span class="badge rounded-pill tr-badge-city px-3 py-1 small fw-semibold">
                <i class="bi bi-shield-lock-fill ms-1"></i>تشفير AES-256
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tr-users-table text-end">
                <thead>
                    <tr>
                        <th scope="col" class="py-3 px-4">اسم ملف النسخة</th>
                        <th scope="col" class="py-3 text-center">النوع</th>
                        <th scope="col" class="py-3 text-center">مكان الحفظ</th>
                        <th scope="col" class="py-3 text-center">الحجم</th>
                        <th scope="col" class="py-3">المنشئ والتاريخ</th>
                        <th scope="col" class="py-3 text-center">الحالة</th>
                        <th scope="col" class="py-3 px-4 text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- النسخة 1: تلقائية ومكتملة -->
                    <tr>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="tr-pharma-avatar-sm rounded-3 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                    <i class="bi bi-file-earmark-zip-fill"></i>
                                </div>
                                <div>
                                    <div class="tr-text-main fw-bold font-monospace small" dir="ltr">teryaq_db_2026_11_28_0300.sql.gz</div>
                                    <div class="tr-text-muted small font-monospace">#BKP-114</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-badge-approved px-3 py-1 small fw-bold">
                                <i class="bi bi-robot ms-1"></i>تلقائي
                            </span>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3 py-1 small fw-semibold">
                                <i class="bi bi-cloud-fill ms-1"></i>سحابي
                            </span>
                        </td>
                        <td class="py-3 text-center font-monospace fw-bold tr-text-main small" dir="ltr">48.5 MB</td>
                        <td class="py-3 small">
                            <div class="tr-text-main fw-semibold">النظام التلقائي</div>
                            <div class="tr-text-muted font-monospace">2026-11-28 • 03:00 ص</div>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-badge-approved px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1">
                                <i class="bi bi-circle-fill small"></i>
                                <span>مكتمل</span>
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <a href="#" class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-success" title="تحميل النسخة الاحتياطية">
                                    <i class="bi bi-download"></i>
                                </a>
                                <button type="button"
                                        class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-warning"
                                        title="استعادة البيانات من هذه النسخة"
                                        data-bs-toggle="modal"
                                        data-bs-target="#restoreBackupModal-1">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </button>
                                <button type="button"
                                        class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-danger"
                                        title="حذف ملف النسخة"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteBackupModal-1">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- النسخة 2: يدوية ومكتملة -->
                    <tr>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="tr-pharma-avatar-sm rounded-3 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                    <i class="bi bi-file-earmark-zip-fill"></i>
                                </div>
                                <div>
                                    <div class="tr-text-main fw-bold font-monospace small" dir="ltr">teryaq_full_2026_11_27_1845.zip</div>
                                    <div class="tr-text-muted small font-monospace">#BKP-113 • شامل المرفقات</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-1 small fw-bold">
                                <i class="bi bi-person-fill ms-1"></i>يدوي
                            </span>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-badge-city px-3 py-1 small fw-semibold">
                                <i class="bi bi-hdd-fill ms-1"></i>خادم محلي
                            </span>
                        </td>
                        <td class="py-3 text-center font-monospace fw-bold tr-text-main small" dir="ltr">142.0 MB</td>
                        <td class="py-3 small">
                            <div class="tr-text-main fw-semibold">أ. محمد صالح العولقي</div>
                            <div class="tr-text-muted font-monospace">2026-11-27 • 06:45 م</div>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-badge-approved px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1">
                                <i class="bi bi-circle-fill small"></i>
                                <span>مكتمل</span>
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <a href="#" class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-success" title="تحميل النسخة الاحتياطية">
                                    <i class="bi bi-download"></i>
                                </a>
                                <button type="button"
                                        class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-warning"
                                        title="استعادة البيانات من هذه النسخة"
                                        data-bs-toggle="modal"
                                        data-bs-target="#restoreBackupModal-2">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </button>
                                <button type="button"
                                        class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-danger"
                                        title="حذف ملف النسخة"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteBackupModal-2">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- النسخة 3: تلقائية وفشلت -->
                    <tr>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="tr-pharma-avatar-sm tr-pharma-avatar-suspended rounded-3 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                    <i class="bi bi-file-earmark-x-fill"></i>
                                </div>
                                <div>
                                    <div class="tr-text-main fw-bold font-monospace small" dir="ltr">teryaq_db_2026_11_26_0300.sql.gz</div>
                                    <div class="text-danger small">تعذر الاتصال بخادم التخزين السحابي</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-badge-approved px-3 py-1 small fw-bold">
                                <i class="bi bi-robot ms-1"></i>تلقائي
                            </span>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3 py-1 small fw-semibold">
                                <i class="bi bi-cloud-fill ms-1"></i>سحابي
                            </span>
                        </td>
                        <td class="py-3 text-center font-monospace tr-text-muted small" dir="ltr">0.0 MB</td>
                        <td class="py-3 small">
                            <div class="tr-text-main fw-semibold">النظام التلقائي</div>
                            <div class="tr-text-muted font-monospace">2026-11-26 • 03:00 ص</div>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-badge-suspended px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1">
                                <i class="bi bi-circle-fill small"></i>
                                <span>فشل</span>
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button" class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 disabled opacity-50" title="غير متاح للتحميل" disabled>
                                    <i class="bi bi-download"></i>
                                </button>
                                <button type="button" class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 disabled opacity-50" title="غير متاح للاستعادة" disabled>
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </button>
                                <button type="button"
                                        class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-danger"
                                        title="حذف السجل الفاشل"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteBackupModal-3">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- ================= 5. تذييل الجدول والترقيم (Pagination) ================= -->
        <div class="tr-card-footer p-3 px-4 border-top tr-divider d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
            <div class="tr-text-muted small fw-semibold">
                عرض <span class="fw-bold tr-text-main">1</span> إلى <span class="fw-bold tr-text-main">3</span> من أصل <span class="fw-bold tr-text-main">14</span> نسخة احتياطية
            </div>

            <nav aria-label="ترقيم صفحات النسخ الاحتياطية">
                <ul class="pagination pagination-sm tr-pagination mb-0">
                    <li class="page-item disabled"><span class="page-link rounded-end-3">السابق</span></li>
                    <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link rounded-start-3" href="#">التالي</a></li>
                </ul>
            </nav>
        </div>
    </section>

</div>

<!-- ==========================================================================
     النوافذ المنبثقة الثلاث المطلوبة (Modals)
     ========================================================================== -->

<!-- 1. نافذة إنشاء نسخة احتياطية فورية (#createBackupModal) -->
<div class="modal fade" id="createBackupModal" tabindex="-1" aria-labelledby="createBackupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-success bg-opacity-10 text-success p-2 d-inline-flex">
                        <i class="bi bi-cloud-arrow-up-fill fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="createBackupModalLabel">إنشاء نسخة احتياطية فورية</h5>
                        <small class="tr-text-muted">أرشفة يدوية فورية لبيانات المنصة</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                <input type="hidden" name="backup_type" value="manual">

                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label tr-text-main fw-bold small d-block mb-2">
                            نطاق النسخ الاحتياطي <span class="text-danger">*</span>
                        </label>
                        <div class="d-flex flex-column gap-2">
                            <div class="tr-pharma-inner-box rounded-3 p-3">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="radio" name="backup_scope" id="scope_db_only" value="db_only" checked>
                                    <label class="form-check-label d-block" for="scope_db_only">
                                        <span class="tr-text-main fw-bold small d-block">قاعدة البيانات فقط (Database SQL.GZ)</span>
                                        <span class="tr-text-muted small">نسخ جميع الجداول الـ 48 (الأدوية، الصيدليات، الاشتراكات، والسجلات) بسرعة عالية.</span>
                                    </label>
                                </div>
                            </div>

                            <div class="tr-pharma-inner-box rounded-3 p-3">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="radio" name="backup_scope" id="scope_full" value="full">
                                    <label class="form-check-label d-block" for="scope_full">
                                        <span class="tr-text-main fw-bold small d-block">نسخة شاملة (قاعدة البيانات + ملفات التراخيص والإعلانات)</span>
                                        <span class="tr-text-muted small">تشمل قاعدة البيانات مع مجلدات صور التراخيص والإيصالات والبنرات الإعلانية.</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="create_storage_disk" class="form-label tr-text-main fw-bold small">
                            وجهة التخزين <span class="text-danger">*</span>
                        </label>
                        <select id="create_storage_disk" name="storage_disk" class="form-select tr-field rounded-3" required>
                            <option value="cloud" selected>التخزين السحابي المشفّر (Cloud Storage)</option>
                            <option value="local">الخادم المحلي (Local Storage)</option>
                        </select>
                    </div>

                    <div class="mb-0">
                        <label for="backup_note" class="form-label tr-text-main fw-bold small">
                            ملاحظة أو وصف للنسخة (اختياري)
                        </label>
                        <input type="text"
                               id="backup_note"
                               name="note"
                               class="form-control tr-field rounded-3"
                               placeholder="مثال: نسخة احتياطية قبل تحديث قاعدة الأدوية الشهرية">
                    </div>
                </div>

                <div class="modal-footer tr-divider px-4 py-3 d-flex align-items-center justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn tr-btn-teal rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-database-fill-add"></i>
                        <span>بدء النسخ الاحتياطي الآن</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 2. نافذة تأكيد استعادة البيانات (#restoreBackupModal-1) -->
<div class="modal fade" id="restoreBackupModal-1" tabindex="-1" aria-labelledby="restoreBackupModalLabel-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-warning mb-0" id="restoreBackupModalLabel-1">
                    <i class="bi bi-exclamation-triangle-fill ms-1"></i> تحذير أمني: استعادة قاعدة البيانات
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="text-center mb-3">
                        <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-inline-flex align-items-center justify-content-center p-3 mb-2">
                            <i class="bi bi-arrow-counterclockwise fs-1"></i>
                        </div>
                        <h6 class="tr-text-main fw-bolder mb-1">
                            استعادة النسخة <span class="text-warning font-monospace" dir="ltr">teryaq_db_2026_11_28_0300.sql.gz</span>
                        </h6>
                    </div>

                    <div class="alert alert-danger border-0 rounded-3 small py-2 px-3 mb-3">
                        <i class="bi bi-shield-fill-exclamation ms-1"></i>
                        <strong>تنبيه حرج:</strong> عملية الاستعادة ستقوم <strong>باستبدال جميع البيانات الحالية</strong> في قاعدة البيانات بالبيانات المسجلة بتاريخ <span class="font-monospace">2026-11-28 (03:00 ص)</span>. أي تغييرات تمت بعد هذا التوقيت ستُفقد ما لم يتم أخذ نسخة احتياطية لها أولاً.
                    </div>

                    <div class="tr-pharma-inner-box rounded-3 p-3">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" id="confirmRestoreCheck-1" required>
                            <label class="form-check-label tr-text-main fw-bold small" for="confirmRestoreCheck-1">
                                أقرّ بمسؤوليتي الكاملة وأؤكد رغبتي في استبدال البيانات الحالية بهذه النسخة.
                            </label>
                        </div>
                    </div>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">إلغاء وتراجع</button>
                    <button type="submit" class="btn btn-warning text-dark rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        <span>تأكيد استعادة البيانات</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- نافذة تأكيد استعادة البيانات الثانية (#restoreBackupModal-2) -->
<div class="modal fade" id="restoreBackupModal-2" tabindex="-1" aria-labelledby="restoreBackupModalLabel-2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-warning mb-0" id="restoreBackupModalLabel-2">
                    <i class="bi bi-exclamation-triangle-fill ms-1"></i> تحذير أمني: استعادة قاعدة البيانات
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="text-center mb-3">
                        <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-inline-flex align-items-center justify-content-center p-3 mb-2">
                            <i class="bi bi-arrow-counterclockwise fs-1"></i>
                        </div>
                        <h6 class="tr-text-main fw-bolder mb-1">
                            استعادة النسخة <span class="text-warning font-monospace" dir="ltr">teryaq_full_2026_11_27_1845.zip</span>
                        </h6>
                    </div>

                    <div class="alert alert-danger border-0 rounded-3 small py-2 px-3 mb-3">
                        <i class="bi bi-shield-fill-exclamation ms-1"></i>
                        <strong>تنبيه حرج:</strong> عملية الاستعادة ستقوم <strong>باستبدال جميع البيانات والملفات الحالية</strong> بالنسخة المحفوظة بتاريخ <span class="font-monospace">2026-11-27 (06:45 م)</span>.
                    </div>

                    <div class="tr-pharma-inner-box rounded-3 p-3">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" id="confirmRestoreCheck-2" required>
                            <label class="form-check-label tr-text-main fw-bold small" for="confirmRestoreCheck-2">
                                أقرّ بمسؤوليتي الكاملة وأؤكد رغبتي في استبدال البيانات الحالية بهذه النسخة.
                            </label>
                        </div>
                    </div>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">إلغاء وتراجع</button>
                    <button type="submit" class="btn btn-warning text-dark rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        <span>تأكيد استعادة البيانات</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 3. نافذة تأكيد حذف النسخة الاحتياطية (#deleteBackupModal-1) -->
<div class="modal fade" id="deleteBackupModal-1" tabindex="-1" aria-labelledby="deleteBackupModalLabel-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-danger mb-0" id="deleteBackupModalLabel-1">
                    <i class="bi bi-exclamation-triangle-fill ms-1"></i> تأكيد حذف ملف النسخة الاحتياطية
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
                        هل أنت متأكد من حذف الملف <span class="text-danger font-monospace" dir="ltr">teryaq_db_2026_11_28_0300.sql.gz</span>؟
                    </h6>
                    <p class="tr-text-muted small mb-0">
                        سيتم حذف ملف النسخة نهائياً من الخادم ولن يمكن استعادته مستقبلاً.
                    </p>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">تراجع</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-trash3"></i>
                        <span>نعم، احذف النسخة نهائياً</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- نافذة تأكيد الحذف الثانية (#deleteBackupModal-2) -->
<div class="modal fade" id="deleteBackupModal-2" tabindex="-1" aria-labelledby="deleteBackupModalLabel-2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-danger mb-0" id="deleteBackupModalLabel-2">
                    <i class="bi bi-exclamation-triangle-fill ms-1"></i> تأكيد حذف ملف النسخة الاحتياطية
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
                        هل أنت متأكد من حذف الملف <span class="text-danger font-monospace" dir="ltr">teryaq_full_2026_11_27_1845.zip</span>؟
                    </h6>
                    <p class="tr-text-muted small mb-0">
                        سيتم حذف ملف النسخة نهائياً من الخادم المحلي لتحرير مساحة تخزينية قدرها 142.0 MB.
                    </p>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">تراجع</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-trash3"></i>
                        <span>نعم، احذف النسخة نهائياً</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- نافذة تأكيد الحذف الثالثة (#deleteBackupModal-3) -->
<div class="modal fade" id="deleteBackupModal-3" tabindex="-1" aria-labelledby="deleteBackupModalLabel-3" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-danger mb-0" id="deleteBackupModalLabel-3">
                    <i class="bi bi-exclamation-triangle-fill ms-1"></i> تأكيد حذف السجل الفاشل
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
                        هل أنت متأكد من حذف سجل المحاولة الفاشلة <span class="text-danger font-monospace" dir="ltr">teryaq_db_2026_11_26_0300.sql.gz</span>؟
                    </h6>
                    <p class="tr-text-muted small mb-0">
                        سيتم إزالة هذا السجل من قائمة أرشيف النسخ الاحتياطية.
                    </p>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">تراجع</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-trash3"></i>
                        <span>نعم، احذف السجل</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection