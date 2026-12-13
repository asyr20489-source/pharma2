<!DOCTYPE html>
<html lang="ar" dir="rtl" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التحقق من الهوية | ترياق</title>

    <!-- خط Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 RTL & Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/admin/auth.css', 'resources/js/auth-otp.js'])
</head>
<body>

<div class="tr-auth-wrapper">
    <main class="tr-auth-container">

        <!-- ============ 1. القسم البصري ============ -->
        <section class="tr-visual-side">
            <div class="tr-visual-bg-decor"></div>

            <div class="tr-glass-card">
                <span class="tr-3d-visual-icon">
                    <i class="bi bi-patch-check-fill"></i>
                </span>

                <h3 class="fw-bolder mb-3 text-white">حماية إضافية لحسابك</h3>
                <p class="small text-white-50 lh-lg mb-4">
                    أدخل رمز التحقق المكون من 6 أرقام من تطبيق المصادقة أو الرسالة المرسلة إليك لتأكيد هويتك والمتابعة بأمان.
                </p>

                <a href="{{ url('/admin.auth.login') }}"
                   class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold small">
                    <i class="bi bi-arrow-right-short fs-5 align-middle"></i>
                    <span>العودة لتسجيل الدخول</span>
                </a>
            </div>
        </section>

        <!-- ============ 2. قسم نموذج التحقق ============ -->
        <section class="tr-form-side">
            <div class="form-box">

                <div class="text-center mb-4">
                    <div class="tr-brand-badge d-inline-flex align-items-center justify-content-center mb-3">
                        <i class="bi bi-shield-check fs-3"></i>
                    </div>
                    <h1 class="h5 fw-bolder tr-text-main mb-1" id="verifyTitle">التحقق بخطوتين (OTP / 2FA)</h1>
                    <p class="small tr-text-muted mb-0" id="verifySubtitle">
                        أدخل الرمز المكون من 6 أرقام للمتابعة إلى حسابك
                    </p>
                </div>

                <form action="#" method="POST" id="otpVerifyForm">
                    @csrf

                    <!-- ===== وضع 1: إدخال رمز الـ 6 أرقام (OTP / 2FA) ===== -->
                    <div id="otpCodeSection">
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
                        <input type="hidden" name="code" id="otpHiddenInput">

                        <!-- عدّاد إعادة الإرسال -->
                        <div class="text-center mb-4">
                            <span class="small tr-text-muted" id="otpTimerText">
                                لم يصلك الرمز؟ إعادة الإرسال خلال
                                <strong class="tr-link-teal font-monospace" id="otpCountdown">60</strong> ثانية
                            </span>
                            <button type="button"
                                    id="otpResendBtn"
                                    class="btn btn-link tr-link-teal fw-bold small p-0 text-decoration-none d-none">
                                <i class="bi bi-arrow-clockwise ms-1"></i>إعادة إرسال الرمز
                            </button>
                        </div>
                    </div>

                    <!-- ===== وضع 2: إدخال رمز الاسترداد الاحتياطي (في حال فقدان الهاتف) ===== -->
                    <div id="recoveryCodeSection" class="d-none mb-4">
                        <label for="recovery_code" class="form-label tr-text-main fw-bold small">
                            رمز الاسترداد الاحتياطي
                        </label>
                        <div class="input-group">
                            <span class="input-group-text tr-field-addon rounded-start-3">
                                <i class="bi bi-key-fill"></i>
                            </span>
                            <input type="text"
                                   id="recovery_code"
                                   name="recovery_code"
                                   class="form-control tr-field rounded-end-3 font-monospace text-center"
                                   dir="ltr"
                                   placeholder="XXXX-XXXX">
                        </div>
                    </div>

                    <button type="submit" class="btn tr-btn-teal w-100 rounded-pill py-2 fw-bold mb-3">
                        <i class="bi bi-shield-fill-check ms-1"></i>
                        <span>تأكيد ومتابعة</span>
                    </button>

                    <!-- زر التبديل بين رمز التطبيق ورمز الاسترداد -->
                    <div class="text-center">
                        <button type="button"
                                id="toggleRecoveryMode"
                                class="btn btn-link tr-link-teal fw-bold small p-0 text-decoration-none">
                            <i class="bi bi-key ms-1"></i>استخدام رمز الاسترداد الاحتياطي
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