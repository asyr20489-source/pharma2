<!DOCTYPE html>
<html lang="ar" dir="rtl" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>استعادة كلمة المرور | ترياق</title>

    <!-- خط Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 RTL & Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/admin/auth.css', 'resources/js/auth-reset.js'])
</head>
<body>

<div class="tr-auth-wrapper">
    <main class="tr-auth-container">

        <!-- ============ 1. القسم البصري (نفس هوية بطاقة الدخول) ============ -->
        <section class="tr-visual-side">
            <div class="tr-visual-bg-decor"></div>

            <div class="tr-glass-card">
                <span class="tr-3d-visual-icon">
                    <i class="bi bi-shield-lock-fill"></i>
                </span>

                <h3 class="fw-bolder mb-3 text-white">استعادة آمنة لحسابك</h3>
                <p class="small text-white-50 lh-lg mb-4">
                    لا تقلق، اتبع الخطوات الثلاث البسيطة للتحقق من هويتك عبر رمز التأكيد (OTP) وتعيين كلمة مرور جديدة قوية.
                </p>

                <a href="{{ route('admin.auth.login') }}"
                   class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold small">
                    <i class="bi bi-arrow-right-short fs-5 align-middle"></i>
                    <span>العودة لتسجيل الدخول</span>
                </a>
            </div>
        </section>

        <!-- ============ 2. قسم نموذج الاستعادة (3 مراحل) ============ -->
        <section class="tr-form-side">
            <div class="form-box">

                <div class="text-center mb-3">
                    <div class="tr-brand-badge d-inline-flex align-items-center justify-content-center mb-2">
                        <i class="bi bi-key-fill fs-3"></i>
                    </div>
                    <h1 class="h5 fw-bolder tr-text-main mb-1">استعادة كلمة المرور</h1>
                    <p class="small tr-text-muted mb-0" id="resetStepSubtitle">
                        المرحلة 1 من 3: أدخل البريد الإلكتروني أو رقم الهاتف
                    </p>
                </div>

                <!-- شريط المراحل (خط + 3 نقاط) -->
                <div class="tr-stepper mb-4">
                    <div class="tr-stepper-track">
                        <div class="tr-stepper-fill" id="resetStepperFill"></div>
                    </div>
                    <div class="tr-step-item active" data-reset-dot="1">
                        <span class="tr-step-dot">1</span>
                        <span class="tr-step-label">الحساب</span>
                    </div>
                    <div class="tr-step-item" data-reset-dot="2">
                        <span class="tr-step-dot">2</span>
                        <span class="tr-step-label">التحقق OTP</span>
                    </div>
                    <div class="tr-step-item" data-reset-dot="3">
                        <span class="tr-step-dot">3</span>
                        <span class="tr-step-label">كلمة السر</span>
                    </div>
                </div>

                <form action="#" method="POST" id="resetPasswordForm">
                    @csrf

                    <!-- ===== المرحلة 1: إدخال البريد أو الهاتف ===== -->
                    <div class="tr-step-pane active" data-reset-step="1">
                        <div class="mb-4">
                            <label for="reset_identifier" class="form-label tr-text-main fw-bold small">
                                البريد الإلكتروني أو رقم الهاتف
                            </label>
                            <div class="input-group">
                                <span class="input-group-text tr-field-addon rounded-start-3">
                                    <i class="bi bi-envelope-at"></i>
                                </span>
                                <input type="text"
                                       id="reset_identifier"
                                       name="identifier"
                                       class="form-control tr-field rounded-end-3"
                                       dir="ltr"
                                       placeholder="name@teryaq.ye / 77xxxxxxx"
                                       required>
                            </div>
                            <div class="form-text small tr-text-muted mt-2">
                                سنرسل لك رمز تحقق مكوناً من 6 أرقام لتأكيد هويتك.
                            </div>
                        </div>
                    </div>

                    <!-- ===== المرحلة 2: إدخال رمز التحقق OTP ===== -->
                    <div class="tr-step-pane" data-reset-step="2">
                        <div class="text-center mb-3">
                            <p class="small tr-text-muted mb-1">تم إرسال رمز التحقق إلى:</p>
                            <span class="fw-bold tr-text-main font-monospace small" id="sentTargetDisplay" dir="ltr">
                                name@teryaq.ye
                            </span>
                        </div>

                        <!-- 6 خانات للرمز -->
                        <div class="d-flex justify-content-center gap-2 mb-3" dir="ltr">
                            @for ($i = 1; $i <= 6; $i++)
                                <input type="text"
                                       inputmode="numeric"
                                       maxlength="1"
                                       class="form-control tr-field tr-otp-input text-center fw-bolder"
                                       data-otp-index="{{ $i }}"
                                       aria-label="الرقم {{ $i }}"
                                       required>
                            @endfor
                        </div>
                        <input type="hidden" name="otp_code" id="otpFullCode">

                        <!-- عدّاد إعادة الإرسال -->
                        <div class="text-center mb-4">
                            <span class="small tr-text-muted" id="resendTimerText">
                                يمكنك إعادة إرسال الرمز خلال <strong class="tr-link-teal font-monospace" id="otpCountdown">60</strong> ثانية
                            </span>
                            <button type="button"
                                    id="resendOtpBtn"
                                    class="btn btn-link tr-link-teal fw-bold small p-0 text-decoration-none d-none">
                                <i class="bi bi-arrow-clockwise ms-1"></i>إعادة إرسال الرمز
                            </button>
                        </div>
                    </div>

                    <!-- ===== المرحلة 3: تعيين كلمة المرور الجديدة ===== -->
                    <div class="tr-step-pane" data-reset-step="3">
                        <div class="mb-3">
                            <label for="new_password" class="form-label tr-text-main fw-bold small">كلمة المرور الجديدة</label>
                            <div class="input-group">
                                <span class="input-group-text tr-field-addon rounded-start-3"><i class="bi bi-lock-fill"></i></span>
                                <input type="password"
                                       id="new_password"
                                       name="password"
                                       class="form-control tr-field"
                                       dir="ltr"
                                       minlength="8"
                                       placeholder="••••••••"
                                       required>
                                <button class="btn tr-btn-eye rounded-end-3" type="button" data-password-toggle="new_password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="new_password_confirmation" class="form-label tr-text-main fw-bold small">تأكيد كلمة المرور الجديدة</label>
                            <div class="input-group">
                                <span class="input-group-text tr-field-addon rounded-start-3"><i class="bi bi-shield-lock"></i></span>
                                <input type="password"
                                       id="new_password_confirmation"
                                       name="password_confirmation"
                                       class="form-control tr-field"
                                       dir="ltr"
                                       minlength="8"
                                       placeholder="••••••••"
                                       required>
                                <button class="btn tr-btn-eye rounded-end-3" type="button" data-password-toggle="new_password_confirmation">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="small tr-text-muted mb-4">
                            <i class="bi bi-info-circle text-success ms-1"></i>
                            يجب أن لا تقل كلمة المرور عن 8 أحرف وتحتوي على أرقام ورموز.
                        </div>
                    </div>

                    <!-- أزرار التنقل -->
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <button type="button" id="resetPrevBtn" class="btn tr-btn-prev rounded-pill px-3 fw-bold d-none">
                            <i class="bi bi-arrow-right-short fs-5 align-middle"></i>
                            <span>السابق</span>
                        </button>

                        <button type="button" id="resetNextBtn" class="btn tr-btn-teal rounded-pill px-4 fw-bold flex-grow-1">
                            <span>إرسال رمز التحقق</span>
                            <i class="bi bi-send-fill me-1 small"></i>
                        </button>
                    </div>
                </form>

                <!-- رابط العودة للهواتف -->
                <div class="text-center mt-4 d-lg-none">
                    <a href="{{ url('/admin.auth.login') }}" class="small fw-bold tr-link-teal text-decoration-none">
                        <i class="bi bi-arrow-right-short align-middle"></i>العودة لتسجيل الدخول
                    </a>
                </div>

            </div>
        </section>

    </main>
</div>

</body>
</html>