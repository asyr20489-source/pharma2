@extends('layouts.admin')

@section('title', 'إدارة ورقابة المستخدمين')

@push('styles')
    @vite(['resources/css/admin/users.css'])
@endpush

@section('content')
<div class="container-fluid px-0">

    <!-- ================= 1. ترويسة الصفحة الأنيقة (اسم الصفحة + زر إضافة مشرف جديد) ================= -->
    <div class="tr-page-header-bar d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="tr-page-title-icon d-inline-flex align-items-center justify-content-center flex-shrink-0">
                <i class="bi bi-people-fill"></i>
            </span>
            <h1 class="tr-page-title-text mb-0">إدارة ورقابة المستخدمين</h1>
        </div>

        <button type="button"
                class="btn btn-sm tr-btn-teal rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2"
                data-bs-toggle="modal"
                data-bs-target="#createAdminModal">
            <i class="bi bi-shield-plus fs-6"></i>
            <span>إضافة مشرف جديد</span>
        </button>
    </div>

    <!-- ================= 2. بطاقات إحصائية مدمجة (4 Compact KPI Cards) ================= -->
    <section class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="tr-user-card tr-kpi-lift rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">إجمالي المستخدمين</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h3 class="h4 tr-text-main fw-bolder mb-0 font-monospace">3,420</h3>
                        <span class="text-success small fw-semibold">+12.4%</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-people-fill fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="tr-user-card tr-kpi-lift rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">حسابات المرضى</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h3 class="h4 fw-bolder text-info mb-0 font-monospace">3,285</h3>
                        <span class="tr-text-muted small fw-semibold">96%</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-person-heart fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="tr-user-card tr-kpi-lift rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">مدراء الصيدليات</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h3 class="h4 fw-bolder text-success mb-0 font-monospace">130</h3>
                        <span class="text-success small fw-semibold">معتمدون</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-shop-window fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="tr-user-card tr-kpi-lift rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">مشرفو النظام</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h3 class="h4 fw-bolder text-warning mb-0 font-monospace">5</h3>
                        <span class="tr-text-muted small fw-semibold">إدارة</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-shield-lock-fill fs-4"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 3. شريط البحث والفلترة في صف واحد متكامل ================= -->
    <section class="tr-user-card rounded-4 p-2 px-3 mb-3">
        <form action="#" method="GET" class="d-flex flex-column flex-xl-row align-items-stretch align-items-xl-center gap-2">
            <!-- أزرار الأدوار الكبسولية -->
            <div class="nav nav-pills tr-filter-pills p-1 rounded-pill d-inline-flex flex-nowrap align-items-center gap-1 flex-shrink-0 overflow-auto">
                <a href="?role=" class="nav-link active rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    الكل <span class="badge rounded-pill bg-white text-success ms-1">3,420</span>
                </a>
                <a href="?role=patient" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    مريض
                </a>
                <a href="?role=pharmacist" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    مدير صيدلية
                </a>
                <a href="?role=admin" class="nav-link rounded-pill px-3 py-1 fw-bold small text-nowrap">
                    مشرف نظام
                </a>
            </div>

            <!-- قائمة الحالة -->
            <div class="input-group input-group-sm flex-shrink-0 w-auto">
                <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                    <i class="bi bi-sliders text-success"></i>
                </span>
                <select name="status" class="form-select tr-field border-start-0 rounded-end-pill fw-semibold pe-4" aria-label="حالة الحساب">
                    <option value="" selected>كل الحالات</option>
                    <option value="active">نشط</option>
                    <option value="pending">قيد التحقق</option>
                    <option value="suspended">موقوف</option>
                </select>
            </div>

            <!-- حقل البحث يتمدد لملء المساحة المتبقية -->
            <div class="input-group input-group-sm flex-grow-1">
                <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                    <i class="bi bi-search tr-text-muted"></i>
                </span>
                <input type="text"
                       name="search"
                       class="form-control tr-field border-start-0 rounded-end-pill"
                       placeholder="ابحث بالاسم، البريد الإلكتروني، أو رقم الهاتف...">
            </div>

            <!-- زر التصفية -->
            <button type="submit" class="btn btn-sm tr-btn-teal rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center justify-content-center gap-2 text-nowrap flex-shrink-0">
                <i class="bi bi-funnel-fill"></i>
                <span>تصفية</span>
            </button>
        </form>
    </section>

    <!-- ================= 4. جدول الرقابة الشامل لجميع المستخدمين ================= -->
    <section class="tr-user-card rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tr-users-table text-end">
                <thead>
                    <tr>
                        <th scope="col" class="py-3 px-4">المستخدم</th>
                        <th scope="col" class="py-3">بيانات التواصل</th>
                        <th scope="col" class="py-3 text-center">نوع الحساب</th>
                        <th scope="col" class="py-3">الجهة / المدينة</th>
                        <th scope="col" class="py-3 text-center">الحالة</th>
                        <th scope="col" class="py-3 px-4 text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- صف 1: مريض -->
                    <tr>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="tr-avatar tr-avatar-patient rounded-3 fw-bold d-flex align-items-center justify-content-center flex-shrink-0">
                                    أ
                                </div>
                                <div>
                                    <div class="tr-text-main fw-bold">أحمد عبدالله المقطري</div>
                                    <div class="tr-text-muted small font-monospace" dir="ltr">@ahmed_mq</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3">
                            <div class="d-flex flex-column gap-1 small">
                                <span class="d-inline-flex align-items-center gap-2 tr-text-main">
                                    <i class="bi bi-envelope-fill text-success"></i>
                                    <span class="font-monospace">ahmed.mq@gmail.com</span>
                                </span>
                                <span class="d-inline-flex align-items-center gap-2 tr-text-muted">
                                    <i class="bi bi-telephone-fill text-info"></i>
                                    <span class="font-monospace" dir="ltr">+967 771 234 567</span>
                                </span>
                            </div>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-role-patient px-3 py-1 fw-bold">
                                <i class="bi bi-person-heart ms-1"></i> مريض
                            </span>
                        </td>
                        <td class="py-3 small">
                            <div class="tr-text-main fw-semibold">
                                <i class="bi bi-geo-alt-fill text-success ms-1"></i>صنعاء - شارع حدة
                            </div>
                            <div class="tr-text-muted">آخر دخول: اليوم، 09:15 ص</div>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-status-active px-3 py-1 fw-bold d-inline-flex align-items-center gap-1">
                                <i class="bi bi-circle-fill small"></i> نشط
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button"
                                        class="btn btn-sm tr-action-icon-btn text-primary"
                                        title="تعديل بيانات المستخدم"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editUserModal-1">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button"
                                        class="btn btn-sm tr-action-icon-btn text-warning"
                                        title="إيقاف الحساب مؤقتاً">
                                    <i class="bi bi-pause-circle"></i>
                                </button>
                                <button type="button"
                                        class="btn btn-sm tr-action-icon-btn text-danger"
                                        title="حذف الحساب"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteUserModal-1">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- صف 2: مدير صيدلية -->
                    <tr>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="tr-avatar tr-avatar-pharmacist rounded-3 fw-bold d-flex align-items-center justify-content-center flex-shrink-0">
                                    ف
                                </div>
                                <div>
                                    <div class="tr-text-main fw-bold">د. فاطمة حسن الوصابي</div>
                                    <div class="tr-text-muted small font-monospace" dir="ltr">@dr_fatima</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3">
                            <div class="d-flex flex-column gap-1 small">
                                <span class="d-inline-flex align-items-center gap-2 tr-text-main">
                                    <i class="bi bi-envelope-fill text-success"></i>
                                    <span class="font-monospace">fatima@alshifa-pharma.ye</span>
                                </span>
                                <span class="d-inline-flex align-items-center gap-2 tr-text-muted">
                                    <i class="bi bi-telephone-fill text-info"></i>
                                    <span class="font-monospace" dir="ltr">+967 777 654 321</span>
                                </span>
                            </div>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-role-pharmacist px-3 py-1 fw-bold">
                                <i class="bi bi-shop ms-1"></i> مدير صيدلية
                            </span>
                        </td>
                        <td class="py-3 small">
                            <div class="tr-text-main fw-semibold">
                                <i class="bi bi-geo-alt-fill text-success ms-1"></i>تعز - صيدلية الشفاء
                            </div>
                            <div class="tr-text-muted">آخر دخول: أمس، 11:40 م</div>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-status-active px-3 py-1 fw-bold d-inline-flex align-items-center gap-1">
                                <i class="bi bi-circle-fill small"></i> نشط
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button"
                                        class="btn btn-sm tr-action-icon-btn text-primary"
                                        title="تعديل بيانات المستخدم"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editUserModal-2">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button"
                                        class="btn btn-sm tr-action-icon-btn text-warning"
                                        title="إيقاف الحساب مؤقتاً">
                                    <i class="bi bi-pause-circle"></i>
                                </button>
                                <button type="button"
                                        class="btn btn-sm tr-action-icon-btn text-danger"
                                        title="حذف الحساب"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteUserModal-2">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- صف 3: مشرف نظام -->
                    <tr>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="tr-avatar tr-avatar-admin rounded-3 fw-bold d-flex align-items-center justify-content-center flex-shrink-0">
                                    م
                                </div>
                                <div>
                                    <div class="tr-text-main fw-bold">أ. محمد صالح العولقي</div>
                                    <div class="tr-text-muted small font-monospace" dir="ltr">@m_saleh</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3">
                            <div class="d-flex flex-column gap-1 small">
                                <span class="d-inline-flex align-items-center gap-2 tr-text-main">
                                    <i class="bi bi-envelope-fill text-success"></i>
                                    <span class="font-monospace">m.saleh@teryaq.ye</span>
                                </span>
                                <span class="d-inline-flex align-items-center gap-2 tr-text-muted">
                                    <i class="bi bi-telephone-fill text-info"></i>
                                    <span class="font-monospace" dir="ltr">+967 770 111 222</span>
                                </span>
                            </div>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-role-admin px-3 py-1 fw-bold">
                                <i class="bi bi-shield-check ms-1"></i> مشرف نظام
                            </span>
                        </td>
                        <td class="py-3 small">
                            <div class="tr-text-main fw-semibold">
                                <i class="bi bi-building-fill-check text-warning ms-1"></i>الإدارة العامة - ترياق
                            </div>
                            <div class="tr-text-muted">آخر دخول: 12 أكتوبر 2026</div>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill tr-status-suspended px-3 py-1 fw-bold d-inline-flex align-items-center gap-1">
                                <i class="bi bi-slash-circle small"></i> موقوف
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button"
                                        class="btn btn-sm tr-action-icon-btn text-primary"
                                        title="تعديل بيانات المستخدم"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editUserModal-3">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button"
                                        class="btn btn-sm tr-action-icon-btn text-success"
                                        title="إعادة تفعيل الحساب">
                                    <i class="bi bi-play-circle"></i>
                                </button>
                                <button type="button"
                                        class="btn btn-sm tr-action-icon-btn text-danger"
                                        title="حذف الحساب"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteUserModal-3">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- ================= 5. تذييل الجدول (Pagination) ================= -->
        <div class="p-3 px-4 border-top tr-border-divider tr-table-footer">
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
                <div class="tr-text-muted small fw-semibold">
                    عرض <span class="tr-text-main fw-bold">1</span> إلى <span class="tr-text-main fw-bold">3</span> من أصل <span class="tr-text-main fw-bold">3,420</span> مستخدم
                </div>

                <nav aria-label="ترقيم صفحات المستخدمين">
                    <ul class="pagination pagination-sm tr-pagination mb-0">
                        <li class="page-item disabled">
                            <span class="page-link rounded-end-3">السابق</span>
                        </li>
                        <li class="page-item active" aria-current="page">
                            <span class="page-link">1</span>
                        </li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link rounded-start-3" href="#">التالي</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </section>

