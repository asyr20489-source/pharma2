@extends('layouts.pharmacy')

@section('title', 'عروض الصيدليات الأخرى | منصة ترياق')

@push('styles')
    @vite(['resources/css/pharmacy/pos.css'])
@endpush

@section('content')
<div class="ph-dashboard-page">

    <!-- ترويسة الصفحة -->
    <div class="ph-surface-card d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="ph-card-title-group mb-0">
            <span class="ph-mini-badge"><i class="bi bi-shop-window"></i></span>
            <div>
                <h2 class="mb-0">عروض الصيدليات الأخرى</h2>
                <p class="mb-0">استعراض العروض الترويجية النشطة المعلنة من الصيدليات المشاركة في المنصة</p>
            </div>
        </div>

        <a href="{{ route('pharmacy.offers.index') }}" class="ph-action-tile">
            <i class="bi bi-arrow-right"></i>
            <span>العودة إلى عروضي</span>
        </a>
    </div>

    <!-- بطاقة البحث والتصفية وجدول العروض -->
    <div class="ph-surface-card">
        <div class="ph-card-header">
            <div class="ph-card-title-group">
                <span class="ph-mini-badge"><i class="bi bi-tags"></i></span>
                <div>
                    <h2>قائمة العروض النشطة</h2>
                    <p>متابعة العروض الفعالة حالياً في السوق، نسبة الخصم، وفترة السريان</p>
                </div>
            </div>
            <span class="ph-period-badge tyq-ltr-en">3</span>
        </div>

        <!-- شريط البحث والتصفية -->
        <div class="row g-2 align-items-end mb-3">
            <div class="col-12 col-md-6">
                <label class="form-label ph-pos-label mb-1">بحث باسم الصيدلية أو عنوان العرض</label>
                <div class="ph-pos-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" class="form-control ph-pos-input" placeholder="مثال: صيدلية النخبة أو فيتامينات أو أجهزة...">
                </div>
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label ph-pos-label mb-1">القسم المشمول</label>
                <select class="form-select ph-pos-select fw-bold">
                    <option value="" selected>جميع الأقسام</option>
                    <option value="vitamins">الفيتامينات والمكملات</option>
                    <option value="devices">الأجهزة الطبية</option>
                    <option value="skincare">العناية اليومية والبشرة</option>
                    <option value="mother_baby">الأم والطفل</option>
                </select>
            </div>

            <div class="col-12 col-md-2">
                <button type="button" class="ph-action-tile primary w-100 justify-content-center py-2">
                    <i class="bi bi-funnel"></i>
                    <span>تصفية</span>
                </button>
            </div>
        </div>

        <!-- جدول عروض الصيدليات الأخرى -->
        <div class="table-responsive">
            <table class="table ph-activity-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-start">اسم الصيدلية</th>
                        <th class="text-start">العرض</th>
                        <th class="text-center">القسم المشمول</th>
                        <th class="text-center">نسبة الخصم</th>
                        <th class="text-center">فترة العرض</th>
                        <th class="text-center">الإجراء</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-start fw-bold">صيدلية النخبة الطبية</td>
                        <td class="text-start">
                            <div class="fw-semibold">خصم 20% على فيتامين D وأوميغا 3</div>
                        </td>
                        <td class="text-center">
                            <span class="small fw-semibold">الفيتامينات والمكملات</span>
                        </td>
                        <td class="text-center text-nowrap fw-bold">
                            <span class="tyq-ltr-en">20%</span>
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en small fw-semibold">2026-12-05 → 2026-12-25</span>
                        </td>
                        <td class="text-center">
                            <button type="button"
                                    class="ph-row-action view"
                                    title="عرض تفاصيل العرض والموقع"
                                    data-bs-toggle="modal"
                                    data-bs-target="#viewOtherOfferModal">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start fw-bold">صيدلية الحياة الحديثة</td>
                        <td class="text-start">
                            <div class="fw-semibold">تخفيضات أجهزة قياس السكر وشرائط الفحص</div>
                        </td>
                        <td class="text-center">
                            <span class="small fw-semibold">الأجهزة الطبية</span>
                        </td>
                        <td class="text-center text-nowrap fw-bold">
                            <span class="tyq-ltr-en">15%</span>
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en small fw-semibold">2026-12-01 → 2026-12-18</span>
                        </td>
                        <td class="text-center">
                            <button type="button"
                                    class="ph-row-action view"
                                    title="عرض تفاصيل العرض والموقع"
                                    data-bs-toggle="modal"
                                    data-bs-target="#viewOtherOfferModal">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start fw-bold">صيدلية الرعاية المتكاملة</td>
                        <td class="text-start">
                            <div class="fw-semibold">عرض مستلزمات العناية بالرضع والحليب</div>
                        </td>
                        <td class="text-center">
                            <span class="small fw-semibold">الأم والطفل</span>
                        </td>
                        <td class="text-center text-nowrap fw-bold">
                            <span class="tyq-ltr-en">12%</span>
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en small fw-semibold">2026-12-08 → 2026-12-22</span>
                        </td>
                        <td class="text-center">
                            <button type="button"
                                    class="ph-row-action view"
                                    title="عرض تفاصيل العرض والموقع"
                                    data-bs-toggle="modal"
                                    data-bs-target="#viewOtherOfferModal">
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

@include('pharmacy.offers.partials.viewOtherOffer')