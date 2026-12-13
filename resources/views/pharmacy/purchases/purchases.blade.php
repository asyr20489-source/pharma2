@extends('layouts.pharmacy')
@section('title', 'المشتريات والتوريد')
@section('heading', 'المشتريات والتوريد')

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
                        <span class="ph-stat-label">إجمالي المشتريات</span>
                        <div class="ph-stat-value-row">
                            <strong>485,000 <small>ر.ي</small></strong>
                            <span class="ph-trend-up">14 عملية توريد</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon mint">
                        <i class="bi bi-truck"></i>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">توريد نقدي ومحافظ</span>
                        <div class="ph-stat-value-row">
                            <strong>260,000 <small>ر.ي</small></strong>
                            <span class="ph-trend-up">9 فواتير</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon teal">
                        <i class="bi bi-box-arrow-in-down"></i>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label"> مستحقة للموردين (آجل)</span>
                        <div class="ph-stat-value-row">
                            <strong>225,000 <small>ر.ي</small></strong>
                            <span class="ph-trend-warn">5 فواتير</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon navy">
                        <i class="bi bi-building-check"></i>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">مرتجعات المشتريات</span>
                        <div class="ph-stat-value-row">
                            <strong>18,500 <small>ر.ي</small></strong>
                            <span class="ph-trend-muted">2 عملية</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon amber">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </div>
                </article>
            </div>
        </section>

        <!-- 2. بطاقة سجل فواتير المشتريات والتوريد -->
        <section class="row g-3">
            <div class="col-12">
                <article class="ph-surface-card">
                    <div class="ph-card-header flex-wrap">
                        <div class="ph-card-title-group">
                            <span class="ph-mini-badge"><i class="bi bi-cart-check"></i></span>
                            <div>
                                <h2>سجل فواتير المشتريات والتوريد</h2>
                                <p>إدارة توريد الأدوية للمخزون، متابعة مستحقات الموردين، واستعراض أو إرجاع التوريدات</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="ph-period-badge">14 فاتورة</span>
                            <button type="button" class="tm-btn primary py-1 px-3" data-bs-toggle="modal"
                                data-bs-target="#createPurchaseInvoiceModal">
                                <i class="bi bi-plus-circle"></i>
                                <span>إدخال فاتورة شراء</span>
                            </button>
                        </div>
                    </div>

                    <!-- شريط البحث والفلترة -->
                    <div class="row g-2 mb-3">
                        <div class="col-12 col-md-5">
                            <div class="ph-pos-search-box">
                                <i class="bi bi-search"></i>
                                <input type="text" id="purchaseSearch" class="form-control ph-pos-input"
                                    placeholder="ابحث برقم فاتورة الشراء أو اسم المورد...">
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <select id="purchasePaymentFilter" class="form-select ph-pos-select" aria-label="طريقة الدفع">
                                <option value="all" selected>جميع طرق الدفع</option>
                                <option value="cash">نقدي</option>
                                <option value="credit">آجل</option>
                                <option value="wallet">محفظة إلكترونية</option>
                            </select>
                        </div>

                        <div class="col-6 col-md-2">
                            <select id="purchaseStatusFilter" class="form-select ph-pos-select" aria-label="حالة التوريد">
                                <option value="all" selected>جميع الحالات</option>
                                <option value="received">مستلمة بالكامل</option>
                                <option value="partial">متبقي للمورد</option>
                                <option value="returned">مرتجع جزئي</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-2">
                            <input type="date" id="purchaseDateFilter" class="form-control ph-pos-select"
                                value="2026-12-07" aria-label="تاريخ التوريد">
                        </div>
                    </div>

                    <!-- جدول المشتريات والتوريد -->
                    <div class="table-responsive">
                        <table class="table ph-activity-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>رقم الفاتورة</th>
                                    <th>التاريخ والوقت</th>
                                    <th>المورد</th>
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
                                    <td class="fw-bold font-monospace">#PO-308</td>
                                    <td class="text-nowrap" dir="ltr">
                                        <span class="d-block">07/12/2026</span>
                                        <small class="text-muted">11:20 AM</small>
                                    </td>
                                    <td>شركة الدواء اليمنية</td>
                                    <td><span class="ph-pill-tag success">نقدي</span></td>
                                    <td class="text-nowrap">145,000 ر.ي</td>
                                    <td class="text-nowrap">5,000 ر.ي</td>
                                    <td class="fw-bold text-nowrap">140,000 ر.ي</td>
                                    <td><span class="ph-badge-status success">مستلمة</span></td>
                                    <td class="text-center text-nowrap">
                                        <button type="button" class="ph-row-action view" title="عرض تفاصيل التوريد"
                                            data-bs-toggle="modal" data-bs-target="#showPurchaseInvoiceModal-308">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <a href="{{ route('pharmacy.purchases.partials.print', ['id' => 308]) }}"
                                            target="_blank" class="ph-row-action edit" title="طباعة">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                        <button type="button" class="ph-row-action delete" title="مرتجع توريد">
                                            <i class="bi bi-arrow-return-left"></i>
                                        </button>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="fw-bold font-monospace">#PO-307</td>
                                    <td class="text-nowrap" dir="ltr">
                                        <span class="d-block">07/12/2026</span>
                                        <small class="text-muted">09:45 AM</small>
                                    </td>
                                    <td>
                                        <span class="fw-bold d-block">مؤسسة الشفاء للأدوية</span>
                                        <small class="text-muted">متبقي للمورد: 85,000 ر.ي</small>
                                    </td>
                                    <td><span class="ph-badge-status warning">دفع آجل</span></td>
                                    <td class="text-nowrap">220,000 ر.ي</td>
                                    <td class="text-nowrap">0 ر.ي</td>
                                    <td class="fw-bold text-nowrap">220,000 ر.ي</td>
                                    <td><span class="ph-badge-status warning">آجل / متبقي</span></td>
                                    <td class="text-center text-nowrap">
                                        <button type="button" class="ph-row-action view" title="عرض تفاصيل التوريد"
                                            data-bs-toggle="modal" data-bs-target="#showPurchaseInvoiceModal-308">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <a href="{{ route('pharmacy.purchases.partials.print', ['id' => 307]) }}"
                                            target="_blank" class="ph-row-action edit" title="طباعة">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                        <button type="button" class="ph-row-action delete" title="مرتجع توريد">
                                            <i class="bi bi-arrow-return-left"></i>
                                        </button>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="fw-bold font-monospace">#PO-306</td>
                                    <td class="text-nowrap" dir="ltr">
                                        <span class="d-block">06/12/2026</span>
                                        <small class="text-muted">04:10 PM</small>
                                    </td>
                                    <td>مستودع النجمة الطبية</td>
                                    <td><span class="ph-pill-tag success">محفظة إلكترونية</span></td>
                                    <td class="text-nowrap">128,000 ر.ي</td>
                                    <td class="text-nowrap">3,000 ر.ي</td>
                                    <td class="fw-bold text-nowrap">125,000 ر.ي</td>
                                    <td><span class="ph-badge-status success">مستلمة</span></td>
                                    <td class="text-center text-nowrap">
                                        <button type="button" class="ph-row-action view" title="عرض تفاصيل التوريد"
                                            data-bs-toggle="modal" data-bs-target="#showPurchaseInvoiceModal-308">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <a href="{{ route('pharmacy.purchases.partials.print', ['id' => 306]) }}"
                                            target="_blank" class="ph-row-action edit" title="طباعة">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                        <button type="button" class="ph-row-action delete" title="مرتجع توريد">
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

@include('pharmacy.purchases.partials.show')
@include('pharmacy.purchases.partials.create')
