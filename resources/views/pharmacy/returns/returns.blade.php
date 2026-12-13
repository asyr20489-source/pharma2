@extends('layouts.pharmacy') {{-- أو نفس الـ layout المعتمد في الصيدليات --}}

@section('title', 'إدارة المرتجعات | منصة ترياق')

@push('styles')
    @vite(['resources/css/pharmacy/admin.css', 'resources/css/pharmacy/pos.css'])
    <style>
        .tyq-ltr-en {
            direction: ltr !important;
            unicode-bidi: isolate;
            font-variant-numeric: tabular-nums;
        }
    </style>
@endpush

@section('content')
<div class="ph-dashboard-page">

    <!-- ترويسة الصفحة وزر الإجراء -->
    <div class="ph-surface-card d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="ph-card-title-group mb-0">
            <span class="ph-mini-badge"><i class="bi bi-arrow-counterclockwise"></i></span>
            <div>
                <h2 class="mb-0">إدارة المرتجعات</h2>
                <p class="mb-0">متابعة مرتجعات المبيعات والمشتريات، أسباب الإرجاع، وأثرها المالي والمخزني</p>
            </div>
        </div>

        <button type="button" class="ph-action-tile primary" data-bs-toggle="modal" data-bs-target="#createReturnModal">
            <i class="bi bi-plus-circle"></i>
            <span>تسجيل مرتجع جديد</span>
        </button>
    </div>

    <!-- بطاقات الإحصائيات (مطابقة لتنسيق pos.css) -->
    <div class="row g-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="ph-surface-card ph-stat-card h-100">
                <div>
                    <span class="ph-stat-label">إجمالي المرتجعات</span>
                    <div class="ph-stat-value-row">
                        <strong><span class="tyq-ltr-en">43,500</span> <small>ر.ي</small></strong>
                        <span class="ph-trend-muted">خلال الشهر الحالي • <span class="tyq-ltr-en">9</span> عمليات</span>
                    </div>
                </div>
                <span class="ph-stat-icon teal"><i class="bi bi-arrow-counterclockwise"></i></span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="ph-surface-card ph-stat-card h-100">
                <div>
                    <span class="ph-stat-label">مرتجعات المبيعات</span>
                    <div class="ph-stat-value-row">
                        <strong><span class="tyq-ltr-en">25,000</span> <small>ر.ي</small></strong>
                        <span class="ph-trend-up"><span class="tyq-ltr-en">6</span> فواتير مرتجعة من العملاء</span>
                    </div>
                </div>
                <span class="ph-stat-icon mint"><i class="bi bi-box-arrow-in-left"></i></span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="ph-surface-card ph-stat-card h-100">
                <div>
                    <span class="ph-stat-label">مرتجعات المشتريات</span>
                    <div class="ph-stat-value-row">
                        <strong><span class="tyq-ltr-en">18,500</span> <small>ر.ي</small></strong>
                        <span class="ph-trend-warn"><span class="tyq-ltr-en">3</span> إشعارات إرجاع للموردين</span>
                    </div>
                </div>
                <span class="ph-stat-icon navy"><i class="bi bi-box-arrow-right"></i></span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="ph-surface-card ph-stat-card h-100">
                <div>
                    <span class="ph-stat-label">أصناف معادة للمخزون</span>
                    <div class="ph-stat-value-row">
                        <strong><span class="tyq-ltr-en">34</span> <small>وحدة</small></strong>
                        <span class="ph-trend-muted">مرتجعات اليوم: <span class="tyq-ltr-en">7,200</span> ر.ي</span>
                    </div>
                </div>
                <span class="ph-stat-icon amber"><i class="bi bi-capsule"></i></span>
            </div>
        </div>
    </div>

    <!-- شريط البحث والفلاتر (مطابق لتنسيق pos.css) -->
    <div class="ph-surface-card">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label ph-pos-label">بحث برقم المرتجع أو الفاتورة أو الطرف</label>
                <div class="ph-pos-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" class="form-control ph-pos-input" placeholder="مثال: RT-104 أو INV-882 أو الشفاء...">
                </div>
            </div>

            <div class="col-6 col-md-3">
                <label class="form-label ph-pos-label">نوع المرتجع</label>
                <select class="form-select ph-pos-select fw-bold">
                    <option value="" selected>الكل</option>
                    <option value="sales">مرتجع مبيعات</option>
                    <option value="purchases">مرتجع مشتريات</option>
                </select>
            </div>

            <div class="col-6 col-md-3">
                <label class="form-label ph-pos-label">التاريخ</label>
                <input type="date" class="form-control ph-pos-input tyq-ltr-en" lang="en" dir="ltr" value="2026-12-07">
            </div>

            <div class="col-12 col-md-2">
                <button type="button" class="ph-action-tile primary w-100 justify-content-center">
                    <i class="bi bi-funnel"></i>
                    <span>تصفية</span>
                </button>
            </div>
        </div>
    </div>

    <!-- جدول المرتجعات (مطابق لتنسيق pos.css) -->
    <div class="ph-surface-card">
        <div class="ph-card-header">
            <div class="ph-card-title-group">
                <span class="ph-mini-badge"><i class="bi bi-table"></i></span>
                <div>
                    <h2>سجل عمليات المرتجعات</h2>
                    <p>يعرض آخر العمليات المسجلة</p>
                </div>
            </div>
            <span class="ph-period-badge tyq-ltr-en">3</span>
        </div>

        <div class="table-responsive">
            <table class="table ph-activity-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-start">رقم المرتجع</th>
                        <th class="text-start">النوع والمرجع</th>
                        <th class="text-start">العميل / المورد</th>
                        <th class="text-center">التاريخ والوقت</th>
                        <th class="text-center">الحالة</th>
                        <th class="text-center">الإجمالي</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-start fw-bold font-monospace">
                            <span class="tyq-ltr-en">#RT-104</span>
                        </td>
                        <td class="text-start">
                            <span class="ph-pill-tag success">مرتجع مبيعات</span>
                            <div class="small text-muted mt-1">فاتورة: <span class="tyq-ltr-en">#INV-882</span></div>
                        </td>
                        <td class="text-start">
                            <div class="fw-bold">أحمد محمد المنصور</div>
                            <small class="text-muted">السبب: خطأ في الجرعة الموصوفة</small>
                        </td>
                        <td class="text-center text-nowrap">
                            <div class="tyq-ltr-en fw-semibold">07/12/2026</div>
                            <small class="text-muted tyq-ltr-en">04:15 PM</small>
                        </td>
                        <td class="text-center">
                            <span class="ph-badge-status success">معتمد</span>
                        </td>
                        <td class="text-center fw-bold text-nowrap">
                            <span class="tyq-ltr-en">12,500 ر.ي</span>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex align-items-center gap-1">
                              <button type="button"
        class="ph-row-action view"
        title="عرض التفاصيل"
        data-bs-toggle="modal"
        data-bs-target="#showReturnInvoiceModal">
    <i class="bi bi-eye"></i>
