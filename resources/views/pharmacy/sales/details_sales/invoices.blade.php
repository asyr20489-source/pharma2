@extends('layouts.pharmacy')
@section('title', 'فواتير المبيعات')
@section('heading', 'فواتير المبيعات')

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
                        <span class="ph-stat-label">إجمالي فواتير اليوم</span>
                        <div class="ph-stat-value-row">
                            <strong>٢١٩,٩٠٠ <small>ر.ي</small></strong>
                            <span class="ph-trend-up">٢٩ فاتورة</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon mint">
                        <i class="bi bi-receipt"></i>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">فواتير نقدية ومحافظ</span>
                        <div class="ph-stat-value-row">
                            <strong>١٨٥,٤٠٠ <small>ر.ي</small></strong>
                            <span class="ph-trend-up">٢٦ فاتورة</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon teal">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">فواتير آجلة</span>
                        <div class="ph-stat-value-row">
                            <strong>٣٤,٥٠٠ <small>ر.ي</small></strong>
                            <span class="ph-trend-warn">٣ فواتير</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon navy">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">مرتجعات الفواتير</span>
                        <div class="ph-stat-value-row">
                            <strong>٥,٠٠٠ <small>ر.ي</small></strong>
                            <span class="ph-trend-muted">٢ عملية</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon amber">
                        <i class="bi bi-arrow-return-left"></i>
                    </div>
                </article>
            </div>
        </section>

        <!-- 2. بطاقة سجل فواتير المبيعات -->
        <section class="row g-3">
            <div class="col-12">
                <article class="ph-surface-card">
                    <div class="ph-card-header flex-wrap">
                        <div class="ph-card-title-group">
                            <span class="ph-mini-badge"><i class="bi bi-receipt-cutoff"></i></span>
                            <div>
                                <h2>سجل فواتير المبيعات</h2>
                                <p>استعراض الفواتير الصادرة، متابعة المدفوعات والآجل، وطباعة أو إرجاع الأصناف</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="ph-period-badge">٢٩ فاتورة</span>
                            <a href="{{ route('pharmacy.sales.pos') }}" class="tm-btn primary py-1 px-3">
                                <i class="bi bi-plus-circle"></i>
                                <span>فاتورة جديدة (POS)</span>
                            </a>
                        </div>
                    </div>

                    <!-- شريط البحث والفلترة -->
                    <div class="row g-2 mb-3">
                        <div class="col-12 col-md-5">
                            <div class="ph-pos-search-box">
                                <i class="bi bi-search"></i>
                                <input type="text"
                                       id="salesInvoiceSearch"
                                       class="form-control ph-pos-input"
                                       placeholder="ابحث برقم الفاتورة أو اسم العميل...">
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <select id="salesPaymentFilter" class="form-select ph-pos-select" aria-label="طريقة الدفع">
                                <option value="all" selected>جميع طرق الدفع</option>
                                <option value="cash">نقدي</option>
                                <option value="credit">آجل</option>
                                <option value="wallet">محفظة إلكترونية</option>
                            </select>
                        </div>

                        <div class="col-6 col-md-2">
                            <select id="salesStatusFilter" class="form-select ph-pos-select" aria-label="حالة الفاتورة">
                                <option value="all" selected>جميع الحالات</option>
                                <option value="paid">مدفوعة</option>
                                <option value="partial">آجل / متبقي</option>
                                <option value="returned">مرتجع جزئي</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-2">
                            <input type="date"
                                   id="salesDateFilter"
                                   class="form-control ph-pos-select"
                                   value="2026-12-07"
                                   aria-label="تاريخ الفاتورة">
                        </div>
                    </div>

           <!-- جدول فواتير المبيعات -->
