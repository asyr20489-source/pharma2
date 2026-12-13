@extends('layouts.pharmacy')
@section('title', 'الرئيسية')
@section('heading', 'مرحباً، محمد')

@push('styles')
    @vite(['resources/css/pharmacy/dashboard.css'])
@endpush

@section('content')
    <div class="ph-dashboard-page">

        <!-- 1. صف البطاقات الإحصائية الأربع -->
        <section class="row g-3">
            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">أدوية في المخزون</span>
                        <div class="ph-stat-value-row">
                            <strong>١,٢٨٦</strong>
                            <span class="ph-trend-warn">١٢ منخفض</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon mint">
                        <i class="bi bi-capsule"></i>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">مبيعات الوردية</span>
                        <div class="ph-stat-value-row">
                            <strong>١٨٥,٤٠٠ <small>ر.ي</small></strong>
                            <span class="ph-trend-up">+٨٪</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon teal">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">حسابات الموظفين</span>
                        <div class="ph-stat-value-row">
                            <strong>٦</strong>
                            <span class="ph-trend-up">٤ نشطون</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon amber">
                        <i class="bi bi-person-badge"></i>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">عدد العملاء</span>
                        <div class="ph-stat-value-row">
                            <strong>٣١٨</strong>
                            <span class="ph-trend-up">+١٤ جديد</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon navy">
                        <i class="bi bi-people"></i>
                    </div>
                </article>
            </div>
        </section>

        <!-- 2. الصف الأوسط: نمو المبيعات + تنبيهات المخزون + أدوية قريبة الانتهاء -->
        <section class="row g-3">
            <div class="col-12 col-xl-5">
                <article class="ph-surface-card h-100 d-flex flex-column">
                    <div class="ph-card-header">
                        <div class="ph-card-title-group">
                            <span class="ph-mini-badge"><i class="bi bi-graph-up-arrow"></i></span>
                            <div>
                                <h2>نمو المبيعات</h2>
                                <p>أداء الصيدلية خلال آخر ٧ أشهر</p>
                            </div>
                        </div>
                        <span class="ph-period-badge">٧ أشهر</span>
                    </div>

                    <div class="ph-chart-summary">
                        <strong>١,٢٤٨,٥٠٠ <small>ر.ي</small></strong>
                        <span class="ph-trend-up">+١٨.٦٪</span>
                    </div>

                    <div class="ph-line-chart-box">
                        <svg viewBox="0 0 640 210" preserveAspectRatio="none" role="img" aria-label="رسم بياني لنمو المبيعات">
                            <defs>
                                <linearGradient id="phMintArea" x1="0" x2="0" y1="0" y2="1">
                                    <stop offset="0%" stop-color="#109488" stop-opacity="0.22" />
                                    <stop offset="100%" stop-color="#109488" stop-opacity="0.0" />
                                </linearGradient>
                            </defs>
                            <line class="ph-grid-line" x1="40" y1="30" x2="630" y2="30" />
                            <line class="ph-grid-line" x1="40" y1="80" x2="630" y2="80" />
                            <line class="ph-grid-line" x1="40" y1="130" x2="630" y2="130" />
                            <line class="ph-grid-line" x1="40" y1="180" x2="630" y2="180" />
                            <path class="ph-area-path"
                                d="M45 162 C95 144 120 152 150 132 S210 140 245 112 300 124 342 92 400 108 435 76 490 92 530 56 585 62 625 32 L625 180 L45 180Z" />
                            <path class="ph-line-path"
                                d="M45 162 C95 144 120 152 150 132 S210 140 245 112 300 124 342 92 400 108 435 76 490 92 530 56 585 62 625 32" />
                            <circle cx="150" cy="132" r="4.5" />
                            <circle cx="245" cy="112" r="4.5" />
                            <circle cx="342" cy="92" r="4.5" />
                            <circle cx="435" cy="76" r="4.5" />
                            <circle cx="530" cy="56" r="4.5" />
                            <circle cx="625" cy="32" r="4.5" />
                        </svg>
                    </div>

                    <div class="ph-months-row">
                        <span>مايو</span><span>يونيو</span><span>يوليو</span><span>أغسطس</span><span>سبتمبر</span><span>أكتوبر</span><span>نوفمبر</span>
                    </div>
                </article>
            </div>

            <div class="col-12 col-md-6 col-xl-3">
                <article class="ph-surface-card h-100 d-flex flex-column">
                    <div class="ph-card-header">
                        <div class="ph-card-title-group">
                            <span class="ph-mini-badge warn"><i class="bi bi-exclamation-triangle"></i></span>
                            <div>
                                <h2>تنبيهات المخزون</h2>
                                <p>أصناف قاربت على النفاد</p>
                            </div>
                        </div>
                    </div>

                    <div class="ph-alert-rows">
                        <div class="ph-alert-item">
                            <span class="ph-alert-name">باراسيتامول ٥٠٠ ملغ</span>
                            <span class="ph-pill-tag danger">٤ علب</span>
                        </div>
                        <div class="ph-alert-item">
                            <span class="ph-alert-name">أموكسيسيلين ٥٠٠ ملغ</span>
                            <span class="ph-pill-tag warning">٨ علب</span>
                        </div>
                        <div class="ph-alert-item">
                            <span class="ph-alert-name">فيتامين C ١٠٠٠ ملغ</span>
                            <span class="ph-pill-tag warning">١١ علبة</span>
                        </div>
                        <div class="ph-alert-item">
                            <span class="ph-alert-name">إيبوبروفين ٤٠٠ ملغ</span>
                            <span class="ph-pill-tag danger">٣ علب</span>
                        </div>
                    </div>

                    <a href="#" class="ph-card-link mt-auto">عرض الكل <i class="bi bi-arrow-left-short"></i></a>
                </article>
            </div>

            <div class="col-12 col-md-6 col-xl-4">
                <article class="ph-surface-card h-100 d-flex flex-column">
                    <div class="ph-card-header">
                        <div class="ph-card-title-group">
                            <span class="ph-mini-badge danger"><i class="bi bi-calendar-x"></i></span>
                            <div>
                                <h2>أدوية قريبة الانتهاء</h2>
                                <p>تشغيلات تتطلب متابعة الصلاحية</p>
                            </div>
                        </div>
                    </div>

                    <div class="ph-alert-rows">
                        <div class="ph-alert-item">
                            <span class="ph-alert-name">أوجمنتين ١ جم</span>
                            <span class="ph-pill-tag danger">١٢ يوماً</span>
                        </div>
                        <div class="ph-alert-item">
                            <span class="ph-alert-name">فولتارين ٥٠ ملغ</span>
                            <span class="ph-pill-tag warning">٢١ يوماً</span>
                        </div>
                        <div class="ph-alert-item">
                            <span class="ph-alert-name">أوميبرازول ٢٠ ملغ</span>
                            <span class="ph-pill-tag warning">٢٨ يوماً</span>
                        </div>
                        <div class="ph-alert-item">
                            <span class="ph-alert-name">سيتريزين ١٠ ملغ</span>
                            <span class="ph-pill-tag danger">٩ أيام</span>
                        </div>
                    </div>

                    <a href="#" class="ph-card-link mt-auto">عرض الكل <i class="bi bi-arrow-left-short"></i></a>
                </article>
            </div>
        </section>

        <!-- 3. الصف السفلي: آخر الأنشطة + إحصائيات سريعة وإجراءات سريعة فوق بعض -->
        <section class="row g-3 align-items-start">
            <div class="col-12 col-xl-8">
                <article class="ph-surface-card">
                    <div class="ph-card-header">
                        <div class="ph-card-title-group">
                            <span class="ph-mini-badge"><i class="bi bi-clock-history"></i></span>
                            <div>
                                <h2>آخر الأنشطة في الصيدلية</h2>
                                <p>سجل الفواتير والعمليات اليومية</p>
                            </div>
                        </div>
                        <a href="#" class="ph-card-link">عرض الكل <i class="bi bi-arrow-left-short"></i></a>
                    </div>

                    <div class="table-responsive">
                        <table class="table ph-activity-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>النشاط والعملية</th>
                                    <th>المنفذ / العميل</th>
                                    <th>الوقت</th>
                                    <th>المبلغ</th>
                                    <th>الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="ph-activity-cell">
                                            <span class="ph-row-icon mint"><i class="bi bi-receipt"></i></span>
                                            <span>فاتورة بيع #0489</span>
                                        </div>
                                    </td>
                                    <td>عميل نقدي</td>
                                    <td class="text-nowrap">١١:٣٢ ص</td>
                                    <td class="fw-bold text-nowrap">١٢,٥٠٠ ر.ي</td>
                                    <td><span class="ph-badge-status success"><i class="bi bi-check-circle-fill"></i> مكتملة</span></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="ph-activity-cell">
                                            <span class="ph-row-icon teal"><i class="bi bi-bag-plus"></i></span>
                                            <span>طلب حجز دواء #0488</span>
                                        </div>
                                    </td>
                                    <td>سارة أحمد</td>
                                    <td class="text-nowrap">١٠:٢٤ ص</td>
                                    <td class="fw-bold text-nowrap">٨,٢٠٠ ر.ي</td>
                                    <td><span class="ph-badge-status warning"><i class="bi bi-clock"></i> قيد التجهيز</span></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="ph-activity-cell">
                                            <span class="ph-row-icon mint"><i class="bi bi-receipt"></i></span>
                                            <span>فاتورة بيع #0487</span>
                                        </div>
                                    </td>
                                    <td>محمد علي</td>
                                    <td class="text-nowrap">٠٩:٤٠ ص</td>
                                    <td class="fw-bold text-nowrap">٢١,٠٠٠ ر.ي</td>
                                    <td><span class="ph-badge-status success"><i class="bi bi-check-circle-fill"></i> مكتملة</span></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="ph-activity-cell">
                                            <span class="ph-row-icon navy"><i class="bi bi-box-seam"></i></span>
                                            <span>تحديث كميات المخزون</span>
                                        </div>
                                    </td>
                                    <td>محمد العريقي</td>
                                    <td class="text-nowrap">٠٨:٥٥ ص</td>
                                    <td class="text-muted">—</td>
                                    <td><span class="ph-badge-status success"><i class="bi bi-check-circle-fill"></i> تم</span></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="ph-activity-cell">
                                            <span class="ph-row-icon teal"><i class="bi bi-truck"></i></span>
                                            <span>فاتورة شراء #PUR-114</span>
                                        </div>
                                    </td>
                                    <td>مؤسسة الدواء</td>
                                    <td class="text-nowrap">٠٨:٢٠ ص</td>
                                    <td class="fw-bold text-nowrap">٩٤,٠٠٠ ر.ي</td>
                                    <td><span class="ph-badge-status success"><i class="bi bi-check-circle-fill"></i> مكتملة</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </article>
            </div>

            <div class="col-12 col-xl-4 d-flex flex-column gap-3">
                <!-- إحصائيات سريعة -->
                <article class="ph-surface-card">
                    <div class="ph-card-header mb-2">
                        <div class="ph-card-title-group">
                            <span class="ph-mini-badge"><i class="bi bi-speedometer2"></i></span>
                            <div>
                                <h2>إحصائيات سريعة</h2>
                                <p>ملخص وردية اليوم</p>
                            </div>
                        </div>
                    </div>

                    <div class="ph-mini-stats-grid">
                        <div class="ph-mini-stat-box">
                            <div>
                                <strong>٢٤</strong>
                                <span>فاتورة صادرة</span>
                            </div>
                            <i class="bi bi-receipt-cutoff text-success"></i>
                        </div>
                        <div class="ph-mini-stat-box">
                            <div>
                                <strong>٢</strong>
                                <span>مرتجعات اليوم</span>
                            </div>
                            <i class="bi bi-arrow-return-left text-warning"></i>
                        </div>
                        <div class="ph-mini-stat-box">
                            <div>
                                <strong>٤</strong>
                                <span>رسائل مرضى</span>
                            </div>
                            <i class="bi bi-chat-dots text-primary"></i>
                        </div>
                        <div class="ph-mini-stat-box">
                            <div>
                                <strong>مفتوحة</strong>
                                <span>وردية الصندوق</span>
                            </div>
                            <i class="bi bi-safe2 text-success"></i>
                        </div>
                    </div>
                </article>

                <!-- إجراءات سريعة -->
                <article class="ph-surface-card">
                    <div class="ph-card-header mb-2">
                        <div class="ph-card-title-group">
                            <span class="ph-mini-badge"><i class="bi bi-lightning-charge"></i></span>
                            <div>
                                <h2>إجراءات سريعة</h2>
                                <p>اختصارات العمليات اليومية</p>
                            </div>
                        </div>
                    </div>

                    <div class="ph-quick-actions-grid">
                        <a href="#" class="ph-action-tile primary">
                            <i class="bi bi-cart-plus"></i>
                            <span>عملية بيع جديدة</span>
                        </a>
                        <a href="#" class="ph-action-tile">
                            <i class="bi bi-capsule"></i>
                            <span>إضافة دواء للمخزون</span>
                        </a>
                        <a href="#" class="ph-action-tile">
                            <i class="bi bi-clipboard2-check"></i>
                            <span>بدء جرد المخزون</span>
                        </a>
                        <a href="#" class="ph-action-tile">
                            <i class="bi bi-bar-chart-line"></i>
                            <span>التقارير المالية</span>
                        </a>
                    </div>
                </article>
            </div>
        </section>

    </div>
@endsection