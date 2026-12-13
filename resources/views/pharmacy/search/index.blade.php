@extends('layouts.pharmacy')
@section('title', 'البحث في الصيدليات')
@section('heading', 'البحث عن الأدوية والبدائل في الصيدليات')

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
                        <span class="ph-stat-label">الصيدليات المتصلة</span>
                        <div class="ph-stat-value-row">
                            <strong>٨٤</strong>
                            <span class="ph-trend-up">شبكة ترياق</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon mint">
                        <i class="bi bi-hospital"></i>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">يتوفر لديها الدواء</span>
                        <div class="ph-stat-value-row">
                            <strong>١٩</strong>
                            <span class="ph-trend-up">حسب البحث الحالي</span>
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
                        <span class="ph-stat-label">بدائل المادة الفعالة</span>
                        <div class="ph-stat-value-row">
                            <strong>٦</strong>
                            <span class="ph-trend-muted">Paracetamol</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon navy">
                        <i class="bi bi-diagram-3"></i>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">صيدليات مناوبة ٢٤ ساعة</span>
                        <div class="ph-stat-value-row">
                            <strong>١١</strong>
                            <span class="ph-trend-warn">متاحة الآن</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon amber">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </article>
            </div>
        </section>

        <!-- 2. شريط البحث والفلاتر -->
        <section>
            <article class="ph-surface-card">
                <div class="ph-card-header">
                    <div class="ph-card-title-group">
                        <span class="ph-mini-badge"><i class="bi bi-search"></i></span>
                        <div>
                            <h2>البحث في مخزون الصيدليات</h2>
                        </div>
                    </div>
                    <span class="ph-period-badge">تحديث مباشر</span>
                </div>

                <div class="row g-2">
                    <div class="col-12 col-md-5">
                        <div class="ph-pos-search-box">
                            <i class="bi bi-capsule"></i>
                            <input type="text" class="form-control ph-pos-input" value="باراسيتامول ٥٠٠ ملغ"
                                placeholder="ابحث باسم الدواء، المادة الفعالة، أو الباركود...">
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-3">
                        <select class="form-select ph-pos-select" aria-label="المنطقة أو الحي">
                            <option selected>جميع المناطق والأحياء</option>
                            <option>السبعين</option>
                            <option>حدة</option>
                            <option>المعلا</option>
                            <option>التحرير</option>
                            <option>شعوب</option>
                        </select>
                    </div>

                    <div class="col-12 col-sm-6 col-md-2">
                        <select class="form-select ph-pos-select" aria-label="حالة التوفر">
                            <option selected>كل الحالات</option>
                            <option value="available">متوفر</option>
                            <option value="low">كمية محدودة</option>
                            <option value="alternatives">بدائل فقط</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-2 d-grid">
                        <button type="button" class="ph-action-tile primary justify-content-center">
                            <i class="bi bi-search"></i>
                            <span>بحث الآن</span>
                        </button>
                    </div>
                </div>
            </article>
        </section>

        <!-- 3. ملخص الدواء المطلوب والبدائل العلمية -->
        <section>
            <article class="ph-surface-card">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="fw-bold" style="font-size: 0.9rem;">الدواء المطلوب: باراسيتامول ٥٠٠ ملغ (أقراص)</span>
                        <span class="ph-pill-tag success">المادة الفعالة: Paracetamol</span>
                    </div>
                    <span class="text-muted" style="font-size: 0.78rem;">السعر المرجعي: <strong>١,٢٠٠ ر.ي</strong></span>
                </div>

                <div class="tm-preview-box">
                    <div>
                        <span>بديل ١</span>
                        <strong>بنادول أدفانس ٥٠٠ ملغ • ١,٣٥٠ ر.ي</strong>
                    </div>
                    <div>
                        <span>بديل ٢</span>
                        <strong>أدول ٥٠٠ ملغ • ١,١٠٠ ر.ي</strong>
                    </div>
                    <div>
                        <span>بديل ٣</span>
                        <strong>سيتامول ٥٠٠ ملغ • ١,٠٠٠ ر.ي</strong>
                    </div>
                    <div>
                        <span>بديل ٤</span>
                        <strong>فيفادول ٥٠٠ ملغ • ١,٢٥٠ ر.ي</strong>
                    </div>
                </div>
            </article>
        </section>

        <!-- 4. جدول نتائج البحث في الصيدليات -->
        <section>
            <article class="ph-surface-card">
                <div class="ph-card-header">
                    <div class="ph-card-title-group">
                        <span class="ph-mini-badge"><i class="bi bi-building-check"></i></span>
                        <div>
                            <h2>الصيدليات المطابقة لنتائج البحث</h2>
                            <p>استعراض الصيدليات المتوفر لديها الصنف أو بديله المباشر</p>
                        </div>
                    </div>
                    <span class="ph-period-badge">٥ نتائج معروضة</span>
                </div>

                <div class="table-responsive">
                    <table class="table ph-activity-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>الصيدلية</th>
                                <th>المنطقة والعنوان</th>
                                <th>الصنف المتوفر</th>
                                <th>الكمية</th>
                                <th>سعر البيع</th>
                                <th>الدوام</th>
                                <th>الحالة</th>
                                <th class="text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- نتيجة 1 -->
                            <tr>
                                <td>
                                    <span class="fw-bold d-block">صيدلية النور المركزية</span>
                                    <small class="text-muted">ترخيص #PH-104</small>
                                </td>
                                <td class="text-nowrap">السبعين • شارع الستين</td>
                                <td>
                                    <span class="fw-semibold d-block">باراسيتامول ٥٠٠ ملغ</span>
                                    <small class="text-success">مطابق تماماً</small>
                                </td>
                                <td class="fw-bold text-nowrap">٣٤ علبة</td>
                                <td class="fw-bold text-nowrap">١,٢٠٠ ر.ي</td>
                                <td class="text-nowrap">٢٤ ساعة</td>
                                <td class="text-nowrap"><span class="ph-badge-status success">متوفر</span></td>
                                <td class="text-center text-nowrap">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                        <button type="button" class="ph-row-action view" title="عرض تفاصيل الصيدلية"
                                            data-bs-toggle="modal" data-bs-target="#showPharmacyDetailsModal-1">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button type="button" class="ph-row-action edit" title="تواصل أو طلب تحويل">
                                            <i class="bi bi-chat-dots"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- نتيجة 2 -->
                            <tr>
                                <td>
                                    <span class="fw-bold d-block">صيدلية الحياة الحديثة</span>
                                    <small class="text-muted">ترخيص #PH-219</small>
                                </td>
                                <td class="text-nowrap">حدة • جولة المصباحي</td>
                                <td>
                                    <span class="fw-semibold d-block">بنادول أدفانس ٥٠٠ ملغ</span>
                                    <small class="text-muted">بديل علمي (Paracetamol)</small>
                                </td>
                                <td class="fw-bold text-nowrap">١٨ علبة</td>
                                <td class="fw-bold text-nowrap">١,٣٥٠ ر.ي</td>
                                <td class="text-nowrap">٨ ص – ١٢ م</td>
                                <td class="text-nowrap"><span class="ph-badge-status success">متوفر</span></td>
                                <td class="text-center text-nowrap">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                        <button type="button" class="ph-row-action view" title="عرض تفاصيل الصيدلية"
                                            data-bs-toggle="modal" data-bs-target="#showPharmacyDetailsModal-1">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button type="button" class="ph-row-action edit" title="تواصل أو طلب تحويل">
                                            <i class="bi bi-chat-dots"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- نتيجة 3 -->
                            <tr>
                                <td>
                                    <span class="fw-bold d-block">صيدلية السلام الطبية</span>
                                    <small class="text-muted">ترخيص #PH-088</small>
                                </td>
                                <td class="text-nowrap">التحرير • قرب بوابة التحرير</td>
                                <td>
                                    <span class="fw-semibold d-block">أدول ٥٠٠ ملغ</span>
                                    <small class="text-muted">بديل علمي (Paracetamol)</small>
                                </td>
                                <td class="fw-bold text-nowrap">٤ علب</td>
                                <td class="fw-bold text-nowrap">١,١٠٠ ر.ي</td>
                                <td class="text-nowrap">٢٤ ساعة</td>
                                <td class="text-nowrap"><span class="ph-badge-status warning">محدود</span></td>
                                <td class="text-center text-nowrap">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                        <button type="button" class="ph-row-action view" title="عرض تفاصيل الصيدلية"
                                            data-bs-toggle="modal" data-bs-target="#showPharmacyDetailsModal-1">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button type="button" class="ph-row-action edit" title="تواصل أو طلب تحويل">
                                            <i class="bi bi-chat-dots"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- نتيجة 4 -->
                            <tr>
                                <td>
                                    <span class="fw-bold d-block">صيدلية الأمل</span>
                                    <small class="text-muted">ترخيص #PH-312</small>
                                </td>
                                <td class="text-nowrap">شعوب • الشارع العام</td>
                                <td>
                                    <span class="fw-semibold d-block">سيتامول ٥٠٠ ملغ</span>
                                    <small class="text-muted">بديل علمي (Paracetamol)</small>
                                </td>
                                <td class="fw-bold text-nowrap">٢٧ علبة</td>
                                <td class="fw-bold text-nowrap">١,٠٠٠ ر.ي</td>
                                <td class="text-nowrap">٨ ص – ١١ م</td>
                                <td class="text-nowrap"><span class="ph-badge-status success">متوفر</span></td>
                                <td class="text-center text-nowrap">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                        <button type="button" class="ph-row-action view" title="عرض تفاصيل الصيدلية"
                                            data-bs-toggle="modal" data-bs-target="#showPharmacyDetailsModal-1">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button type="button" class="ph-row-action edit" title="تواصل أو طلب تحويل">
                                            <i class="bi bi-chat-dots"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- نتيجة 5 -->
                            <tr>
                                <td>
                                    <span class="fw-bold d-block">صيدلية الفجر</span>
                                    <small class="text-muted">ترخيص #PH-405</small>
                                </td>
                                <td class="text-nowrap">المعلا • الشارع الرئيسي</td>
                                <td>
                                    <span class="fw-semibold d-block">باراسيتامول ٥٠٠ ملغ</span>
                                    <small class="text-success">مطابق تماماً</small>
                                </td>
                                <td class="fw-bold text-nowrap">٠ علب</td>
                                <td class="fw-bold text-nowrap">١,٢٠٠ ر.ي</td>
                                <td class="text-nowrap">٨ ص – ١٠ م</td>
                                <td class="text-nowrap"><span class="ph-badge-status danger">نفد</span></td>
                                <td class="text-center text-nowrap">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                        <button type="button" class="ph-row-action view" title="عرض تفاصيل الصيدلية"
                                            data-bs-toggle="modal" data-bs-target="#showPharmacyDetailsModal-1">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button type="button" class="ph-row-action edit" title="تواصل أو طلب تحويل"
                                            disabled>
                                            <i class="bi bi-chat-dots"></i>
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

@include('pharmacy.search.partials.show_pharmacy', [
    'id' => 1,
    'pharmacy_name' => 'صيدلية النور المركزية',
    'license_no' => '#PH-104',
    'district' => 'السبعين',
    'address' => 'شارع الستين',
    'working_hours' => '٢٤ ساعة',
    'phone' => '+967 771 234 567',
    'response_time' => 'سريع (محدّث منذ ٥ دقائق)',
    'shift_status' => 'open',
    'medicine_name' => 'باراسيتامول ٥٠٠ ملغ',
    'match_type' => 'مطابق تماماً',
    'quantity_label' => '٣٤ علبة',
    'price_label' => '١,٢٠٠ ر.ي',
    'active_ingredient' => 'Paracetamol',
])
