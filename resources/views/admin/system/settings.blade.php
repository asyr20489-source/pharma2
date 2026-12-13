@extends('layouts.admin')

@section('title', 'إعدادات النظام والمنصة العامة')

@push('styles')
    @vite(['resources/css/admin/pharmacies.css'])
@endpush

@section('content')
<div class="container-fluid px-0">

    <form action="#" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- ================= 1. ترويسة الصفحة الأنيقة (اسم الصفحة + زر الحفظ السريع) ================= -->
        <div class="tr-page-header-bar d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div class="d-flex align-items-center gap-2">
                <span class="tr-page-title-icon d-inline-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-sliders"></i>
                </span>
                <h1 class="tr-page-title-text mb-0">إعدادات النظام والمنصة العامة</h1>
            </div>

            <button type="submit" class="btn btn-sm tr-btn-teal rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2">
                <i class="bi bi-check2-circle fs-6"></i>
                <span>حفظ جميع التغييرات</span>
            </button>
        </div>

        <!-- ================= 2. شريط أقسام التهيئة في الأعلى (بدون سكرول) ================= -->
        <section class="tr-pharma-card rounded-4 p-2 px-3 mb-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <ul class="nav nav-pills tr-filter-pills p-1 rounded-pill d-inline-flex flex-wrap align-items-center gap-1"
                    id="settingsTabs"
                    role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-pill px-3 py-1 fw-bold small d-inline-flex align-items-center gap-1"
                                id="general-settings-tab"
                                data-bs-toggle="pill"
                                data-bs-target="#general-settings"
                                type="button"
                                role="tab"
                                aria-controls="general-settings"
                                aria-selected="true">
                            <i class="bi bi-building-gear"></i>
                            <span>العامة والهوية</span>
                        </button>
                    </li>

                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill px-3 py-1 fw-bold small d-inline-flex align-items-center gap-1"
                                id="pharmacy-search-settings-tab"
                                data-bs-toggle="pill"
                                data-bs-target="#pharmacy-search-settings"
                                type="button"
                                role="tab"
                                aria-controls="pharmacy-search-settings"
                                aria-selected="false">
                            <i class="bi bi-geo-alt-fill"></i>
                            <span>البحث والصيدليات</span>
                        </button>
                    </li>

                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill px-3 py-1 fw-bold small d-inline-flex align-items-center gap-1"
                                id="payment-methods-settings-tab"
                                data-bs-toggle="pill"
                                data-bs-target="#payment-methods-settings"
                                type="button"
                                role="tab"
                                aria-controls="payment-methods-settings"
                                aria-selected="false">
                            <i class="bi bi-wallet2"></i>
                            <span>المحافظ والدفع</span>
                        </button>
                    </li>

                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill px-3 py-1 fw-bold small d-inline-flex align-items-center gap-1"
                                id="maintenance-security-settings-tab"
                                data-bs-toggle="pill"
                                data-bs-target="#maintenance-security-settings"
                                type="button"
                                role="tab"
                                aria-controls="maintenance-security-settings"
                                aria-selected="false">
                            <i class="bi bi-shield-lock-fill"></i>
                            <span>الصيانة والأمان</span>
                        </button>
                    </li>
                </ul>

                <span class="tr-text-muted small fw-semibold d-none d-xxl-inline-flex align-items-center gap-1">
                    <i class="bi bi-info-circle text-success"></i>
                    <span>اختر القسم المطلوب لتعديل إعداداته</span>
                </span>
            </div>
        </section>

        <!-- ================= 3. بطاقة محتوى الإعدادات بعرض كامل ================= -->
        <section class="tr-pharma-card rounded-4 p-3 p-xl-4 mb-3">
            <div class="tab-content" id="settingsTabsContent">

                <!-- ======================================================================
                     التبويب 1: الإعدادات العامة والهوية (#general-settings)
                     ====================================================================== -->
                <div class="tab-pane fade show active" id="general-settings" role="tabpanel" aria-labelledby="general-settings-tab" tabindex="0">
                    <div class="d-flex align-items-center gap-2 pb-3 mb-3 border-bottom tr-divider">
                        <span class="rounded-3 bg-success bg-opacity-10 text-success p-2 d-inline-flex">
                            <i class="bi bi-building-gear fs-5"></i>
                        </span>
                        <div>
                            <h2 class="h6 tr-text-main fw-bolder mb-0">الإعدادات العامة وهوية المنصة</h2>
                            <small class="tr-text-muted">البيانات التعريفية وقنوات التواصل الرسمية والشعار</small>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="site_name_ar" class="form-label tr-text-main fw-bold small">
                                اسم المنصة بالعربية <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="site_name_ar"
                                   name="settings[site_name_ar]"
                                   class="form-control tr-field rounded-3"
                                   value="ترياق"
                                   required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="site_name_en" class="form-label tr-text-main fw-bold small">
                                اسم المنصة بالإنجليزية <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="site_name_en"
                                   name="settings[site_name_en]"
                                   class="form-control tr-field rounded-3 font-monospace"
                                   value="Teryaq"
                                   dir="ltr"
                                   required>
                        </div>

                        <div class="col-12">
                            <label for="meta_description" class="form-label tr-text-main fw-bold small">
                                الوصف المختصر للمنصة
                            </label>
                            <textarea id="meta_description"
                                      name="settings[meta_description]"
                                      rows="2"
                                      class="form-control tr-field rounded-3"
                                      style="height: auto;">منصة ترياق الطبية الذكية — دليلك الشامل للبحث عن الأدوية والبدائل الطبية، ومعرفة أقرب الصيدليات المعتمدة في اليمن.</textarea>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="support_email" class="form-label tr-text-main fw-bold small">
                                البريد الإلكتروني للدعم الفني <span class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-sm" dir="ltr">
                                <span class="input-group-text tr-field-addon rounded-start-3">
                                    <i class="bi bi-envelope-fill text-success"></i>
                                </span>
                                <input type="email"
                                       id="support_email"
                                       name="settings[support_email]"
                                       class="form-control tr-field rounded-end-3 font-monospace"
                                       value="support@teryaq.ye"
                                       required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="support_whatsapp" class="form-label tr-text-main fw-bold small">
                                هاتف / واتساب خدمة العملاء <span class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-sm" dir="ltr">
                                <span class="input-group-text tr-field-addon rounded-start-3">
                                    <i class="bi bi-whatsapp text-success"></i>
                                </span>
                                <input type="text"
                                       id="support_whatsapp"
                                       name="settings[support_whatsapp]"
                                       class="form-control tr-field rounded-end-3 font-monospace"
                                       value="+967 777 000 123"
                                       required>
                            </div>
                        </div>

                        <div class="col-12 pt-1">
                            <label for="site_logo" class="form-label tr-text-main fw-bold small d-block mb-2">
                                شعار المنصة الرسمي
                            </label>
                            <div class="tr-pharma-inner-box rounded-4 p-3 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="tr-pharma-avatar-sm rounded-3 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                        <i class="bi bi-capsule-pill"></i>
                                    </div>
                                    <div>
                                        <div class="tr-text-main fw-bolder small">الشعار الحالي المعتمد (teryaq-logo.svg)</div>
                                        <div class="tr-text-muted small">الأبعاد الموصى بها: 240 × 64 بكسل بصيغة SVG أو PNG شفاف</div>
                                    </div>
                                </div>

                                <div class="flex-shrink-0">
                                    <input type="file"
                                           id="site_logo"
                                           name="site_logo"
                                           class="form-control form-control-sm tr-field rounded-3"
                                           accept="image/*">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ======================================================================
                     التبويب 2: إعدادات البحث والصيدليات (#pharmacy-search-settings)
                     ====================================================================== -->
                <div class="tab-pane fade" id="pharmacy-search-settings" role="tabpanel" aria-labelledby="pharmacy-search-settings-tab" tabindex="0">
                    <div class="d-flex align-items-center gap-2 pb-3 mb-3 border-bottom tr-divider">
                        <span class="rounded-3 bg-info bg-opacity-10 text-info p-2 d-inline-flex">
                            <i class="bi bi-geo-alt-fill fs-5"></i>
                        </span>
                        <div>
                            <h2 class="h6 tr-text-main fw-bolder mb-0">إعدادات البحث الجغرافي والصيدليات</h2>
                            <small class="tr-text-muted">ضبط خوارزمية البحث عن الأقرب جغرافياً وصلاحيات الصيدليات</small>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label for="default_search_radius_km" class="form-label tr-text-main fw-bold small">
                                النطاق الجغرافي الافتراضي للبحث <span class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-sm">
                                <input type="number"
                                       min="1"
                                       max="100"
                                       id="default_search_radius_km"
                                       name="settings[default_search_radius_km]"
                                       class="form-control tr-field rounded-start-3 font-monospace"
                                       value="10"
                                       dir="ltr"
                                       required>
                                <span class="input-group-text tr-field-addon rounded-end-3 fw-bold small">كم (KM)</span>
                            </div>
                            <div class="tr-text-muted small mt-1">أقصى مسافة افتراضية لعرض الصيدليات القريبة من موقع المريض.</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="default_currency" class="form-label tr-text-main fw-bold small">
                                العملة الافتراضية لعرض أسعار الأدوية <span class="text-danger">*</span>
                            </label>
                            <select id="default_currency" name="settings[default_currency]" class="form-select tr-field rounded-3 fw-semibold" required>
                                <option value="YER" selected>ريال يمني (ر.ي - YER)</option>
                                <option value="SAR">ريال سعودي (ر.س - SAR)</option>
                                <option value="USD">دولار أمريكي ($ - USD)</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        <div class="tr-pharma-inner-box rounded-4 p-3 d-flex align-items-center justify-content-between gap-3">
                            <div>
                                <label class="form-check-label tr-text-main fw-bolder small d-block mb-1" for="enable_smart_alternatives">
                                    <i class="bi bi-eyedropper text-success ms-1"></i>تفعيل نظام اقتراح البدائل الطبية الذكية
                                </label>
                                <span class="tr-text-muted small">
                                    اقتراح الأدوية البديلة المطابقة في المادة الفعالة تلقائياً عند نفاد الدواء المطلوب.
                                </span>
                            </div>
                            <div class="form-check form-switch mb-0 flex-shrink-0">
                                <input class="form-check-input" type="checkbox" role="switch" id="enable_smart_alternatives" name="settings[enable_smart_alternatives]" value="1" checked>
                            </div>
                        </div>

                        <div class="tr-pharma-inner-box rounded-4 p-3 d-flex align-items-center justify-content-between gap-3">
                            <div>
                                <label class="form-check-label tr-text-main fw-bolder small d-block mb-1" for="allow_pharmacy_add_medicines">
                                    <i class="bi bi-capsule text-info ms-1"></i>السماح للصيدليات باقتراح وإضافة أدوية جديدة للدليل
                                </label>
                                <span class="tr-text-muted small">
                                    تمكين الصيدليات المعتمدة من رفع أدوية غير مدرجة في الفهرس المركزي بانتظار الاعتماد الإداري.
                                </span>
                            </div>
                            <div class="form-check form-switch mb-0 flex-shrink-0">
                                <input class="form-check-input" type="checkbox" role="switch" id="allow_pharmacy_add_medicines" name="settings[allow_pharmacy_add_medicines]" value="1" checked>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ======================================================================
                     التبويب 3: المحافظ الإلكترونية وحسابات الدفع (#payment-methods-settings)
                     ====================================================================== -->
                <div class="tab-pane fade" id="payment-methods-settings" role="tabpanel" aria-labelledby="payment-methods-settings-tab" tabindex="0">
                    <div class="d-flex align-items-center gap-2 pb-3 mb-3 border-bottom tr-divider">
                        <span class="rounded-3 bg-success bg-opacity-10 text-success p-2 d-inline-flex">
                            <i class="bi bi-wallet2 fs-5"></i>
                        </span>
                        <div>
                            <h2 class="h6 tr-text-main fw-bolder mb-0">المحافظ الإلكترونية وحسابات الدفع المعتمدة</h2>
                            <small class="tr-text-muted">بيانات الحسابات التي تحوّل إليها الصيدليات رسوم الباقات الإعلانية</small>
                        </div>
                    </div>

                    <div class="row g-3">
                        <!-- 1. بنك الكريمي -->
                        <div class="col-12 col-md-6">
                            <div class="tr-pharma-inner-box rounded-4 p-3 h-100">
                                <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom tr-divider">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded-3 bg-primary bg-opacity-10 text-primary p-2 d-inline-flex">
                                            <i class="bi bi-phone-fill"></i>
                                        </span>
                                        <span class="tr-text-main fw-bolder small">بنك الكريمي (موبايل / حاسب)</span>
                                    </div>
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" role="switch" id="wallet_kuraimi_active" name="settings[wallet_kuraimi_active]" value="1" checked aria-label="تفعيل الكريمي">
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <label for="wallet_kuraimi_number" class="form-label tr-text-muted fw-bold small mb-1">رقم الحساب / المميز</label>
                                    <input type="text" id="wallet_kuraimi_number" name="settings[wallet_kuraimi_number]" class="form-control form-control-sm tr-field rounded-3 font-monospace" value="304918274" dir="ltr">
                                </div>

                                <div class="mb-0">
                                    <label for="wallet_kuraimi_holder" class="form-label tr-text-muted fw-bold small mb-1">اسم المستلم / الحساب</label>
                                    <input type="text" id="wallet_kuraimi_holder" name="settings[wallet_kuraimi_holder]" class="form-control form-control-sm tr-field rounded-3" value="منصة ترياق للخدمات الطبية">
                                </div>
                            </div>
                        </div>

                        <!-- 2. محفظة جيب -->
                        <div class="col-12 col-md-6">
                            <div class="tr-pharma-inner-box rounded-4 p-3 h-100">
                                <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom tr-divider">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded-3 bg-danger bg-opacity-10 text-danger p-2 d-inline-flex">
                                            <i class="bi bi-wallet2"></i>
                                        </span>
                                        <span class="tr-text-main fw-bolder small">محفظة جيب (Jaib)</span>
                                    </div>
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" role="switch" id="wallet_jaib_active" name="settings[wallet_jaib_active]" value="1" checked aria-label="تفعيل جيب">
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <label for="wallet_jaib_number" class="form-label tr-text-muted fw-bold small mb-1">رقم المحفظة / كود التاجر</label>
                                    <input type="text" id="wallet_jaib_number" name="settings[wallet_jaib_number]" class="form-control form-control-sm tr-field rounded-3 font-monospace" value="777889900" dir="ltr">
                                </div>

                                <div class="mb-0">
                                    <label for="wallet_jaib_holder" class="form-label tr-text-muted fw-bold small mb-1">اسم المستلم / الحساب</label>
                                    <input type="text" id="wallet_jaib_holder" name="settings[wallet_jaib_holder]" class="form-control form-control-sm tr-field rounded-3" value="ترياق تكنولوجي">
                                </div>
                            </div>
                        </div>

                        <!-- 3. ون كاش -->
                        <div class="col-12 col-md-6">
                            <div class="tr-pharma-inner-box rounded-4 p-3 h-100">
                                <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom tr-divider">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded-3 bg-info bg-opacity-10 text-info p-2 d-inline-flex">
                                            <i class="bi bi-credit-card-fill"></i>
                                        </span>
                                        <span class="tr-text-main fw-bolder small">محفظة ون كاش (OneCash)</span>
                                    </div>
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" role="switch" id="wallet_onecash_active" name="settings[wallet_onecash_active]" value="1" checked aria-label="تفعيل ون كاش">
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <label for="wallet_onecash_number" class="form-label tr-text-muted fw-bold small mb-1">رقم المحفظة / نقطة البيع</label>
                                    <input type="text" id="wallet_onecash_number" name="settings[wallet_onecash_number]" class="form-control form-control-sm tr-field rounded-3 font-monospace" value="771122334" dir="ltr">
                                </div>

                                <div class="mb-0">
                                    <label for="wallet_onecash_holder" class="form-label tr-text-muted fw-bold small mb-1">اسم المستلم / الحساب</label>
                                    <input type="text" id="wallet_onecash_holder" name="settings[wallet_onecash_holder]" class="form-control form-control-sm tr-field rounded-3" value="منصة ترياق الطبية">
                                </div>
                            </div>
                        </div>

                        <!-- 4. فلوسك -->
                        <div class="col-12 col-md-6">
                            <div class="tr-pharma-inner-box rounded-4 p-3 h-100">
                                <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom tr-divider">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded-3 bg-warning bg-opacity-15 text-warning p-2 d-inline-flex">
                                            <i class="bi bi-wallet"></i>
                                        </span>
                                        <span class="tr-text-main fw-bolder small">محفظة فلوسك (Floosak)</span>
                                    </div>
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" role="switch" id="wallet_flousk_active" name="settings[wallet_flousk_active]" value="1" aria-label="تفعيل فلوسك">
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <label for="wallet_flousk_number" class="form-label tr-text-muted fw-bold small mb-1">رقم المحفظة</label>
                                    <input type="text" id="wallet_flousk_number" name="settings[wallet_flousk_number]" class="form-control form-control-sm tr-field rounded-3 font-monospace" value="733445566" dir="ltr">
                                </div>

                                <div class="mb-0">
                                    <label for="wallet_flousk_holder" class="form-label tr-text-muted fw-bold small mb-1">اسم المستلم / الحساب</label>
                                    <input type="text" id="wallet_flousk_holder" name="settings[wallet_flousk_holder]" class="form-control form-control-sm tr-field rounded-3" value="منصة ترياق الطبية">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ======================================================================
                     التبويب 4: وضع الصيانة والأمان (#maintenance-security-settings)
                     ====================================================================== -->
                <div class="tab-pane fade" id="maintenance-security-settings" role="tabpanel" aria-labelledby="maintenance-security-settings-tab" tabindex="0">
                    <div class="d-flex align-items-center gap-2 pb-3 mb-3 border-bottom tr-divider">
                        <span class="rounded-3 bg-danger bg-opacity-10 text-danger p-2 d-inline-flex">
                            <i class="bi bi-shield-lock-fill fs-5"></i>
                        </span>
                        <div>
                            <h2 class="h6 tr-text-main fw-bolder mb-0">وضع الصيانة وإعدادات الأمان والتدقيق</h2>
                            <small class="tr-text-muted">التحكم في إتاحة المنصة للزوار وسياسات الاحتفاظ بالسجلات</small>
                        </div>
                    </div>

                    <div class="tr-pharma-inner-box rounded-4 p-3 mb-3 border border-warning border-opacity-25">
                        <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
                            <div>
                                <label class="form-check-label tr-text-main fw-bolder small d-block mb-1" for="maintenance_mode">
                                    <i class="bi bi-cone-striped text-warning ms-1"></i>تفعيل وضع الصيانة (Maintenance Mode)
                                </label>
                                <span class="tr-text-muted small">
                                    عند تفعيل هذا الخيار، سيتم إيقاف واجهة المرضى والصيدليات مؤقتاً وعرض رسالة الصيانة مع بقاء لوحة الإدارة متاحة للمشرفين.
                                </span>
                            </div>
                            <div class="form-check form-switch mb-0 flex-shrink-0">
                                <input class="form-check-input" type="checkbox" role="switch" id="maintenance_mode" name="settings[maintenance_mode]" value="1">
                            </div>
                        </div>

                        <div>
                            <label for="maintenance_message" class="form-label tr-text-main fw-bold small">
                                رسالة الصيانة المعروضة للزوار
                            </label>
                            <textarea id="maintenance_message"
                                      name="settings[maintenance_message]"
                                      rows="2"
                                      class="form-control tr-field rounded-3"
                                      style="height: auto;">عذراً، منصة ترياق تخضع حالياً لتحديثات تقنية لتحسين سرعة البحث وتجربة الاستخدام. سنعود للعمل خلال دقائق معدودة.</textarea>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="audit_logs_retention_days" class="form-label tr-text-main fw-bold small">
                                مدة الاحتفاظ بسجلات التدقيق بالأيام <span class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-sm">
                                <input type="number"
                                       min="30"
                                       max="730"
                                       id="audit_logs_retention_days"
                                       name="settings[audit_logs_retention_days]"
                                       class="form-control tr-field rounded-start-3 font-monospace"
                                       value="90"
                                       dir="ltr"
                                       required>
                                <span class="input-group-text tr-field-addon rounded-end-3 fw-bold small">يوماً</span>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 d-flex align-items-end">
                            <div class="tr-pharma-inner-box rounded-3 px-3 py-2 w-100 d-flex align-items-center justify-content-between">
                                <label class="form-check-label tr-text-main fw-bold small mb-0" for="admin_two_factor_auth">
                                    <i class="bi bi-key-fill text-success ms-1"></i>إلزام المشرفين بالتحقق بخطوتين (2FA)
                                </label>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch" id="admin_two_factor_auth" name="settings[admin_two_factor_auth]" value="1" checked>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- ================= 4. شريط الحفظ السفلي ================= -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 mt-4 border-top tr-divider">
                <button type="reset" class="btn btn-sm tr-btn-subtle rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    <span>استعادة القيم الافتراضية</span>
                </button>

                <button type="submit" class="btn btn-sm tr-btn-teal rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2">
                    <i class="bi bi-check2-circle"></i>
                    <span>حفظ الإعدادات</span>
                </button>
            </div>
        </section>

    </form>

</div>
@endsection