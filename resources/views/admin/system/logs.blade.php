@extends('layouts.admin')

@section('title', 'سجلات نشاط الإدارة والتدقيق')

@push('styles')
    @vite(['resources/css/admin/pharmacies.css'])
@endpush

@section('content')
<div class="container-fluid px-0">

    <!-- ================= 1. ترويسة الصفحة الأنيقة (اسم الصفحة + أزرار التصدير) ================= -->
    <div class="tr-page-header-bar d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="tr-page-title-icon d-inline-flex align-items-center justify-content-center flex-shrink-0">
                <i class="bi bi-journal-check"></i>
            </span>
            <h1 class="tr-page-title-text mb-0">سجلات نشاط الإدارة والتدقيق</h1>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-pdf-fill text-danger"></i>
                <span>تصدير PDF</span>
            </button>

            <button type="button" class="btn btn-sm tr-btn-teal rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-spreadsheet-fill"></i>
                <span>تصدير CSV</span>
            </button>
        </div>
    </div>

    <!-- ================= 2. بطاقات إحصائية مدمجة (3 Compact KPI Cards) ================= -->
    <section class="row g-3 mb-3">
        <!-- إجمالي العمليات المسجلة اليوم -->
        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">إجمالي العمليات اليوم</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 tr-text-main fw-bolder mb-0 font-monospace">68</h2>
                        <span class="text-success small fw-semibold">موثّقة تلقائياً</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-shield-check fs-4"></i>
                </div>
            </div>
        </div>

        <!-- عمليات الاعتماد والموافقة -->
        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">عمليات الاعتماد والموافقة</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 fw-bolder text-success mb-0 font-monospace">41</h2>
                        <span class="tr-text-muted small fw-semibold">تراخيص ومدفوعات</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-check2-circle fs-4"></i>
                </div>
            </div>
        </div>

        <!-- عمليات الحذف أو الحظر الحساسة -->
        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">عمليات الحذف أو الحظر</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 fw-bolder text-danger mb-0 font-monospace">5</h2>
                        <span class="text-danger small fw-semibold">مراجعة أمنية</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-shield-exclamation fs-4"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 3. شريط البحث والفلترة المتناسق ================= -->
    <section class="tr-pharma-card rounded-4 p-2 px-3 mb-3">
        <form action="#" method="GET" class="d-flex flex-column gap-2">
            <!-- الصف الأول: تبويبات نوع الإجراء + حقل البحث -->
            <div class="d-flex flex-column flex-xl-row align-items-stretch align-items-xl-center gap-2">
                <div class="nav nav-pills tr-filter-pills p-1 rounded-pill d-inline-flex flex-nowrap align-items-center gap-1 flex-shrink-0 overflow-auto">
                    <a href="?action_type=" class="nav-link active rounded-pill px-3 py-1 fw-bold small text-nowrap">
                        الكل
                    </a>
                    <a href="?action_type=approve" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                        اعتماد / قبول
                    </a>
                    <a href="?action_type=create_update" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                        إضافة وتعديل
                    </a>
                    <a href="?action_type=delete_suspend" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                        حذف وحظر
                    </a>
                    <a href="?action_type=login" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                        تسجيل دخول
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
                           placeholder="ابحث في وصف العملية، رقم السجل #LOG، أو عنوان IP...">
                </div>
            </div>

            <!-- الصف الثاني: فلاتر المشرف والقسم والتاريخ + زر التصفية -->
            <div class="row g-2 align-items-center">
                <div class="col-12 col-sm-6 col-md-4 col-xl-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                            <i class="bi bi-person-badge text-success"></i>
                        </span>
                        <select name="admin_id" class="form-select tr-field border-start-0 rounded-end-pill fw-semibold" aria-label="المشرف المنفذ">
                            <option value="" selected>كل المشرفين</option>
                            <option value="1">أ. محمد صالح العولقي</option>
                            <option value="2">م. سارة عبدالله الحميري</option>
                            <option value="3">د. طارق علي المقطري</option>
                        </select>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-4 col-xl-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                            <i class="bi bi-layers text-info"></i>
                        </span>
                        <select name="module" class="form-select tr-field border-start-0 rounded-end-pill fw-semibold" aria-label="القسم المستهدف">
                            <option value="" selected>كل الأقسام</option>
                            <option value="الصيدليات">الصيدليات</option>
                            <option value="الدليل الدوائي">الدليل الدوائي</option>
                            <option value="المدفوعات">المدفوعات</option>
                            <option value="المستخدمون">المستخدمون</option>
                            <option value="النظام">النظام</option>
                        </select>
                    </div>
                </div>

                <div class="col-12 col-sm-7 col-md-4 col-xl-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                            <i class="bi bi-calendar3 text-warning"></i>
                        </span>
                        <input type="date"
                               name="date"
                               class="form-control tr-field border-start-0 rounded-end-pill font-monospace"
                               aria-label="تاريخ السجل">
                    </div>
                </div>

                <div class="col-12 col-sm-5 col-md-12 col-xl-2">
                    <button type="submit" class="btn btn-sm tr-btn-teal rounded-pill px-4 py-2 fw-bold w-100 d-inline-flex align-items-center justify-content-center gap-2 text-nowrap">
                        <i class="bi bi-funnel-fill"></i>
                        <span>تصفية السجل</span>
                    </button>
                </div>
            </div>
        </form>
    </section>

    <!-- ================= 4. جدول سجلات التدقيق العصرية ================= -->
    <section class="tr-pharma-card rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tr-users-table text-end">
                <thead>
                    <tr>
                        <th scope="col" class="py-3 px-4">المشرف المنفذ</th>
                        <th scope="col" class="py-3 text-center">نوع الإجراء</th>
                        <th scope="col" class="py-3 text-center">القسم</th>
                        <th scope="col" class="py-3">تفاصيل العملية</th>
                        <th scope="col" class="py-3 text-center">IP والتوقيت</th>
                        <th scope="col" class="py-3 px-4 text-center">التفاصيل الفنية</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- سجل 1: اعتماد ترخيص صيدلية (approve) -->
                    <tr>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="tr-pharma-avatar-sm rounded-3 fw-bolder d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                    م
                                </div>
                                <div>
                                    <div class="tr-text-main fw-bold small">أ. محمد صالح العولقي</div>
                                    <div class="tr-text-muted small font-monospace">#LOG-9841</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-badge-approved px-3 py-1 small fw-bold">
                                <i class="bi bi-check-circle-fill ms-1"></i>اعتماد
                            </span>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-badge-city px-3 py-1 small fw-semibold">الصيدليات</span>
                        </td>
                        <td class="py-3 small tr-text-main fw-semibold">
                            اعتماد ترخيص <span class="text-success fw-bold">صيدلية الشفاء الحديثة</span> برقم ترخيص <span class="font-monospace">#LIC-90841</span>
                        </td>
                        <td class="py-3 text-center small font-monospace">
                            <div class="tr-text-main fw-semibold" dir="ltr">185.240.12.88</div>
                            <div class="tr-text-muted">2026-11-28 • 08:42 م</div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button type="button"
                                    class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#logDetailsModal-1">
                                <i class="bi bi-terminal text-success"></i>
                                <span>تفاصيل</span>
                            </button>
                        </td>
                    </tr>

                    <!-- سجل 2: اعتماد دفعة اشتراك إعلاني (approve) -->
                    <tr>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="tr-pharma-avatar-sm rounded-3 fw-bolder d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                    س
                                </div>
                                <div>
                                    <div class="tr-text-main fw-bold small">م. سارة عبدالله الحميري</div>
                                    <div class="tr-text-muted small font-monospace">#LOG-9840</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-badge-approved px-3 py-1 small fw-bold">
                                <i class="bi bi-patch-check-fill ms-1"></i>قبول سداد
                            </span>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-badge-city px-3 py-1 small fw-semibold">المدفوعات</span>
                        </td>
                        <td class="py-3 small tr-text-main fw-semibold">
                            تأكيد حوالة <span class="font-monospace">KRM-88492014</span> وتفعيل <strong>الباقة الذهبية</strong> لصيدلية النور
                        </td>
                        <td class="py-3 text-center small font-monospace">
                            <div class="tr-text-main fw-semibold" dir="ltr">134.35.190.44</div>
                            <div class="tr-text-muted">2026-11-28 • 07:15 م</div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button type="button"
                                    class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#logDetailsModal-2">
                                <i class="bi bi-terminal text-success"></i>
                                <span>تفاصيل</span>
                            </button>
                        </td>
                    </tr>

                    <!-- سجل 3: تعديل دواء في الدليل المركزي (update) -->
                    <tr>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="tr-pharma-avatar-sm rounded-3 fw-bolder d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                    ط
                                </div>
                                <div>
                                    <div class="tr-text-main fw-bold small">د. طارق علي المقطري</div>
                                    <div class="tr-text-muted small font-monospace">#LOG-9839</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill bg-info bg-opacity-15 text-info border border-info border-opacity-25 px-3 py-1 small fw-bold">
                                <i class="bi bi-pencil-square ms-1"></i>تعديل
                            </span>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-badge-city px-3 py-1 small fw-semibold">الدليل الدوائي</span>
                        </td>
                        <td class="py-3 small tr-text-main fw-semibold">
                            تحديث التركيز والمادة الفعالة للمستحضر الدوائي <span class="font-monospace">Augmentin 1g (#MED-412)</span>
                        </td>
                        <td class="py-3 text-center small font-monospace">
                            <div class="tr-text-main fw-semibold" dir="ltr">185.240.15.102</div>
                            <div class="tr-text-muted">2026-11-28 • 05:50 م</div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button type="button"
                                    class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#logDetailsModal-3">
                                <i class="bi bi-terminal text-success"></i>
                                <span>تفاصيل</span>
                            </button>
                        </td>
                    </tr>

                    <!-- سجل 4: إيقاف / حظر حساب مخالف (suspend) -->
                    <tr>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="tr-pharma-avatar-sm rounded-3 fw-bolder d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                    م
                                </div>
                                <div>
                                    <div class="tr-text-main fw-bold small">أ. محمد صالح العولقي</div>
                                    <div class="tr-text-muted small font-monospace">#LOG-9838</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-badge-suspended px-3 py-1 small fw-bold">
                                <i class="bi bi-slash-circle-fill ms-1"></i>حظر / إيقاف
                            </span>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-badge-city px-3 py-1 small fw-semibold">المستخدمون</span>
                        </td>
                        <td class="py-3 small tr-text-main fw-semibold">
                            إيقاف حساب المستخدم <span class="text-danger fw-bold">#USR-709</span> مؤقتاً بسبب بلاغات متكررة
                        </td>
                        <td class="py-3 text-center small font-monospace">
                            <div class="tr-text-main fw-semibold" dir="ltr">185.240.12.88</div>
                            <div class="tr-text-muted">2026-11-28 • 03:20 م</div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button type="button"
                                    class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#logDetailsModal-4">
                                <i class="bi bi-terminal text-success"></i>
                                <span>تفاصيل</span>
                            </button>
                        </td>
                    </tr>

                    <!-- سجل 5: تسجيل دخول للوحة الإدارة (login) -->
                    <tr>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="tr-pharma-avatar-sm tr-pharma-avatar-suspended rounded-3 fw-bolder d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                    س
                                </div>
                                <div>
                                    <div class="tr-text-main fw-bold small">م. سارة عبدالله الحميري</div>
                                    <div class="tr-text-muted small font-monospace">#LOG-9837</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill bg-secondary bg-opacity-15 tr-text-muted border border-secondary border-opacity-25 px-3 py-1 small fw-bold">
                                <i class="bi bi-box-arrow-in-left ms-1"></i>تسجيل دخول
                            </span>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-badge-city px-3 py-1 small fw-semibold">النظام</span>
                        </td>
                        <td class="py-3 small tr-text-main fw-semibold">
                            تسجيل دخول ناجح إلى لوحة الإدارة المركزية عبر التحقق الثنائي
                        </td>
                        <td class="py-3 text-center small font-monospace">
                            <div class="tr-text-main fw-semibold" dir="ltr">134.35.190.44</div>
                            <div class="tr-text-muted">2026-11-28 • 01:05 م</div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button type="button"
                                    class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#logDetailsModal-1">
                                <i class="bi bi-terminal text-success"></i>
                                <span>تفاصيل</span>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- ================= 5. تذييل الجدول والترقيم (Pagination) ================= -->
        <div class="tr-card-footer p-3 px-4 border-top tr-divider d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
            <div class="tr-text-muted small fw-semibold">
                عرض <span class="fw-bold tr-text-main">1</span> إلى <span class="fw-bold tr-text-main">5</span> من أصل <span class="fw-bold tr-text-main">1,420</span> سجل تدقيق
            </div>

            <nav aria-label="ترقيم صفحات سجلات التدقيق">
                <ul class="pagination pagination-sm tr-pagination mb-0">
                    <li class="page-item disabled"><span class="page-link rounded-end-3">السابق</span></li>
                    <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link rounded-start-3" href="#">التالي</a></li>
                </ul>
            </nav>
        </div>
    </section>

</div>

<!-- ==========================================================================
     نوافذ التفاصيل الفنية لسجلات التدقيق (#logDetailsModal)
     ========================================================================== -->

<!-- 1. نافذة التفاصيل الفنية للسجل الأول (#logDetailsModal-1) -->
<div class="modal fade" id="logDetailsModal-1" tabindex="-1" aria-labelledby="logDetailsModalLabel-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-success bg-opacity-10 text-success p-2 d-inline-flex">
                        <i class="bi bi-journal-code fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="logDetailsModalLabel-1">التفاصيل الفنية لسجل التدقيق</h5>
                        <small class="tr-text-muted font-monospace">Log ID: #LOG-9841 | Target ID: #PH-101</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <div class="modal-body p-4">
                <div class="tr-pharma-inner-box rounded-4 p-3 mb-4">
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                            <span class="tr-text-muted">المشرف المنفذ:</span>
                            <span class="tr-text-main fw-bold">أ. محمد صالح العولقي</span>
                        </li>
                        <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                            <span class="tr-text-muted">نوع الإجراء والقسم:</span>
                            <span>
                                <span class="badge rounded-pill tr-badge-approved me-1">approve</span>
                                <span class="badge rounded-pill tr-badge-city">الصيدليات</span>
                            </span>
                        </li>
                        <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                            <span class="tr-text-muted">عنوان الشبكة (IP Address):</span>
                            <span class="tr-text-main fw-bold font-monospace" dir="ltr">185.240.12.88</span>
                        </li>
                        <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                            <span class="tr-text-muted">تاريخ ووقت التنفيذ:</span>
                            <span class="tr-text-main fw-semibold font-monospace">2026-11-28 20:42:19</span>
                        </li>
                        <li class="list-group-item bg-transparent px-0 py-2">
                            <span class="tr-text-muted d-block mb-1">بيانات المتصفح والجهاز:</span>
                            <code class="d-block p-2 rounded-2 bg-body tr-text-main small" dir="ltr">
                                Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36
                            </code>
                        </li>
                    </ul>
                </div>

                <h6 class="tr-text-main fw-bolder small mb-2">
                    <i class="bi bi-arrow-left-right text-success ms-1"></i>ملخص التغييرات على السجل المتأثر (#PH-101):
                </h6>
                <div class="row g-3 small">
                    <div class="col-12 col-md-6">
                        <div class="tr-pharma-inner-box rounded-3 p-3 border border-danger border-opacity-25 h-100">
                            <span class="text-danger fw-bold d-block mb-1">القيمة السابقة (Old Values):</span>
                            <code class="tr-text-muted d-block" dir="ltr">
                                "license_status": "pending",<br>
                                "verified_at": null
                            </code>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="tr-pharma-inner-box rounded-3 p-3 border border-success border-opacity-25 h-100">
                            <span class="text-success fw-bold d-block mb-1">القيمة الجديدة (New Values):</span>
                            <code class="tr-text-main d-block" dir="ltr">
                                "license_status": "approved",<br>
                                "verified_at": "2026-11-28 20:42:19"
                            </code>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer tr-divider px-4 py-3">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>

<!-- 2. نافذة التفاصيل الفنية للسجل الثاني (#logDetailsModal-2) -->
<div class="modal fade" id="logDetailsModal-2" tabindex="-1" aria-labelledby="logDetailsModalLabel-2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-success bg-opacity-10 text-success p-2 d-inline-flex">
                        <i class="bi bi-journal-code fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="logDetailsModalLabel-2">التفاصيل الفنية لسجل التدقيق</h5>
                        <small class="tr-text-muted font-monospace">Log ID: #LOG-9840 | Target ID: #PAY-101</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <div class="modal-body p-4">
                <div class="tr-pharma-inner-box rounded-4 p-3 mb-4">
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                            <span class="tr-text-muted">المشرف المنفذ:</span>
                            <span class="tr-text-main fw-bold">م. سارة عبدالله الحميري</span>
                        </li>
                        <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                            <span class="tr-text-muted">عنوان الشبكة (IP Address):</span>
                            <span class="tr-text-main fw-bold font-monospace" dir="ltr">134.35.190.44</span>
                        </li>
                        <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                            <span class="tr-text-muted">تاريخ ووقت التنفيذ:</span>
                            <span class="tr-text-main fw-semibold font-monospace">2026-11-28 19:15:04</span>
                        </li>
                        <li class="list-group-item bg-transparent px-0 py-2">
                            <span class="tr-text-muted d-block mb-1">بيانات المتصفح والجهاز:</span>
                            <code class="d-block p-2 rounded-2 bg-body tr-text-main small" dir="ltr">
                                Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.0 Safari/605.1.15
                            </code>
                        </li>
                    </ul>
                </div>

                <div class="row g-3 small">
                    <div class="col-12 col-md-6">
                        <div class="tr-pharma-inner-box rounded-3 p-3 border border-danger border-opacity-25 h-100">
                            <span class="text-danger fw-bold d-block mb-1">القيمة السابقة:</span>
                            <code class="tr-text-muted d-block" dir="ltr">"payment_status": "pending"</code>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="tr-pharma-inner-box rounded-3 p-3 border border-success border-opacity-25 h-100">
                            <span class="text-success fw-bold d-block mb-1">القيمة الجديدة:</span>
                            <code class="tr-text-main d-block" dir="ltr">"payment_status": "approved"</code>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer tr-divider px-4 py-3">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>

<!-- 3. نافذة التفاصيل الفنية للسجل الثالث (#logDetailsModal-3) -->
<div class="modal fade" id="logDetailsModal-3" tabindex="-1" aria-labelledby="logDetailsModalLabel-3" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-info bg-opacity-10 text-info p-2 d-inline-flex">
                        <i class="bi bi-journal-code fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="logDetailsModalLabel-3">التفاصيل الفنية لسجل التدقيق</h5>
                        <small class="tr-text-muted font-monospace">Log ID: #LOG-9839 | Target ID: #MED-412</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <div class="modal-body p-4">
                <div class="tr-pharma-inner-box rounded-4 p-3 mb-4">
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                            <span class="tr-text-muted">المشرف المنفذ:</span>
                            <span class="tr-text-main fw-bold">د. طارق علي المقطري</span>
                        </li>
                        <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                            <span class="tr-text-muted">عنوان الشبكة (IP Address):</span>
                            <span class="tr-text-main fw-bold font-monospace" dir="ltr">185.240.15.102</span>
                        </li>
                        <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                            <span class="tr-text-muted">تاريخ ووقت التنفيذ:</span>
                            <span class="tr-text-main fw-semibold font-monospace">2026-11-28 17:50:33</span>
                        </li>
                        <li class="list-group-item bg-transparent px-0 py-2">
                            <span class="tr-text-muted d-block mb-1">بيانات المتصفح والجهاز:</span>
                            <code class="d-block p-2 rounded-2 bg-body tr-text-main small" dir="ltr">
                                Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:132.0) Gecko/20100101 Firefox/132.0
                            </code>
                        </li>
                    </ul>
                </div>

                <div class="row g-3 small">
                    <div class="col-12 col-md-6">
                        <div class="tr-pharma-inner-box rounded-3 p-3 border border-danger border-opacity-25 h-100">
                            <span class="text-danger fw-bold d-block mb-1">القيمة السابقة:</span>
                            <code class="tr-text-muted d-block" dir="ltr">"strength": "625 mg"</code>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="tr-pharma-inner-box rounded-3 p-3 border border-success border-opacity-25 h-100">
                            <span class="text-success fw-bold d-block mb-1">القيمة الجديدة:</span>
                            <code class="tr-text-main d-block" dir="ltr">"strength": "1000 mg (1g)"</code>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer tr-divider px-4 py-3">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>

<!-- 4. نافذة التفاصيل الفنية للسجل الرابع (#logDetailsModal-4) -->
<div class="modal fade" id="logDetailsModal-4" tabindex="-1" aria-labelledby="logDetailsModalLabel-4" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-danger bg-opacity-10 text-danger p-2 d-inline-flex">
                        <i class="bi bi-shield-exclamation fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="logDetailsModalLabel-4">التفاصيل الفنية لسجل التدقيق</h5>
                        <small class="tr-text-muted font-monospace">Log ID: #LOG-9838 | Target ID: #USR-709</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <div class="modal-body p-4">
                <div class="tr-pharma-inner-box rounded-4 p-3 mb-4">
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                            <span class="tr-text-muted">المشرف المنفذ:</span>
                            <span class="tr-text-main fw-bold">أ. محمد صالح العولقي</span>
                        </li>
                        <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                            <span class="tr-text-muted">عنوان الشبكة (IP Address):</span>
                            <span class="tr-text-main fw-bold font-monospace" dir="ltr">185.240.12.88</span>
                        </li>
                        <li class="list-group-item bg-transparent tr-divider px-0 py-2 d-flex justify-content-between">
                            <span class="tr-text-muted">تاريخ ووقت التنفيذ:</span>
                            <span class="tr-text-main fw-semibold font-monospace">2026-11-28 15:20:11</span>
                        </li>
                        <li class="list-group-item bg-transparent px-0 py-2">
                            <span class="tr-text-muted d-block mb-1">بيانات المتصفح والجهاز:</span>
                            <code class="d-block p-2 rounded-2 bg-body tr-text-main small" dir="ltr">
                                Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36
                            </code>
                        </li>
                    </ul>
                </div>

                <div class="row g-3 small">
                    <div class="col-12 col-md-6">
                        <div class="tr-pharma-inner-box rounded-3 p-3 border border-success border-opacity-25 h-100">
                            <span class="text-success fw-bold d-block mb-1">القيمة السابقة:</span>
                            <code class="tr-text-muted d-block" dir="ltr">"account_status": "active"</code>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="tr-pharma-inner-box rounded-3 p-3 border border-danger border-opacity-25 h-100">
                            <span class="text-danger fw-bold d-block mb-1">القيمة الجديدة:</span>
                            <code class="text-danger d-block" dir="ltr">"account_status": "suspended"</code>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer tr-divider px-4 py-3">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>
@endsection