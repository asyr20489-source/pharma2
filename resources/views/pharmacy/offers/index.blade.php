@extends('layouts.pharmacy')

@section('title', 'العروض الترويجية | منصة ترياق')

@push('styles')
    @vite(['resources/css/pharmacy/pos.css'])
@endpush

@section('content')
<div class="ph-dashboard-page">

    <!-- ترويسة الصفحة -->
    <div class="ph-surface-card d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="ph-card-title-group mb-0">
            <span class="ph-mini-badge"><i class="bi bi-percent"></i></span>
            <div>
                <h2 class="mb-0">إدارة العروض</h2>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('pharmacy.offers.pharmacy_offers') }}" class="ph-action-tile">
                <i class="bi bi-shop-window"></i>
                <span>عروض الصيدليات الأخرى</span>
            </a>

            <button type="button" class="ph-action-tile primary" data-bs-toggle="modal" data-bs-target="#createOfferModal">
                <i class="bi bi-plus-circle"></i>
                <span>إضافة عرض جديد</span>
            </button>
        </div>
    </div>

    <!-- شريط البحث والتصفية + جدول العروض -->
    <div class="ph-surface-card">
        <div class="ph-card-header">
            <div class="ph-card-title-group">
                <span class="ph-mini-badge"><i class="bi bi-tags"></i></span>
                <div>
                    <h2>قائمة العروض</h2>
                    <p>متابعة العروض الترويجية، نسبة الخصم، فترة السريان، والتحكم بحالة العرض</p>
                </div>
            </div>
            <span class="ph-period-badge tyq-ltr-en">3</span>
        </div>

        <!-- شريط البحث والتصفية -->
        <div class="tyq-filter-bar mb-3">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-5">
                    <label class="form-label ph-pos-label mb-1">بحث باسم العرض أو القسم أو الكود</label>
                    <div class="ph-pos-search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" class="form-control ph-pos-input" placeholder="مثال: OF-014 أو خصم فيتامينات الشتاء...">
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <label class="form-label ph-pos-label mb-1">حالة العرض</label>
                    <select class="form-select ph-pos-select fw-bold">
                        <option value="" selected>جميع الحالات</option>
                        <option value="active">نشط</option>
                        <option value="stopped">متوقف</option>
                        <option value="expired">منتهي</option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label ph-pos-label mb-1">من تاريخ</label>
                    <input type="date" class="form-control ph-pos-input tyq-ltr-en" lang="en" dir="ltr" value="2026-12-01">
                </div>

                <div class="col-12 col-md-2 d-flex gap-1">
                    <button type="button" class="ph-action-tile primary w-100 justify-content-center py-2">
                        <i class="bi bi-funnel"></i>
                        <span>تصفية</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- جدول العروض -->
        <div class="table-responsive">
            <table class="table ph-activity-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-start">عنوان العرض</th>
                        <th class="text-center">نسبة الخصم</th>
                        <th class="text-center">فترة العرض</th>
                        <th class="text-center">الحالة</th>
                        <th class="text-center">الإجراء</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-start">
                            <div class="fw-bold">خصم خاص على الفيتامينات والمكملات</div>
                            <small class="text-muted font-monospace tyq-ltr-en">#OF-014 • قسم الفيتامينات</small>
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-discount-pill tyq-ltr-en">15%</span>
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en small fw-semibold">2026-12-01 → 2026-12-20</span>
                        </td>
                        <td class="text-center">
                            <span class="ph-badge-status success">نشط</span>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button"
                                        class="ph-row-action view"
                                        title="تفاصيل العرض"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewOfferModal">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button"
                                        class="tyq-btn-edit"
                                        title="تعديل العرض / الإعلان"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editOfferModal">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="tyq-btn-stop" title="إيقاف العرض">
                                    <i class="bi bi-stop-circle"></i>
                                    <span>إيقاف العرض</span>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start">
                            <div class="fw-bold">عرض أجهزة قياس السكر والضغط</div>
                            <small class="text-muted font-monospace tyq-ltr-en">#OF-013 • الأجهزة الطبية</small>
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-discount-pill tyq-ltr-en">20%</span>
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en small fw-semibold">2026-12-05 → 2026-12-18</span>
                        </td>
                        <td class="text-center">
                            <span class="ph-badge-status success">نشط</span>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button"
                                        class="ph-row-action view"
                                        title="تفاصيل العرض"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewOfferModal">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button"
                                        class="tyq-btn-edit"
                                        title="تعديل العرض / الإعلان"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editOfferModal">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="tyq-btn-stop" title="إيقاف العرض">
                                    <i class="bi bi-stop-circle"></i>
                                    <span>إيقاف العرض</span>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start">
                            <div class="fw-bold">عروض العناية بالبشرة والطفل</div>
                            <small class="text-muted font-monospace tyq-ltr-en">#OF-011 • العناية اليومية</small>
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-discount-pill tyq-ltr-en">10%</span>
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en small fw-semibold">2026-11-15 → 2026-11-30</span>
                        </td>
                        <td class="text-center">
                            <span class="ph-badge-status warning">منتهي</span>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button"
                                        class="ph-row-action view"
                                        title="تفاصيل العرض"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewOfferModal">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button"
                                        class="tyq-btn-edit"
                                        title="تعديل العرض / الإعلان"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editOfferModal">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="tyq-btn-stop" title="العرض منتهي" disabled>
                                    <i class="bi bi-stop-circle"></i>
                                    <span>إيقاف العرض</span>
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

@include('pharmacy.offers.partials.createOffer')
@include('pharmacy.offers.partials.viewOffer')
@include('pharmacy.offers.partials.editOffer')