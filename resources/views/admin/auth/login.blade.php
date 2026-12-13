<!DOCTYPE html>
<html lang="ar" dir="rtl" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول وإنشاء حساب | ترياق</title>

    <!-- خط Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 RTL & Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/admin/auth.css', 'resources/js/auth.js'])
</head>
<body>

<!-- الحاوية الأب الكبيرة التي تضم القسمين -->
<div class="tr-auth-wrapper">
    <main class="tr-auth-container" id="authContainer">

        <!-- ============ 1. القسم البصري المتحرّك (بحواف دائرية) ============ -->
        <section class="tr-visual-side">
            <div class="tr-visual-bg-decor"></div>

            <div class="tr-glass-card">
                <span class="tr-3d-visual-icon">
                    <i class="bi bi-shield-plus"></i>
                </span>

                <div class="tr-switch-text-container">
                    <!-- رسالة وضع تسجيل الدخول -->
                    <div class="tr-switch-text for-login">
                        <h3 class="fw-bolder mb-3 text-white">أهلاً بك مجدداً في ترياق!</h3>
                        <p class="small text-white-50 lh-lg mb-4">
                            سجّل دخولك لمتابعة إدارة الصيدلية، المخزون، ونقطة البيع بكل سهولة وأمان.
                        </p>
                        <button type="button"
                                class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold small"
                                data-auth-toggle="register">
                            <i class="bi bi-person-plus-fill ms-1"></i>
                            <span>إنشاء حساب صيدلية جديد</span>
                        </button>
                    </div>

                    <!-- رسالة وضع إنشاء حساب -->
                    <div class="tr-switch-text for-register">
                        <h3 class="fw-bolder mb-3 text-white">انضم إلى شبكة ترياق!</h3>
                        <p class="small text-white-50 lh-lg mb-4">
                            أكمل خطوات التسجيل الثلاث وارفع وثائق الصيدلية لتفعيل حسابك والظهور للمرضى في منطقتك.
                        </p>
                        <button type="button"
                                class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold small"
                                data-auth-toggle="login">
                            <i class="bi bi-box-arrow-in-right ms-1"></i>
                            <span>لديك حساب؟ تسجيل الدخول</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============ 2. قسم النماذج ============ -->
        <section class="tr-form-side">

            <!-- ---------------- أ) نموذج تسجيل الدخول ---------------- -->
            <div class="form-box login-form-box" id="loginFormBox">
                <div class="text-center mb-4">
                    <div class="tr-brand-badge d-inline-flex align-items-center justify-content-center mb-2">
                        <i class="bi bi-capsule-pill fs-3"></i>
                    </div>
                    <h1 class="h5 fw-bolder tr-text-main mb-1">تسجيل الدخول إلى ترياق</h1>
                    <p class="small tr-text-muted mb-0">أدخل بياناتك للمتابعة</p>
                </div>

                <!-- الدخول عبر Google -->
                <a href="{{ url('/auth/google') }}"
                   class="btn btn-google w-100 rounded-pill py-2 d-flex align-items-center justify-content-center gap-2 mb-3">
                    <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#EA4335" d="M12 5.04c1.7 0 3.2.6 4.4 1.7l3.3-3.3C17.7 1.5 15 0 12 0 7.3 0 3.4 3.8 2 8.6l3.9 3c1.4-4.2 5.3-6.6 6.1-6.6z"/>
                        <path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5c-.3 1.5-1.1 2.8-2.4 3.7l3.7 2.9c2.2-2 3.7-5 3.7-8.7z"/>
                        <path fill="#FBBC05" d="M5.9 14.8c-.2-.7-.4-1.5-.4-2.8s.2-2.1.4-2.8L2 6.2c-.8 1.6-1.3 3.4-1.3 5.8s.5 4.2 1.3 5.8l3.9-3z"/>
                        <path fill="#34A853" d="M12 24c3.2 0 6-.1 8.2-2.9l-3.7-2.9c-1.1.8-2.5 1.2-4.5 1.2-4.2 0-7.7-2.8-9-6.6l-3.9 3c1.4 4.8 5.3 8.2 10.9 8.2z"/>
                    </svg>
                    <span>المتابعة باستخدام Google</span>
                </a>

                <div class="tr-separator">أو عبر البريد الإلكتروني</div>

                <form action="#" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="login_email" class="form-label tr-text-main fw-bold small">البريد الإلكتروني</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text tr-field-addon rounded-start-3"><i class="bi bi-envelope"></i></span>
                            <input type="email" id="login_email" name="email" class="form-control tr-field rounded-end-3" dir="ltr" placeholder="name@teryaq.ye" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="login_password" class="form-label tr-text-main fw-bold small mb-0">كلمة المرور</label>
                            <a href="{{ route('admin.auth.forgot-password') }}" class="small text-decoration-none fw-bold tr-link-teal">نسيت كلمة المرور؟</a>
                        </div>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text tr-field-addon rounded-start-3"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" id="login_password" name="password" class="form-control tr-field" dir="ltr" placeholder="••••••••" required>
                            <button class="btn tr-btn-eye rounded-end-3" type="button" data-password-toggle="login_password" aria-label="إظهار كلمة المرور">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="remember_me" name="remember">
                        <label class="form-check-label small tr-text-muted fw-semibold" for="remember_me">تذكرني على هذا الجهاز</label>
                    </div>

                    <button type="submit" class="btn tr-btn-teal w-100 rounded-pill py-2 fw-bold">
                        <span>تسجيل الدخول</span>
                        <i class="bi bi-arrow-left-short fs-5 align-middle"></i>
                    </button>
                </form>

                <div class="text-center mt-4 d-lg-none">
                    <span class="small tr-text-muted">ليس لديك حساب؟</span>
                    <button type="button" class="btn btn-link tr-link-teal fw-bold small p-0 text-decoration-none" data-auth-toggle="register">
                        إنشاء حساب جديد
                    </button>
                </div>
            </div>

            <!-- ---------------- ب) نموذج إنشاء حساب (3 مراحل) ---------------- -->
            <div class="form-box register-form-box" id="registerFormBox">
                <div class="text-center mb-3">
                    <h1 class="h5 fw-bolder tr-text-main mb-1">إنشاء حساب صيدلية جديد</h1>
                    <p class="small tr-text-muted mb-0" id="stepSubtitle">المرحلة 1 من 3: البيانات الشخصية والحساب</p>
                </div>

                <!-- شريط المراحل (خط + 3 نقاط) -->
                <div class="tr-stepper mb-4" id="registerStepper">
                    <div class="tr-stepper-track">
                        <div class="tr-stepper-fill" id="stepperFill"></div>
                    </div>
                    <div class="tr-step-item active" data-step-dot="1">
                        <span class="tr-step-dot">1</span>
                        <span class="tr-step-label">الحساب</span>
                    </div>
                    <div class="tr-step-item" data-step-dot="2">
                        <span class="tr-step-dot">2</span>
                        <span class="tr-step-label">الصيدلية</span>
                    </div>
                    <div class="tr-step-item" data-step-dot="3">
                        <span class="tr-step-dot">3</span>
                        <span class="tr-step-label">الوثائق</span>
                    </div>
                </div>

                <form action="{{ route('admin.auth.verify-otp') }}" method="POST" enctype="multipart/form-data" id="multiStepRegisterForm">
                    @csrf

                    <!-- ===== المرحلة 1: بيانات الحساب ===== -->
                    <div class="tr-step-pane active" data-step="1">
                        <div class="mb-2">
                            <label for="reg_name" class="form-label tr-text-main fw-bold small mb-1">الاسم الكامل</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text tr-field-addon rounded-start-3"><i class="bi bi-person"></i></span>
                                <input type="text" id="reg_name" name="name" class="form-control tr-field rounded-end-3" placeholder="الاسم الثلاثي للمالك" required>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label for="reg_email" class="form-label tr-text-main fw-bold small mb-1">البريد الإلكتروني</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text tr-field-addon rounded-start-3"><i class="bi bi-envelope"></i></span>
                                <input type="email" id="reg_email" name="email" class="form-control tr-field rounded-end-3" dir="ltr" placeholder="owner@pharmacy.ye" required>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label for="reg_phone" class="form-label tr-text-main fw-bold small mb-1">رقم الهاتف</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text tr-field-addon rounded-start-3"><i class="bi bi-telephone"></i></span>
                                <input type="tel" id="reg_phone" name="phone" class="form-control tr-field rounded-end-3" dir="ltr" placeholder="77xxxxxxx" required>
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-12 col-sm-6">
                                <label for="reg_password" class="form-label tr-text-main fw-bold small mb-1">كلمة السر</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text tr-field-addon rounded-start-3"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" id="reg_password" name="password" class="form-control tr-field" dir="ltr" placeholder="••••••••" required>
                                    <button class="btn tr-btn-eye rounded-end-3 px-2" type="button" data-password-toggle="reg_password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="reg_password_confirmation" class="form-label tr-text-main fw-bold small mb-1">تأكيد كلمة السر</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text tr-field-addon rounded-start-3"><i class="bi bi-shield-lock"></i></span>
                                    <input type="password" id="reg_password_confirmation" name="password_confirmation" class="form-control tr-field" dir="ltr" placeholder="••••••••" required>
                                    <button class="btn tr-btn-eye rounded-end-3 px-2" type="button" data-password-toggle="reg_password_confirmation">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== المرحلة 2: بيانات الصيدلية ===== -->
                    <div class="tr-step-pane" data-step="2">
                        <div class="mb-2">
                            <label for="pharmacy_name" class="form-label tr-text-main fw-bold small mb-1">اسم الصيدلية</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text tr-field-addon rounded-start-3"><i class="bi bi-shop"></i></span>
                                <input type="text" id="pharmacy_name" name="pharmacy_name" class="form-control tr-field rounded-end-3" placeholder="مثال: صيدلية الشفاء الحديثة" required>
                            </div>
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-12 col-sm-6">
                                <label for="license_number" class="form-label tr-text-main fw-bold small mb-1">رقم الترخيص</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text tr-field-addon rounded-start-3"><i class="bi bi-card-heading"></i></span>
                                    <input type="text" id="license_number" name="license_number" class="form-control tr-field rounded-end-3" dir="ltr" placeholder="LIC-2026-001" required>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="city" class="form-label tr-text-main fw-bold small mb-1">المدينة</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text tr-field-addon rounded-start-3"><i class="bi bi-building"></i></span>
                                    <select id="city" name="city" class="form-select tr-field rounded-end-3" required>
                                        <option value="" selected disabled>اختر المدينة...</option>
                                        <option value="صنعاء">صنعاء</option>
                                        <option value="عدن">عدن</option>
                                        <option value="تعز">تعز</option>
                                        <option value="إب">إب</option>
                                        <option value="الحديدة">الحديدة</option>
                                        <option value="المكلا">المكلا</option>
                                        <option value="ذمار">ذمار</option>
                                        <option value="مأرب">مأرب</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label for="detailed_address" class="form-label tr-text-main fw-bold small mb-1">الموقع التفصيلي (كتابة)</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text tr-field-addon rounded-start-3"><i class="bi bi-signpost-split"></i></span>
                                <input type="text" id="detailed_address" name="detailed_address" class="form-control tr-field rounded-end-3" placeholder="الشارع، الحي، بجوار معلم بارز..." required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label tr-text-main fw-bold small mb-1">الموقع الجغرافي (GPS)</label>
                            <div class="d-flex gap-2">
                                <input type="text" id="geo_location_display" class="form-control form-control-sm tr-field rounded-3" placeholder="لم يتم تحديد الإحداثيات بعد" readonly required>
                                <input type="hidden" id="latitude" name="latitude">
                                <input type="hidden" id="longitude" name="longitude">
                                <button type="button" id="detectLocationBtn" class="btn btn-sm tr-btn-outline-teal rounded-3 px-3 text-nowrap fw-bold">
                                    <i class="bi bi-geo-alt-fill ms-1"></i>رفع الموقع
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- ===== المرحلة 3: رفع الوثائق ===== -->
                    <div class="tr-step-pane" data-step="3">
                        <div class="mb-2">
                            <label for="license_image" class="form-label tr-text-main fw-bold small mb-1">
                                <i class="bi bi-file-earmark-medical text-success ms-1"></i>صورة ترخيص الصيدلية
                            </label>
                            <input type="file" id="license_image" name="license_image" class="form-control form-control-sm tr-field rounded-3" accept="image/*" required>
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-12 col-sm-6">
                                <label for="owner_id_front" class="form-label tr-text-main fw-bold small mb-1">
                                    <i class="bi bi-person-vcard text-success ms-1"></i>بطاقة المالك (أمام)
                                </label>
                                <input type="file" id="owner_id_front" name="owner_id_front" class="form-control form-control-sm tr-field rounded-3" accept="image/*" required>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="owner_id_back" class="form-label tr-text-main fw-bold small mb-1">
                                    <i class="bi bi-person-vcard-fill text-success ms-1"></i>بطاقة المالك (خلف)
                                </label>
                                <input type="file" id="owner_id_back" name="owner_id_back" class="form-control form-control-sm tr-field rounded-3" accept="image/*" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="practice_card_image" class="form-label tr-text-main fw-bold small mb-1">
                                <i class="bi bi-award text-success ms-1"></i>صورة بطاقة مزاولة المهنة للصيدلي
                            </label>
                            <input type="file" id="practice_card_image" name="practice_card_image" class="form-control form-control-sm tr-field rounded-3" accept="image/*" required>
                        </div>
                    </div>

                    <!-- أزرار التنقل بين المراحل -->
                    <div class="d-flex align-items-center justify-content-between gap-2 pt-2">
                        <button type="button" id="prevStepBtn" class="btn btn-sm tr-btn-prev rounded-pill px-3 py-2 fw-bold d-none">
                            <i class="bi bi-arrow-right-short fs-6 align-middle"></i>
                            <span>السابق</span>
                        </button>

                        <button type="button" id="nextStepBtn" class="btn btn-sm tr-btn-teal rounded-pill px-4 py-2 fw-bold flex-grow-1">
                            <span>التالي</span>
                            <i class="bi bi-arrow-left-short fs-5 align-middle"></i>
                        </button>
                    </div>
                </form>

                <div class="text-center mt-3 d-lg-none">
                    <span class="small tr-text-muted">لديك حساب بالفعل؟</span>
                    <button type="button" class="btn btn-link tr-link-teal fw-bold small p-0 text-decoration-none" data-auth-toggle="login">
                        تسجيل الدخول
                    </button>
                </div>
            </div>

        </section>

    </main>
</div>

</body>
</html>