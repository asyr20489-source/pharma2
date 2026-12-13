<!-- نافذة تعديل بيانات دواء (#editMedicineModal-{{ $id }}) -->
<div class="modal fade" id="editMedicineModal-{{ $id }}" tabindex="-1" aria-labelledby="editMedicineModalLabel-{{ $id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content tr-modal shadow rounded-4">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-primary bg-opacity-10 text-primary p-2 d-inline-flex">
                        <i class="bi bi-pencil-square fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="editMedicineModalLabel-{{ $id }}">تعديل بيانات المستحضر الدوائي</h5>
                        <small class="tr-text-muted">معرّف الدواء: #MED-{{ $id }}</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="edit_trade_name_{{ $id }}" class="form-label tr-text-main fw-bold small">
                                الاسم التجاري للدواء <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="edit_trade_name_{{ $id }}"
                                   name="trade_name"
                                   class="form-control tr-field rounded-3"
                                   value="{{ $trade_name }}"
                                   required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="edit_ingredient_id_{{ $id }}" class="form-label tr-text-main fw-bold small">
                                المادة الفعالة <span class="text-danger">*</span>
                            </label>
                            <select id="edit_ingredient_id_{{ $id }}" name="active_ingredient_id" class="form-select tr-field rounded-3" required>
                                <option value="1" {{ $ingredient_id == 1 ? 'selected' : '' }}>Paracetamol (باراسيتامول)</option>
                                <option value="2" {{ $ingredient_id == 2 ? 'selected' : '' }}>Amoxicillin (أموكسيسيلين)</option>
                                <option value="3" {{ $ingredient_id == 3 ? 'selected' : '' }}>Ibuprofen (إيبوبروفين)</option>
                                <option value="4" {{ $ingredient_id == 4 ? 'selected' : '' }}>Metformin (ميتفورمين)</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="edit_category_id_{{ $id }}" class="form-label tr-text-main fw-bold small">
                                التصنيف الدوائي <span class="text-danger">*</span>
                            </label>
                            <select id="edit_category_id_{{ $id }}" name="category_id" class="form-select tr-field rounded-3" required>
                                <option value="1" {{ $category_id == 1 ? 'selected' : '' }}>المسكنات وخافضات الحرارة</option>
                                <option value="2" {{ $category_id == 2 ? 'selected' : '' }}>المضادات الحيوية</option>
                                <option value="3" {{ $category_id == 3 ? 'selected' : '' }}>أدوية القلب وضغط الدم</option>
                                <option value="4" {{ $category_id == 4 ? 'selected' : '' }}>أدوية السكري والغدد الصماء</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="edit_dosage_form_{{ $id }}" class="form-label tr-text-main fw-bold small">
                                الشكل الصيدلاني <span class="text-danger">*</span>
                            </label>
                            <select id="edit_dosage_form_{{ $id }}" name="dosage_form" class="form-select tr-field rounded-3" required>
                                <option value="tablet" {{ $dosage_form === 'tablet' ? 'selected' : '' }}>أقراص (Tablet)</option>
                                <option value="capsule" {{ $dosage_form === 'capsule' ? 'selected' : '' }}>كبسولات (Capsule)</option>
                                <option value="syrup" {{ $dosage_form === 'syrup' ? 'selected' : '' }}>شراب (Syrup)</option>
                                <option value="injection" {{ $dosage_form === 'injection' ? 'selected' : '' }}>حقن / أمبولات (Injection)</option>
                                <option value="ointment" {{ $dosage_form === 'ointment' ? 'selected' : '' }}>مرهم / كريم (Ointment)</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="edit_strength_{{ $id }}" class="form-label tr-text-main fw-bold small">
                                التركيز <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="edit_strength_{{ $id }}"
                                   name="strength"
                                   class="form-control tr-field rounded-3 font-monospace"
                                   value="{{ $strength }}"
                                   dir="ltr"
                                   required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="edit_manufacturer_{{ $id }}" class="form-label tr-text-main fw-bold small">
                                الشركة المصنعة <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="edit_manufacturer_{{ $id }}"
                                   name="manufacturer"
                                   class="form-control tr-field rounded-3"
                                   value="{{ $manufacturer }}"
                                   required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="edit_barcode_{{ $id }}" class="form-label tr-text-main fw-bold small">
                                رمز الباركود
                            </label>
                            <input type="text"
                                   id="edit_barcode_{{ $id }}"
                                   name="barcode"
                                   class="form-control tr-field rounded-3 font-monospace"
                                   value="{{ $barcode }}"
                                   dir="ltr">
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="edit_medicine_image_{{ $id }}" class="form-label tr-text-main fw-bold small">
                                تحديث صورة العبوة (اختياري)
                            </label>
                            <input type="file"
                                   id="edit_medicine_image_{{ $id }}"
                                   name="medicine_image"
                                   class="form-control tr-field rounded-3"
                                   accept="image/*">
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="edit_status_{{ $id }}" class="form-label tr-text-main fw-bold small">
                                حالة الاعتماد في الفهرس
                            </label>
                            <select id="edit_status_{{ $id }}" name="approval_status" class="form-select tr-field rounded-3">
                                <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>معتمد (Approved)</option>
                                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>قيد المراجعة (Pending)</option>
                                <option value="suspended" {{ $status === 'suspended' ? 'selected' : '' }}>موقوف (Suspended)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch tr-pharma-inner-box rounded-3 px-3 py-2 d-flex align-items-center justify-content-between">
                                <label class="form-check-label tr-text-main fw-bold small mb-0" for="edit_requires_prescription_{{ $id }}">
                                    صرف الدواء يتطلب وصفة طبية معتمدة
                                </label>
                                <input class="form-check-input ms-0" type="checkbox" role="switch" id="edit_requires_prescription_{{ $id }}" name="requires_prescription" value="1" {{ $requires_prescription ? 'checked' : '' }}>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer tr-divider px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                        <i class="bi bi-save ms-1"></i> حفظ التعديلات
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>