<div class="table-responsive">
    <table class="table ph-activity-table align-middle mb-0">
        <thead>
            <tr>
                <th>رقم الفاتورة</th>
                <th>التاريخ والوقت</th>
                <th>العميل</th>
                <th>طريقة الدفع</th>
                <th>الإجمالي قبل الخصم</th>
                <th>الخصم</th>
                <th>الصافي</th>
                <th>الحالة</th>
                <th class="text-center">الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="fw-bold font-monospace">#INV-1042</td>
                <td class="text-nowrap" dir="ltr">
                    <span class="d-block">07/12/2026</span>
                    <small class="text-muted">02:15 PM</small>
                </td>
                <td>عميل نقدي</td>
                <td><span class="ph-pill-tag success">نقدي</span></td>
                <td class="text-nowrap">8,900 ر.ي</td>
                <td class="text-nowrap">200 ر.ي</td>
                <td class="fw-bold text-nowrap">8,700 ر.ي</td>
                <td><span class="ph-badge-status success">مدفوعة</span></td>
                <td class="text-center text-nowrap">
                  <button type="button"
        class="ph-row-action view"
        title="عرض الفاتورة"
        data-bs-toggle="modal"
        data-bs-target="#showSalesInvoiceModal-1042">
    <i class="bi bi-eye"></i>
</button>
<a href="{{ route('pharmacy.sales.details_sales.partials.print') }}" target="_blank" class="ph-row-action edit" title="طباعة">
    <i class="bi bi-printer"></i>
</a>
                    <button type="button" class="ph-row-action delete" title="مرتجع">
                        <i class="bi bi-arrow-return-left"></i>
                    </button>
                </td>
            </tr>

            <tr>
                <td class="fw-bold font-monospace">#INV-1041</td>
                <td class="text-nowrap" dir="ltr">
                    <span class="d-block">07/12/2026</span>
                    <small class="text-muted">01:40 PM</small>
                </td>
                <td>
                    <span class="fw-bold d-block">سارة أحمد</span>
                </td>
                <td><span class="ph-badge-status warning">دفع آجل</span></td>
                <td class="text-nowrap">8,700 ر.ي</td>
                <td class="text-nowrap">0 ر.ي</td>
                <td class="fw-bold text-nowrap">8,700 ر.ي</td>
                <td><span class="ph-badge-status warning">آجل / متبقي</span></td>
                <td class="text-center text-nowrap">
                   <button type="button"
        class="ph-row-action view"
        title="عرض الفاتورة"
        data-bs-toggle="modal"
        data-bs-target="#showSalesInvoiceModal-1042">
    <i class="bi bi-eye"></i>
</button>
                    <button type="button" class="ph-row-action edit" title="طباعة">
                        <i class="bi bi-printer"></i>
                    </button>
                    <button type="button" class="ph-row-action delete" title="مرتجع" >
                        <i class="bi bi-arrow-return-left"></i>
                    </button>
                </td>
            </tr>

            <tr>
                <td class="fw-bold font-monospace">#INV-1040</td>
                <td class="text-nowrap" dir="ltr">
                    <span class="d-block">07/12/2026</span>
                    <small class="text-muted">12:55 PM</small>
                </td>
                <td>عميل نقدي</td>
                <td><span class="ph-pill-tag success">محفظة إلكترونية</span></td>
                <td class="text-nowrap">12,500 ر.ي</td>
                <td class="text-nowrap">500 ر.ي</td>
                <td class="fw-bold text-nowrap">12,000 ر.ي</td>
                <td><span class="ph-badge-status success">مدفوعة</span></td>
                <td class="text-center text-nowrap">
                   <button type="button"
        class="ph-row-action view"
        title="عرض الفاتورة"
        data-bs-toggle="modal"
        data-bs-target="#showSalesInvoiceModal-1042">
    <i class="bi bi-eye"></i>
</button>
                    <button type="button" class="ph-row-action edit" title="طباعة">
                        <i class="bi bi-printer"></i>
                    </button>
                    <button type="button" class="ph-row-action delete" title="مرتجع">
                        <i class="bi bi-arrow-return-left"></i>
                    </button>
                </td>
            </tr>
        </tbody>
    </table>
</div>
                </article>
            </div>
        </section>

    </div>
@endsection

@include('pharmacy.sales.details_sales.partials.show')