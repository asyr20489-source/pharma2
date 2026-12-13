{{-- resources/views/admin/profile/show.blade.php --}}
@extends('layouts.admin')

@section('title', 'الملف الشخصي وإعدادات الحساب')

@push('styles')
    @vite(['resources/css/admin/pharmacies.css'])
@endpush

@section('content')
@php
    // بيانات تجريبية ثابتة (Static Dummy Data)
    $admin = [
        'initial'       => 'ع',
        'full_name'     => 'عبدالرحمن محمد الصنعاني',
        'username'      => 'a.sanaani',
        'role'          => 'مدير النظام العام',
        'role_en'       => 'Super Admin',
        'email'         => 'a.sanaani@teryaq.ye',
        'phone'         => '+967 777 123 456',
        'job_title'     => 'مدير النظام العام',
        'department'    => 'الإدارة العليا وتقنية المعلومات',
        'city'          => 'صنعاء',
        'joined_at'     => '15 مارس 2024',
        'last_login_at' => '01 ديسمبر 2026 - 09:42 ص',
    ];
@endphp

<div class="container-fluid px-0">

    <!-- ================= 1. ترويسة الصفحة الأنيقة ================= -->
    <div class="tr-page-header-bar d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="tr-page-title-icon d-inline-flex align-items-center justify-content-center flex-shrink-0">
                <i class="bi bi-person-gear"></i>
            </span>
            <h1 class="tr-page-title-text mb-0">الملف الشخصي والبيانات الأساسية</h1>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.profiles.password') }}" class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2">
                <i class="bi bi-shield-lock-fill text-success"></i>
                <span>الأمان وكلمة المرور</span>
            </a>

            <span class="badge rounded-pill tr-badge-approved px-3 py-2 fw-bold d-inline-flex align-items-center gap-1">
                <i class="bi bi-shield-fill-check"></i>
                <span>حساب نشط ومفعّل</span>
            </span>
        </div>
    </div>

    <!-- ================= 2. المحتوى الرئيسي (بطاقة الهوية + نموذج البيانات الشخصية) ================= -->
    <div class="row g-3 align-items-stretch">

        <!-- العمود الأيمن: بطاقة الهوية السريعة للمشرف -->
        <div class="col-12 col-lg-4">
            <div class="tr-pharma-card rounded-4 p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <!-- الصورة الرمزية والاسم -->
                    <div class="text-center mb-3">
                        <div class="position-relative d-inline-block mb-3">
                            <div class="tr-pharma-avatar rounded-4 d-flex align-items-center justify-content-center fw-bolder text-white shadow-sm mx-auto">
                                <span class="fs-2">{{ $admin['initial'] }}</span>
                            </div>
                            <label for="avatar_upload"
                                   class="btn btn-sm tr-btn-teal position-absolute bottom-0 end-0 rounded-circle p-1 px-2 shadow-sm"
                                   title="تغيير الصورة الشخصية"
                                   role="button">
                                <i class="bi bi-camera-fill small"></i>
                            </label>
                            <input type="file" id="avatar_upload" name="avatar" class="d-none" accept="image/*">
                        </div>

                        <h2 class="h5 tr-text-main fw-bolder mb-1">{{ $admin['full_name'] }}</h2>
                        <p class="tr-text-muted font-monospace small mb-2" dir="ltr">{{ '@' . $admin['username'] }}</p>

                        <span class="badge rounded-pill tr-badge-approved px-3 py-1 fw-bold d-inline-flex align-items-center gap-1">
                            <i class="bi bi-star-fill small"></i>
                            <span>{{ $admin['role'] }}</span>
                        </span>
                    </div>

                    <hr class="tr-divider my-3">

                    <!-- صندوق البيانات التعريفية -->
                    <div class="tr-pharma-inner-box rounded-4 p-3">
                        <ul class="list-unstyled mb-0 d-flex flex-column gap-3 small">
                            <li class="d-flex align-items-center gap-3">
                                <span class="rounded-3 bg-success bg-opacity-10 text-success p-2 d-inline-flex flex-shrink-0">
                                    <i class="bi bi-envelope-fill"></i>
                                </span>
                                <div class="overflow-hidden">
                                    <div class="tr-text-muted">البريد الإلكتروني</div>
                                    <div class="tr-text-main fw-bold text-truncate font-monospace" dir="ltr">{{ $admin['email'] }}</div>
                                </div>
                            </li>

                            <li class="d-flex align-items-center gap-3">
                                <span class="rounded-3 bg-info bg-opacity-10 text-info p-2 d-inline-flex flex-shrink-0">
                                    <i class="bi bi-telephone-fill"></i>
                                </span>
                                <div>
                                    <div class="tr-text-muted">رقم الجوال</div>
                                    <div class="tr-text-main fw-bold font-monospace" dir="ltr">{{ $admin['phone'] }}</div>
                                </div>
                            </li>

                            <li class="d-flex align-items-center gap-3">
                                <span class="rounded-3 bg-primary bg-opacity-10 text-primary p-2 d-inline-flex flex-shrink-0">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </span>
                                <div>
                                    <div class="tr-text-muted">المقر الإداري</div>
                                    <div class="tr-text-main fw-bold">{{ $admin['city'] }} — {{ $admin['department'] }}</div>
                                </div>
                            </li>

                            <li class="d-flex align-items-center gap-3">
                                <span class="rounded-3 bg-warning bg-opacity-10 text-warning p-2 d-inline-flex flex-shrink-0">
                                    <i class="bi bi-calendar-check-fill"></i>
                                </span>
                                <div>
                                    <div class="tr-text-muted">تاريخ الانضمام</div>
                                    <div class="tr-text-main fw-bold">{{ $admin['joined_at'] }}</div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- تذييل البطاقة: آخر ظهور -->
                <div class="tr-pharma-inner-box rounded-3 px-3 py-2 mt-3 d-flex align-items-center justify-content-between small">
                    <span class="tr-text-muted fw-semibold">
                        <i class="bi bi-clock-history text-success ms-1"></i>آخر دخول:
                    </span>
                    <span class="tr-text-main fw-bold font-monospace">{{ $admin['last_login_at'] }}</span>
                </div>
            </div>
        </div>

        <!-- العمود الأيسر: نموذج تعديل البيانات الشخصية -->
        <div class="col-12 col-lg-8">
            <div class="tr-pharma-card rounded-4 p-3 p-xl-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <!-- ترويسة البطاقة الداخلية -->
                    <div class="d-flex align-items-center gap-2 pb-3 mb-4 border-bottom tr-divider">
                        <span class="rounded-3 bg-success bg-opacity-10 text-success p-2 d-inline-flex">
                            <i class="bi bi-person-vcard-fill fs-5"></i>
                        </span>
                        <div>
                            <h2 class="h6 tr-text-main fw-bolder mb-0">تعديل البيانات الشخصية</h2>
                            <small class="tr-text-muted">تحديث الاسم الوظيفي وبيانات التواصل الرسمية المرتبطة بحسابك</small>
                        </div>
                    </div>

                    <form action="#" method="POST" id="personalProfileForm">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <!-- الاسم الكامل -->
                            <div class="col-12 col-md-6">
                                <label for="full_name" class="form-label tr-text-main fw-bold small">
                                    الاسم الكامل <span class="text-danger">*</span>
                                </label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text tr-field-addon border-end-0 rounded-start-3">
                                        <i class="bi bi-person-fill text-success"></i>
                                    </span>
                                    <input type="text"
                                           id="full_name"
                                           name="full_name"
                                           class="form-control tr-field border-start-0 rounded-end-3"
                                           value="{{ $admin['full_name'] }}"
                                           required>
                                </div>
                            </div>

                            <!-- اسم المستخدم -->
                            <div class="col-12 col-md-6">
                                <label for="username" class="form-label tr-text-main fw-bold small">
                                    اسم المستخدم <span class="text-danger">*</span>
                                </label>
                                <div class="input-group input-group-sm" dir="ltr">
                                    <span class="input-group-text tr-field-addon rounded-start-3 fw-bold">@</span>
                                    <input type="text"
                                           id="username"
                                           name="username"
                                           class="form-control tr-field rounded-end-3 font-monospace"
                                           value="{{ $admin['username'] }}"
                                           required>
                                </div>
                            </div>

                            <!-- البريد الإلكتروني -->
                            <div class="col-12 col-md-6">
                                <label for="email" class="form-label tr-text-main fw-bold small">
                                    البريد الإلكتروني الرسمي <span class="text-danger">*</span>
                                </label>
                                <div class="input-group input-group-sm" dir="ltr">
                                    <span class="input-group-text tr-field-addon rounded-start-3">
                                        <i class="bi bi-envelope-fill text-success"></i>
                                    </span>
                                    <input type="email"
                                           id="email"
                                           name="email"
                                           class="form-control tr-field rounded-end-3 font-monospace"
                                           value="{{ $admin['email'] }}"
                                           required>
                                </div>
                            </div>

                            <!-- رقم الجوال -->
                            <div class="col-12 col-md-6">
                                <label for="phone" class="form-label tr-text-main fw-bold small">
                                    رقم الجوال / الواتساب <span class="text-danger">*</span>
                                </label>
                                <div class="input-group input-group-sm" dir="ltr">
                                    <span class="input-group-text tr-field-addon rounded-start-3">
                                        <i class="bi bi-telephone-fill text-info"></i>
                                    </span>
                                    <input type="tel"
                                           id="phone"
                                           name="phone"
                                           class="form-control tr-field rounded-end-3 font-monospace"
                                           value="{{ $admin['phone'] }}"
                                           required>
                                </div>
                            </div>

                            <!-- المسمى الوظيفي -->
                            <div class="col-12 col-md-6">
                                <label for="job_title" class="form-label tr-text-main fw-bold small">
                                    المسمى الوظيفي
                                </label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text tr-field-addon border-end-0 rounded-start-3">
                                        <i class="bi bi-briefcase-fill text-warning"></i>
                                    </span>
                                    <input type="text"
                                           id="job_title"
                                           name="job_title"
                                           class="form-control tr-field border-start-0 rounded-end-3"
                                           value="{{ $admin['job_title'] }}">
                                </div>
                            </div>

                            <!-- المدينة / المقر -->
                            <div class="col-12 col-md-6">
                                <label for="city" class="form-label tr-text-main fw-bold small">
                                    المدينة / المقر الإداري
                                </label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text tr-field-addon border-end-0 rounded-start-3">
                                        <i class="bi bi-geo-alt-fill text-success"></i>
                                    </span>
                                    <select id="city" name="city" class="form-select tr-field border-start-0 rounded-end-3 fw-semibold">
                                        <option value="صنعاء" selected>صنعاء</option>
                                        <option value="عدن">عدن</option>
                                        <option value="تعز">تعز</option>
                                        <option value="الحديدة">الحديدة</option>
                                        <option value="إب">إب</option>
                                    </select>
                                </div>
                            </div>

                            <!-- ملاحظة تعريفية -->
                            <div class="col-12">
                                <div class="tr-pharma-inner-box rounded-3 p-3 d-flex align-items-center gap-2 small">
                                    <i class="bi bi-info-circle-fill text-success flex-shrink-0"></i>
                                    <span class="tr-text-muted">
                                        تظهر هذه البيانات في سجلات التدقيق الإداري والتعميمات الصادرة عن حسابك داخل لوحة تحكم منصة ترياق.
                                    </span>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- تذييل البطاقة: أزرار الحفظ والتراجع -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 mt-4 border-top tr-divider">
                    <button type="reset" form="personalProfileForm" class="btn btn-sm tr-btn-subtle rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        <span>تراجع عن التعديلات</span>
                    </button>

                    <button type="submit" form="personalProfileForm" class="btn btn-sm tr-btn-teal rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-check2-circle"></i>
                        <span>حفظ البيانات الشخصية</span>
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection