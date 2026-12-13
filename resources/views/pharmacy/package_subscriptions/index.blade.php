@extends('layouts.pharmacy')

@section('title', 'الباقات والاشتراكات | منصة ترياق')

@push('styles')
    @vite(['resources/css/pharmacy/pos.css'])
@endpush

@section('content')
<div class="ph-dashboard-page">

    <!-- ترويسة الصفحة -->
    <div class="ph-surface-card d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="ph-card-title-group mb-0">
            <span class="ph-mini-badge"><i class="bi bi-gem"></i></span>
            <div>
                <h2 class="mb-0">الباقات والاشتراكات</h2>
                <p class="mb-0">إدارة اشتراك الصيدلية والباقات المتاحة وسجل المدفوعات</p>
            </div>
        </div>

        <button type="button" class="ph-action-tile primary" data-bs-toggle="modal" data-bs-target="#subscribeModal">
            <i class="bi bi-plus-circle"></i>
            <span>اشتراك في باقة</span>
        </button>
    </div>

    <!-- اشتراكك الحالي -->
    <div class="ph-surface-card">
        <div class="ph-card-header mb-3">
            <div class="ph-card-title-group">
                <span class="ph-mini-badge"><i class="bi bi-shield-check"></i></span>
                <div>
                    <h2>اشتراكك الحالي</h2>
                    <p>بيانات الباقة المفعلة حالياً لصيدليتك</p>
                </div>
            </div>
            <span class="ph-badge-status success">نشط</span>
        </div>

        <div class="row g-3">
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="p-3 rounded-3 border">
                    <small class="text-muted d-block mb-1">الباقة الحالية</small>
                    <div class="fw-bold">الباقة الاحترافية</div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="p-3 rounded-3 border">
                    <small class="text-muted d-block mb-1">تاريخ البدء</small>
                    <div class="fw-bold tyq-ltr-en text-end" lang="en" dir="ltr">2026-12-01</div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="p-3 rounded-3 border">
                    <small class="text-muted d-block mb-1">تاريخ الانتهاء</small>
                    <div class="fw-bold tyq-ltr-en text-end" lang="en" dir="ltr">2027-01-01</div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="p-3 rounded-3 border">
                    <small class="text-muted d-block mb-1">المدة المتبقية</small>
                    <div class="fw-bold"><span class="tyq-ltr-en">22</span> يوماً</div>
                </div>
            </div>
        </div>
    </div>

    <!-- الباقات المتاحة -->
    <div class="ph-surface-card">
        <div class="ph-card-header mb-3">
            <div class="ph-card-title-group">
                <span class="ph-mini-badge"><i class="bi bi-grid"></i></span>
                <div>
                    <h2>الباقات المتاحة</h2>
                    <p>اختر الباقة المناسبة لصيدليتك</p>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <!-- الباقة الأساسية -->
            <div class="col-12 col-lg-4">
                <div class="p-4 rounded-4 border h-100 d-flex flex-column justify-content-between gap-3">
                    <div>
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                            <h5 class="fw-bold mb-0">الباقة الأساسية</h5>
                            <span class="ph-period-badge">شهري</span>
                        </div>

                        <div class="mb-3">
                            <span class="fs-4 fw-bold tyq-ltr-en">15,000</span>
                            <small class="text-muted fw-semibold">ر.ي / شهر</small>
                        </div>

                        <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                            <li><i class="bi bi-check2 text-success me-1"></i> نقطة البيع وإدارة المبيعات والمشتريات</li>
                            <li><i class="bi bi-check2 text-success me-1"></i> إدارة المخزون والباركود</li>
                            <li><i class="bi bi-check2 text-success me-1"></i> حتى <span class="tyq-ltr-en fw-bold">3</span> عروض شهرياً</li>
                        </ul>
                    </div>

                    <button type="button" class="tm-btn w-100 justify-content-center" data-bs-toggle="modal" data-bs-target="#subscribeModal">
                        <span>اشتراك في الباقة</span>
                    </button>
                </div>
            </div>

            <!-- الباقة الاحترافية -->
            <div class="col-12 col-lg-4">
                <div class="p-4 rounded-4 border border-2 border-success h-100 d-flex flex-column justify-content-between gap-3">
                    <div>
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                            <h5 class="fw-bold mb-0">الباقة الاحترافية</h5>
                            <span class="ph-badge-status success">الحالية</span>
                        </div>

                        <div class="mb-3">
                            <span class="fs-4 fw-bold tyq-ltr-en">25,000</span>
                            <small class="text-muted fw-semibold">ر.ي / شهر</small>
                        </div>

                        <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                            <li><i class="bi bi-check2 text-success me-1"></i> جميع مزايا الباقة الأساسية</li>
                            <li><i class="bi bi-check2 text-success me-1"></i> محادثات المرضى والوصفات الطبية</li>
                            <li><i class="bi bi-check2 text-success me-1"></i> الورديات والصندوق والديون + إعلان مجاني</li>
                        </ul>
                    </div>

                    <button type="button" class="tm-btn primary w-100 justify-content-center" data-bs-toggle="modal" data-bs-target="#subscribeModal">
                        <span>تجديد الاشتراك</span>
                    </button>
                </div>
            </div>

            <!-- الباقة السنوية -->
            <div class="col-12 col-lg-4">
                <div class="p-4 rounded-4 border h-100 d-flex flex-column justify-content-between gap-3">
                    <div>
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                            <h5 class="fw-bold mb-0">الباقة السنوية</h5>
                            <span class="ph-period-badge">سنوي</span>
                        </div>

                        <div class="mb-3">
                            <span class="fs-4 fw-bold tyq-ltr-en">250,000</span>
                            <small class="text-muted fw-semibold">ر.ي / سنة</small>
                        </div>

                        <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                            <li><i class="bi bi-check2 text-success me-1"></i> جميع مزايا الباقة الاحترافية لمدة <span class="tyq-ltr-en fw-bold">12</span> شهراً</li>
                            <li><i class="bi bi-check2 text-success me-1"></i> أولوية الظهور في البحث</li>
                            <li><i class="bi bi-check2 text-success me-1"></i> صلاحيات متعددة ودعم فني مباشر</li>
                        </ul>
                    </div>

                    <button type="button" class="tm-btn w-100 justify-content-center" data-bs-toggle="modal" data-bs-target="#subscribeModal">
                        <span>اشتراك في الباقة</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- سجل الاشتراكات -->
    <div class="ph-surface-card">
        <div class="ph-card-header mb-3">
            <div class="ph-card-title-group">
                <span class="ph-mini-badge"><i class="bi bi-receipt"></i></span>
                <div>
                    <h2>سجل الاشتراكات</h2>
                    <p>عمليات الاشتراك السابقة</p>
                </div>
            </div>
            <span class="ph-period-badge tyq-ltr-en">2</span>
        </div>

        <div class="table-responsive">
            <table class="table ph-activity-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-start">الباقة</th>
                        <th class="text-center">المبلغ</th>
                        <th class="text-center">المحفظة</th>
                        <th class="text-center">الفترة</th>
                        <th class="text-center">الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-start fw-bold">الباقة الاحترافية</td>
                        <td class="text-center text-nowrap fw-bold">
                            <span class="tyq-ltr-en">25,000</span> ر.ي
                        </td>
                        <td class="text-center">جوالي</td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en small fw-semibold">2026-12-01 → 2027-01-01</span>
                        </td>
                        <td class="text-center">
                            <span class="ph-badge-status success">مفعل</span>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start fw-bold">الباقة الاحترافية</td>
                        <td class="text-center text-nowrap fw-bold">
                            <span class="tyq-ltr-en">25,000</span> ر.ي
                        </td>
                        <td class="text-center">ون كاش</td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en small fw-semibold">2026-11-01 → 2026-12-01</span>
                        </td>
                        <td class="text-center">
                            <span class="ph-badge-status warning">منتهي</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@include('pharmacy.package_subscriptions.partials.subscribe')