</button>
                                <a href="{{route('pharmacy.returns.partials.print')}}" target="_blank" class="ph-row-action edit" title="طباعة سند المرتجع">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start fw-bold font-monospace">
                            <span class="tyq-ltr-en">#RT-103</span>
                        </td>
                        <td class="text-start">
                            <span class="ph-badge-status warning">مرتجع مشتريات</span>
                            <div class="small text-muted mt-1">توريد: <span class="tyq-ltr-en">#PO-305</span></div>
                        </td>
                        <td class="text-start">
                            <div class="fw-bold">مؤسسة الشفاء للأدوية</div>
                            <small class="text-muted">السبب: قرب انتهاء الصلاحية</small>
                        </td>
                        <td class="text-center text-nowrap">
                            <div class="tyq-ltr-en fw-semibold">06/12/2026</div>
                            <small class="text-muted tyq-ltr-en">01:40 PM</small>
                        </td>
                        <td class="text-center">
                            <span class="ph-badge-status warning">مخصوم من الذمم</span>
                        </td>
                        <td class="text-center fw-bold text-nowrap">
                            <span class="tyq-ltr-en">18,500 ر.ي</span>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex align-items-center gap-1">
                                <button type="button" class="ph-row-action view" title="عرض التفاصيل">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <a href="#" target="_blank" class="ph-row-action edit" title="طباعة سند المرتجع">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start fw-bold font-monospace">
                            <span class="tyq-ltr-en">#RT-102</span>
                        </td>
                        <td class="text-start">
                            <span class="ph-pill-tag success">مرتجع مبيعات</span>
                            <div class="small text-muted mt-1">فاتورة: <span class="tyq-ltr-en">#INV-879</span></div>
                        </td>
                        <td class="text-start">
                            <div class="fw-bold">عميل نقدي</div>
                            <small class="text-muted">السبب: عدم حاجة العميل للصنف</small>
                        </td>
                        <td class="text-center text-nowrap">
                            <div class="tyq-ltr-en fw-semibold">05/12/2026</div>
                            <small class="text-muted tyq-ltr-en">06:05 PM</small>
                        </td>
                        <td class="text-center">
                            <span class="ph-badge-status success">معتمد</span>
                        </td>
                        <td class="text-center fw-bold text-nowrap">
                            <span class="tyq-ltr-en">12,500 ر.ي</span>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex align-items-center gap-1">
                                <button type="button" class="ph-row-action view" title="عرض التفاصيل">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <a href="#" target="_blank" class="ph-row-action edit" title="طباعة سند المرتجع">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
@include('pharmacy.returns.partials.create')
@include('pharmacy.returns.partials.show')
