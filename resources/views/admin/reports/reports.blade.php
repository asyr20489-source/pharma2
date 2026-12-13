@extends('layouts.admin')

@section('title', 'التقارير والإحصائيات التحليلية')

@push('styles')
    @vite(['resources/css/admin/pharmacies.css'])
@endpush

@section('content')
<div class="container-fluid px-0">

    <!-- ================= 1. ترويسة الصفحة الأنيقة (اسم الصفحة + أزرار التصدير) ================= -->
    <div class="tr-page-header-bar d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="tr-page-title-icon d-inline-flex align-items-center justify-content-center flex-shrink-0">
                <i class="bi bi-bar-chart-line-fill"></i>
            </span>
            <h1 class="tr-page-title-text mb-0">التقارير والإحصائيات التحليلية</h1>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-pdf-fill text-danger"></i>
                <span>تصدير PDF</span>
            </button>

            <button type="button" class="btn btn-sm tr-btn-teal rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-spreadsheet-fill"></i>
                <span>تصدير Excel</span>
            </button>
        </div>
    </div>

    <!-- ================= 2. شريط التبويبات والفلترة الزمنية في صف واحد متكامل ================= -->
    <section class="tr-pharma-card rounded-4 p-2 px-3 mb-3">
        <div class="d-flex flex-column flex-xxl-row align-items-stretch align-items-xxl-center justify-content-between gap-2">
            <!-- أزرار التبويبات الكبسولية -->
            <ul class="nav nav-pills tr-filter-pills p-1 rounded-pill d-inline-flex flex-nowrap align-items-center gap-1 overflow-auto flex-shrink-0" id="reportsTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-pill px-3 py-1 fw-bold small d-inline-flex align-items-center gap-2 text-nowrap"
                            id="pharmacies-tab"
                            data-bs-toggle="pill"
                            data-bs-target="#pharmacies-pane"
                            type="button"
                            role="tab"
                            aria-controls="pharmacies-pane"
                            aria-selected="true">
                        <i class="bi bi-hospital-fill"></i>
                        <span>الصيدليات</span>
                    </button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1 fw-bold small d-inline-flex align-items-center gap-2 text-nowrap"
                            id="users-tab"
                            data-bs-toggle="pill"
                            data-bs-target="#users-pane"
                            type="button"
                            role="tab"
                            aria-controls="users-pane"
                            aria-selected="false">
                        <i class="bi bi-people-fill"></i>
                        <span>المستخدمون</span>
                    </button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1 fw-bold small d-inline-flex align-items-center gap-2 text-nowrap"
                            id="medicines-tab"
                            data-bs-toggle="pill"
                            data-bs-target="#medicines-pane"
                            type="button"
                            role="tab"
                            aria-controls="medicines-pane"
                            aria-selected="false">
                        <i class="bi bi-capsule-pill"></i>
                        <span>الأدوية والبحث</span>
                    </button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1 fw-bold small d-inline-flex align-items-center gap-2 text-nowrap"
                            id="payments-tab"
                            data-bs-toggle="pill"
                            data-bs-target="#payments-pane"
                            type="button"
                            role="tab"
                            aria-controls="payments-pane"
                            aria-selected="false">
                        <i class="bi bi-wallet2"></i>
                        <span>المدفوعات</span>
                    </button>
                </li>
            </ul>

            <!-- فلترة الفترة الزمنية في نفس الصف -->
            <form action="#" method="GET" class="d-flex flex-wrap flex-sm-nowrap align-items-center gap-2">
                <div class="input-group input-group-sm">
                    <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3 fw-bold">من</span>
                    <input type="date" name="date_from" class="form-control tr-field border-start-0 rounded-end-pill font-monospace" value="2026-10-29" aria-label="من تاريخ">
                </div>

                <div class="input-group input-group-sm">
                    <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3 fw-bold">إلى</span>
                    <input type="date" name="date_to" class="form-control tr-field border-start-0 rounded-end-pill font-monospace" value="2026-11-28" aria-label="إلى تاريخ">
                </div>

                <button type="submit" class="btn btn-sm tr-btn-teal rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center justify-content-center gap-1 text-nowrap flex-shrink-0">
                    <i class="bi bi-funnel-fill"></i>
                    <span>تحديث</span>
                </button>
            </form>
        </div>
    </section>

    <!-- ================= 3. محتوى التبويبات المستقلة (Tab Panes) ================= -->
    <div class="tab-content" id="reportsTabContent">

        <!-- ======================================================================
             التبويب 1: تقرير الصيدليات (Pharmacies Report)
             ====================================================================== -->
        <div class="tab-pane fade show active" id="pharmacies-pane" role="tabpanel" aria-labelledby="pharmacies-tab" tabindex="0">
            <!-- مؤشرات الصيدليات المدمجة -->
            <div class="row g-3 mb-3">
                <div class="col-12 col-md-4">
                    <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="tr-text-muted small fw-bold d-block mb-1">إجمالي الصيدليات المعتمدة</span>
                            <div class="d-flex align-items-baseline gap-2">
                                <h2 class="h4 tr-text-main fw-bolder mb-0 font-monospace">126</h2>
                                <span class="text-success small fw-bold">+12 هذا الشهر</span>
                            </div>
                        </div>
                        <div class="tr-kpi-icon-sm rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="bi bi-hospital-fill fs-4"></i>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="tr-text-muted small fw-bold d-block mb-1">الصيدليات النشطة حالياً</span>
                            <div class="d-flex align-items-baseline gap-2">
                                <h2 class="h4 fw-bolder text-success mb-0 font-monospace">118</h2>
                                <span class="tr-text-muted small fw-semibold">93.6% تشغيل</span>
                            </div>
                        </div>
                        <div class="tr-kpi-icon-sm rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="bi bi-patch-check-fill fs-4"></i>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="tr-text-muted small fw-bold d-block mb-1">قيد المراجعة / موقوفة</span>
                            <div class="d-flex align-items-baseline gap-2">
                                <h2 class="h4 fw-bolder text-warning mb-0 font-monospace">12</h2>
                                <span class="tr-text-muted small fw-semibold">4 طلبات • 8 موقوفة</span>
                            </div>
                        </div>
                        <div class="tr-kpi-icon-sm rounded-3 bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="bi bi-hourglass-split fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- رسم بياني + جدول الصيدليات الأكثر نشاطاً -->
            <div class="row g-3">
                <div class="col-12 col-lg-5">
                    <div class="tr-pharma-card rounded-4 p-3 h-100 d-flex flex-column">
                        <div class="pb-2 mb-3 border-bottom tr-divider">
                            <h2 class="h6 tr-text-main fw-bolder mb-0">توزيع الصيدليات حسب المحافظات</h2>
                            <small class="tr-text-muted">التغطية الجغرافية للصيدليات المعتمدة</small>
                        </div>
                        <div class="position-relative flex-grow-1 d-flex align-items-center justify-content-center my-1" style="min-height: 220px;">
                            <canvas id="citiesDistributionChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-7">
                    <div class="tr-pharma-card rounded-4 overflow-hidden h-100">
                        <div class="p-3 border-bottom tr-divider">
                            <h2 class="h6 tr-text-main fw-bolder mb-0">أكثر الصيدليات نشاطاً وتحديثاً للمخزون</h2>
                            <small class="tr-text-muted">ترتيب الصيدليات بناءً على التفاعل وسرعة الرد</small>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 tr-users-table text-end">
                                <thead>
                                    <tr>
                                        <th scope="col" class="py-3 px-4">اسم الصيدلية</th>
                                        <th scope="col" class="py-3">المدينة</th>
                                        <th scope="col" class="py-3 text-center">الأدوية المحدثة</th>
                                        <th scope="col" class="py-3 px-4 text-center">التقييم</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="px-4 py-3 tr-text-main fw-bold small">صيدلية الشفاء الحديثة</td>
                                        <td class="py-3"><span class="badge rounded-pill tr-badge-city px-2 py-1 small">صنعاء</span></td>
                                        <td class="py-3 text-center font-monospace small fw-bold tr-text-main">1,840 صنف</td>
                                        <td class="px-4 py-3 text-center"><span class="badge rounded-pill tr-badge-approved font-monospace">4.9 ★</span></td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 tr-text-main fw-bold small">صيدلية النور الطبية</td>
                                        <td class="py-3"><span class="badge rounded-pill tr-badge-city px-2 py-1 small">عدن</span></td>
                                        <td class="py-3 text-center font-monospace small fw-bold tr-text-main">1,520 صنف</td>
                                        <td class="px-4 py-3 text-center"><span class="badge rounded-pill tr-badge-approved font-monospace">4.8 ★</span></td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 tr-text-main fw-bold small">صيدلية بلقيس المركزية</td>
                                        <td class="py-3"><span class="badge rounded-pill tr-badge-city px-2 py-1 small">تعز</span></td>
                                        <td class="py-3 text-center font-monospace small fw-bold tr-text-main">1,310 صنف</td>
                                        <td class="px-4 py-3 text-center"><span class="badge rounded-pill tr-badge-approved font-monospace">4.7 ★</span></td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 tr-text-main fw-bold small">صيدلية الساحل التخصصية</td>
                                        <td class="py-3"><span class="badge rounded-pill tr-badge-city px-2 py-1 small">عدن</span></td>
                                        <td class="py-3 text-center font-monospace small fw-bold tr-text-main">1,190 صنف</td>
                                        <td class="px-4 py-3 text-center"><span class="badge rounded-pill tr-badge-approved font-monospace">4.6 ★</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======================================================================
             التبويب 2: تقرير المستخدمين (Users Report)
             ====================================================================== -->
        <div class="tab-pane fade" id="users-pane" role="tabpanel" aria-labelledby="users-tab" tabindex="0">
            <div class="row g-3 mb-3">
                <div class="col-12 col-md-4">
                    <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="tr-text-muted small fw-bold d-block mb-1">إجمالي مستخدمي المنصة</span>
                            <div class="d-flex align-items-baseline gap-2">
                                <h2 class="h4 tr-text-main fw-bolder mb-0 font-monospace">3,420</h2>
                                <span class="text-success small fw-bold">+310 جديد</span>
                            </div>
                        </div>
                        <div class="tr-kpi-icon-sm rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="bi bi-people-fill fs-4"></i>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="tr-text-muted small fw-bold d-block mb-1">حسابات المرضى (Patients)</span>
                            <div class="d-flex align-items-baseline gap-2">
                                <h2 class="h4 fw-bolder text-info mb-0 font-monospace">3,285</h2>
                                <span class="tr-text-muted small fw-semibold">96%</span>
                            </div>
                        </div>
                        <div class="tr-kpi-icon-sm rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="bi bi-person-heart fs-4"></i>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="tr-text-muted small fw-bold d-block mb-1">الصيادلة والمشرفون</span>
                            <div class="d-flex align-items-baseline gap-2">
                                <h2 class="h4 tr-text-main fw-bolder mb-0 font-monospace">135</h2>
                                <span class="tr-text-muted small fw-semibold">130 صيدلي • 5 مشرفين</span>
                            </div>
                        </div>
                        <div class="tr-kpi-icon-sm rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="bi bi-person-badge-fill fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tr-pharma-card rounded-4 p-3">
                <div class="pb-2 mb-3 border-bottom tr-divider">
                    <h2 class="h6 tr-text-main fw-bolder mb-0">معدل تسجيل المستخدمين الجدد شهرياً</h2>
                    <small class="tr-text-muted">تطور قاعدة بيانات المرضى والصيادلة خلال آخر 6 أشهر</small>
                </div>
                <div class="position-relative w-100" style="height: 250px;">
                    <canvas id="usersGrowthChart"></canvas>
                </div>
            </div>
        </div>

        <!-- ======================================================================
             التبويب 3: تقرير الأدوية والبحث (Medicines & Search Report)
             ====================================================================== -->
        <div class="tab-pane fade" id="medicines-pane" role="tabpanel" aria-labelledby="medicines-tab" tabindex="0">
            <div class="row g-3 mb-3">
                <div class="col-12 col-md-4">
                    <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="tr-text-muted small fw-bold d-block mb-1">إجمالي عمليات البحث الدوائي</span>
                            <div class="d-flex align-items-baseline gap-2">
                                <h2 class="h4 tr-text-main fw-bolder mb-0 font-monospace">84,920</h2>
                                <span class="text-success small fw-bold">+18.4%</span>
                            </div>
                        </div>
                        <div class="tr-kpi-icon-sm rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="bi bi-search-heart fs-4"></i>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="tr-text-muted small fw-bold d-block mb-1">الأدوية المعتمدة في الفهرس</span>
                            <div class="d-flex align-items-baseline gap-2">
                                <h2 class="h4 fw-bolder text-success mb-0 font-monospace">24,350</h2>
                                <span class="tr-text-muted small fw-semibold">28 تصنيفاً</span>
                            </div>
                        </div>
                        <div class="tr-kpi-icon-sm rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="bi bi-capsule fs-4"></i>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                        <div class="overflow-hidden">
                            <span class="tr-text-muted small fw-bold d-block mb-1">أكثر مادة فعالة طلباً</span>
                            <div class="d-flex align-items-baseline gap-2">
                                <h2 class="h5 tr-text-main fw-bolder font-monospace mb-0 text-truncate" dir="ltr">Paracetamol</h2>
                                <span class="text-info small fw-bold font-monospace text-nowrap">(14,200)</span>
                            </div>
                        </div>
                        <div class="tr-kpi-icon-sm rounded-3 bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="bi bi-eyedropper fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tr-pharma-card rounded-4 overflow-hidden">
                <div class="p-3 border-bottom tr-divider">
                    <h2 class="h6 tr-text-main fw-bolder mb-0">أكثر الأدوية والمواد الفعالة طلباً وبحثاً في المنصة</h2>
                    <small class="tr-text-muted">تحليل حجم الطلب ونسبة التوفر الفعلي لدى الصيدليات</small>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 tr-users-table text-end">
                        <thead>
                            <tr>
                                <th scope="col" class="py-3 px-4">الاسم التجاري للدواء</th>
                                <th scope="col" class="py-3">المادة الفعالة</th>
                                <th scope="col" class="py-3">التصنيف</th>
                                <th scope="col" class="py-3 text-center">عدد مرات البحث</th>
                                <th scope="col" class="py-3 px-4 text-center">نسبة التوفر</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="px-4 py-3 tr-text-main fw-bold small">Panadol Advance 500mg</td>
                                <td class="py-3 small tr-text-muted font-monospace" dir="ltr">Paracetamol</td>
                                <td class="py-3"><span class="badge rounded-pill tr-badge-city px-2 py-1 small">المسكنات</span></td>
                                <td class="py-3 text-center fw-bolder tr-text-main font-monospace small">9,420</td>
                                <td class="px-4 py-3 text-center"><span class="badge rounded-pill tr-badge-approved font-monospace">96%</span></td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 tr-text-main fw-bold small">Augmentin 1g</td>
                                <td class="py-3 small tr-text-muted font-monospace" dir="ltr">Amoxicillin + Clavulanic</td>
                                <td class="py-3"><span class="badge rounded-pill tr-badge-city px-2 py-1 small">المضادات الحيوية</span></td>
                                <td class="py-3 text-center fw-bolder tr-text-main font-monospace small">7,185</td>
                                <td class="px-4 py-3 text-center"><span class="badge rounded-pill tr-badge-approved font-monospace">88%</span></td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 tr-text-main fw-bold small">Glucophage 500mg</td>
                                <td class="py-3 small tr-text-muted font-monospace" dir="ltr">Metformin</td>
                                <td class="py-3"><span class="badge rounded-pill tr-badge-city px-2 py-1 small">أدوية السكري</span></td>
                                <td class="py-3 text-center fw-bolder tr-text-main font-monospace small">5,940</td>
                                <td class="px-4 py-3 text-center"><span class="badge rounded-pill tr-badge-approved font-monospace">92%</span></td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 tr-text-main fw-bold small">Brufen 400mg</td>
                                <td class="py-3 small tr-text-muted font-monospace" dir="ltr">Ibuprofen</td>
                                <td class="py-3"><span class="badge rounded-pill tr-badge-city px-2 py-1 small">المسكنات</span></td>
                                <td class="py-3 text-center fw-bolder tr-text-main font-monospace small">4,810</td>
                                <td class="px-4 py-3 text-center"><span class="badge rounded-pill tr-badge-pending font-monospace">74%</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ======================================================================
             التبويب 4: تقرير المدفوعات والاشتراكات (Payments & Ads Report)
             ====================================================================== -->
        <div class="tab-pane fade" id="payments-pane" role="tabpanel" aria-labelledby="payments-tab" tabindex="0">
            <div class="row g-3 mb-3">
                <div class="col-12 col-md-4">
                    <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="tr-text-muted small fw-bold d-block mb-1">إجمالي الإيرادات المعتمدة</span>
                            <div class="d-flex align-items-baseline gap-2">
                                <h2 class="h4 fw-bolder text-success mb-0 font-monospace">450,000</h2>
                                <span class="text-success small fw-bold">ر.ي (+22%)</span>
                            </div>
                        </div>
                        <div class="tr-kpi-icon-sm rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="bi bi-cash-coin fs-4"></i>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="tr-text-muted small fw-bold d-block mb-1">الاشتراكات الإعلانية النشطة</span>
                            <div class="d-flex align-items-baseline gap-2">
                                <h2 class="h4 tr-text-main fw-bolder mb-0 font-monospace">28</h2>
                                <span class="tr-text-muted small fw-semibold">الذهبية الأكثر طلباً</span>
                            </div>
                        </div>
                        <div class="tr-kpi-icon-sm rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="bi bi-star-fill fs-4"></i>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="tr-text-muted small fw-bold d-block mb-1">أكثر محفظة استخداماً</span>
                            <div class="d-flex align-items-baseline gap-2">
                                <h2 class="h5 tr-text-main fw-bolder mb-0">كريمي (موبايل)</h2>
                                <span class="text-primary small fw-bold font-monospace">48%</span>
                            </div>
                        </div>
                        <div class="tr-kpi-icon-sm rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="bi bi-wallet2 fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-12 col-lg-5">
                    <div class="tr-pharma-card rounded-4 p-3 h-100 d-flex flex-column">
                        <div class="pb-2 mb-3 border-bottom tr-divider">
                            <h2 class="h6 tr-text-main fw-bolder mb-0">الإيرادات حسب الباقات الإعلانية</h2>
                            <small class="tr-text-muted">توزيع الدخل بالريال اليمني</small>
                        </div>
                        <div class="position-relative flex-grow-1 w-100" style="min-height: 220px;">
                            <canvas id="packagesRevenueChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-7">
                    <div class="tr-pharma-card rounded-4 overflow-hidden h-100">
                        <div class="p-3 border-bottom tr-divider">
                            <h2 class="h6 tr-text-main fw-bolder mb-0">ملخص أحدث الحوالات المالية المعتمدة</h2>
                            <small class="tr-text-muted">سجل العمليات المؤكدة وتفعيل الاشتراكات</small>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 tr-users-table text-end">
                                <thead>
                                    <tr>
                                        <th scope="col" class="py-3 px-4">الصيدلية</th>
                                        <th scope="col" class="py-3">الباقة</th>
                                        <th scope="col" class="py-3">الوسيلة</th>
                                        <th scope="col" class="py-3 text-center">المبلغ</th>
                                        <th scope="col" class="py-3 px-4 text-center">التاريخ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="px-4 py-3 tr-text-main fw-bold small">صيدلية الشفاء الحديثة</td>
                                        <td class="py-3 small tr-text-muted">الباقة الذهبية</td>
                                        <td class="py-3"><span class="badge bg-primary bg-opacity-10 text-primary small">كريمي</span></td>
                                        <td class="py-3 text-center font-monospace fw-bold text-success small">35,000 ر.ي</td>
                                        <td class="px-4 py-3 text-center font-monospace small tr-text-muted">2026-11-28</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 tr-text-main fw-bold small">صيدلية الساحل التخصصية</td>
                                        <td class="py-3 small tr-text-muted">الباقة البلاتينية</td>
                                        <td class="py-3"><span class="badge bg-info bg-opacity-10 text-info small">ون كاش</span></td>
                                        <td class="py-3 text-center font-monospace fw-bold text-success small">90,000 ر.ي</td>
                                        <td class="px-4 py-3 text-center font-monospace small tr-text-muted">2026-11-25</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 tr-text-main fw-bold small">صيدلية النور الطبية</td>
                                        <td class="py-3 small tr-text-muted">الباقة الأساسية</td>
                                        <td class="py-3"><span class="badge bg-danger bg-opacity-10 text-danger small">محفظة جيب</span></td>
                                        <td class="py-3 text-center font-monospace fw-bold text-success small">15,000 ر.ي</td>
                                        <td class="px-4 py-3 text-center font-monospace small tr-text-muted">2026-11-22</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
            const textColor = isDark ? '#94a3b8' : '#64748b';
            const gridColor = isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(15, 23, 42, 0.06)';

            // 1. رسم توزيع الصيدليات حسب المحافظات (Doughnut)
            const citiesCtx = document.getElementById('citiesDistributionChart');
            if (citiesCtx) {
                new Chart(citiesCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['صنعاء', 'عدن', 'تعز', 'إب', 'الحديدة'],
                        datasets: [{
                            data: [52, 28, 22, 14, 10],
                            backgroundColor: ['#109488', '#1bb680', '#0ea5e9', '#f59e0b', '#6366f1'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { color: textColor, font: { family: 'Cairo', size: 12 } }
                            }
                        }
                    }
                });
            }

            // 2. رسم نمو المستخدمين شهرياً (Line)
            const usersCtx = document.getElementById('usersGrowthChart');
            if (usersCtx) {
                new Chart(usersCtx, {
                    type: 'line',
                    data: {
                        labels: ['يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر'],
                        datasets: [{
                            label: 'مستخدمون جدد',
                            data: [380, 460, 520, 610, 690, 760],
                            borderColor: '#109488',
                            backgroundColor: 'rgba(16, 148, 136, 0.14)',
                            fill: true,
                            tension: 0.35
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            x: { ticks: { color: textColor, font: { family: 'Cairo' } }, grid: { display: false } },
                            y: { ticks: { color: textColor, font: { family: 'Cairo' } }, grid: { color: gridColor } }
                        }
                    }
                });
            }

            // 3. رسم الإيرادات حسب الباقات (Bar)
            const revenueCtx = document.getElementById('packagesRevenueChart');
            if (revenueCtx) {
                new Chart(revenueCtx, {
                    type: 'bar',
                    data: {
                        labels: ['الأساسية', 'الذهبية', 'البلاتينية'],
                        datasets: [{
                            label: 'الإيرادات (ر.ي)',
                            data: [120000, 240000, 90000],
                            backgroundColor: ['#0ea5e9', '#f59e0b', '#109488'],
                            borderRadius: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            x: { ticks: { color: textColor, font: { family: 'Cairo' } }, grid: { display: false } },
                            y: { ticks: { color: textColor, font: { family: 'Cairo' } }, grid: { color: gridColor } }
                        }
                    }
                });
            }
        });
    </script>
@endpush