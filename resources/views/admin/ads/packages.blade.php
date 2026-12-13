@extends('layouts.admin')

@section('title', 'إدارة الباقات الإعلانية')

@push('styles')
    @vite(['resources/css/admin/pharmacies.css'])
@endpush

@section('content')
<div class="container-fluid px-0">

    <!-- ================= 1. ترويسة الصفحة الأنيقة ================= -->
    <div class="tr-page-header-bar d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="tr-page-title-icon d-inline-flex align-items-center justify-content-center flex-shrink-0">
                <i class="bi bi-box-seam-fill"></i>
            </span>
            <h1 class="tr-page-title-text mb-0">إدارة الباقات الإعلانية</h1>
        </div>

        <button type="button"
                class="btn btn-sm tr-btn-teal rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2"
                data-bs-toggle="modal"
                data-bs-target="#addPackageModal">
            <i class="bi bi-plus-circle-fill"></i>
            <span>إنشاء باقة إعلانية جديدة</span>
        </button>
    </div>

    <!-- ================= 2. بطاقات إحصائية مدمجة (3 Compact KPI Cards) ================= -->
    <section class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">إجمالي الباقات المتاحة</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 tr-text-main fw-bolder mb-0 font-monospace">4</h2>
                        <span class="text-success small fw-semibold">خطط اشتراك</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-box-seam-fill fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">الباقات المفعّلة (Active)</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 fw-bolder text-success mb-0 font-monospace">3</h2>
                        <span class="tr-text-muted small fw-semibold">متاحة للصيدليات</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-check-circle-fill fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div class="overflow-hidden">
                    <span class="tr-text-muted small fw-bold d-block mb-1">أكثر باقة اشتراكاً</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h6 tr-text-main fw-bolder mb-0 text-truncate">الباقة الذهبية الشهرية</h2>
                        <span class="text-warning small fw-bold text-nowrap font-monospace">(42)</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-trophy-fill fs-4"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 3. شبكة عرض الباقات الإعلانية (Spacious SaaS Pricing Cards) ================= -->
    <section class="row g-4 mb-3">

        <!-- الباقة 1: الباقة الأساسية -->
        <div class="col-12 col-md-6 col-xl-4">
            <article class="tr-pharma-card tr-pharma-card-hover rounded-4 p-4 h-100 d-flex flex-column">
                <!-- 1. الرأس النظيف -->
                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <span class="tr-pharma-avatar-sm rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="bi bi-box-seam"></i>
                        </span>
                        <h3 class="h6 tr-text-main fw-bolder mb-0 text-truncate">الباقة الأساسية</h3>
                    </div>

                    <span class="badge rounded-pill tr-badge-approved px-2 py-1 flex-shrink-0">مفعّلة</span>
                </div>

                <!-- 2. السعر بدون صندوق داخلي مزدحم -->
                <div class="mb-3">
                    <div class="d-flex align-items-baseline gap-1">
                        <span class="h3 tr-text-main fw-bolder mb-0 font-monospace">15,000</span>
                        <span class="tr-text-muted small fw-bold">ريال / 15 يوم</span>
                    </div>
                    <p class="tr-text-muted small mb-0 mt-1">مناسبة للصيدليات الناشئة والعروض السريعة</p>
                </div>

                <hr class="tr-divider my-3">

                <!-- 3. مزايا مختصرة في أسطر نظيفة -->
                <ul class="list-unstyled d-flex flex-column gap-2 mb-4 small">
                    <li class="d-flex align-items-center gap-2 tr-text-main">
                        <i class="bi bi-check2 text-success fs-6"></i>
                        <span>إعلان واحد (1) نشط</span>
                    </li>
                    <li class="d-flex align-items-center gap-2 tr-text-main">
                        <i class="bi bi-check2 text-success fs-6"></i>
                        <span>صلاحية لمدة 15 يوماً متواصلاً</span>
                    </li>
                    <li class="d-flex align-items-center gap-2 tr-text-muted">
                        <i class="bi bi-shop text-success fs-6"></i>
                        <span><strong>24</strong> صيدلية مشتركة حالياً</span>
                    </li>
                </ul>

                <!-- 4. أزرار تحكم متوازنة في الأسفل -->
                <div class="mt-auto d-flex align-items-center gap-2">
                    <button type="button"
                            class="btn btn-sm tr-btn-subtle rounded-pill flex-grow-1 py-2 fw-bold"
                            data-bs-toggle="modal"
                            data-bs-target="#editPackageModal-1">
                        <i class="bi bi-pencil-square ms-1"></i> تعديل الباقة
                    </button>

                    <button type="button"
                            class="btn btn-sm tr-btn-requests rounded-circle p-0"
                            style="width: 34px; height: 34px;"
                            title="إيقاف مؤقت"
                            aria-label="إيقاف مؤقت">
                        <i class="bi bi-pause-fill"></i>
                    </button>

                    <button type="button"
                            class="btn btn-sm tr-btn-danger-soft rounded-circle p-0"
                            style="width: 34px; height: 34px;"
                            data-bs-toggle="modal"
                            data-bs-target="#deletePackageModal-1"
                            title="حذف الباقة"
                            aria-label="حذف الباقة">
                        <i class="bi bi-trash3"></i>
                    </button>
                </div>
            </article>
        </div>

        <!-- الباقة 2: الباقة الذهبية الشهرية -->
        <div class="col-12 col-md-6 col-xl-4">
            <article class="tr-pharma-card tr-pharma-card-hover rounded-4 p-4 h-100 d-flex flex-column">
                <!-- 1. الرأس النظيف -->
                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <span class="tr-pharma-avatar-sm rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="bi bi-star-fill text-warning"></i>
                        </span>
                        <h3 class="h6 tr-text-main fw-bolder mb-0 text-truncate">الباقة الذهبية الشهرية</h3>
                    </div>

                    <span class="badge rounded-pill tr-badge-approved px-2 py-1 flex-shrink-0">مفعّلة</span>
                </div>

                <!-- 2. السعر بدون صندوق داخلي مزدحم -->
                <div class="mb-3">
                    <div class="d-flex align-items-baseline gap-1">
                        <span class="h3 tr-text-main fw-bolder mb-0 font-monospace">35,000</span>
                        <span class="tr-text-muted small fw-bold">ريال / 30 يوم</span>
                    </div>
                    <p class="tr-text-muted small mb-0 mt-1">أولوية الظهور في بنرات الصفحة الرئيسية</p>
                </div>

                <hr class="tr-divider my-3">

                <!-- 3. مزايا مختصرة في أسطر نظيفة -->
                <ul class="list-unstyled d-flex flex-column gap-2 mb-4 small">
                    <li class="d-flex align-items-center gap-2 tr-text-main">
                        <i class="bi bi-check2 text-success fs-6"></i>
                        <span>3 إعلانات نشطة بالتناوب</span>
                    </li>
                    <li class="d-flex align-items-center gap-2 tr-text-main">
                        <i class="bi bi-check2 text-success fs-6"></i>
                        <span>صلاحية لمدة 30 يوماً كاملاً</span>
                    </li>
                    <li class="d-flex align-items-center gap-2 tr-text-muted">
                        <i class="bi bi-shop text-success fs-6"></i>
                        <span><strong>42</strong> صيدلية مشتركة حالياً</span>
                    </li>
                </ul>

                <!-- 4. أزرار تحكم متوازنة في الأسفل -->
                <div class="mt-auto d-flex align-items-center gap-2">
                    <button type="button"
                            class="btn btn-sm tr-btn-teal rounded-pill flex-grow-1 py-2 fw-bold"
                            data-bs-toggle="modal"
                            data-bs-target="#editPackageModal-2">
                        <i class="bi bi-pencil-square ms-1"></i> تعديل الباقة
                    </button>

                    <button type="button"
                            class="btn btn-sm tr-btn-requests rounded-circle p-0"
                            style="width: 34px; height: 34px;"
                            title="إيقاف مؤقت"
                            aria-label="إيقاف مؤقت">
                        <i class="bi bi-pause-fill"></i>
                    </button>

                    <button type="button"
                            class="btn btn-sm tr-btn-danger-soft rounded-circle p-0"
                            style="width: 34px; height: 34px;"
                            data-bs-toggle="modal"
                            data-bs-target="#deletePackageModal-2"
                            title="حذف الباقة"
                            aria-label="حذف الباقة">
                        <i class="bi bi-trash3"></i>
                    </button>
                </div>
            </article>
        </div>

        <!-- الباقة 3: الباقة البلاتينية -->
        <div class="col-12 col-md-6 col-xl-4">
            <article class="tr-pharma-card tr-pharma-card-hover rounded-4 p-4 h-100 d-flex flex-column">
                <!-- 1. الرأس النظيف -->
                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <span class="tr-pharma-avatar-sm tr-pharma-avatar-suspended rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="bi bi-gem"></i>
                        </span>
                        <h3 class="h6 tr-text-main fw-bolder mb-0 text-truncate">الباقة البلاتينية</h3>
                    </div>

                    <span class="badge rounded-pill tr-badge-suspended px-2 py-1 flex-shrink-0">متوقفة</span>
                </div>

                <!-- 2. السعر بدون صندوق داخلي مزدحم -->
                <div class="mb-3">
                    <div class="d-flex align-items-baseline gap-1">
                        <span class="h3 tr-text-main fw-bolder mb-0 font-monospace">90,000</span>
                        <span class="tr-text-muted small fw-bold">ريال / 90 يوم</span>
                    </div>
                    <p class="tr-text-muted small mb-0 mt-1">مخصصة لسلاسل الصيدليات والمستشفيات</p>
                </div>

                <hr class="tr-divider my-3">

                <!-- 3. مزايا مختصرة في أسطر نظيفة -->
                <ul class="list-unstyled d-flex flex-column gap-2 mb-4 small">
                    <li class="d-flex align-items-center gap-2 tr-text-main">
                        <i class="bi bi-check2 text-success fs-6"></i>
                        <span>6 إعلانات نشطة متزامنة</span>
                    </li>
                    <li class="d-flex align-items-center gap-2 tr-text-main">
                        <i class="bi bi-check2 text-success fs-6"></i>
                        <span>صلاحية ربع سنوية (90 يوماً)</span>
                    </li>
                    <li class="d-flex align-items-center gap-2 tr-text-muted">
                        <i class="bi bi-shop fs-6"></i>
                        <span><strong>0</strong> صيدليات مشتركة حالياً</span>
                    </li>
                </ul>

                <!-- 4. أزرار تحكم متوازنة في الأسفل -->
                <div class="mt-auto d-flex align-items-center gap-2">
                    <button type="button"
                            class="btn btn-sm tr-btn-subtle rounded-pill flex-grow-1 py-2 fw-bold"
                            data-bs-toggle="modal"
                            data-bs-target="#editPackageModal-3">
                        <i class="bi bi-pencil-square ms-1"></i> تعديل الباقة
                    </button>

                    <button type="button"
                            class="btn btn-sm tr-btn-success-soft rounded-circle p-0"
                            style="width: 34px; height: 34px;"
                            title="تفعيل الباقة"
                            aria-label="تفعيل الباقة">
                        <i class="bi bi-play-fill"></i>
                    </button>

                    <button type="button"
                            class="btn btn-sm tr-btn-danger-soft rounded-circle p-0"
                            style="width: 34px; height: 34px;"
                            data-bs-toggle="modal"
                            data-bs-target="#deletePackageModal-3"
                            title="حذف الباقة"
                            aria-label="حذف الباقة">
                        <i class="bi bi-trash3"></i>
                    </button>
                </div>
            </article>
        </div>

    </section>

