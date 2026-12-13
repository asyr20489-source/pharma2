@extends('layouts.pharmacy')
@section('title', 'الأدوية والمخزون')
@section('heading', 'إدارة الأدوية والمخزون')

@push('styles')
    @vite(['resources/css/pharmacy/pos.css'])
@endpush

@section('content')
    <div class="ph-dashboard-page">

        <!-- 1. صف البطاقات الإحصائية الأربع -->
        <section class="row g-3">
            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">إجمالي الأصناف</span>
                        <div class="ph-stat-value-row">
                            <strong>١,٢٨٦</strong>
                            <span class="ph-trend-up">دليل الصيدلية</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon mint">
                        <i class="bi bi-capsule"></i>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">أصناف متوفرة</span>
                        <div class="ph-stat-value-row">
                            <strong>١,٢٥٨</strong>
                            <span class="ph-trend-up">٩٧.٨٪</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon teal">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">منخفضة المخزون</span>
                        <div class="ph-stat-value-row">
                            <strong>١٢</strong>
                            <span class="ph-trend-warn">تحتاج طلب</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon amber">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">قريبة الانتهاء</span>
                        <div class="ph-stat-value-row">
                            <strong>١٦</strong>
                            <span class="ph-trend-muted">خلال ٣٠ يوماً</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon navy">
                        <i class="bi bi-calendar-x"></i>
                    </div>
                </article>
            </div>
        </section>

        <!-- 2. شريط البحث، التصفية، وزر فتح نافذة الإضافة -->
        <section>
            <article class="ph-surface-card">
                <div class="ph-card-header">
                    <div class="ph-card-title-group">
                        <span class="ph-mini-badge"><i class="bi bi-box-seam"></i></span>
                        <div>
                            <h2>سجل الأدوية والمخزون</h2>
                            <p>استعراض الأصناف والأسعار والكميات ومواقع التخزين وتحديث حالة التوفر</p>
                        </div>
                    </div>
                    <button type="button"
                            class="ph-action-tile primary"
                            data-bs-toggle="modal"
                            data-bs-target="#addPharmacyMedicineModal">
                        <i class="bi bi-plus-lg"></i>
                        <span>إضافة دواء جديد</span>
                    </button>
                </div>

                <div class="row g-2">
                    <div class="col-12 col-md-6">
                        <div class="ph-pos-search-box">
                            <i class="bi bi-search"></i>
                            <input type="text" class="form-control ph-pos-input" placeholder="ابحث باسم الدواء، المادة الفعالة، الشركة، أو الباركود...">
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <select class="form-select ph-pos-select" aria-label="التصنيف الدوائي">
                            <option selected>جميع التصنيفات</option>
                            <option>مسكنات وخافضات حرارة</option>
                            <option>مضادات حيوية</option>
                            <option>الجهاز الهضمي</option>
                            <option>فيتامينات ومكملات</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <select class="form-select ph-pos-select" aria-label="حالة التوفر">
                            <option selected>جميع الحالات</option>
                            <option value="available">متوفر</option>
                            <option value="unavailable">غير متوفر</option>
                        </select>
                    </div>
                </div>
            </article>
        </section>

        <!-- 3. جدول الأدوية (حتى سعر البيع + الحالة المدمجة + الإجراءات) -->
        <section>
            <article class="ph-surface-card">
                <div class="table-responsive">
                    <table class="table ph-activity-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>الدواء والمادة الفعالة</th>
                                <th>التركيز والشكل</th>
                                <th>الشركة المنتجة</th>
                                <th>موقع الدواء</th>
                                <th>الكمية</th>
                                <th>الانتهاء</th>
                                <th>سعر البيع</th>
                                <th>الحالة</th>
                                <th class="text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- صنف 1 -->
                            <tr>
                                <td>
                                    <span class="fw-bold d-block">باراسيتامول</span>
                                    <small class="text-muted">Paracetamol</small>
                                </td>
                                <td class="text-nowrap">٥٠٠ ملغ • أقراص</td>
                                <td class="text-nowrap fw-semibold">GSK</td>
                                <td class="text-nowrap">
                                    <span class="badge bg-secondary-subtle text-body border">رف A1 • المسكنات</span>
                                </td>
                                <td class="fw-bold text-nowrap">٤٨ علبة</td>
                                <td class="text-nowrap">١١ / ٢٠٢٧</td>
                                <td class="fw-bold text-nowrap">١,٢٠٠ ر.ي</td>
                                <td class="text-nowrap">
                                    <select class="form-select form-select-sm ph-pos-select ph-status-select fw-bold" aria-label="حالة الدواء">
                                        <option value="available" selected>متوفر</option>
                                        <option value="unavailable">غير متوفر</option>
                                    </select>
                                </td>
                                <td class="text-center text-nowrap">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                        <button type="button"
                                                class="ph-row-action view"
                                                title="عرض جميع البيانات"
                                                data-bs-toggle="modal"
                                                data-bs-target="#showPharmacyMedicineModal-1">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button type="button"
                                                class="ph-row-action edit"
                                                title="تعديل الدواء"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editPharmacyMedicineModal-1">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <button type="button"
                                                class="ph-row-action delete"
                                                title="حذف الدواء"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deletePharmacyMedicineModal-1">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- صنف 2 -->
                            <tr>
                                <td>
                                    <span class="fw-bold d-block">أوجمنتين</span>
                                    <small class="text-muted">Amoxicillin + Clavulanic Acid</small>
                                </td>
                                <td class="text-nowrap">١ جم • أقراص مغلفة</td>
                                <td class="text-nowrap fw-semibold">GSK</td>
                                <td class="text-nowrap">
                                    <span class="badge bg-secondary-subtle text-body border">رف B2 • المضادات</span>
                                </td>
                                <td class="fw-bold text-nowrap">٢٢ علبة</td>
                                <td class="text-nowrap">١٦ / ١٢ / ٢٠٢٦</td>
                                <td class="fw-bold text-nowrap">٦,٥٠٠ ر.ي</td>
                                <td class="text-nowrap">
                                    <select class="form-select form-select-sm ph-pos-select ph-status-select fw-bold" aria-label="حالة الدواء">
                                        <option value="available" selected>متوفر</option>
                                        <option value="unavailable">غير متوفر</option>
                                    </select>
                                </td>
                                <td class="text-center text-nowrap">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                        <button type="button"
                                                class="ph-row-action view"
                                                title="عرض جميع البيانات"
                                                data-bs-toggle="modal"
                                                data-bs-target="#showPharmacyMedicineModal-1">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button type="button"
                                                class="ph-row-action edit"
                                                title="تعديل الدواء"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editPharmacyMedicineModal-1">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <button type="button"
                                                class="ph-row-action delete"
                                                title="حذف الدواء"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deletePharmacyMedicineModal-1">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- صنف 3 -->
                            <tr>
                                <td>
                                    <span class="fw-bold d-block">أوميبرازول</span>
                                    <small class="text-muted">Omeprazole</small>
                                </td>
                                <td class="text-nowrap">٢٠ ملغ • كبسولات</td>
                                <td class="text-nowrap fw-semibold">Hikma</td>
                                <td class="text-nowrap">
                                    <span class="badge bg-secondary-subtle text-body border">رف C1 • الهضمي</span>
                                </td>
                                <td class="fw-bold text-nowrap">٣٥ علبة</td>
                                <td class="text-nowrap">٠٨ / ٢٠٢٧</td>
                                <td class="fw-bold text-nowrap">٣,٨٠٠ ر.ي</td>
                                <td class="text-nowrap">
                                    <select class="form-select form-select-sm ph-pos-select ph-status-select fw-bold" aria-label="حالة الدواء">
                                        <option value="available" selected>متوفر</option>
                                        <option value="unavailable">غير متوفر</option>
                                    </select>
                                </td>
                                <td class="text-center text-nowrap">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                        <button type="button"
                                                class="ph-row-action view"
                                                title="عرض جميع البيانات"
                                                data-bs-toggle="modal"
                                                data-bs-target="#showPharmacyMedicineModal-1">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button type="button"
                                                class="ph-row-action edit"
                                                title="تعديل الدواء"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editPharmacyMedicineModal-1">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <button type="button"
                                                class="ph-row-action delete"
                                                title="حذف الدواء"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deletePharmacyMedicineModal-1">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- صنف 4 -->
                            <tr>
                                <td>
                                    <span class="fw-bold d-block">إيبوبروفين</span>
                                    <small class="text-muted">Ibuprofen</small>
                                </td>
                                <td class="text-nowrap">٤٠٠ ملغ • أقراص</td>
                                <td class="text-nowrap fw-semibold">شفاكو</td>
                                <td class="text-nowrap">
                                    <span class="badge bg-secondary-subtle text-body border">رف A2 • المسكنات</span>
                                </td>
                                <td class="fw-bold text-nowrap">٠ علب</td>
                                <td class="text-nowrap">٠٢ / ٢٠٢٧</td>
                                <td class="fw-bold text-nowrap">١,٥٠٠ ر.ي</td>
                                <td class="text-nowrap">
                                    <select class="form-select form-select-sm ph-pos-select ph-status-select fw-bold" aria-label="حالة الدواء">
                                        <option value="available">متوفر</option>
                                        <option value="unavailable" selected>غير متوفر</option>
                                    </select>
                                </td>
                                <td class="text-center text-nowrap">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                        <button type="button"
                                                class="ph-row-action view"
                                                title="عرض جميع البيانات"
                                                data-bs-toggle="modal"
                                                data-bs-target="#showPharmacyMedicineModal-1">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button type="button"
                                                class="ph-row-action edit"
                                                title="تعديل الدواء"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editPharmacyMedicineModal-1">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <button type="button"
                                                class="ph-row-action delete"
                                                title="حذف الدواء"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deletePharmacyMedicineModal-1">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- صنف 5 -->
                            <tr>
                                <td>
                                    <span class="fw-bold d-block">فيتامين C</span>
                                    <small class="text-muted">Ascorbic Acid</small>
                                </td>
                                <td class="text-nowrap">١٠٠٠ ملغ • أقراص فوارة</td>
                                <td class="text-nowrap fw-semibold">Bayer</td>
                                <td class="text-nowrap">
                                    <span class="badge bg-secondary-subtle text-body border">رف D4 • الفيتامينات</span>
                                </td>
                                <td class="fw-bold text-nowrap">١١ علبة</td>
                                <td class="text-nowrap">٠٥ / ٢٠٢٧</td>
                                <td class="fw-bold text-nowrap">٢,٤٠٠ ر.ي</td>
                                <td class="text-nowrap">
                                    <select class="form-select form-select-sm ph-pos-select ph-status-select fw-bold" aria-label="حالة الدواء">
                                        <option value="available" selected>متوفر</option>
                                        <option value="unavailable">غير متوفر</option>
                                    </select>
                                </td>
                                <td class="text-center text-nowrap">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                        <button type="button"
                                                class="ph-row-action view"
                                                title="عرض جميع البيانات"
                                                data-bs-toggle="modal"
                                                data-bs-target="#showPharmacyMedicineModal-1">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button type="button"
                                                class="ph-row-action edit"
                                                title="تعديل الدواء"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editPharmacyMedicineModal-1">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <button type="button"
                                                class="ph-row-action delete"
                                                title="حذف الدواء"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deletePharmacyMedicineModal-1">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </article>
        </section>

    </div>