</div>

<!-- ================= تضمين صفحات الموديول المستقلة ================= -->
@include('admin.users.partials.create_modal')

@include('admin.users.partials.edit_modal', [
    'id' => 1,
    'name' => 'أحمد عبدالله المقطري',
    'username' => 'ahmed_mq',
    'email' => 'ahmed.mq@gmail.com',
    'phone' => '+967 771 234 567',
    'roleLabel' => 'مريض',
    'city' => 'صنعاء - شارع حدة',
    'status' => 'active'
])
@include('admin.users.partials.delete_modal', ['id' => 1, 'name' => 'أحمد عبدالله المقطري'])

@include('admin.users.partials.edit_modal', [
    'id' => 2,
    'name' => 'د. فاطمة حسن الوصابي',
    'username' => 'dr_fatima',
    'email' => 'fatima@alshifa-pharma.ye',
    'phone' => '+967 777 654 321',
    'roleLabel' => 'مدير صيدلية',
    'city' => 'تعز - صيدلية الشفاء',
    'status' => 'active'
])
@include('admin.users.partials.delete_modal', ['id' => 2, 'name' => 'د. فاطمة حسن الوصابي'])

@include('admin.users.partials.edit_modal', [
    'id' => 3,
    'name' => 'أ. محمد صالح العولقي',
    'username' => 'm_saleh',
    'email' => 'm.saleh@teryaq.ye',
    'phone' => '+967 770 111 222',
    'roleLabel' => 'مشرف نظام',
    'city' => 'الإدارة العامة - ترياق',
    'status' => 'suspended'
])
@include('admin.users.partials.delete_modal', ['id' => 3, 'name' => 'أ. محمد صالح العولقي'])
@endsection