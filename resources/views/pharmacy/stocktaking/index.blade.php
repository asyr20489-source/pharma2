@extends('layouts.pharmacy')
@section('title', 'إدارة عملية الجرد')
@section('heading', 'إدارة عملية الجرد والتسوية المخزنية')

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
                        <span class="ph-stat-label">أصناف الجلسة الحالية</span>
                        <div class="ph-stat-value-row">
                            <strong>١٢٠</strong>
                            <span class="ph-trend-up">تم جرد ٩٥٪</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon mint">
                        <i class="bi bi-clipboard2-check"></i>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">أصناف مطابقة تماماً</span>
                        <div class="ph-stat-value-row">
                            <strong>١١٢</strong>
                            <span class="ph-trend-up">٩٣.٣٪</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon teal">
                        <i class="bi bi-check2-all"></i>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">أصناف بها فروقات</span>
                        <div class="ph-stat-value-row">
                            <strong>٨</strong>
                            <span class="ph-trend-warn">تحتاج تسوية</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon amber">
                        <i class="bi bi-exclamation-diamond"></i>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">صافي قيمة الفروقات</span>
                        <div class="ph-stat-value-row">
                            <strong class="text-danger">-٤,٢٠٠</strong>
                            <span class="ph-trend-muted">ر.ي (عجز)</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon navy">
                        <i class="bi bi-calculator"></i>
                    </div>
                </article>
            </div>
        </section>

        <!-- 2. شريط التحكم بجلسة الجرد النشطة والبحث -->
        <section>
            <article class="ph-surface-card">
                <div class="ph-card-header flex-wrap gap-2">
                    <div class="ph-card-title-group">
                        <span class="ph-mini-badge"><i class="bi bi-clipboard2-data"></i></span>
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <h2 class="mb-0">جلسة الجرد رقم #INV-2026-12</h2>
                                <span class="ph-badge-status warning">قيد التنفيذ</span>
                            </div>
                            <p>مطابقة الكميات الفعلية على الأرفف مع الرصيد الدفتري واعتماد التسوية النهائية</p>
                        </div>
                    </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
    <button type="button"
            class="tm-btn"
            data-bs-toggle="modal"
            data-bs-target="#createStocktakingSessionModal">
        <i class="bi bi-plus-circle"></i>
        <span>جلسة جرد جديدة</span>
    </button>

    <button type="button"
            class="ph-action-tile primary"
            data-bs-toggle="modal"
            data-bs-target="#approveStocktakingModal">
        <i class="bi bi-check2-circle"></i>
        <span>اعتماد التسوية النهائية</span>
    </button>