@endsection

@include('pharmacy.medicines.partials.create')

@include('pharmacy.medicines.partials.show', [
    'id' => 1,
    'name' => 'باراسيتامول',
    'active_ingredient' => 'Paracetamol',
    'category' => 'مسكنات وخافضات حرارة',
    'dosage' => '٥٠٠ ملغ • أقراص',
    'manufacturer' => 'GSK',
    'location' => 'رف A1 • المسكنات',
    'quantity_label' => '٤٨ علبة',
    'min_stock' => 10,
    'expiry_label' => '١١ / ٢٠٢٧',
    'purchase_price_label' => '٩٠٠ ر.ي',
    'selling_price_label' => '١,٢٠٠ ر.ي',
    'total_purchase_label' => '٤٣,٢٠٠ ر.ي',
    'status' => 'available',
    'barcode' => '628100112233'
])

@include('pharmacy.medicines.partials.edit', [
    'id' => 1,
    'name' => 'باراسيتامول',
    'active_ingredient' => 'Paracetamol',
    'dosage' => '٥٠٠ ملغ • أقراص',
    'manufacturer' => 'GSK',
    'location' => 'رف A1 • المسكنات',
    'quantity' => 48,
    'expiry' => '2027-11-30',
    'selling_price' => 1200,
    'purchase_price' => 900,
    'min_stock' => 10,
    'status' => 'available',
    'barcode' => '628100112233'
])

@include('pharmacy.medicines.partials.delete', [
    'id' => 1,
    'name' => 'باراسيتامول',
    'dosage' => '٥٠٠ ملغ • أقراص',
    'quantity' => 48,
    'barcode' => '628100112233'
])