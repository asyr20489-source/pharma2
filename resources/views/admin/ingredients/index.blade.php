@extends('layouts.admin')

@section('title', 'إدارة المواد الفعالة')

@push('styles')
    @vite(['resources/css/admin/pharmacies.css'])
@endpush

@section('content')
<div class="container-fluid px-0">

    <!-- ================= 1. ترويسة الصفحة الأنيقة (اسم الصفحة + أزرار الأدوية والإضافة) ================= -->
    <div class="tr-page-header-bar d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="tr-page-title-icon d-inline-flex align-items-center justify-content-center flex-shrink-0">
                <i class="bi bi-eyedropper"></i>
            </span>
            <h1 class="tr-page-title-text mb-0">إدارة المواد الفعالة</h1>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('admin.medicines.index') }}"
               class="btn btn-sm tr-btn-subtle rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2">
                <i class="bi bi-capsule text-success"></i>
                <span>قاعدة الأدوية</span>
            </a>

            <button type="button"
                    class="btn btn-sm tr-btn-teal rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2"
                    data-bs-toggle="modal"
                    data-bs-target="#addIngredientModal">
                <i class="bi bi-plus-circle-fill"></i>
                <span>إضافة مادة فعالة جديدة</span>
            </button>
        </div>
    </div>

    <!-- ================= 2. بطاقات إحصائية مدمجة (3 Compact KPI Cards) ================= -->
    <section class="row g-3 mb-3">
        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">إجمالي المواد الفعالة المسجلة</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 tr-text-main fw-bolder mb-0 font-monospace">642</h2>
                        <span class="text-success small fw-semibold">مركب علمي</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-eyedropper fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div class="overflow-hidden">
                    <span class="tr-text-muted small fw-bold d-block mb-1">أكثر مادة فعالة استخداماً</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h5 tr-text-main fw-bolder font-monospace mb-0 text-truncate" dir="ltr">Paracetamol</h2>
                        <span class="text-info small fw-bold text-nowrap font-monospace">(148)</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-award-fill fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="tr-pharma-card tr-pharma-card-hover rounded-4 p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="tr-text-muted small fw-bold d-block mb-1">مواد فعالة مضافة حديثاً</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="h4 fw-bolder text-success mb-0 font-monospace">19</h2>
                        <span class="tr-text-muted small fw-semibold">هذا الشهر</span>
                    </div>
                </div>
                <div class="tr-kpi-icon-sm rounded-3 bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-patch-plus-fill fs-4"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 3. شريط البحث والفرز في صف واحد متكامل ================= -->
    <section class="tr-pharma-card rounded-4 p-2 px-3 mb-3">
        <form action="#" method="GET" class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center gap-2">
            <!-- حقل البحث يتمدد لملء المساحة -->
            <div class="input-group input-group-sm flex-grow-1">
                <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                    <i class="bi bi-search tr-text-muted"></i>
                </span>
                <input type="text"
                       name="search"
                       class="form-control tr-field border-start-0 rounded-end-pill"
                       placeholder="ابحث بالاسم العلمي (مثل: Paracetamol) أو الوصف الطبي...">
            </div>

            <!-- قائمة الفرز -->
            <div class="input-group input-group-sm flex-shrink-0 w-auto">
                <span class="input-group-text tr-field-addon border-end-0 rounded-start-pill ps-3">
                    <i class="bi bi-sort-down text-success"></i>
                </span>
                <select name="sort" class="form-select tr-field border-start-0 rounded-end-pill fw-semibold pe-4" aria-label="فرز المواد الفعالة">
                    <option value="most_medicines" selected>الأكثر ارتباطاً بالأدوية</option>
                    <option value="latest">الأحدث إضافة</option>
                    <option value="alphabetical">الترتيب الأبجدي (A - Z)</option>
                </select>
            </div>

            <!-- زر التصفية -->
            <button type="submit" class="btn btn-sm tr-btn-teal rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center justify-content-center gap-2 text-nowrap flex-shrink-0">
                <i class="bi bi-funnel-fill"></i>
                <span>تصفية</span>
            </button>
        </form>
    </section>

    <!-- ================= 4. جدول عرض المواد الفعالة العصري ================= -->
    <section class="tr-pharma-card rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tr-users-table text-end">
                <thead>
                    <tr>
                        <th scope="col" class="py-3 px-4">المادة الفعالة</th>
                        <th scope="col" class="py-3">الوصف الطبي والاستخدام</th>
                        <th scope="col" class="py-3 text-center">الأدوية المرتبطة</th>
                        <th scope="col" class="py-3 text-center">تاريخ الإضافة</th>
                        <th scope="col" class="py-3 px-4 text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- الصف 1: Paracetamol -->
                    <tr>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="tr-pharma-avatar-sm rounded-3 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                    <i class="bi bi-eyedropper"></i>
                                </div>
                                <div>
                                    <div class="tr-text-main fw-bolder font-monospace" dir="ltr">Paracetamol</div>
                                    <div class="tr-text-muted small font-monospace">#ING-001</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 small tr-text-muted">
                            مادة مسكنة للآلام الخفيفة والمتوسطة وخافضة للحرارة، تُستخدم في علاج الصداع وآلام الأسنان والحمى.
                        </td>
                        <td class="py-3 text-center">
                            <a href="{{ route('admin.medicines.index', ['search' => 'Paracetamol']) }}"
                               class="badge rounded-pill tr-badge-approved px-3 py-1 small fw-bold text-decoration-none d-inline-flex align-items-center gap-1">
                                <i class="bi bi-capsule-pill"></i>
                                <span>148 دواء بديل</span>
                            </a>
                        </td>
                        <td class="py-3 text-center small tr-text-muted font-monospace">
                            2026-01-10
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button"
                                        class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-primary"
                                        title="تعديل المادة الفعالة"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editIngredientModal-1">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button"
                                        class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-danger"
                                        title="حذف المادة الفعالة"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteIngredientModal-1">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- الصف 2: Amoxicillin -->
                    <tr>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="tr-pharma-avatar-sm rounded-3 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                    <i class="bi bi-eyedropper"></i>
                                </div>
                                <div>
                                    <div class="tr-text-main fw-bolder font-monospace" dir="ltr">Amoxicillin</div>
                                    <div class="tr-text-muted small font-monospace">#ING-002</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 small tr-text-muted">
                            مضاد حيوي واسع الطيف من مجموعة البنسلينات، يُستخدم لعلاج الالتهابات البكتيرية في الجهاز التنفسي والأذن الوسطى.
                        </td>
                        <td class="py-3 text-center">
                            <a href="{{ route('admin.medicines.index', ['search' => 'Amoxicillin']) }}"
                               class="badge rounded-pill tr-badge-approved px-3 py-1 small fw-bold text-decoration-none d-inline-flex align-items-center gap-1">
                                <i class="bi bi-capsule-pill"></i>
                                <span>94 دواء بديل</span>
                            </a>
                        </td>
                        <td class="py-3 text-center small tr-text-muted font-monospace">
                            2026-01-14
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button"
                                        class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-primary"
                                        title="تعديل المادة الفعالة"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editIngredientModal-2">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button"
                                        class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-danger"
                                        title="حذف المادة الفعالة"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteIngredientModal-2">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- الصف 3: Ibuprofen -->
                    <tr>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="tr-pharma-avatar-sm rounded-3 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                    <i class="bi bi-eyedropper"></i>
                                </div>
                                <div>
                                    <div class="tr-text-main fw-bolder font-monospace" dir="ltr">Ibuprofen</div>
                                    <div class="tr-text-muted small font-monospace">#ING-003</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 small tr-text-muted">
                            مضاد التهاب غير ستيرويدي (NSAID) يُستخدم لتخفيف الألم والتورم والالتهابات وخفض الحرارة.
                        </td>
                        <td class="py-3 text-center">
                            <a href="{{ route('admin.medicines.index', ['search' => 'Ibuprofen']) }}"
                               class="badge rounded-pill tr-badge-approved px-3 py-1 small fw-bold text-decoration-none d-inline-flex align-items-center gap-1">
                                <i class="bi bi-capsule-pill"></i>
                                <span>76 دواء بديل</span>
                            </a>
                        </td>
                        <td class="py-3 text-center small tr-text-muted font-monospace">
                            2026-02-02
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button"
                                        class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-primary"
                                        title="تعديل المادة الفعالة"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editIngredientModal-3">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button"
                                        class="btn btn-sm tr-btn-subtle rounded-3 p-1 px-2 text-danger"
                                        title="حذف المادة الفعالة"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteIngredientModal-3">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- ================= 5. تذييل الجدول والترقيم (Pagination) ================= -->
        <div class="tr-card-footer p-3 px-4 border-top tr-divider d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
            <div class="tr-text-muted small fw-semibold">
                عرض <span class="fw-bold tr-text-main">1</span> إلى <span class="fw-bold tr-text-main">3</span> من أصل <span class="fw-bold tr-text-main">642</span> مادة فعالة
            </div>

            <nav aria-label="ترقيم صفحات المواد الفعالة">
                <ul class="pagination pagination-sm tr-pagination mb-0">
                    <li class="page-item disabled"><span class="page-link rounded-end-3">السابق</span></li>
                    <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link rounded-start-3" href="#">التالي</a></li>
                </ul>
            </nav>
        </div>
    </section>

