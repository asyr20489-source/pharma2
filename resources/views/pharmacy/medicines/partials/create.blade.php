<!-- نافذة منبثقة: إضافة دواء إلى مخزون الصيدلية (#addPharmacyMedicineModal) -->


<div class="modal fade" id="addPharmacyMedicineModal" tabindex="-1" aria-labelledby="addPharmacyMedicineModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-plus-circle"></i></span>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="addPharmacyMedicineModalLabel" style="font-size: 0.95rem;">
                            إضافة دواء إلى مخزون الصيدلية
                        </h5>
                        <small class="tm-hint mt-0">اختر التصنيف والدواء من القاعدة المركزية وحدد التسعير والكمية والموقع والصلاحية</small>
                    </div>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- نموذج الإضافة داخل النافذة المنبثقة -->
            <form action="#" method="POST" class="d-flex flex-column tm-modal-form">
                @csrf

                <div class="modal-body px-4 py-3 tm-modal-body">

                    <!-- القسم الأول: البيانات من القاعدة المركزية (بحث + اختيار فوري) -->
                    <div class="tm-section-title mb-2">
                        <i class="bi bi-database-check"></i>
                        <span>أولاً: بيانات الدواء من القاعدة المركزية</span>
                    </div>

                    <div class="row g-2 mb-3">
                        <!-- التصنيف الدوائي (بحث + اختيار + زر +) -->
                        <div class="col-12 col-md-6">
                            <label for="categorySearchInput" class="form-label tm-label mb-1">
                                التصنيف الدوائي <span class="text-danger">*</span>
                            </label>
                            <div class="tm-input-plus">
                                <div class="tm-searchable-wrap flex-grow-1">
                                    <i class="bi bi-search tm-search-icon"></i>
                                    <input type="text"
                                           id="categorySearchInput"
                                           list="centralCategoriesList"
                                           class="form-control tm-control tm-searchable-input"
                                           value="مسكنات وخافضات حرارة"
                                           placeholder="ابحث أو اختر من التصنيفات..."
                                           autocomplete="off">
                                    <datalist id="centralCategoriesList">
                                        <option value="مسكنات وخافضات حرارة">
                                        <option value="مضادات حيوية واسعة الطيف">
                                        <option value="أدوية الجهاز الهضمي والقرحة">
                                        <option value="أدوية القلب وضغط الدم">
                                        <option value="أدوية السكري والغدد الصماء">
                                        <option value="أدوية الجهاز التنفسي والربو">
                                        <option value="مضادات الحساسية والهيستامين">
                                        <option value="فيتامينات ومكملات غذائية">
                                        <option value="قطرات ومراهم العيون والأذن">
                                        <option value="مستحضرات جلدية ومراهم">
                                    </datalist>
                                </div>
                                <a href="#" class="tm-plus-btn" title="إضافة تصنيف جديد والعودة هنا">
                                    <i class="bi bi-plus-lg"></i>
                                </a>
                            </div>
                            <small class="tm-hint">اكتب للبحث الفوري أو اختر من القائمة، أو اضغط (+) لإضافة تصنيف.</small>
                        </div>

                        <!-- الدواء من القاعدة المركزية (بحث بالاسم/المادة/الباركود + اختيار + زر +) -->
                        <div class="col-12 col-md-6">
                            <label for="drugSearchInput" class="form-label tm-label mb-1">
                                الدواء من القاعدة المركزية <span class="text-danger">*</span>
                            </label>
                            <div class="tm-input-plus">
                                <div class="tm-searchable-wrap flex-grow-1">
                                    <i class="bi bi-upc-scan tm-search-icon"></i>
                                    <input type="text"
                                           id="drugSearchInput"
                                           list="centralDrugsList"
                                           class="form-control tm-control tm-searchable-input"
                                           value="باراسيتامول ٥٠٠ ملغ — أقراص (Paracetamol)"
                                           placeholder="ابحث بالاسم، المادة الفعالة، أو الباركود..."
                                           autocomplete="off">
                                    <datalist id="centralDrugsList">
                                        <option value="باراسيتامول ٥٠٠ ملغ — أقراص (Paracetamol) | 628100112233">
                                        <option value="بنادول أدفانس ٥٠٠ ملغ — أقراص (Paracetamol) | 628100123456">
                                        <option value="أوجمنتين ١ جم — أقراص مغلفة (Amoxicillin) | 628100445566">
                                        <option value="أموكسيسيلين ٢٥٠ ملغ — شراب (Amoxicillin) | 628100556677">
                                        <option value="أوميبرازول ٢٠ ملغ — كبسولات (Omeprazole) | 628100778899">
                                        <option value="إيبوبروفين ٤٠٠ ملغ — أقراص (Ibuprofen) | 628100990011">
                                        <option value="فولتارين ٧٥ ملغ — أمبولات (Diclofenac) | 628100223344">
                                        <option value="سيتريزين ١٠ ملغ — أقراص (Cetirizine) | 628100667788">
                                        <option value="ميتفورمين ٨٥٠ ملغ — أقراص (Metformin) | 628100889900">
                                        <option value="فيتامين C ١٠٠٠ ملغ — أقراص فوارة (Ascorbic Acid) | 628100334455">
                                    </datalist>
                                </div>
                             <button type="button"
        class="tm-plus-btn"
        data-bs-toggle="modal"
        data-bs-target="#pharmacyCreateCentralMedicineModal"
        title="إضافة دواء للقاعدة المركزية">
    <i class="bi bi-plus-lg"></i>
</button>
                            </div>
                            <small class="tm-hint">اكتب للبحث بالاسم أو المادة الفعالة أو الباركود، أو اضغط (+) لإضافة دواء.</small>
                        </div>

                        <!-- معاينة بيانات الدواء المختار -->
                        <div class="col-12 mt-2">
                            <div class="tm-preview-box">
                                <div>
                                    <span>المادة الفعالة</span>
                                    <strong>Paracetamol</strong>
                                </div>
                                <div>
                                    <span>التركيز والشكل</span>
                                    <strong>٥٠٠ ملغ • أقراص</strong>
                                </div>
                                <div>
                                    <span>الباركود</span>
                                    <strong>628100112233</strong>
                                </div>
                                <div>
                                    <span>السعر المرجعي</span>
                                    <strong>١,٢٠٠ ر.ي</strong>
                                </div>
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
                            <input type="number" class="form-control tm-control" value="900" min="0" placeholder="0">
                        </div>

                        <div class="col-12 col-sm-6 col-md-4">
                            <label class="form-label tm-label mb-1">سعر البيع (ر.ي) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control tm-control" value="1200" min="0" placeholder="0">
                        </div>

                        <div class="col-12 col-sm-6 col-md-4">
                            <label class="form-label tm-label mb-1">الكمية المضافة <span class="text-danger">*</span></label>
                            <input type="number" class="form-control tm-control" value="48" min="1" placeholder="عدد العلب">
                        </div>

                        <div class="col-12 col-sm-6 col-md-4 mt-2">
                            <label class="form-label tm-label mb-1">الحد الأدنى للتنبيه <span class="text-danger">*</span></label>
                            <input type="number" class="form-control tm-control" value="10" min="1" placeholder="مثال: 10">
                            <small class="tm-hint">تنبيه تلقائي عند وصول المخزون لهذا الحد.</small>
                        </div>

                        <div class="col-12 col-sm-6 col-md-4 mt-2">
                            <label class="form-label tm-label mb-1">موقع الدواء في الصيدلية</label>
                            <input type="text" class="form-control tm-control" value="رف A — قسم المسكنات" placeholder="مثال: رف A2">
                        </div>

                        <div class="col-12 col-sm-6 col-md-4 mt-2">
                            <label class="form-label tm-label mb-1">تاريخ انتهاء الصلاحية <span class="text-danger">*</span></label>
                            <input type="date" class="form-control tm-control" value="2027-11-30">
                        </div>
                    </div>

                </div>

                <!-- تذييل النافذة المنبثقة (ثابت وواضح دائماً) -->
                <div class="modal-footer tm-divider px-4 py-2 border-top d-flex justify-content-end gap-2">
                    <button type="button" class="tm-btn" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i>
                        <span>إلغاء</span>
                    </button>
                    <button type="submit" class="tm-btn primary">
                        <i class="bi bi-check2-circle"></i>
                        <span>حفظ وإضافة للمخزون</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

