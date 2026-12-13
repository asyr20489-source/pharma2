<!-- نافذة منبثقة: تعديل بيانات دواء في مخزون الصيدلية (#editPharmacyMedicineModal-{{ $id ?? 1 }}) -->
<div class="modal fade" id="editPharmacyMedicineModal-{{ $id ?? 1 }}" tabindex="-1" aria-labelledby="editPharmacyMedicineModalLabel-{{ $id ?? 1 }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-pencil-square"></i></span>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="editPharmacyMedicineModalLabel-{{ $id ?? 1 }}" style="font-size: 0.95rem;">
                            تعديل بيانات الدواء: {{ $name ?? 'باراسيتامول' }}
                        </h5>
                        <small class="tm-hint mt-0">تحديث البيانات الدوائية والتسعير والكمية المتوفرة وموقع التخزين والصلاحية</small>
                    </div>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- نموذج التعديل داخل النافذة المنبثقة -->
            <form action="#" method="POST" class="d-flex flex-column tm-modal-form">
                @csrf
                @method('PUT')

                <div class="modal-body px-4 py-3 tm-modal-body">

                    <!-- القسم الأول: البيانات الدوائية والتصنيف (عرض منسق + إمكانية التعديل) -->
                    <div class="tm-section-title mb-2">
                        <i class="bi bi-capsule-pill"></i>
                        <span>أولاً: البيانات الدوائية والتصنيف</span>
                    </div>

                    <div class="tyq-med-show-top-grid mb-3">
                        <!-- بطاقة صورة الدواء + إمكانية تغيير الصورة -->
                        <div class="tyq-med-show-img-card flex-column">
                            @if(!empty($image_url ?? null))
                                <img src="{{ $image_url }}" alt="{{ $name ?? 'صورة الدواء' }}">
                            @else
                                <div class="tyq-med-show-img-placeholder">
                                    <i class="bi bi-capsule"></i>
                                    <span>صورة الدواء</span>
                                </div>
                            @endif
                            <label for="editMedImage-{{ $id ?? 1 }}" class="tm-hint mt-1 mb-0 text-center" style="cursor: pointer; text-decoration: underline;">
                                تغيير الصورة
                            </label>
                            <input type="file" id="editMedImage-{{ $id ?? 1 }}" name="image" accept="image/*" class="d-none">
                        </div>

                        <!-- شبكة 3 حقول في الصف الواحد (صفان) قابلة للتعديل -->
                        <div class="tyq-med-show-info-grid">
                            <!-- الصف الأول -->
                            <div class="tyq-med-show-cell">
                                <label for="editMedName-{{ $id ?? 1 }}" class="d-block mb-1" style="font-size: 0.75rem; color: var(--ph-muted);">الاسم التجاري</label>
                                <input type="text"
                                       id="editMedName-{{ $id ?? 1 }}"
                                       name="name"
                                       class="form-control form-control-sm tm-control py-1 px-2 fw-bold"
                                       value="{{ $name ?? 'باراسيتامول' }}"
                                       required>
                            </div>

                            <div class="tyq-med-show-cell">
                                <label for="editMedActive-{{ $id ?? 1 }}" class="d-block mb-1" style="font-size: 0.75rem; color: var(--ph-muted);">الاسم العلمي / المادة الفعالة</label>
                                <input type="text"
                                       id="editMedActive-{{ $id ?? 1 }}"
                                       name="active_ingredient"
                                       class="form-control form-control-sm tm-control py-1 px-2 fw-bold"
                                       value="{{ $active_ingredient ?? 'Paracetamol' }}">
                            </div>

                            <div class="tyq-med-show-cell">
                                <label for="editMedManufacturer-{{ $id ?? 1 }}" class="d-block mb-1" style="font-size: 0.75rem; color: var(--ph-muted);">الشركة المنتجة</label>
                                <input type="text"
                                       id="editMedManufacturer-{{ $id ?? 1 }}"
                                       name="manufacturer"
                                       class="form-control form-control-sm tm-control py-1 px-2 fw-bold"
                                       value="{{ $manufacturer ?? 'GSK' }}">
                            </div>

                            <!-- الصف الثاني -->
                            <div class="tyq-med-show-cell">
                                <label for="editMedCategory-{{ $id ?? 1 }}" class="d-block mb-1" style="font-size: 0.75rem; color: var(--ph-muted);">التصنيف الدوائي</label>
                                <input type="text"
                                       id="editMedCategory-{{ $id ?? 1 }}"
                                       name="category"
                                       class="form-control form-control-sm tm-control py-1 px-2 fw-bold"
                                       value="{{ $category ?? 'مسكنات وخافضات حرارة' }}">
                            </div>

                            <div class="tyq-med-show-cell">
                                <label for="editMedDosage-{{ $id ?? 1 }}" class="d-block mb-1" style="font-size: 0.75rem; color: var(--ph-muted);">الشكل الصيدلاني والتركيز</label>
                                <input type="text"
                                       id="editMedDosage-{{ $id ?? 1 }}"
                                       name="dosage"
                                       class="form-control form-control-sm tm-control py-1 px-2 fw-bold"
                                       value="{{ $dosage ?? 'أقراص • ٥٠٠ ملغ' }}">
                            </div>

                            <div class="tyq-med-show-cell">
                                <label for="editMedBarcode-{{ $id ?? 1 }}" class="d-block mb-1" style="font-size: 0.69rem; color: var(--ph-muted);">الباركود</label>
                                <input type="text"
                                       id="editMedBarcode-{{ $id ?? 1 }}"
                                       name="barcode"
                                       class="form-control form-control-sm tm-control py-1 px-2 fw-bold font-monospace"
                                       value="{{ $barcode ?? '628100112233' }}">
                            </div>
                        </div>
                    </div>

                    <!-- القسم الثاني: التسعير والكميات وموقع التخزين -->
                    <div class="tm-section-title mb-2">
                        <i class="bi bi-box-seam"></i>
                        <span>ثانياً: التسعير وبيانات المخزون في الصيدلية</span>
                    </div>

                    <div class="row g-2">
                        <div class="col-12 col-sm-6 col-md-4">
                            <label class="form-label tm-label mb-1">سعر الشراء (ر.ي) <span class="text-danger">*</span></label>
                            <input type="number" name="purchase_price" class="form-control tm-control" value="{{ $purchase_price ?? 900 }}" min="0" required>
                        </div>

                        <div class="col-12 col-sm-6 col-md-4">
                            <label class="form-label tm-label mb-1">سعر البيع (ر.ي) <span class="text-danger">*</span></label>
                            <input type="number" name="selling_price" class="form-control tm-control" value="{{ $selling_price ?? 1200 }}" min="0" required>
                        </div>

                        <div class="col-12 col-sm-6 col-md-4">
                            <label class="form-label tm-label mb-1">الكمية الحالية (علبة) <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" class="form-control tm-control" value="{{ $quantity ?? 48 }}" min="0" required>
                        </div>

                        <div class="col-12 col-sm-6 col-md-4 mt-2">
                            <label class="form-label tm-label mb-1">الحد الأدنى للتنبيه <span class="text-danger">*</span></label>
                            <input type="number" name="min_stock" class="form-control tm-control" value="{{ $min_stock ?? 10 }}" min="1" required>
                        </div>

                        <div class="col-12 col-sm-6 col-md-4 mt-2">
                            <label class="form-label tm-label mb-1">موقع الدواء في الصيدلية</label>
                            <input type="text" name="location" class="form-control tm-control" value="{{ $location ?? 'رف A1 • المسكنات' }}" placeholder="مثال: رف A2">
                        </div>

                        <div class="col-12 col-sm-6 col-md-4 mt-2">
                            <label class="form-label tm-label mb-1">تاريخ انتهاء الصلاحية <span class="text-danger">*</span></label>
                            <input type="date" name="expiry_date" class="form-control tm-control" value="{{ $expiry ?? '2027-11-30' }}" required>
                        </div>

                        <div class="col-12 col-md-6 mt-2">
                            <label class="form-label tm-label mb-1">حالة التوفر <span class="text-danger">*</span></label>
                            <select name="status" class="form-select tm-control fw-bold" aria-label="حالة التوفر">
                                <option value="available" {{ ($status ?? 'available') === 'available' ? 'selected' : '' }}>متوفر</option>
                                <option value="unavailable" {{ ($status ?? 'available') === 'unavailable' ? 'selected' : '' }}>غير متوفر</option>
                            </select>
                        </div>
                    </div>

                </div>

                <!-- تذييل النافذة المنبثقة -->
                <div class="modal-footer tm-divider px-4 py-2 border-top d-flex justify-content-end gap-2">
                    <button type="button" class="tm-btn" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i>
                        <span>إلغاء</span>
                    </button>
                    <button type="submit" class="tm-btn primary">
                        <i class="bi bi-check2-circle"></i>
                        <span>حفظ التعديلات</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>