@extends('layouts.pharmacy')

@section('title', 'إدارة العملاء | منصة ترياق')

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
            <span class="ph-mini-badge"><i class="bi bi-people"></i></span>
            <div>
                <h2 class="mb-0">إدارة العملاء</h2>
                <p class="mb-0">متابعة الأرصدة الآجلة المستحقة على العملاء وتحصيل الدفعات</p>
            </div>
        </div>

        <button type="button" class="ph-action-tile primary" data-bs-toggle="modal" data-bs-target="#createCustomerModal">
            <i class="bi bi-person-plus"></i>
            <span>إضافة عميل جديد</span>
        </button>
    </div>

    <!-- بطاقات الإحصائيات الخاصة بالعملاء الآجلين والتحصيل -->
    <div class="row g-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="ph-surface-card ph-stat-card h-100">
                <div>
                    <span class="ph-stat-label">إجمالي الرصيد الآجل</span>
                    <div class="ph-stat-value-row">
                        <strong><span class="tyq-ltr-en">148,500</span> <small>ر.ي</small></strong>
                        <span class="ph-trend-warn">مستحق على العملاء</span>
                    </div>
                </div>
                <span class="ph-stat-icon amber"><i class="bi bi-wallet2"></i></span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="ph-surface-card ph-stat-card h-100">
                <div>
                    <span class="ph-stat-label">عدد العملاء الآجلين</span>
                    <div class="ph-stat-value-row">
                        <strong><span class="tyq-ltr-en">14</span> <small>عميل</small></strong>
                        <span class="ph-trend-muted">أصحاب حسابات آجلة</span>
                    </div>
                </div>
                <span class="ph-stat-icon teal"><i class="bi bi-person-lines-fill"></i></span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="ph-surface-card ph-stat-card h-100">
                <div>
                    <span class="ph-stat-label">المحصّل اليوم من الدفعات</span>
                    <div class="ph-stat-value-row">
                        <strong><span class="tyq-ltr-en">28,000</span> <small>ر.ي</small></strong>
                        <span class="ph-trend-up"><span class="tyq-ltr-en">3</span> دفعات محصّلة</span>
                    </div>
                </div>
                <span class="ph-stat-icon mint"><i class="bi bi-cash-coin"></i></span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="ph-surface-card ph-stat-card h-100">
                <div>
                    <span class="ph-stat-label">عملاء عليهم رصيد حالياً</span>
                    <div class="ph-stat-value-row">
                        <strong><span class="tyq-ltr-en">9</span> <small>عملاء</small></strong>
                        <span class="ph-trend-muted">بانتظار السداد أو التحصيل</span>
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
                <label class="form-label ph-pos-label">بحث باسم العميل أو رقم الهاتف</label>
                <div class="ph-pos-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" class="form-control ph-pos-input" placeholder="مثال: أحمد محمد المنصور أو 777123456...">
                </div>
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label ph-pos-label">حالة الرصيد الآجل</label>
                <select class="form-select ph-pos-select fw-bold">
                    <option value="" selected>الكل</option>
                    <option value="has_balance">عليه رصيد آجل</option>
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

    <!-- جدول العملاء -->
    <div class="ph-surface-card">
        <div class="ph-card-header">
            <div class="ph-card-title-group">
                <span class="ph-mini-badge"><i class="bi bi-person-lines-fill"></i></span>
                <div>
                    <h2>قائمة العملاء</h2>
                    <p>اسم العميل، رقم الهاتف، الرصيد الآجل المستحق، عرض الفواتير وتحصيل الدفعات</p>
                </div>
            </div>
            <span class="ph-period-badge tyq-ltr-en">3</span>
        </div>

        <div class="table-responsive">
            <table class="table ph-activity-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-start">اسم العميل</th>
                        <th class="text-center">رقم الهاتف</th>
                        <th class="text-center">الرصيد الآجل</th>
                        <th class="text-center">الإجراء</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-start fw-bold">أحمد محمد المنصور</td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en">+967-777-123-456</span>
                        </td>
                        <td class="text-center fw-bold text-nowrap">
                            <span class="tyq-ltr-en">54,500 ر.ي</span>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button"
                                        class="ph-row-action view"
                                        title="عرض فواتير العميل"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewCustomerInvoicesModal">
                                    <i class="bi bi-eye"></i>
                                </button>

                                <button type="button"
                                        class="ph-action-tile primary py-1 px-2 d-inline-flex"
                                        data-bs-toggle="modal"
                                        data-bs-target="#collectPaymentModal">
                                    <i class="bi bi-cash-coin"></i>
                                    <span>تحصيل دفعة</span>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start fw-bold">سالم عبدالله الكميم</td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en">+967-733-987-654</span>
                        </td>
                        <td class="text-center fw-bold text-nowrap">
                            <span class="tyq-ltr-en">54,000 ر.ي</span>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button"
                                        class="ph-row-action view"
                                        title="عرض فواتير العميل"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewCustomerInvoicesModal">
                                    <i class="bi bi-eye"></i>
                                </button>

                                <button type="button"
                                        class="ph-action-tile primary py-1 px-2 d-inline-flex"
                                        data-bs-toggle="modal"
                                        data-bs-target="#collectPaymentModal">
                                    <i class="bi bi-cash-coin"></i>
                                    <span>تحصيل دفعة</span>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start fw-bold">هدى علي الشامي</td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en">+967-711-445-890</span>
                        </td>
                        <td class="text-center fw-bold text-nowrap">
                            <span class="tyq-ltr-en">0 ر.ي</span>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button"
                                        class="ph-row-action view"
                                        title="عرض فواتير العميل"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewCustomerInvoicesModal">
                                    <i class="bi bi-eye"></i>
                                </button>

                                <button type="button"
                                        class="ph-action-tile py-1 px-2 d-inline-flex"
                                        data-bs-toggle="modal"
                                        data-bs-target="#collectPaymentModal">
                                    <i class="bi bi-cash-coin"></i>
                                    <span>تحصيل دفعة</span>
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

@include('pharmacy.customers.partials.create')
@include('pharmacy.customers.partials.payment')
@include('pharmacy.customers.partials.invoices')