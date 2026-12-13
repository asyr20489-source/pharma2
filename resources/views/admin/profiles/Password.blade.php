@extends('layouts.admin')

@section('title', 'الأمان والحماية وكلمة المرور')

@push('styles')
    @vite(['resources/css/admin/pharmacies.css'])
@endpush

@section('content')
@php
    // بيانات تجريبية ثابتة (Static Dummy Data)
    $securityKpis = [
        [
            'label'      => 'المصادقة الثنائية (2FA)',
            'value'      => 'مفعّلة عبر التطبيق',
            'icon'       => 'bi-key-fill',
            'icon_class' => '',
        ],
        [
            'label'      => 'آخر تحديث لكلمة المرور',
            'value'      => 'منذ 24 يوماً',
            'icon'       => 'bi-shield-check',
            'icon_class' => 'bg-info bg-opacity-10 text-info border-info border-opacity-25',
        ],
        [
            'label'      => 'الجلسات النشطة حالياً',
            'value'      => '2 أجهزة متصلة',
            'icon'       => 'bi-laptop',
            'icon_class' => 'bg-primary bg-opacity-10 text-primary border-primary border-opacity-25',
        ],
    ];

    $sessions = [
        [
            'device'   => 'Windows 11 • Chrome',
            'location' => 'صنعاء، اليمن',
            'ip'       => '192.168.1.45',
            'last'     => 'نشط الآن',
            'current'  => true,
            'icon'     => 'bi-display',
        ],
        [
            'device'   => 'iPhone 15 • Safari',
            'location' => 'عدن، اليمن',
            'ip'       => '41.223.18.90',
            'last'     => 'قبل 3 ساعات',
            'current'  => false,
            'icon'     => 'bi-phone',
        ],
        [
            'device'   => 'macOS Sonoma • Firefox',
            'location' => 'تعز، اليمن',
            'ip'       => '134.35.72.110',
            'last'     => 'أمس 06:18 م',
            'current'  => false,
            'icon'     => 'bi-laptop',
        ],
    ];

    $backupCodes = [
        '4821-7739', '1057-6294', '8386-2140',
        '5519-0873', '2764-9188', '6032-4517',
    ];
@endphp