</div>

<!-- ================= تضمين صفحات الموديول المستقلة ================= -->
@include('admin.ingredients.partials.create_modal')

@include('admin.ingredients.partials.edit_modal', [
    'id' => 1,
    'ingredient_name' => 'Paracetamol',
    'description' => 'مادة مسكنة للآلام الخفيفة والمتوسطة وخافضة للحرارة، تُستخدم في علاج الصداع وآلام الأسنان والحمى.'
])
@include('admin.ingredients.partials.delete_modal', [
    'id' => 1,
    'ingredient_name' => 'Paracetamol',
    'medicines_count' => '148'
])

@include('admin.ingredients.partials.edit_modal', [
    'id' => 2,
    'ingredient_name' => 'Amoxicillin',
    'description' => 'مضاد حيوي واسع الطيف من مجموعة البنسلينات، يُستخدم لعلاج الالتهابات البكتيرية في الجهاز التنفسي والأذن الوسطى.'
])
@include('admin.ingredients.partials.delete_modal', [
    'id' => 2,
    'ingredient_name' => 'Amoxicillin',
    'medicines_count' => '94'
])

@include('admin.ingredients.partials.edit_modal', [
    'id' => 3,
    'ingredient_name' => 'Ibuprofen',
    'description' => 'مضاد التهاب غير ستيرويدي (NSAID) يُستخدم لتخفيف الألم والتورم والالتهابات وخفض الحرارة.'
])
@include('admin.ingredients.partials.delete_modal', [
    'id' => 3,
    'ingredient_name' => 'Ibuprofen',
    'medicines_count' => '76'
])
@endsection