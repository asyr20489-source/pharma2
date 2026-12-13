@extends('layouts.admin')

@section('title', 'قاعدة الأدوية المركزية')

@push('styles')
    @vite(['resources/css/admin/pharmacies.css'])
@endpush

@section('content')
<div class="container-fluid px-0">

    <!-- ================= 1. ترويسة الصفحة الأنيقة (اسم الصفحة + أزرار التصنيفات والإضافة) ================= -->
    <div class="tr-page-header-bar d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="tr-page-title-icon d-inline-flex align-items-center justify-content-center flex-shrink-0">
                <i class="bi bi-capsule"></i>
            </span>
            <h1 class="tr-page-title-text mb-0">قاعدة الأدوية المركزية</h1>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('admin.ingredients.index') }}"
               class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2">
                <i class="bi bi-eyedropper text-info"></i>
                <span>المواد الفعالة</span>
            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2">
                <i class="bi bi-tags-fill text-success"></i>
                <span>التصنيفات</span>
            </a>

            <button type="button"
                    class="btn btn-sm tr-btn-teal rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2"
                    data-bs-toggle="modal"
                    data-bs-target="#createMedicineModal">
                <i class="bi bi-plus-circle-fill"></i>
                <span>إضافة دواء جديد</span>
            </button>
        </div>
    </div>

    <!-- ================= 2. بطاقات إحصائية مدمجة (4 Compact KPI Cards) ================= -->
    <section class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">إجمالي الأدوية المركزية</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 tr-text-main fw-bolder mb-0 font-monospace">24,350</h2>
                        <span class="text-success small fw-semibold">معتمدة</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-database-fill-check fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">أدوية بدون وصفة (OTC)</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 fw-bolder text-info mb-0 font-monospace">14,820</h2>
                        <span class="tr-text-muted small fw-semibold">صرف حر</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-capsule-pill fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">أدوية بوصفة طبية (Rx)</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 fw-bolder text-danger mb-0 font-monospace">9,530</h2>
                        <span class="text-danger small fw-semibold">رقابة صرف</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-file-earmark-medical-fill fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">المواد الفعالة المسجلة</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 fw-bolder text-warning mb-0 font-monospace">1,840</h2>
                        <span class="tr-text-muted small fw-semibold">مادة علمية</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-eyedropper fs-4"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 3. شريط البحث والفلترة في صف واحد متكامل ================= -->
    <section class="tr-pharma-card rounded-4 p-2 px-3 mb-3">
        <form action="#" method="GET" class="d-flex flex-column flex-xl-row align-items-stretch align-items-xl-center gap-2">
            <!-- التصنيف الدوائي -->
            <div class="input-group input-group-sm flex-shrink-0 w-auto">
                <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                    <i class="bi bi-tags-fill text-success"></i>
                </span>
                <select name="category_id" class="form-select tr-field border-start-0 rounded-end-pill fw-semibold pe-4" aria-label="التصنيف الدوائي">
                    <option value="" selected>جميع التصنيفات</option>
                    <option value="1">المسكنات وخافضات الحرارة</option>
                    <option value="2">المضادات الحيوية</option>
                    <option value="3">أدوية القلب وضغط الدم</option>
                    <option value="4">أدوية السكري والغدد الصماء</option>
                </select>
            </div>

            <!-- الشكل الصيدلاني -->
            <div class="input-group input-group-sm flex-shrink-0 w-auto">
                <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                    <i class="bi bi-box-seam text-info"></i>
                </span>
                <select name="dosage_form" class="form-select tr-field border-start-0 rounded-end-pill fw-semibold pe-4" aria-label="الشكل الصيدلاني">
                    <option value="" selected>كل الأشكال</option>
                    <option value="tablet">أقراص (Tablet)</option>
                    <option value="capsule">كبسولات (Capsule)</option>
                    <option value="syrup">شراب (Syrup)</option>
                    <option value="injection">حقن (Injection)</option>
                </select>
            </div>

            <!-- نوع الصرف -->
            <div class="input-group input-group-sm flex-shrink-0 w-auto">
                <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                    <i class="bi bi-shield-check text-warning"></i>
                </span>
                <select name="prescription" class="form-select tr-field border-start-0 rounded-end-pill fw-semibold pe-4" aria-label="نوع الصرف">
                    <option value="" selected>كل أنواع الصرف</option>
                    <option value="otc">بدون وصفة (OTC)</option>
                    <option value="rx">يتطلب وصفة (Rx)</option>
                </select>
            </div>

            <!-- البحث بالاسم التجاري، المادة الفعالة، أو الباركود -->
            <div class="input-group input-group-sm flex-grow-1">
                <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                    <i class="bi bi-upc-scan tr-text-muted"></i>
                </span>
                <input type="text"
                       name="search"
                       class="form-control tr-field border-start-0 rounded-end-pill"
                       placeholder="ابحث بالاسم التجاري، المادة الفعالة، أو الباركود...">
            </div>

            <!-- زر التصفية -->
            <button type="submit" class="btn btn-sm tr-btn-teal rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center justify-content-center gap-2 text-nowrap flex-shrink-0">
                <i class="bi bi-funnel-fill"></i>
                <span>تصفية</span>
            </button>
        </form>
    </section>

    <!-- ================= 4. جدول قاعدة الأدوية المركزية ================= -->
    <section class="tr-pharma-card rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tr-users-table text-end">
                <thead>
                    <tr>
                        <th scope="col" class="py-3 px-4">الدواء والتركيز</th>
                        <th scope="col" class="py-3">المادة الفعالة</th>
                        <th scope="col" class="py-3">التصنيف الدوائي</th>
                        <th scope="col" class="py-3">الشركة / الباركود</th>
                        <th scope="col" class="py-3 text-center">حالة الصرف</th>
                        <th scope="col" class="py-3 px-4 text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- دواء 1 -->
                    <tr>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="tr-pharma-avatar-sm rounded-3 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                    <i class="bi bi-capsule-pill"></i>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="tr-text-main fw-bolder">Panadol Advance</span>
                                        <span class="badge tr-badge-approved font-monospace px-2 py-0 small fw-bold">500 mg</span>
                                    </div>
                                    <div class="tr-text-muted small">أقراص (Tablet)</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3">
                            <span class="tr-text-main small fw-bold font-monospace">Paracetamol</span>
                        </td>
                        <td class="py-3">
                            <span class="badge rounded-pill tr-badge-city px-3 py-1 small fw-semibold">
                                المسكنات وخافضات الحرارة
                            </span>
                        </td>
                        <td class="py-3 small">
                            <div class="tr-text-main fw-bold">GSK</div>
                            <div class="tr-text-muted font-monospace d-inline-flex align-items-center gap-1" dir="ltr">
                                <i class="bi bi-upc text-success"></i> 6281001234567
                            </div>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-badge-approved px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1">
                                <i class="bi bi-check-circle-fill small"></i>
                                <span>بدون وصفة (OTC)</span>
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button"
                                        class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-primary"
                                        title="تعديل بيانات الدواء"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editMedicineModal-1">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button"
                                        class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-danger"
                                        title="حذف الدواء">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- دواء 2 -->
                    <tr>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="tr-pharma-avatar-sm rounded-3 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                    <i class="bi bi-capsule"></i>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="tr-text-main fw-bolder">Amoxil</span>
                                        <span class="badge tr-badge-approved font-monospace px-2 py-0 small fw-bold">500 mg</span>
                                    </div>
                                    <div class="tr-text-muted small">كبسولات (Capsule)</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3">
                            <span class="tr-text-main small fw-bold font-monospace">Amoxicillin</span>
                        </td>
                        <td class="py-3">
                            <span class="badge rounded-pill tr-badge-city px-3 py-1 small fw-semibold">
                                المضادات الحيوية
                            </span>
                        </td>
                        <td class="py-3 small">
                            <div class="tr-text-main fw-bold">Hikma</div>
                            <div class="tr-text-muted font-monospace d-inline-flex align-items-center gap-1" dir="ltr">
                                <i class="bi bi-upc text-success"></i> 6281009876543
                            </div>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-badge-suspended px-3 py-1 small fw-bold d-inline-flex align-items-center gap-1">
                                <i class="bi bi-shield-exclamation small"></i>
                                <span>يتطلب وصفة (Rx)</span>
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button"
                                        class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-primary"
                                        title="تعديل بيانات الدواء"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editMedicineModal-2">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button"
                                        class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-danger"
                                        title="حذف الدواء">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- ================= 5. تذييل الجدول (Pagination) ================= -->
        <div class="tr-card-footer p-3 px-4 border-top tr-divider d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
            <div class="tr-text-muted small fw-semibold">
                عرض <span class="fw-bold tr-text-main">1</span> إلى <span class="fw-bold tr-text-main">2</span> من أصل <span class="fw-bold tr-text-main">24,350</span> مستحضر دوائي
            </div>

            <nav aria-label="ترقيم صفحات الأدوية">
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

<!-- ================= تضمين صفحات الموديول المستقلة لإضافة وتعديل الأدوية ================= -->
@include('admin.medicines.partials.create_modal')

@include('admin.medicines.partials.edit_modal', [
    'id' => 1,
    'trade_name' => 'Panadol Advance',
    'ingredient_id' => 1,
    'category_id' => 1,
    'dosage_form' => 'tablet',
    'strength' => '500 mg',
    'manufacturer' => 'GSK',
    'barcode' => '6281001234567',
    'status' => 'approved',
    'requires_prescription' => false
])

@include('admin.medicines.partials.edit_modal', [
    'id' => 2,
    'trade_name' => 'Amoxil',
    'ingredient_id' => 2,
    'category_id' => 2,
    'dosage_form' => 'capsule',
    'strength' => '500 mg',
    'manufacturer' => 'Hikma',
    'barcode' => '6281009876543',
    'status' => 'approved',
    'requires_prescription' => true
])
@endsection