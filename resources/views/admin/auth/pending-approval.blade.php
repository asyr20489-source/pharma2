<!DOCTYPE html>
<html lang="ar" dir="rtl" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلبك قيد المراجعة | ترياق</title>

    <!-- خط Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 RTL & Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/admin/auth.css'])
</head>
<body>

<div class="tr-auth-wrapper">
    <main class="tr-auth-container">

        <!-- ============ 1. القسم البصري ============ -->
        <section class="tr-visual-side">
            <div class="tr-visual-bg-decor"></div>

            <div class="tr-glass-card">
                <span class="tr-3d-visual-icon">
                    <i class="bi bi-hourglass-split"></i>
                </span>

                <h3 class="fw-bolder mb-3 text-white">طلبك في أيدٍ أمينة</h3>
                <p class="small text-white-50 lh-lg mb-4">
                    يقوم فريق إدارة ترياق حالياً بمراجعة ترخيص الصيدلية ووثائق مزاولة المهنة. تستغرق عملية التدقيق عادةً أقل من 24 ساعة.
                </p>

                <a href="mailto:support@teryaq.ye"
                   class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold small">
                    <i class="bi bi-headset ms-1"></i>
                    <span>تواصل مع الدعم الفني</span>
                </a>
            </div>
        </section>

        <!-- ============ 2. قسم حالة الطلب ============ -->
        <section class="tr-form-side">
            <div class="form-box">

                <div class="text-center mb-4">
                    <div class="tr-brand-badge d-inline-flex align-items-center justify-content-center mb-3">
                        <i class="bi bi-clock-history fs-3"></i>
                    </div>
                    <h1 class="h5 fw-bolder tr-text-main mb-1">تم استلام طلبك بنجاح!</h1>
                    <p class="small tr-text-muted mb-0">
                        سنرسل لك إشعاراً عبر البريد الإلكتروني والهاتف فور تفعيل حسابك.
                    </p>
                </div>

                <!-- بطاقة ملخص الطلب -->
                <div class="rounded-4 border p-3 mb-4 bg-body-tertiary">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small tr-text-muted fw-semibold">اسم الصيدلية</span>
                        <span class="small tr-text-main fw-bold">صيدلية الشفاء الحديثة</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small tr-text-muted fw-semibold">رقم الطلب</span>
                        <span class="small tr-text-main fw-bold font-monospace" dir="ltr">#TRQ-2026-0842</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="small tr-text-muted fw-semibold">حالة المراجعة</span>
                        <span class="badge rounded-pill text-bg-warning bg-opacity-25 text-warning-emphasis border border-warning-subtle px-3 py-1 fw-bold">
                            <i class="bi bi-hourglass-top ms-1"></i>قيد المراجعة
                        </span>
                    </div>
                </div>

                <!-- خطوات التحقق -->
                <ul class="list-unstyled d-flex flex-column gap-3 mb-4 px-1">
                    <li class="d-flex align-items-center gap-3">
                        <span class="badge rounded-circle text-bg-success p-2">
                            <i class="bi bi-check-lg"></i>
                        </span>
                        <div>
                            <div class="small fw-bold tr-text-main">إنشاء الحساب وبيانات المالك</div>
                            <div class="small tr-text-muted" style="font-size: 0.76rem;">تم الحفظ بنجاح</div>
                        </div>
                    </li>

                    <li class="d-flex align-items-center gap-3">
                        <span class="badge rounded-circle text-bg-success p-2">
                            <i class="bi bi-check-lg"></i>
                        </span>
                        <div>
                            <div class="small fw-bold tr-text-main">رفع الترخيص والوثائق الرسمية</div>
                            <div class="small tr-text-muted" style="font-size: 0.76rem;">تم استلام 4 مرفقات</div>
                        </div>
                    </li>

                    <li class="d-flex align-items-center gap-3">
                        <span class="badge rounded-circle text-bg-warning text-dark p-2">
                            <i class="bi bi-search"></i>
                        </span>
                        <div>
                            <div class="small fw-bold tr-text-main">تدقيق واعتماد إدارة ترياق</div>
                            <div class="small tr-text-muted" style="font-size: 0.76rem;">جاري مراجعة الوثائق حالياً</div>
                        </div>
                    </li>

                    <li class="d-flex align-items-center gap-3 opacity-50">
                        <span class="badge rounded-circle text-bg-secondary p-2">
                            <i class="bi bi-shop"></i>
                        </span>
                        <div>
                            <div class="small fw-bold tr-text-main">تفعيل لوحة الصيدلية ونقطة البيع</div>
                            <div class="small tr-text-muted" style="font-size: 0.76rem;">بانتظار الاعتماد النهائي</div>
                        </div>
                    </li>
                </ul>

                <!-- أزرار الإجراءات -->
                <div class="d-grid gap-2">
                    <a href="{{ url()->current() }}" class="btn tr-btn-teal rounded-pill py-2 fw-bold">
                        <i class="bi bi-arrow-clockwise ms-1"></i>
                        <span>تحديث حالة الطلب</span>
                    </a>

                    <a href="{{ route('admin.auth.login') }}" class="btn tr-btn-prev rounded-pill py-2 fw-bold">
                        <i class="bi bi-box-arrow-right ms-1"></i>
                        <span>العودة لصفحة تسجيل الدخول</span>
                    </a>
                </div>

                <!-- رابط الدعم للهواتف -->
                <div class="text-center mt-3 d-lg-none">
                    <a href="mailto:support@teryaq.ye" class="small fw-bold tr-link-teal text-decoration-none">
                        <i class="bi bi-headset ms-1"></i>تواصل مع الدعم الفني
                    </a>
                </div>

            </div>
        </section>

    </main>
</div>

</body>
</html>