</div>
                </div>

                <div class="row g-2">
                    <div class="col-12 col-md-5">
                        <div class="ph-pos-search-box">
                            <i class="bi bi-upc-scan"></i>
                            <input type="text" class="form-control ph-pos-input" placeholder="امسح الباركود أو ابحث باسم الدواء والموقع...">
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4">
                        <select class="form-select ph-pos-select" aria-label="تصفية حسب موقع التخزين">
                            <option selected>جميع الأرفف والأقسام</option>
                            <option>رف A • المسكنات وخافضات الحرارة</option>
                            <option>رف B • المضادات الحيوية</option>
                            <option>رف C • الجهاز الهضمي</option>
                            <option>رف D • الفيتامينات والمكملات</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <select class="form-select ph-pos-select" aria-label="تصفية حسب حالة المطابقة">
                            <option selected>جميع حالات الجرد</option>
                            <option value="matched">مطابق للنظام</option>
                            <option value="shortage">عجز في الكمية</option>
                            <option value="surplus">زيادة في الكمية</option>
                        </select>
                    </div>
                </div>
            </article>
        </section>

        <!-- 3. جدول مطابقة الجرد الفعلي والدفتري -->
        <section>
            <article class="ph-surface-card">
                <div class="table-responsive">
                    <table class="table ph-activity-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>الدواء والباركود</th>
                                <th>موقع التخزين</th>
                                <th class="text-center">الرصيد الدفتري</th>
                                <th class="text-center" style="width: 130px;">الكمية الفعلية</th>
                                <th class="text-center">الفرق</th>
                                <th>قيمة الفرق</th>
                                <th>سبب الفرق / الملاحظة</th>
                                <th class="text-center">الحالة</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- صف 1: مطابق -->
                            <tr>
                                <td>
                                    <span class="fw-bold d-block">باراسيتامول ٥٠٠ ملغ</span>
                                    <small class="text-muted font-monospace">628100112233 • أقراص</small>
                                </td>
                                <td class="text-nowrap">
                                    <span class="badge bg-secondary-subtle text-body border">رف A1</span>
                                </td>
                                <td class="text-center fw-bold text-nowrap">٤٨ علبة</td>
                                <td class="text-center">
                                    <input type="number" class="form-control form-control-sm tm-control text-center fw-bold" value="48" min="0" aria-label="الكمية الفعلية">
                                </td>
                                <td class="text-center fw-bold text-success text-nowrap">0</td>
                                <td class="text-nowrap text-muted">٠ ر.ي</td>
                                <td>
                                    <select class="form-select form-select-sm ph-pos-select" aria-label="سبب الفرق">
                                        <option value="" selected>لا يوجد فرق</option>
                                        <option value="expired">منتهي الصلاحية</option>
                                        <option value="damaged">تالف / كسر</option>
                                        <option value="entry_error">خطأ إدخال سابق</option>
                                    </select>
                                </td>
                                <td class="text-center text-nowrap">
                                    <span class="ph-badge-status success">مطابق</span>
                                </td>
                            </tr>

                            <!-- صف 2: عجز (تالف / منتهي الصلاحية) -->
                            <tr>
                                <td>
                                    <span class="fw-bold d-block">أوجمنتين ١ جم</span>
                                    <small class="text-muted font-monospace">628100445566 • أقراص مغلفة</small>
                                </td>
                                <td class="text-nowrap">
                                    <span class="badge bg-secondary-subtle text-body border">رف B2</span>
                                </td>
                                <td class="text-center fw-bold text-nowrap">٢٢ علبة</td>
                                <td class="text-center">
                                    <input type="number" class="form-control form-control-sm tm-control text-center fw-bold border-danger" value="20" min="0" aria-label="الكمية الفعلية">
                                </td>
                                <td class="text-center fw-bold text-danger text-nowrap" dir="ltr">-2</td>
                                <td class="fw-bold text-danger text-nowrap">-١٠,٠٠٠ ر.ي</td>
                                <td>
                                    <select class="form-select form-select-sm ph-pos-select" aria-label="سبب الفرق">
                                        <option value="">اختر السبب...</option>
                                        <option value="expired" selected>منتهي الصلاحية</option>
                                        <option value="damaged">تالف / كسر</option>
                                        <option value="entry_error">خطأ إدخال سابق</option>
                                    </select>
                                </td>
                                <td class="text-center text-nowrap">
                                    <span class="ph-badge-status danger">عجز (-٢)</span>
                                </td>
                            </tr>

                            <!-- صف 3: زيادة -->
                            <tr>
                                <td>
                                    <span class="fw-bold d-block">أوميبرازول ٢٠ ملغ</span>
                                    <small class="text-muted font-monospace">628100778899 • كبسولات</small>
                                </td>
                                <td class="text-nowrap">
                                    <span class="badge bg-secondary-subtle text-body border">رف C1</span>
                                </td>
                                <td class="text-center fw-bold text-nowrap">٣٥ علبة</td>
                                <td class="text-center">
                                    <input type="number" class="form-control form-control-sm tm-control text-center fw-bold border-warning" value="37" min="0" aria-label="الكمية الفعلية">
                                </td>
                                <td class="text-center fw-bold text-warning text-nowrap" dir="ltr">+2</td>
                                <td class="fw-bold text-success text-nowrap">+٥,٨٠٠ ر.ي</td>
                                <td>
                                    <select class="form-select form-select-sm ph-pos-select" aria-label="سبب الفرق">
                                        <option value="">اختر السبب...</option>
                                        <option value="bonus">بونص / عينات غير مسجلة</option>
                                        <option value="entry_error" selected>خطأ إدخال سابق</option>
                                        <option value="return_unrecorded">مرتجع غير مقيد</option>
                                    </select>
                                </td>
                                <td class="text-center text-nowrap">
                                    <span class="ph-badge-status warning">زيادة (+٢)</span>
                                </td>
                            </tr>

                            <!-- صف 4: مطابق -->
                            <tr>
                                <td>
                                    <span class="fw-bold d-block">فيتامين C ١٠٠٠ ملغ</span>
                                    <small class="text-muted font-monospace">628100334455 • أقراص فوارة</small>
                                </td>
                                <td class="text-nowrap">
                                    <span class="badge bg-secondary-subtle text-body border">رف D4</span>
                                </td>
                                <td class="text-center fw-bold text-nowrap">١١ علبة</td>
                                <td class="text-center">
                                    <input type="number" class="form-control form-control-sm tm-control text-center fw-bold" value="11" min="0" aria-label="الكمية الفعلية">
                                </td>
                                <td class="text-center fw-bold text-success text-nowrap">0</td>
                                <td class="text-nowrap text-muted">٠ ر.ي</td>
                                <td>
                                    <select class="form-select form-select-sm ph-pos-select" aria-label="سبب الفرق">
                                        <option value="" selected>لا يوجد فرق</option>
                                        <option value="expired">منتهي الصلاحية</option>
                                        <option value="damaged">تالف / كسر</option>
                                        <option value="entry_error">خطأ إدخال سابق</option>
                                    </select>
                                </td>
                                <td class="text-center text-nowrap">
                                    <span class="ph-badge-status success">مطابق</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </article>
        </section>

        <!-- 4. سجل جلسات الجرد السابقة -->
        <section>
            <article class="ph-surface-card">
                <div class="ph-card-header">
                    <div class="ph-card-title-group">
                        <span class="ph-mini-badge"><i class="bi bi-clock-history"></i></span>
                        <div>
                            <h2>سجل جلسات الجرد السابقة</h2>
                            <p>أرشيف عمليات الجرد المعتمدة والتسويات المنفذة على المخزون</p>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table ph-activity-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>رقم الجلسة</th>
                                <th>نوع الجرد</th>
                                <th>تاريخ التنفيذ</th>
                                <th>المسؤول</th>
                                <th>عدد الأصناف</th>
                                <th>صافي الفروقات</th>
                                <th>الحالة</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold font-monospace">#INV-2026-11</td>
                                <td>جرد شهري شامل</td>
                                <td class="text-nowrap">٣٠ / ١١ / ٢٠٢٦</td>
                                <td>د. أحمد المنصور</td>
                                <td>١,٢٨٠ صنف</td>
                                <td class="text-success fw-bold">٠ ر.ي (مطابق)</td>
                                <td><span class="ph-badge-status success">معتمد</span></td>
                            </tr>
                            <tr>
                                <td class="fw-bold font-monospace">#INV-2026-10</td>
                                <td>جرد قسم المضادات الحيوية</td>
                                <td class="text-nowrap">١٥ / ١١ / ٢٠٢٦</td>
                                <td>د. سارة العولقي</td>
                                <td>٢١٥ صنف</td>
                                <td class="text-danger fw-bold">-٢,٥٠٠ ر.ي</td>
                                <td><span class="ph-badge-status success">معتمد</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </article>
        </section>

    </div>
@endsection

@include('pharmacy.stocktaking.partials.create_session')
@include('pharmacy.stocktaking.partials.approve')