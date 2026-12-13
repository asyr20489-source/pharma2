@extends('layouts.pharmacy')

@section('title', 'حركة الصندوق | منصة ترياق')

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
            <span class="ph-mini-badge"><i class="bi bi-cash-stack"></i></span>
            <div>
                <h2 class="mb-0">حركة الصندوق</h2>
                <p class="mb-0">متابعة الرصيد النقدي الحالي، المقبوضات، المدفوعات، والمصروفات اليومية</p>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" class="ph-action-tile" data-bs-toggle="modal" data-bs-target="#cashExpenseModal">
                <i class="bi bi-dash-circle"></i>
                <span>سحب / مصروف</span>
            </button>
            <button type="button" class="ph-action-tile primary" data-bs-toggle="modal" data-bs-target="#cashDepositModal">
                <i class="bi bi-plus-circle"></i>
                <span>إيداع نقدي</span>
            </button>
        </div>
    </div>

    <!-- بطاقات الإحصائيات الخاصة بالصندوق -->
    <div class="row g-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="ph-surface-card ph-stat-card h-100">
                <div>
                    <span class="ph-stat-label">الرصيد الحالي في الصندوق</span>
                    <div class="ph-stat-value-row">
                        <strong><span class="tyq-ltr-en">234,500</span> <small>ر.ي</small></strong>
                        <span class="ph-trend-up">متاح للوردية الحالية</span>
                    </div>
                </div>
                <span class="ph-stat-icon mint"><i class="bi bi-safe"></i></span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="ph-surface-card ph-stat-card h-100">
                <div>
                    <span class="ph-stat-label">إجمالي المقبوضات اليوم</span>
                    <div class="ph-stat-value-row">
                        <strong><span class="tyq-ltr-en">354,500</span> <small>ر.ي</small></strong>
                        <span class="ph-trend-up">مبيعات وتحصيلات عملاء</span>
                    </div>
                </div>
                <span class="ph-stat-icon teal"><i class="bi bi-arrow-down-left-circle"></i></span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="ph-surface-card ph-stat-card h-100">
                <div>
                    <span class="ph-stat-label">إجمالي المدفوعات اليوم</span>
                    <div class="ph-stat-value-row">
                        <strong><span class="tyq-ltr-en">120,000</span> <small>ر.ي</small></strong>
                        <span class="ph-trend-warn">موردون ومصروفات</span>
                    </div>
                </div>
                <span class="ph-stat-icon amber"><i class="bi bi-arrow-up-right-circle"></i></span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="ph-surface-card ph-stat-card h-100">
                <div>
                    <span class="ph-stat-label">عدد حركات اليوم</span>
                    <div class="ph-stat-value-row">
                        <strong><span class="tyq-ltr-en">18</span> <small>حركة</small></strong>
                        <span class="ph-trend-muted">ضمن الوردية <span class="tyq-ltr-en">#SH-042</span></span>
                    </div>
                </div>
                <span class="ph-stat-icon navy"><i class="bi bi-list-ul"></i></span>
            </div>
        </div>
    </div>

    <!-- شريط البحث والتصفية -->
    <div class="ph-surface-card">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label class="form-label ph-pos-label">بحث برقم الحركة أو البيان أو المرجع</label>
                <div class="ph-pos-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" class="form-control ph-pos-input" placeholder="مثال: CS-108 أو تحصيل أحمد المنصور...">
                </div>
            </div>

            <div class="col-6 col-md-3">
                <label class="form-label ph-pos-label">نوع الحركة</label>
                <select class="form-select ph-pos-select fw-bold">
                    <option value="" selected>الكل</option>
                    <option value="in">مقبوضات (وارد)</option>
                    <option value="out">مدفوعات / مصروفات (صادر)</option>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label ph-pos-label">التاريخ</label>
                <input type="date" class="form-control ph-pos-input tyq-ltr-en" lang="en" dir="ltr" value="2026-12-08">
            </div>

            <div class="col-12 col-md-2">
                <button type="button" class="ph-action-tile primary w-100 justify-content-center">
                    <i class="bi bi-funnel"></i>
                    <span>تصفية</span>
                </button>
            </div>
        </div>
    </div>

    <!-- جدول حركات الصندوق -->
    <div class="ph-surface-card">
        <div class="ph-card-header">
            <div class="ph-card-title-group">
                <span class="ph-mini-badge"><i class="bi bi-clock-history"></i></span>
                <div>
                    <h2>سجل حركات الصندوق</h2>
                    <p>تفاصيل العمليات النقدية الواردة والصادرة والملاحظات والرصيد التراكمي</p>
                </div>
            </div>
            <span class="ph-period-badge tyq-ltr-en">3</span>
        </div>

        <div class="table-responsive">
            <table class="table ph-activity-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-start">البيان والمرجع</th>
                        <th class="text-center">النوع</th>
                        <th class="text-center">الوقت</th>
                        <th class="text-center">المبلغ</th>
                        <th class="text-center">الرصيد بعد الحركة</th>
                        <th class="text-start">ملاحظة</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-start">
                            <div class="fw-bold">تحصيل دفعة من العميل — أحمد محمد المنصور</div>
                            <small class="text-muted font-monospace tyq-ltr-en">#CS-108 • #SH-042</small>
                        </td>
                        <td class="text-center">
                            <span class="ph-badge-status success">وارد</span>
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en">04:15 PM</span>
                        </td>
                        <td class="text-center fw-bold text-nowrap">
                            <span class="tyq-ltr-en">+20,000 ر.ي</span>
                        </td>
                        <td class="text-center fw-bold text-nowrap">
                            <span class="tyq-ltr-en">234,500 ر.ي</span>
                        </td>
                        <td class="text-start">
                            <small class="text-muted">سداد جزئي من فاتورة بيع آجلة</small>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start">
                            <div class="fw-bold">مصروف تشغيل — فاتورة كهرباء ومياه</div>
                            <small class="text-muted font-monospace tyq-ltr-en">#CS-107 • #SH-042</small>
                        </td>
                        <td class="text-center">
                            <span class="ph-badge-status danger">صادر</span>
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en">03:10 PM</span>
                        </td>
                        <td class="text-center fw-bold text-nowrap">
                            <span class="tyq-ltr-en">-15,000 ر.ي</span>
                        </td>
                        <td class="text-center fw-bold text-nowrap">
                            <span class="tyq-ltr-en">214,500 ر.ي</span>
                        </td>
                        <td class="text-start">
                            <small class="text-muted">سداد رسوم شهرية للصيدلية</small>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start">
                            <div class="fw-bold">سداد دفعة للمورد — مؤسسة الشفاء للأدوية</div>
                            <small class="text-muted font-monospace tyq-ltr-en">#CS-106 • #SH-042</small>
                        </td>
                        <td class="text-center">
                            <span class="ph-badge-status warning">صادر</span>
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en">02:35 PM</span>
                        </td>
                        <td class="text-center fw-bold text-nowrap">
                            <span class="tyq-ltr-en">-105,000 ر.ي</span>
                        </td>
                        <td class="text-center fw-bold text-nowrap">
                            <span class="tyq-ltr-en">229,500 ر.ي</span>
                        </td>
                        <td class="text-start">
                            <small class="text-muted">دفعة من توريد الأدوية الأسبوعي</small>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
@include('pharmacy.cashbox.partials.cashDeposit')
@include('pharmacy.cashbox.partials.cashExpense')