<div class="container-fluid px-0">

    {{-- ============ 1. ترويسة الصفحة المدمجة ============ --}}
    <div class="tr-page-header-bar d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="tr-page-title-icon d-inline-flex align-items-center justify-content-center flex-shrink-0">
                <i class="bi bi-shield-lock-fill"></i>
            </span>
            <h1 class="tr-page-title-text mb-0">الأمان والحماية وكلمة المرور</h1>
        </div>

        <span class="badge rounded-pill tr-badge-approved px-3 py-2 small fw-bold d-inline-flex align-items-center gap-2">
            <i class="bi bi-shield-fill-check"></i>
            <span>مستوى الأمان: مرتفع</span>
        </span>
    </div>

    {{-- ============ 2. بطاقات مؤشرات الأمان ============ --}}
    <section class="row g-3 mb-3">
        @foreach ($securityKpis as $kpi)
            <div class="col-12 col-md-4">
                <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="tr-text-muted small fw-bold d-block mb-1">{{ $kpi['label'] }}</span>
                        <div class="tr-text-main fw-bolder">{{ $kpi['value'] }}</div>
                    </div>
                    <div class="tr-kpi-icon-sm rounded-3 {{ $kpi['icon_class'] }} d-flex align-items-center justify-content-center flex-shrink-0">
                        <i class="bi {{ $kpi['icon'] }} fs-4"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </section>

    {{-- ============ 3. المحتوى الرئيسي ============ --}}
    <section class="row g-3">

        {{-- ---------- البطاقة الأولى: تحديث كلمة المرور ---------- --}}
        <div class="col-12 col-lg-6">
            <div class="tr-pharma-card rounded-4 p-4 h-100 d-flex flex-column">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="tr-pharma-avatar-sm rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0">
                        <i class="bi bi-key"></i>
                    </span>
                    <div>
                        <h2 class="h6 fw-bolder mb-0 tr-text-main">تحديث كلمة المرور</h2>
                        <span class="tr-text-muted small">يُنصح بتغيير كلمة المرور دورياً لحماية الحساب</span>
                    </div>
                </div>

                <form action="#" method="POST" class="flex-grow-1 d-flex flex-column">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label tr-text-main fw-bold small">كلمة المرور الحالية</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text tr-field-addon rounded-start-3"><i class="bi bi-lock"></i></span>
                            <input type="password" id="current_password" name="current_password"
                                   class="form-control tr-field" dir="ltr" autocomplete="current-password" required>
                            <button class="btn tr-btn-subtle rounded-end-3 px-3" type="button"
                                    data-password-toggle="current_password"
                                    aria-label="إظهار كلمة المرور">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="new_password" class="form-label tr-text-main fw-bold small">كلمة المرور الجديدة</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text tr-field-addon rounded-start-3"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" id="new_password" name="new_password"
                                   class="form-control tr-field" dir="ltr" autocomplete="new-password" required>
                            <button class="btn tr-btn-subtle rounded-end-3 px-3" type="button"
                                    data-password-toggle="new_password"
                                    aria-label="إظهار كلمة المرور">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="new_password_confirmation" class="form-label tr-text-main fw-bold small">تأكيد كلمة المرور الجديدة</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text tr-field-addon rounded-start-3"><i class="bi bi-shield-lock"></i></span>
                            <input type="password" id="new_password_confirmation" name="new_password_confirmation"
                                   class="form-control tr-field" dir="ltr" autocomplete="new-password" required>
                            <button class="btn tr-btn-subtle rounded-end-3 px-3" type="button"
                                    data-password-toggle="new_password_confirmation"
                                    aria-label="إظهار كلمة المرور">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="tr-pharma-inner-box rounded-3 p-3 mb-4">
                        <div class="fw-bold small tr-text-main mb-2 d-flex align-items-center gap-1">
                            <i class="bi bi-info-circle text-success"></i>
                            <span>شروط كلمة المرور القوية</span>
                        </div>
                        <ul class="small tr-text-muted mb-0 ps-3 d-flex flex-column gap-1">
                            <li>8 أحرف على الأقل</li>
                            <li>تحتوي على أحرف كبيرة وصغيرة (A-Z, a-z)</li>
                            <li>تحتوي على أرقام ورموز خاصة (@, #, $)</li>
                        </ul>
                    </div>

                    <div class="mt-auto d-flex justify-content-end">
                        <button type="submit" class="btn btn-sm tr-btn-teal rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2">
                            <i class="bi bi-check2-circle"></i>
                            <span>حفظ كلمة المرور</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ---------- البطاقة الثانية: المصادقة الثنائية ---------- --}}
        <div class="col-12 col-lg-6">
            <div class="tr-pharma-card rounded-4 p-4 h-100 d-flex flex-column">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="tr-pharma-avatar-sm rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0">
                        <i class="bi bi-phone-vibrate"></i>
                    </span>
                    <div>
                        <h2 class="h6 fw-bolder mb-0 tr-text-main">التحقق بخطوتين (2FA)</h2>
                        <span class="tr-text-muted small">طبقة حماية إضافية عند تسجيل الدخول</span>
                    </div>
                </div>

                <div class="tr-pharma-inner-box rounded-3 p-3 d-flex align-items-center justify-content-between gap-3 mb-4">
                    <div>
                        <div class="fw-bold small tr-text-main">تفعيل المصادقة الثنائية</div>
                        <div class="small tr-text-muted">عبر Google Authenticator أو Authy</div>
                    </div>
                    <div class="form-check form-switch m-0">
                        <input class="form-check-input" type="checkbox" role="switch"
                               id="two_factor_toggle" name="two_factor" checked>
                        <label class="form-check-label small fw-bold text-success" for="two_factor_toggle">مفعّلة</label>
                    </div>
                </div>

                <div class="text-center mb-4">
                    <div class="tr-pharma-inner-box rounded-4 p-3 d-inline-flex flex-column align-items-center mb-3">
                        <div class="d-flex align-items-center justify-content-center rounded-3 bg-body p-3">
                            <i class="bi bi-qr-code display-1 tr-text-main"></i>
                        </div>
                        <span class="small tr-text-muted mt-2 fw-semibold">امسح الرمز من تطبيق المصادقة</span>
                    </div>

                    <div class="small tr-text-muted mb-2">أو أدخل المفتاح يدوياً</div>
                    <div class="d-flex align-items-center justify-content-center gap-2 flex-wrap">
                        <code class="font-monospace px-3 py-1 rounded-pill tr-badge-license user-select-all" dir="ltr">JBSW Y3DP EHPK 3PXP</code>
                        <button type="button"
                                class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-1 small d-inline-flex align-items-center gap-1"
                                data-copy-text="JBSWY3DPEHPK3PXP">
                            <i class="bi bi-clipboard"></i>
                            <span>نسخ المفتاح</span>
                        </button>
                    </div>
                </div>

                <hr class="tr-divider my-3 mt-auto">

                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <div class="fw-bold small tr-text-main">رموز الاسترداد الاحتياطية</div>
                        <p class="small tr-text-muted mb-0">تُستخدم للدخول في حال فقدان هاتفك</p>
                    </div>
                    <button type="button" class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-1"
                            data-bs-toggle="modal" data-bs-target="#backupCodesModal">
                        <i class="bi bi-arrow-clockwise"></i>
                        <span>توليد الرموز</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- ---------- البطاقة الثالثة: الجلسات النشطة ---------- --}}
        <div class="col-12">
            <div class="tr-pharma-card rounded-4 p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="tr-pharma-avatar-sm rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="bi bi-display"></i>
                        </span>
                        <div>
                            <h2 class="h6 fw-bolder mb-0 tr-text-main">الجلسات النشطة والأجهزة المتصلة حالياً</h2>
                            <span class="tr-text-muted small">مراقبة الأجهزة التي سجلت الدخول بحسابك الإداري</span>
                        </div>
                    </div>

                    <button type="button" class="btn btn-sm tr-btn-danger-soft rounded-pill px-3 py-2 d-inline-flex align-items-center gap-1">
                        <i class="bi bi-box-arrow-left"></i>
                        <span>تسجيل الخروج من جميع الأجهزة الأخرى</span>
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table tr-users-table text-end align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">الجهاز ونظام التشغيل</th>
                                <th scope="col">الموقع وعنوان IP</th>
                                <th scope="col">آخر نشاط</th>
                                <th scope="col">الحالة / الإجراء</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sessions as $session)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi {{ $session['icon'] }} text-success"></i>
                                            <span class="fw-bold tr-text-main">{{ $session['device'] }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="tr-text-main fw-semibold small">{{ $session['location'] }}</div>
                                        <div class="small tr-text-muted font-monospace" dir="ltr">{{ $session['ip'] }}</div>
                                    </td>
                                    <td class="small tr-text-muted font-monospace">{{ $session['last'] }}</td>
                                    <td>
                                        @if ($session['current'])
                                            <span class="badge rounded-pill tr-badge-approved px-2 py-1 small fw-bold d-inline-flex align-items-center gap-1">
                                                <i class="bi bi-check-circle-fill"></i>
                                                <span>الجلسة الحالية</span>
                                            </span>
                                        @else
                                            <button type="button" class="btn btn-sm tr-btn-danger-soft rounded-pill px-3 py-1 small d-inline-flex align-items-center gap-1">
                                                <i class="bi bi-box-arrow-right"></i>
                                                <span>إنهاء الجلسة</span>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </section>
</div>

{{-- ============ نافذة رموز الاسترداد (Modal) ============ --}}
<div class="modal fade" id="backupCodesModal" tabindex="-1" aria-labelledby="backupCodesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-warning bg-opacity-10 text-warning p-2 d-inline-flex">
                        <i class="bi bi-key-fill fs-5"></i>
                    </span>
                    <h2 class="modal-title h6 fw-bold tr-text-main mb-0" id="backupCodesModalLabel">رموز الطوارئ الجديدة</h2>
                </div>
                <button type="button" class="btn-close ms-0 me-auto" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-warning small d-flex align-items-start gap-2 mb-3 rounded-3">
                    <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                    <span>ستُلغى الرموز السابقة فور توليد الرموز الجديدة. احفظها الآن في مكان آمن.</span>
                </div>
                <div class="row g-2" dir="ltr">
                    @foreach ($backupCodes as $code)
                        <div class="col-6">
                            <div class="tr-pharma-inner-box rounded-3 py-2 text-center font-monospace fw-bold tr-text-main user-select-all">{{ $code }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="modal-footer tr-divider px-4 py-3 gap-2">
                <button type="button" class="btn btn-sm tr-btn-subtle rounded-pill px-4" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-sm tr-btn-teal rounded-pill px-4 d-inline-flex align-items-center gap-1">
                    <i class="bi bi-download"></i>
                    <span>تنزيل الرموز</span>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection