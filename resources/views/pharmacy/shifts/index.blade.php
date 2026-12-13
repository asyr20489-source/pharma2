@extends('layouts.pharmacy')

@section('title', 'إدارة الورديات | منصة ترياق')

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
            <span class="ph-mini-badge"><i class="bi bi-clock-history"></i></span>
            <div>
                <h2 class="mb-0">إدارة الورديات</h2>
                <p class="mb-0">فتح ورديات العمل، متابعة الرصيد الافتتاحي والمبيعات، وإغلاق ومطابقة الصندوق</p>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" class="ph-action-tile" data-bs-toggle="modal" data-bs-target="#closeShiftModal">
                <i class="bi bi-lock"></i>
                <span>إغلاق الوردية الحالية</span>
            </button>
            <button type="button" class="ph-action-tile primary" data-bs-toggle="modal" data-bs-target="#openShiftModal">
                <i class="bi bi-door-open"></i>
                <span>فتح وردية جديدة</span>
            </button>
        </div>
    </div>

    <!-- بطاقات الإحصائيات الخاصة بالورديات -->
    <div class="row g-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="ph-surface-card ph-stat-card h-100">
                <div>
                    <span class="ph-stat-label">الوردية النشطة حالياً</span>
                    <div class="ph-stat-value-row">
                        <strong><span class="tyq-ltr-en">#SH-042</span></strong>
                        <span class="ph-trend-up">مفتوحة • د. عبدالرحمن</span>
                    </div>
                </div>
                <span class="ph-stat-icon mint"><i class="bi bi-unlock"></i></span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="ph-surface-card ph-stat-card h-100">
                <div>
                    <span class="ph-stat-label">رصيد بداية الوردية</span>
                    <div class="ph-stat-value-row">
                        <strong><span class="tyq-ltr-en">50,000</span> <small>ر.ي</small></strong>
                        <span class="ph-trend-muted">عهدة افتتاح الصندوق</span>
                    </div>
                </div>
                <span class="ph-stat-icon teal"><i class="bi bi-safe"></i></span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="ph-surface-card ph-stat-card h-100">
                <div>
                    <span class="ph-stat-label">مبيعات الوردية الحالية</span>
                    <div class="ph-stat-value-row">
                        <strong><span class="tyq-ltr-en">184,500</span> <small>ر.ي</small></strong>
                        <span class="ph-trend-up"><span class="tyq-ltr-en">29</span> فاتورة بيع</span>
                    </div>
                </div>
                <span class="ph-stat-icon navy"><i class="bi bi-cash-coin"></i></span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="ph-surface-card ph-stat-card h-100">
                <div>
                    <span class="ph-stat-label">ورديات اليوم المغلقة</span>
                    <div class="ph-stat-value-row">
                        <strong><span class="tyq-ltr-en">1</span> <small>وردية</small></strong>
                        <span class="ph-trend-muted">مطابقة بدون عجز</span>
                    </div>
                </div>
                <span class="ph-stat-icon amber"><i class="bi bi-check2-circle"></i></span>
            </div>
        </div>
    </div>

    <!-- شريط البحث والتصفية -->
    <div class="ph-surface-card">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label class="form-label ph-pos-label">بحث برقم الوردية أو اسم الموظف</label>
                <div class="ph-pos-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" class="form-control ph-pos-input" placeholder="مثال: SH-042 أو د. عبدالرحمن صالح...">
                </div>
            </div>

            <div class="col-6 col-md-3">
                <label class="form-label ph-pos-label">حالة الوردية</label>
                <select class="form-select ph-pos-select fw-bold">
                    <option value="" selected>الكل</option>
                    <option value="open">مفتوحة</option>
                    <option value="closed">مغلقة</option>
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

    <!-- جدول سجل الورديات -->
    <div class="ph-surface-card">
        <div class="ph-card-header">
            <div class="ph-card-title-group">
                <span class="ph-mini-badge"><i class="bi bi-list-check"></i></span>
                <div>
                    <h2>سجل الورديات</h2>
                    <p>متابعة مواعيد الفتح والإغلاق، الأرصدة الافتتاحية والفعلية، وحالة المطابقة</p>
                </div>
            </div>
            <span class="ph-period-badge tyq-ltr-en">3</span>
        </div>

        <div class="table-responsive">
            <table class="table ph-activity-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-start">الوردية والموظف</th>
                        <th class="text-center">الفتح والإغلاق</th>
                        <th class="text-center">الرصيد الافتتاحي</th>
                        <th class="text-center">المبيعات / الصافي</th>
                        <th class="text-center">الرصيد الفعلي</th>
                        <th class="text-center">الحالة</th>
                        <th class="text-center">الإجراء</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-start">
                            <div class="fw-bold font-monospace tyq-ltr-en">#SH-042</div>
                            <small class="text-muted">د. عبدالرحمن صالح • وردية مسائية</small>
                        </td>
                        <td class="text-center">
                            <div class="tyq-ltr-en small fw-semibold">02:00 PM</div>
                            <small class="text-muted">مستمرة حتى الآن</small>
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en">50,000 ر.ي</span>
                        </td>
                        <td class="text-center fw-bold text-nowrap">
                            <span class="tyq-ltr-en">184,500 ر.ي</span>
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en">234,500 ر.ي</span>
                        </td>
                        <td class="text-center">
                            <span class="ph-badge-status success">مفتوحة</span>
                        </td>
                        <td class="text-center">
                            <button type="button"
                                    class="ph-action-tile primary py-1 px-2 d-inline-flex"
                                    data-bs-toggle="modal"
                                    data-bs-target="#closeShiftModal">
                                <i class="bi bi-lock"></i>
                                <span>إغلاق</span>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start">
                            <div class="fw-bold font-monospace tyq-ltr-en">#SH-041</div>
                            <small class="text-muted">أ. سارة الحمادي • وردية صباحية</small>
                        </td>
                        <td class="text-center">
                            <div class="tyq-ltr-en small fw-semibold">08:00 AM — 02:00 PM</div>
                            <small class="text-muted tyq-ltr-en">2026-12-08</small>
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en">50,000 ر.ي</span>
                        </td>
                        <td class="text-center fw-bold text-nowrap">
                            <span class="tyq-ltr-en">142,000 ر.ي</span>
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en">192,000 ر.ي</span>
                        </td>
                        <td class="text-center">
                            <span class="ph-badge-status info">مغلقة • مطابق</span>
                        </td>
                        <td class="text-center">
                           <button type="button"
        class="ph-row-action view"
        title="تفاصيل الوردية"
        data-bs-toggle="modal"
        data-bs-target="#viewShiftModal">
    <i class="bi bi-eye"></i>
</button>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start">
                            <div class="fw-bold font-monospace tyq-ltr-en">#SH-040</div>
                            <small class="text-muted">د. عبدالرحمن صالح • وردية مسائية</small>
                        </td>
                        <td class="text-center">
                            <div class="tyq-ltr-en small fw-semibold">02:00 PM — 10:30 PM</div>
                            <small class="text-muted tyq-ltr-en">2026-12-07</small>
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en">40,000 ر.ي</span>
                        </td>
                        <td class="text-center fw-bold text-nowrap">
                            <span class="tyq-ltr-en">215,800 ر.ي</span>
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en">254,800 ر.ي</span>
                        </td>
                        <td class="text-center">
                            <span class="ph-badge-status warning">عجز <span class="tyq-ltr-en">1,000</span></span>
                        </td>
                        <td class="text-center">
                            <button type="button"
        class="ph-row-action view"
        title="تفاصيل الوردية"
        data-bs-toggle="modal"
        data-bs-target="#viewShiftModal">
    <i class="bi bi-eye"></i>
</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
@include('pharmacy.shifts.partials.openShift')
@include('pharmacy.shifts.partials.closeshift')
@include('pharmacy.shifts.partials.viewShift')