</div>

<!-- ==========================================================================
     النوافذ المنبثقة الثلاث المطلوبة (Modals)
     ========================================================================== -->

<!-- 1. نافذة إنشاء باقة إعلانية جديدة (#addPackageModal) -->
<div class="modal fade" id="addPackageModal" tabindex="-1" aria-labelledby="addPackageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-success bg-opacity-10 text-success p-2 d-inline-flex">
                        <i class="bi bi-box-seam-fill fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="addPackageModalLabel">إنشاء باقة إعلانية جديدة</h5>
                        <small class="tr-text-muted">إضافة خطة اشتراك جديدة للصيدليات</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="add_package_name" class="form-label tr-text-main fw-bold small">
                                اسم الباقة الإعلانية <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="add_package_name"
                                   name="package_name"
                                   class="form-control tr-field rounded-3"
                                   placeholder="مثال: الباقة الذهبية الشهرية"
                                   required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="add_price" class="form-label tr-text-main fw-bold small">
                                سعر الباقة بالريال اليمني <span class="text-danger">*</span>
                            </label>
                            <div class="input-group" dir="ltr">
                                <span class="input-group-text tr-field-addon rounded-start-3">YER</span>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       id="add_price"
                                       name="price"
                                       class="form-control tr-field rounded-end-3 font-monospace"
                                       placeholder="35000"
                                       required>
                            </div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="add_duration_days" class="form-label tr-text-main fw-bold small">
                                مدة الباقة بالأيام <span class="text-danger">*</span>
                            </label>
                            <input type="number"
                                   min="1"
                                   id="add_duration_days"
                                   name="duration_days"
                                   class="form-control tr-field rounded-3 font-monospace"
                                   placeholder="30"
                                   dir="ltr"
                                   required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="add_max_ads" class="form-label tr-text-main fw-bold small">
                                الحد الأقصى للإعلانات <span class="text-danger">*</span>
                            </label>
                            <input type="number"
                                   min="1"
                                   id="add_max_ads"
                                   name="max_ads"
                                   class="form-control tr-field rounded-3 font-monospace"
                                   placeholder="3"
                                   dir="ltr"
                                   required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="add_package_status" class="form-label tr-text-main fw-bold small">
                                حالة الباقة <span class="text-danger">*</span>
                            </label>
                            <select id="add_package_status" name="package_status" class="form-select tr-field rounded-3" required>
                                <option value="active" selected>مفعّلة (active)</option>
                                <option value="inactive">متوقفة (inactive)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="add_package_description" class="form-label tr-text-main fw-bold small">
                                وصف ومميزات الباقة
                            </label>
                            <textarea id="add_package_description"
                                      name="description"
                                      rows="3"
                                      class="form-control tr-field rounded-3"
                                      placeholder="اشرح تفاصيل ومميزات الباقة الإعلانية التي ستحصل عليها الصيدلية عند الاشتراك..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer tr-divider px-4 py-3 d-flex align-items-center justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">
                        إلغاء
                    </button>
                    <button type="submit" class="btn tr-btn-teal rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-check2-circle"></i>
                        <span>حفظ الباقة الإعلانية</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 2. نافذة تعديل الباقة (#editPackageModal-1) -->
<div class="modal fade" id="editPackageModal-1" tabindex="-1" aria-labelledby="editPackageModalLabel-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-primary bg-opacity-10 text-primary p-2 d-inline-flex">
                        <i class="bi bi-pencil-square fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="editPackageModalLabel-1">تعديل الباقة الإعلانية</h5>
                        <small class="tr-text-muted">معرّف الباقة: #PKG-01</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="edit_package_name_1" class="form-label tr-text-main fw-bold small">
                                اسم الباقة الإعلانية <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="edit_package_name_1"
                                   name="package_name"
                                   class="form-control tr-field rounded-3"
                                   value="الباقة الأساسية"
                                   required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="edit_price_1" class="form-label tr-text-main fw-bold small">
                                سعر الباقة بالريال اليمني <span class="text-danger">*</span>
                            </label>
                            <div class="input-group" dir="ltr">
                                <span class="input-group-text tr-field-addon rounded-start-3">YER</span>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       id="edit_price_1"
                                       name="price"
                                       class="form-control tr-field rounded-end-3 font-monospace"
                                       value="15000"
                                       required>
                            </div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="edit_duration_days_1" class="form-label tr-text-main fw-bold small">
                                مدة الباقة بالأيام <span class="text-danger">*</span>
                            </label>
                            <input type="number"
                                   min="1"
                                   id="edit_duration_days_1"
                                   name="duration_days"
                                   class="form-control tr-field rounded-3 font-monospace"
                                   value="15"
                                   dir="ltr"
                                   required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="edit_max_ads_1" class="form-label tr-text-main fw-bold small">
                                الحد الأقصى للإعلانات <span class="text-danger">*</span>
                            </label>
                            <input type="number"
                                   min="1"
                                   id="edit_max_ads_1"
                                   name="max_ads"
                                   class="form-control tr-field rounded-3 font-monospace"
                                   value="1"
                                   dir="ltr"
                                   required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="edit_package_status_1" class="form-label tr-text-main fw-bold small">
                                حالة الباقة <span class="text-danger">*</span>
                            </label>
                            <select id="edit_package_status_1" name="package_status" class="form-select tr-field rounded-3" required>
                                <option value="active" selected>مفعّلة (active)</option>
                                <option value="inactive">متوقفة (inactive)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="edit_package_description_1" class="form-label tr-text-main fw-bold small">
                                وصف ومميزات الباقة
                            </label>
                            <textarea id="edit_package_description_1"
                                      name="description"
                                      rows="3"
                                      class="form-control tr-field rounded-3">مناسبة للصيدليات الناشئة لعرض العروض الموسمية والمنتجات الجديدة في الشريط الرئيسي.</textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer tr-divider px-4 py-3 d-flex align-items-center justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">
                        إلغاء
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-save"></i>
                        <span>حفظ التعديلات</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- نافذة تعديل الباقة (#editPackageModal-2) -->
<div class="modal fade" id="editPackageModal-2" tabindex="-1" aria-labelledby="editPackageModalLabel-2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-primary bg-opacity-10 text-primary p-2 d-inline-flex">
                        <i class="bi bi-pencil-square fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="editPackageModalLabel-2">تعديل الباقة الإعلانية</h5>
                        <small class="tr-text-muted">معرّف الباقة: #PKG-02</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="edit_package_name_2" class="form-label tr-text-main fw-bold small">
                                اسم الباقة الإعلانية <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="edit_package_name_2"
                                   name="package_name"
                                   class="form-control tr-field rounded-3"
                                   value="الباقة الذهبية الشهرية"
                                   required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="edit_price_2" class="form-label tr-text-main fw-bold small">
                                سعر الباقة بالريال اليمني <span class="text-danger">*</span>
                            </label>
                            <div class="input-group" dir="ltr">
                                <span class="input-group-text tr-field-addon rounded-start-3">YER</span>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       id="edit_price_2"
                                       name="price"
                                       class="form-control tr-field rounded-end-3 font-monospace"
                                       value="35000"
                                       required>
                            </div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="edit_duration_days_2" class="form-label tr-text-main fw-bold small">
                                مدة الباقة بالأيام <span class="text-danger">*</span>
                            </label>
                            <input type="number"
                                   min="1"
                                   id="edit_duration_days_2"
                                   name="duration_days"
                                   class="form-control tr-field rounded-3 font-monospace"
                                   value="30"
                                   dir="ltr"
                                   required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="edit_max_ads_2" class="form-label tr-text-main fw-bold small">
                                الحد الأقصى للإعلانات <span class="text-danger">*</span>
                            </label>
                            <input type="number"
                                   min="1"
                                   id="edit_max_ads_2"
                                   name="max_ads"
                                   class="form-control tr-field rounded-3 font-monospace"
                                   value="3"
                                   dir="ltr"
                                   required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="edit_package_status_2" class="form-label tr-text-main fw-bold small">
                                حالة الباقة <span class="text-danger">*</span>
                            </label>
                            <select id="edit_package_status_2" name="package_status" class="form-select tr-field rounded-3" required>
                                <option value="active" selected>مفعّلة (active)</option>
                                <option value="inactive">متوقفة (inactive)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="edit_package_description_2" class="form-label tr-text-main fw-bold small">
                                وصف ومميزات الباقة
                            </label>
                            <textarea id="edit_package_description_2"
                                      name="description"
                                      rows="3"
                                      class="form-control tr-field rounded-3">أولوية الظهور في بنرات الصفحة الرئيسية مع شارة صيدلية مميزة وزيادة معدل الزيارات.</textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer tr-divider px-4 py-3 d-flex align-items-center justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">
                        إلغاء
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-save"></i>
                        <span>حفظ التعديلات</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- نافذة تعديل الباقة (#editPackageModal-3) -->
<div class="modal fade" id="editPackageModal-3" tabindex="-1" aria-labelledby="editPackageModalLabel-3" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-primary bg-opacity-10 text-primary p-2 d-inline-flex">
                        <i class="bi bi-pencil-square fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="editPackageModalLabel-3">تعديل الباقة الإعلانية</h5>
                        <small class="tr-text-muted">معرّف الباقة: #PKG-03</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="edit_package_name_3" class="form-label tr-text-main fw-bold small">
                                اسم الباقة الإعلانية <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="edit_package_name_3"
                                   name="package_name"
                                   class="form-control tr-field rounded-3"
                                   value="الباقة البلاتينية (90 يوم)"
                                   required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="edit_price_3" class="form-label tr-text-main fw-bold small">
                                سعر الباقة بالريال اليمني <span class="text-danger">*</span>
                            </label>
                            <div class="input-group" dir="ltr">
                                <span class="input-group-text tr-field-addon rounded-start-3">YER</span>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       id="edit_price_3"
                                       name="price"
                                       class="form-control tr-field rounded-end-3 font-monospace"
                                       value="90000"
                                       required>
                            </div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="edit_duration_days_3" class="form-label tr-text-main fw-bold small">
                                مدة الباقة بالأيام <span class="text-danger">*</span>
                            </label>
                            <input type="number"
                                   min="1"
                                   id="edit_duration_days_3"
                                   name="duration_days"
                                   class="form-control tr-field rounded-3 font-monospace"
                                   value="90"
                                   dir="ltr"
                                   required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="edit_max_ads_3" class="form-label tr-text-main fw-bold small">
                                الحد الأقصى للإعلانات <span class="text-danger">*</span>
                            </label>
                            <input type="number"
                                   min="1"
                                   id="edit_max_ads_3"
                                   name="max_ads"
                                   class="form-control tr-field rounded-3 font-monospace"
                                   value="6"
                                   dir="ltr"
                                   required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="edit_package_status_3" class="form-label tr-text-main fw-bold small">
                                حالة الباقة <span class="text-danger">*</span>
                            </label>
                            <select id="edit_package_status_3" name="package_status" class="form-select tr-field rounded-3" required>
                                <option value="active">مفعّلة (active)</option>
                                <option value="inactive" selected>متوقفة (inactive)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="edit_package_description_3" class="form-label tr-text-main fw-bold small">
                                وصف ومميزات الباقة
                            </label>
                            <textarea id="edit_package_description_3"
                                      name="description"
                                      rows="3"
                                      class="form-control tr-field rounded-3">مخصصة لسلاسل الصيدليات الكبرى والمستشفيات لتغطية حملات التوعية والعروض الشاملة.</textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer tr-divider px-4 py-3 d-flex align-items-center justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">
                        إلغاء
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-save"></i>
                        <span>حفظ التعديلات</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 3. نافذة تأكيد الحذف (#deletePackageModal-1) -->
<div class="modal fade" id="deletePackageModal-1" tabindex="-1" aria-labelledby="deletePackageModalLabel-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-danger mb-0" id="deletePackageModalLabel-1">
                    <i class="bi bi-exclamation-triangle-fill ms-1"></i> تأكيد حذف الباقة الإعلانية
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
                        هل أنت متأكد من حذف <span class="text-danger">"الباقة الأساسية"</span>؟
                    </h6>
                    <p class="tr-text-muted small mb-0">
                        سيؤدي حذف الباقة إلى إزالتها من قائمة الخطط المتاحة للاشتراكات الجديدة مع الإبقاء على الاشتراكات السارية حالياً حتى انتهاء مدتها.
                    </p>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">
                        تراجع
                    </button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-trash3"></i>
                        <span>نعم، احذف الباقة</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- نافذة تأكيد الحذف (#deletePackageModal-2) -->
<div class="modal fade" id="deletePackageModal-2" tabindex="-1" aria-labelledby="deletePackageModalLabel-2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-danger mb-0" id="deletePackageModalLabel-2">
                    <i class="bi bi-exclamation-triangle-fill ms-1"></i> تأكيد حذف الباقة الإعلانية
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
                        هل أنت متأكد من حذف <span class="text-danger">"الباقة الذهبية الشهرية"</span>؟
                    </h6>
                    <p class="tr-text-muted small mb-0">
                        يوجد حالياً <strong>42 صيدلية</strong> مشتركة في هذه الباقة. سيؤدي الحذف إلى إيقاف التجديدات الجديدة لها.
                    </p>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">
                        تراجع
                    </button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-trash3"></i>
                        <span>نعم، احذف الباقة</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- نافذة تأكيد الحذف (#deletePackageModal-3) -->
<div class="modal fade" id="deletePackageModal-3" tabindex="-1" aria-labelledby="deletePackageModalLabel-3" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-danger mb-0" id="deletePackageModalLabel-3">
                    <i class="bi bi-exclamation-triangle-fill ms-1"></i> تأكيد حذف الباقة الإعلانية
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
                        هل أنت متأكد من حذف <span class="text-danger">"الباقة البلاتينية (90 يوم)"</span>؟
                    </h6>
                    <p class="tr-text-muted small mb-0">
                        سيتم حذف هذه الباقة نهائياً من قاعدة البيانات ولن تظهر للصيدليات مستقبلاً.
                    </p>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">
                        تراجع
                    </button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-trash3"></i>
                        <span>نعم، احذف الباقة</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection