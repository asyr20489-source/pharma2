<!-- نافذة إضافة دواء جديد إلى الفهرس المركزي (#createMedicineModal) -->

<div class="modal fade" id="createMedicineModal" tabindex="-1" aria-labelledby="createMedicineModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">

            <!-- رأس النافذة -->
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-success bg-opacity-10 text-success p-2 d-inline-flex">
                        <i class="bi bi-capsule-pill fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="createMedicineModalLabel">إضافة دواء جديد للفهرس المركزي</h5>
                        <small class="tr-text-muted">تسجيل مستحضر دوائي جديد وربطه بالتصنيف والمادة الفعالة</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- النموذج الكامل شامل الجسم والتذييل -->
            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="approval_status" value="approved">

                <div class="modal-body p-4">
                    <div class="row g-3">
                        <!-- الاسم التجاري -->
                        <div class="col-12 col-md-6">
                            <label for="create_trade_name" class="form-label tr-text-main fw-bold small">
                                الاسم التجاري للدواء (trade_name) <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="create_trade_name"
                                   name="trade_name"
                                   class="form-control tr-field rounded-3"
                                   placeholder="مثال: Panadol Advance 500mg"
                                   required>
                        </div>

                        <!-- المادة الفعالة -->
                        <div class="col-12 col-md-6">
                            <label for="create_ingredient_id" class="form-label tr-text-main fw-bold small">
                                المادة الفعالة (active_ingredient_id) <span class="text-danger">*</span>
                            </label>
                            <select id="create_ingredient_id" name="active_ingredient_id" class="form-select tr-field rounded-3" required>
                                <option value="" selected disabled>اختر المادة الفعالة...</option>
                                <option value="1">Paracetamol (باراسيتامول)</option>
                                <option value="2">Amoxicillin (أموكسيسيلين)</option>
                                <option value="3">Ibuprofen (إيبوبروفين)</option>
                                <option value="4">Metformin (ميتفورمين)</option>
                            </select>
                        </div>

                        <!-- التصنيف الدوائي -->
                        <div class="col-12 col-md-6">
                            <label for="create_category_id" class="form-label tr-text-main fw-bold small">
                                التصنيف الدوائي (category_id) <span class="text-danger">*</span>
                            </label>
                            <select id="create_category_id" name="category_id" class="form-select tr-field rounded-3" required>
                                <option value="" selected disabled>اختر التصنيف...</option>
                                <option value="1">المسكنات وخافضات الحرارة</option>
                                <option value="2">المضادات الحيوية</option>
                                <option value="3">أدوية القلب وضغط الدم</option>
                                <option value="4">أدوية السكري والغدد الصماء</option>
                            </select>
                        </div>

                        <!-- الشكل الصيدلاني -->
                        <div class="col-12 col-md-6">
                            <label for="create_dosage_form" class="form-label tr-text-main fw-bold small">
                                الشكل الصيدلاني (dosage_form) <span class="text-danger">*</span>
                            </label>
                            <select id="create_dosage_form" name="dosage_form" class="form-select tr-field rounded-3" required>
                                <option value="" selected disabled>اختر الشكل الصيدلاني...</option>
                                <option value="tablet">أقراص (Tablet)</option>
                                <option value="capsule">كبسولات (Capsule)</option>
                                <option value="syrup">شراب (Syrup)</option>
                                <option value="injection">حقن / أمبولات (Injection)</option>
                                <option value="ointment">مرهم / كريم (Ointment)</option>
                                <option value="drops">قطرات (Drops)</option>
                            </select>
                        </div>

                        <!-- التركيز -->
                        <div class="col-12 col-md-4">
                            <label for="create_strength" class="form-label tr-text-main fw-bold small">
                                التركيز (strength) <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="create_strength"
                                   name="strength"
                                   class="form-control tr-field rounded-3 font-monospace"
                                   placeholder="500 mg"
                                   dir="ltr"
                                   required>
                        </div>

                        <!-- الشركة المصنعة -->
                        <div class="col-12 col-md-4">
                            <label for="create_manufacturer" class="form-label tr-text-main fw-bold small">
                                الشركة المصنعة <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="create_manufacturer"
                                   name="manufacturer"
                                   class="form-control tr-field rounded-3"
                                   placeholder="مثال: GSK / شفاكو"
                                   required>
                        </div>

                        <!-- الباركود الدولي -->
                        <div class="col-12 col-md-4">
                            <label for="create_barcode" class="form-label tr-text-main fw-bold small">
                                رمز الباركود (barcode)
                            </label>
                            <input type="text"
                                   id="create_barcode"
                                   name="barcode"
                                   class="form-control tr-field rounded-3 font-monospace"
                                   placeholder="6281000000000"
                                   dir="ltr">
                        </div>

                        <!-- صورة عبوة الدواء -->
                        <div class="col-12 col-md-8">
                            <label for="create_medicine_image" class="form-label tr-text-main fw-bold small">
                                صورة عبوة الدواء (medicine_image)
                            </label>
                            <input type="file"
                                   id="create_medicine_image"
                                   name="medicine_image"
                                   class="form-control tr-field rounded-3"
                                   accept="image/*">
                        </div>

                        <!-- يتطلب وصفة طبية -->
                        <div class="col-12 col-md-4 d-flex align-items-end">
                            <div class="form-check form-switch tr-pharma-inner-box rounded-3 px-3 py-2 w-100 d-flex align-items-center justify-content-between">
                                <label class="form-check-label tr-text-main fw-bold small mb-0" for="create_requires_prescription">
                                    يتطلب وصفة طبية
                                </label>
                                <input class="form-check-input ms-0" type="checkbox" role="switch" id="create_requires_prescription" name="requires_prescription" value="1">
                            </div>
                        </div>

                        <!-- ملاحظات طبية / دواعي الاستعمال -->
                        <div class="col-12">
                            <label for="create_description" class="form-label tr-text-main fw-bold small">
                                نبذة دوائية ودواعي الاستعمال
                            </label>
                            <textarea id="create_description"
                                      name="description"
                                      rows="2"
                                      class="form-control tr-field rounded-3"
                                      placeholder="معلومات مختصرة حول استخدام الدواء ومحاذيره..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- تذييل النافذة مع أزرار الحفظ والإلغاء -->
                <div class="modal-footer tr-divider px-4 py-3 d-flex align-items-center justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">
                        إلغاء
                    </button>
                    <button type="submit" class="btn tr-btn-teal rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-check2-circle"></i>
                        <span>إضافة وحفظ الدواء</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>