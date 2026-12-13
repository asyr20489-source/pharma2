@extends('layouts.pharmacy')

@section('title', 'الإعلانات | منصة ترياق')

@push('styles')
    @vite(['resources/css/pharmacy/pos.css'])
@endpush

@section('content')
<div class="ph-dashboard-page">

    <!-- ترويسة الصفحة -->
    <div class="ph-surface-card d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="ph-card-title-group mb-0">
            <span class="ph-mini-badge"><i class="bi bi-megaphone"></i></span>
            <div>
                <h2 class="mb-0">الإعلانات</h2>
                <p class="mb-0">إدارة الإعلانات ومتابعة مواعيد العرض والانتهاء وحالة النشر</p>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" class="ph-action-tile primary" data-bs-toggle="modal" data-bs-target="#createAdModal">
                <i class="bi bi-plus-circle"></i>
                <span>إضافة إعلان جديد</span>
            </button>
        </div>
    </div>

    <!-- شريط البحث والتصفية + جدول الإعلانات -->
    <div class="ph-surface-card">
        <div class="ph-card-header">
            <div class="ph-card-title-group">
                <span class="ph-mini-badge"><i class="bi bi-badge-ad"></i></span>
                <div>
                    <h2>قائمة الإعلانات</h2>
                    <p>متابعة الإعلانات، مواعيد العرض والانتهاء، حالتها، والتحكم بها</p>
                </div>
            </div>
            <span class="ph-period-badge tyq-ltr-en">3</span>
        </div>

        <!-- شريط البحث والتصفية -->
        <div class="tyq-filter-bar mb-3">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-5">
                    <label class="form-label ph-pos-label mb-1">بحث بعنوان الإعلان</label>
                    <div class="ph-pos-search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" class="form-control ph-pos-input" placeholder="مثال: التوصيل السريع أو الاستشارات...">
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <label class="form-label ph-pos-label mb-1">حالة الإعلان</label>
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

        <!-- جدول الإعلانات -->
        <div class="table-responsive">
            <table class="table ph-activity-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-start">عنوان الإعلان</th>
                        <th class="text-center">موعد العرض والانتهاء</th>
                        <th class="text-center">الحالة</th>
                        <th class="text-center">الإجراء</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-start fw-bold">خدمة التوصيل السريع للأدوية على مدار الساعة</td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en small fw-semibold">2026-12-01 → 2026-12-25</span>
                        </td>
                        <td class="text-center">
                            <span class="ph-badge-status success">نشط</span>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button"
                                        class="ph-row-action view"
                                        title="عرض تفاصيل الإعلان"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewAdModal">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button"
                                        class="tyq-btn-edit"
                                        title="تعديل الإعلان"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editAdModal">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="tyq-btn-stop" title="إيقاف الإعلان">
                                    <i class="bi bi-stop-circle"></i>
                                    <span>إيقاف</span>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start fw-bold">استشارات صيدلانية مجانية عبر المحادثة المباشرة</td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en small fw-semibold">2026-12-05 → 2026-12-30</span>
                        </td>
                        <td class="text-center">
                            <span class="ph-badge-status success">نشط</span>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button"
                                        class="ph-row-action view"
                                        title="عرض تفاصيل الإعلان"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewAdModal">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button"
                                        class="tyq-btn-edit"
                                        title="تعديل الإعلان"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editAdModal">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="tyq-btn-stop" title="إيقاف الإعلان">
                                    <i class="bi bi-stop-circle"></i>
                                    <span>إيقاف</span>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start fw-bold">حملة فحص السكر والضغط المجانية</td>
                        <td class="text-center text-nowrap">
                            <span class="tyq-ltr-en small fw-semibold">2026-11-10 → 2026-11-28</span>
                        </td>
                        <td class="text-center">
                            <span class="ph-badge-status warning">منتهي</span>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button"
                                        class="ph-row-action view"
                                        title="عرض تفاصيل الإعلان"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewAdModal">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button"
                                        class="tyq-btn-edit"
                                        title="تعديل الإعلان"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editAdModal">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="tyq-btn-stop" title="الإعلان منتهي" disabled>
                                    <i class="bi bi-stop-circle"></i>
                                    <span>إيقاف</span>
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

@include('pharmacy.ads.partials.viewAd')
@include('pharmacy.ads.partials.editAd')
@include('pharmacy.ads.partials.createAd')