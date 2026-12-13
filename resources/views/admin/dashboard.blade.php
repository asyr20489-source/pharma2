@extends('layouts.admin')

@section('title', 'لوحة القيادة الرئيسية')

@push('styles')
    @vite(['resources/css/admin/dashboard.css'])
@endpush

@section('content')
<div class="container-fluid px-0">

    <!-- ================= 1. الصف الأول: 4 بطاقات إحصائية رئيسية مدمجة (KPI Cards) ================= -->
    <section class="row g-3 mb-3">
        <!-- البطاقة 1: إجمالي المستخدمين -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center">
                    <i class="bi bi-people"></i>
                </div>
                <div class="text-start">
                    <span class="kpi-label d-block mb-1">إجمالي المستخدمين</span>
                    <div class="d-flex align-items-baseline justify-content-end gap-2">
                        <span class="kpi-growth d-inline-flex align-items-center">
                            <i class="bi bi-arrow-up-short"></i>+12.4%
                        </span>
                        <h2 class="kpi-value mb-0">3,420</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- البطاقة 2: إجمالي الصيدليات -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center">
                    <i class="bi bi-shop"></i>
                </div>
                <div class="text-start">
                    <span class="kpi-label d-block mb-1">إجمالي الصيدليات</span>
                    <div class="d-flex align-items-baseline justify-content-end gap-2">
                        <span class="kpi-growth d-inline-flex align-items-center">
                            <i class="bi bi-arrow-up-short"></i>+5.8%
                        </span>
                        <h2 class="kpi-value mb-0">126</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- البطاقة 3: إجمالي الأدوية -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center">
                    <i class="bi bi-capsule"></i>
                </div>
                <div class="text-start">
                    <span class="kpi-label d-block mb-1">إجمالي الأدوية</span>
                    <div class="d-flex align-items-baseline justify-content-end gap-2">
                        <span class="kpi-growth d-inline-flex align-items-center">
                            <i class="bi bi-arrow-up-short"></i>+6.2%
                        </span>
                        <h2 class="kpi-value mb-0">24,350</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- البطاقة 4: إجمالي الطلبات -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center">
                    <i class="bi bi-cart3"></i>
                </div>
                <div class="text-start">
                    <span class="kpi-label d-block mb-1">إجمالي الطلبات</span>
                    <div class="d-flex align-items-baseline justify-content-end gap-2">
                        <span class="kpi-growth d-inline-flex align-items-center">
                            <i class="bi bi-arrow-up-short"></i>+18.6%
                        </span>
                        <h2 class="kpi-value mb-0">12,680</h2>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 2. الصف الثاني: 3 بطاقات للرسوم البيانية والخرائط بحجم متناسق ================= -->
    <section class="row g-3 mb-3">
        <!-- البطاقة اليمنى: نمو عدد الصيدليات -->
        <div class="col-12 col-lg-4">
            <div class="dashboard-card rounded-4 p-3 h-100 d-flex flex-column">
                <div class="card-section-header d-flex align-items-center gap-2 mb-2">
                    <span class="header-icon-badge rounded-2 d-inline-flex align-items-center justify-content-center">
                        <i class="bi bi-bar-chart-fill"></i>
                    </span>
                    <h3 class="card-section-title mb-0">نمو عدد الصيدليات</h3>
                </div>
                <div class="chart-canvas-wrapper flex-grow-1 position-relative">
                    <canvas id="pharmaciesGrowthChart"></canvas>
                </div>
            </div>
        </div>

        <!-- البطاقة الوسطى: حالة التراخيص -->
        <div class="col-12 col-lg-4">
            <div class="dashboard-card rounded-4 p-3 h-100 d-flex flex-column">
                <div class="card-section-header d-flex align-items-center gap-2 mb-2">
                    <span class="header-icon-badge rounded-2 d-inline-flex align-items-center justify-content-center">
                        <i class="bi bi-file-earmark-check-fill"></i>
                    </span>
                    <h3 class="card-section-title mb-0">حالة التراخيص</h3>
                </div>

                <div class="d-flex align-items-center justify-content-between gap-3 my-auto py-1">
                    <div class="doughnut-canvas-box position-relative flex-shrink-0">
                        <canvas id="licensesStatusChart"></canvas>
                        <div class="doughnut-center-label text-center">
                            <span class="doughnut-total d-block fw-bolder">126</span>
                            <span class="doughnut-subtext d-block">صيدلية</span>
                        </div>
                    </div>

                    <ul class="list-unstyled mb-0 flex-grow-1 d-flex flex-column gap-2">
                        <li class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <span class="legend-dot legend-dot-active rounded-circle"></span>
                                <span class="legend-text">ساري</span>
                            </div>
                            <span class="legend-count fw-bold">102</span>
                        </li>
                        <li class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <span class="legend-dot legend-dot-pending rounded-circle"></span>
                                <span class="legend-text">قيد المراجعة</span>
                            </div>
                            <span class="legend-count fw-bold">14</span>
                        </li>
                        <li class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <span class="legend-dot legend-dot-expired rounded-circle"></span>
                                <span class="legend-text">منتهي</span>
                            </div>
                            <span class="legend-count fw-bold">10</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- البطاقة اليسرى: توزيع الصيدليات حسب المحافظة -->
        <div class="col-12 col-lg-4">
            <div class="dashboard-card rounded-4 p-3 h-100 d-flex flex-column">
                <div class="card-section-header d-flex align-items-center gap-2 mb-2">
                    <span class="header-icon-badge rounded-2 d-inline-flex align-items-center justify-content-center">
                        <i class="bi bi-geo-alt-fill"></i>
                    </span>
                    <h3 class="card-section-title mb-0">توزيع الصيدليات حسب المحافظة</h3>
                </div>

                <div class="row g-2 align-items-center my-auto">
                    <div class="col-5">
                        <ul class="list-unstyled mb-0 d-flex flex-column gap-1 governorate-stats-list">
                            <li class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="gov-dot gov-dot-1 rounded-circle"></span>
                                    <span class="gov-name">صنعاء</span>
                                </div>
                                <span class="gov-value fw-bold">38</span>
                            </li>
                            <li class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="gov-dot gov-dot-2 rounded-circle"></span>
                                    <span class="gov-name">تعز</span>
                                </div>
                                <span class="gov-value fw-bold">17</span>
                            </li>
                            <li class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="gov-dot gov-dot-3 rounded-circle"></span>
                                    <span class="gov-name">الحديدة</span>
                                </div>
                                <span class="gov-value fw-bold">12</span>
                            </li>
                            <li class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="gov-dot gov-dot-4 rounded-circle"></span>
                                    <span class="gov-name">إب</span>
                                </div>
                                <span class="gov-value fw-bold">10</span>
                            </li>
                            <li class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="gov-dot gov-dot-5 rounded-circle"></span>
                                    <span class="gov-name">بقية المحافظات</span>
                                </div>
                                <span class="gov-value fw-bold">49</span>
                            </li>
                        </ul>
                    </div>

                    <div class="col-7 d-flex align-items-center justify-content-center">
                        <svg class="yemen-vector-map w-100" viewBox="0 0 360 220" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="خريطة توزيع الصيدليات في الجمهورية اليمنية">
                            <path d="M268 42 L338 56 L325 112 L262 126 L254 78 Z" fill="#99e2d8" stroke="#ffffff" stroke-width="1.5"/>
                            <path d="M168 58 L268 42 L254 78 L262 126 L186 146 L162 104 Z" fill="#6fd3c4" stroke="#ffffff" stroke-width="1.5"/>
                            <path d="M128 96 L162 104 L186 146 L142 168 L116 135 Z" fill="#84dcd0" stroke="#ffffff" stroke-width="1.5"/>
                            <path d="M88 52 L168 58 L162 104 L128 96 L96 82 Z" fill="#99e2d8" stroke="#ffffff" stroke-width="1.5"/>
                            <path d="M96 82 L128 96 L116 135 L86 124 L82 98 Z" fill="#6fd3c4" stroke="#ffffff" stroke-width="1.5"/>
                            <path d="M36 46 L88 52 L96 82 L64 92 L32 76 Z" fill="#84dcd0" stroke="#ffffff" stroke-width="1.5"/>
                            <path d="M64 92 L82 98 L86 124 L62 128 L54 108 Z" fill="#0d6e58" stroke="#ffffff" stroke-width="1.5"/>
                            <path d="M32 76 L64 92 L54 108 L52 148 L34 144 Z" fill="#2cb9a0" stroke="#ffffff" stroke-width="1.5"/>
                            <path d="M62 128 L86 124 L116 135 L104 162 L74 152 Z" fill="#52c7b4" stroke="#ffffff" stroke-width="1.5"/>
                            <path d="M54 134 L74 134 L76 156 L54 156 Z" fill="#45c4b0" stroke="#ffffff" stroke-width="1.5"/>
                            <path d="M34 144 L54 156 L72 156 L66 184 L38 182 Z" fill="#139a88" stroke="#ffffff" stroke-width="1.5"/>
                            <path d="M72 156 L104 162 L142 168 L112 184 L66 184 Z" fill="#6fd3c4" stroke="#ffffff" stroke-width="1.5"/>
                            <ellipse cx="292" cy="186" rx="18" ry="7" fill="#6fd3c4" stroke="#ffffff" stroke-width="1.5"/>
                            <ellipse cx="262" cy="188" rx="6" ry="3" fill="#84dcd0"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 3. الصف الثالث: جدول الأنشطة (يمين) + الإحصائيات والإجراءات (يسار) ================= -->
    <section class="row g-3 align-items-stretch">

        <!-- الجانب الأيمن (8 أعمدة): جدول آخر الأنشطة في المنصة بتصميم نظيف ومحكم -->
        <div class="col-12 col-lg-8">
            <div class="dashboard-card rounded-4 p-3 h-100 d-flex flex-column">
                <div class="card-section-header d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="header-icon-badge rounded-2 d-inline-flex align-items-center justify-content-center">
                            <i class="bi bi-clock-history"></i>
                        </span>
                        <h3 class="card-section-title mb-0">آخر الأنشطة في المنصة</h3>
                    </div>
                    <a href="{{ route('admin.system.logs') }}" class="text-decoration-none small fw-bold brand-teal-text">
                        عرض الكل <i class="bi bi-arrow-left-short"></i>
                    </a>
                </div>

                <div class="table-responsive activities-table-wrap">
                    <table class="table table-borderless align-middle mb-0 activities-table text-end">
                        <thead>
                            <tr>
                                <th scope="col">النشاط والعملية</th>
                                <th scope="col">المنفّذ</th>
                                <th scope="col" class="text-center">الوقت</th>
                                <th scope="col" class="text-center">الحالة</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="activity-dot-icon d-inline-flex align-items-center justify-content-center">
                                            <i class="bi bi-shop-window"></i>
                                        </span>
                                        <span class="activity-title">تسجيل صيدلية جديدة (صيدلية الشفاء - تعز)</span>
                                    </div>
                                </td>
                                <td class="activity-user text-nowrap">
                                    <i class="bi bi-person-circle text-muted ms-1"></i>أ. محمد صالح
                                </td>
                                <td class="activity-time text-center text-nowrap font-monospace">11:32 ص</td>
                                <td class="text-center">
                                    <span class="status-badge status-done rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-check-circle-fill"></i> تم
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="activity-dot-icon d-inline-flex align-items-center justify-content-center">
                                            <i class="bi bi-file-earmark-medical"></i>
                                        </span>
                                        <span class="activity-title">طلب ترخيص صيدلية (صيدلية الأمل - إب)</span>
                                    </div>
                                </td>
                                <td class="activity-user text-nowrap">
                                    <i class="bi bi-person-circle text-muted ms-1"></i>أ. سارة عبدالله
                                </td>
                                <td class="activity-time text-center text-nowrap font-monospace">10:24 ص</td>
                                <td class="text-center">
                                    <span class="status-badge status-pending rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-hourglass-split"></i> قيد المراجعة
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="activity-dot-icon d-inline-flex align-items-center justify-content-center">
                                            <i class="bi bi-capsule"></i>
                                        </span>
                                        <span class="activity-title">إضافة دواء جديد (Panadol 500 mg)</span>
                                    </div>
                                </td>
                                <td class="activity-user text-nowrap">
                                    <i class="bi bi-person-circle text-muted ms-1"></i>م. خالد المليكي
                                </td>
                                <td class="activity-time text-center text-nowrap font-monospace">09:40 ص</td>
                                <td class="text-center">
                                    <span class="status-badge status-done rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-check-circle-fill"></i> تم
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="activity-dot-icon d-inline-flex align-items-center justify-content-center">
                                            <i class="bi bi-pencil-square"></i>
                                        </span>
                                        <span class="activity-title">تحديث بيانات صيدلية (صيدلية الحياة - صنعاء)</span>
                                    </div>
                                </td>
                                <td class="activity-user text-nowrap">
                                    <i class="bi bi-person-circle text-muted ms-1"></i>أ. عبدالله علي
                                </td>
                                <td class="activity-time text-center text-nowrap font-monospace">أمس 04:18 م</td>
                                <td class="text-center">
                                    <span class="status-badge status-done rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-check-circle-fill"></i> تم
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="activity-dot-icon d-inline-flex align-items-center justify-content-center">
                                            <i class="bi bi-headset"></i>
                                        </span>
                                        <span class="activity-title">استلام شكوى وبلاغ من مستخدم</span>
                                    </div>
                                </td>
                                <td class="activity-user text-nowrap">
                                    <i class="bi bi-shield-check text-muted ms-1"></i>خدمة العملاء
                                </td>
                                <td class="activity-time text-center text-nowrap font-monospace">أمس 02:05 م</td>
                                <td class="text-center">
                                    <span class="status-badge status-processing rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-gear-fill"></i> جاري المعالجة
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- الجانب الأيسر (4 أعمدة): إحصائيات سريعة + إجراءات سريعة المحدثة -->
        <div class="col-12 col-lg-4 d-flex flex-column gap-3">

            <!-- 1. إحصائيات سريعة -->
            <div class="dashboard-card rounded-4 p-3">
                <div class="card-section-header d-flex align-items-center gap-2 mb-2">
                    <span class="header-icon-badge rounded-2 d-inline-flex align-items-center justify-content-center">
                        <i class="bi bi-pie-chart-fill"></i>
                    </span>
                    <h3 class="card-section-title mb-0">إحصائيات سريعة</h3>
                </div>

                <div class="row g-2">
                    <div class="col-6">
                        <div class="mini-stat-card rounded-3 p-2 d-flex align-items-center gap-2">
                            <span class="mini-stat-icon mini-icon-green rounded-3 d-inline-flex align-items-center justify-content-center">
                                <i class="bi bi-check-circle"></i>
                            </span>
                            <div class="lh-sm">
                                <div class="mini-stat-number fw-bolder">102</div>
                                <div class="mini-stat-label">ترخيص ساري</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="mini-stat-card rounded-3 p-2 d-flex align-items-center gap-2">
                            <span class="mini-stat-icon mini-icon-amber rounded-3 d-inline-flex align-items-center justify-content-center">
                                <i class="bi bi-file-earmark-text"></i>
                            </span>
                            <div class="lh-sm">
                                <div class="mini-stat-number fw-bolder">14</div>
                                <div class="mini-stat-label">قيد المراجعة</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="mini-stat-card rounded-3 p-2 d-flex align-items-center gap-2">
                            <span class="mini-stat-icon mini-icon-emerald rounded-3 d-inline-flex align-items-center justify-content-center">
                                <i class="bi bi-megaphone"></i>
                            </span>
                            <div class="lh-sm">
                                <div class="mini-stat-number fw-bolder">12</div>
                                <div class="mini-stat-label">عرض نشط</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="mini-stat-card rounded-3 p-2 d-flex align-items-center gap-2">
                            <span class="mini-stat-icon mini-icon-teal rounded-3 d-inline-flex align-items-center justify-content-center">
                                <i class="bi bi-headset"></i>
                            </span>
                            <div class="lh-sm">
                                <div class="mini-stat-number fw-bolder">24</div>
                                <div class="mini-stat-label">شكوى وبلاغ</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. إجراءات سريعة (إضافة مشرف، إضافة دواء، مراجعة التراخيص، إضافة صنف جديد، التقارير والإحصائيات) -->
            <div class="dashboard-card rounded-4 p-3 flex-grow-1 d-flex flex-column justify-content-between">
                <div class="card-section-header d-flex align-items-center gap-2 mb-2">
                    <span class="header-icon-badge rounded-2 d-inline-flex align-items-center justify-content-center">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </span>
                    <h3 class="card-section-title mb-0">إجراءات سريعة</h3>
                </div>

                <div class="row g-2" id="quickActionsList">
                    <!-- 1. إضافة مشرف -->
                    <div class="col-6">
                        <a href="{{ route('admin.users.index') }}" class="btn quick-action-btn active rounded-3 p-2 h-100 w-100 d-flex flex-column align-items-center justify-content-center gap-1 text-decoration-none">
                            <span class="quick-action-icon rounded-2 d-inline-flex align-items-center justify-content-center">
                                <i class="bi bi-person-plus-fill"></i>
                            </span>
                            <span class="quick-action-text fw-bold text-center">إضافة مشرف</span>
                        </a>
                    </div>

                    <!-- 2. إضافة دواء -->
                    <div class="col-6">
                        <a href="{{ route('admin.medicines.index') }}" class="btn quick-action-btn rounded-3 p-2 h-100 w-100 d-flex flex-column align-items-center justify-content-center gap-1 text-decoration-none">
                            <span class="quick-action-icon rounded-2 d-inline-flex align-items-center justify-content-center">
                                <i class="bi bi-capsule"></i>
                            </span>
                            <span class="quick-action-text fw-bold text-center">إضافة دواء</span>
                        </a>
                    </div>

                    <!-- 3. مراجعة التراخيص -->
                    <div class="col-6">
                        <a href="{{ route('admin.pharmacies.pharmacies') }}" class="btn quick-action-btn rounded-3 p-2 h-100 w-100 d-flex flex-column align-items-center justify-content-center gap-1 text-decoration-none">
                            <span class="quick-action-icon rounded-2 d-inline-flex align-items-center justify-content-center">
                                <i class="bi bi-shield-check"></i>
                            </span>
                            <span class="quick-action-text fw-bold text-center">مراجعة التراخيص</span>
                        </a>
                    </div>

                    <!-- 4. إضافة صنف جديد -->
                    <div class="col-6">
                        <a href="{{ route('admin.categories.index') }}" class="btn quick-action-btn rounded-3 p-2 h-100 w-100 d-flex flex-column align-items-center justify-content-center gap-1 text-decoration-none">
                            <span class="quick-action-icon rounded-2 d-inline-flex align-items-center justify-content-center">
                                <i class="bi bi-tags-fill"></i>
                            </span>
                            <span class="quick-action-text fw-bold text-center">إضافة صنف جديد</span>
                        </a>
                    </div>

                    <!-- 5. التقارير والإحصائيات -->
                    <div class="col-12">
                        <a href="{{ route('admin.reports.reports') }}" class="btn quick-action-btn rounded-3 py-2 px-3 w-100 d-flex align-items-center justify-content-center gap-2 text-decoration-none">
                            <i class="bi bi-bar-chart-line-fill"></i>
                            <span class="quick-action-text fw-bold">التقارير والإحصائيات</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </section>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const quickBtns = document.querySelectorAll('#quickActionsList .quick-action-btn');
    quickBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            quickBtns.forEach(item => item.classList.remove('active'));
            this.classList.add('active');
        });
    });

    Chart.defaults.font.family = "'Cairo', sans-serif";
    Chart.defaults.color = '#64748b';

    // 1. مخطط نمو عدد الصيدليات
    const growthCtx = document.getElementById('pharmaciesGrowthChart');
    if (growthCtx) {
        const ctx = growthCtx.getContext('2d');
        const areaGradient = ctx.createLinearGradient(0, 0, 0, 165);
        areaGradient.addColorStop(0, 'rgba(19, 194, 150, 0.28)');
        areaGradient.addColorStop(1, 'rgba(19, 194, 150, 0.01)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر'],
                datasets: [{
                    label: 'عدد الصيدليات',
                    data: [82, 90, 96, 104, 113, 120, 130],
                    borderColor: '#13C296',
                    backgroundColor: areaGradient,
                    borderWidth: 2.5,
                    tension: 0.35,
                    fill: true,
                    pointBackgroundColor: '#13C296',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 1.5,
                    pointRadius: 3.8,
                    pointHoverRadius: 5.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: { top: 4, left: 6, right: 2, bottom: 0 } },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        rtl: true,
                        backgroundColor: '#0c2545',
                        titleFont: { family: 'Cairo', size: 12 },
                        bodyFont: { family: 'Cairo', size: 12 },
                        padding: 8,
                        cornerRadius: 8
                    }
                },
                scales: {
                    x: {
                        reverse: true,
                        grid: { display: false },
                        border: { display: false },
                        ticks: {
                            maxRotation: 0,
                            minRotation: 0,
                            autoSkip: false,
                            font: { size: 10, weight: '700' },
                            color: '#64748b'
                        }
                    },
                    y: {
                        position: 'right',
                        min: 60,
                        max: 140,
                        ticks: {
                            stepSize: 20,
                            font: { size: 10, weight: '600' },
                            color: '#64748b'
                        },
                        border: { display: false },
                        grid: { color: 'rgba(148, 163, 184, 0.14)', drawTicks: false }
                    }
                }
            }
        });
    }

    // 2. مخطط حالة التراخيص
    const licensesCtx = document.getElementById('licensesStatusChart');
    if (licensesCtx) {
        new Chart(licensesCtx, {
            type: 'doughnut',
            data: {
                labels: ['ساري', 'قيد المراجعة', 'منتهي'],
                datasets: [{
                    data: [102, 14, 10],
                    backgroundColor: ['#0d7a5f', '#f59e0b', '#ef4444'],
                    borderColor: 'transparent',
                    borderWidth: 2,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        rtl: true,
                        backgroundColor: '#0c2545',
                        padding: 8,
                        cornerRadius: 8
                    }
                }
            }
        });
    }
});
</script>
@endpush