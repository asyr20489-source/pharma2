@extends('layouts.pharmacy')

@section('title', 'إدارة الموردين | منصة ترياق')

@push('styles')
    @vite(['resources/css/pharmacy/pos.css'])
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

    <!-- ترويسة الصفحة -->
    <div class="ph-surface-card d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="ph-card-title-group mb-0">
            <span class="ph-mini-badge"><i class="bi bi-truck"></i></span>
            <div>
                <h2 class="mb-0">إدارة الموردين</h2>
                <p class="mb-0">متابعة بيانات الموردين، الأرصدة المستحقة لهم، وسداد الدفعات</p>
            </div>
        </div>

        <button type="button" class="ph-action-tile primary" data-bs-toggle="modal" data-bs-target="#createSupplierModal">
            <i class="bi bi-plus-circle"></i>
            <span>إضافة مورد جديد</span>
        </button>
    </div>

    <!-- بطاقات الإحصائيات الخاصة بالموردين -->
    <div class="row g-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="ph-surface-card ph-stat-card h-100">
                <div>
                    <span class="ph-stat-label">إجمالي الرصيد المستحق للموردين</span>
                    <div class="ph-stat-value-row">
                        <strong><span class="tyq-ltr-en">620,000</span> <small>ر.ي</small></strong>
                        <span class="ph-trend-warn">مستحق السداد</span>
                    </div>
                </div>
                <span class="ph-stat-icon amber"><i class="bi bi-wallet2"></i></span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="ph-surface-card ph-stat-card h-100">
                <div>
                    <span class="ph-stat-label">عدد الموردين المسجلين</span>
                    <div class="ph-stat-value-row">
                        <strong><span class="tyq-ltr-en">6</span> <small>موردين</small></strong>
                        <span class="ph-trend-muted">شركات ومؤسسات توريد</span>
                    </div>
                </div>
                <span class="ph-stat-icon teal"><i class="bi bi-building"></i></span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="ph-surface-card ph-stat-card h-100">
                <div>
                    <span class="ph-stat-label">المدفوع للموردين اليوم</span>
                    <div class="ph-stat-value-row">
                        <strong><span class="tyq-ltr-en">95,000</span> <small>ر.ي</small></strong>
                        <span class="ph-trend-up"><span class="tyq-ltr-en">2</span> دفعة مسددة</span>
                    </div>
                </div>
                <span class="ph-stat-icon mint"><i class="bi bi-cash-stack"></i></span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="ph-surface-card ph-stat-card h-100">
                <div>
                    <span class="ph-stat-label">موردون عليهم رصيد مستحق</span>
                    <div class="ph-stat-value-row">
                        <strong><span class="tyq-ltr-en">4</span> <small>موردين</small></strong>
                        <span class="ph-trend-muted">بانتظار جدولة أو سداد</span>
                    </div>
                </div>
                <span class="ph-stat-icon navy"><i class="bi bi-receipt-cutoff"></i></span>
            </div>
        </div>
    </div>

    <!-- شريط البحث والتصفية -->
    <div class="ph-surface-card">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-6">
                <label class="form-label ph-pos-label">بحث باسم المورد أو الهاتف أو البريد الإلكتروني</label>
                <div class="ph-pos-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" class="form-control ph-pos-input" placeholder="مثال: مؤسسة الشفاء أو +967-1-512-300...">
                </div>
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label ph-pos-label">حالة الرصيد المستحق</label>
                <select class="form-select ph-pos-select fw-bold">
                    <option value="" selected>الكل</option>
                    <option value="has_balance">عليه رصيد مستحق</option>
                    <option value="zero_balance">رصيده صفر</option>
                </select>
            </div>

            <div class="col-12 col-md-2">
                <button type="button" class="ph-action-tile primary w-100 justify-content-center">
                    <i class="bi bi-funnel"></i>
                    <span>تصفية</span>
                </button>
            </div>
        </div>
    </div>

    <!-- جدول الموردين -->
    <div class="ph-surface-card">
        <div class="ph-card-header">
            <div class="ph-card-title-group">
                <span class="ph-mini-badge"><i class="bi bi-truck"></i></span>
                <div>
                    <h2>قائمة الموردين</h2>
                    <p>بيانات التواصل، العنوان، الرصيد المستحق للمورد، عرض الفواتير وسداد الدفعات</p>
                </div>
            </div>
            <span class="ph-period-badge tyq-ltr-en">3</span>
        </div>

        <div class="table-responsive">
            <table class="table ph-activity-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-start">اسم المورد</th>
                        <th class="text-center">الهاتف والبريد الإلكتروني</th>
                        <th class="text-start">العنوان</th>
                        <th class="text-center">الرصيد المستحق للمورد</th>
                        <th class="text-start">ملاحظة</th>
                        <th class="text-center">الإجراء</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-start fw-bold">مؤسسة الشفاء للأدوية</td>
                        <td class="text-center">
                            <div class="tyq-ltr-en fw-semibold">+967-1-512-300</div>
                            <small class="text-muted tyq-ltr-en d-block">sales@alshifa-pharma.ye</small>
                        </td>
                        <td class="text-start">صنعاء — شارع الزبيري</td>
                        <td class="text-center fw-bold text-nowrap">
                            <span class="tyq-ltr-en">395,000 ر.ي</span>
                        </td>
                        <td class="text-start">
                            <small class="text-muted">توريد أسبوعي للأدوية العامة</small>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button"
                                        class="ph-row-action view"
                                        title="عرض فواتير المورد"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewSupplierInvoicesModal">
                                    <i class="bi bi-eye"></i>
                                </button>

                                <button type="button"
                                        class="ph-action-tile primary py-1 px-2 d-inline-flex"
                                        data-bs-toggle="modal"
                                        data-bs-target="#paySupplierModal">
                                    <i class="bi bi-wallet2"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start fw-bold">شركة الدواء الحديث للتجارة</td>
                        <td class="text-center">
                            <div class="tyq-ltr-en fw-semibold">+967-1-448-910</div>
                            <small class="text-muted tyq-ltr-en d-block">info@modern-med.ye</small>
                        </td>
                        <td class="text-start">صنعاء — شارع الستين</td>
                        <td class="text-center fw-bold text-nowrap">
                            <span class="tyq-ltr-en">225,000 ر.ي</span>
                        </td>
                        <td class="text-start">
                            <small class="text-muted">تستحق الدفعة القادمة خلال أسبوع</small>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button"
                                        class="ph-row-action view"
                                        title="عرض فواتير المورد"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewSupplierInvoicesModal">
                                    <i class="bi bi-eye"></i>
                                </button>

                                <button type="button"
                                        class="ph-action-tile primary py-1 px-2 d-inline-flex"
                                        data-bs-toggle="modal"
                                        data-bs-target="#paySupplierModal">
                                    <i class="bi bi-wallet2"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start fw-bold">مخازن اليمن للمستلزمات الطبية</td>
                        <td class="text-center">
                            <div class="tyq-ltr-en fw-semibold">+967-1-209-740</div>
                            <small class="text-muted tyq-ltr-en d-block">orders@yemen-supplies.ye</small>
                        </td>
                        <td class="text-start">صنعاء — شارع القيادة</td>
                        <td class="text-center fw-bold text-nowrap">
                            <span class="tyq-ltr-en">0 ر.ي</span>
                        </td>
                        <td class="text-start">
                            <small class="text-muted">تمت تسوية جميع الفواتير السابقة</small>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button"
                                        class="ph-row-action view"
                                        title="عرض فواتير المورد"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewSupplierInvoicesModal">
                                    <i class="bi bi-eye"></i>
                                </button>

                                <button type="button"
                                        class="ph-action-tile py-1 px-2 d-inline-flex"
                                        data-bs-toggle="modal"
                                        data-bs-target="#paySupplierModal">
                                    <i class="bi bi-wallet2"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@include('pharmacy.suppliers.partials.add')
@include('pharmacy.suppliers.partials.payment')
@include('pharmacy.suppliers.partials.invoices')