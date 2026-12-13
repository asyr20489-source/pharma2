<!-- نافذة منبثقة: إضافة مورد جديد (#createSupplierModal) -->
<div class="modal fade" id="createSupplierModal" tabindex="-1" aria-labelledby="createSupplierModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-truck"></i></span>
                    <h5 class="modal-title fw-bold mb-0" id="createSupplierModalLabel" style="font-size: 0.95rem;">
                        إضافة مورد جديد
                    </h5>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- نموذج إضافة المورد -->
            <form action="#" method="POST" id="createSupplierForm">
                @csrf

                <div class="modal-body px-4 py-3 tm-modal-body">
                    <div class="row g-2">
                        <div class="col-12">
                            <label for="supplierNameInput" class="form-label tm-label mb-1">اسم المورد <span class="text-danger">*</span></label>
                            <input type="text"
                                   id="supplierNameInput"
                                   name="name"
                                   class="form-control tm-control"
                                   placeholder="مثال: مؤسسة الشفاء للأدوية"
                                   required>
                        </div>

                        <div class="col-12 col-sm-6 mt-2">
                            <label for="supplierPhoneInput" class="form-label tm-label mb-1">رقم الهاتف <span class="text-danger">*</span></label>
                            <input type="tel"
                                   id="supplierPhoneInput"
                                   name="phone"
                                   class="form-control tm-control tyq-ltr-en"
                                   lang="en"
                                   dir="ltr"
                                   placeholder="+967-1-512-300"
                                   required>
                        </div>

                        <div class="col-12 col-sm-6 mt-2">
                            <label for="supplierEmailInput" class="form-label tm-label mb-1">البريد الإلكتروني</label>
                            <input type="email"
                                   id="supplierEmailInput"
                                   name="email"
                                   class="form-control tm-control tyq-ltr-en"
                                   lang="en"
                                   dir="ltr"
                                   placeholder="orders@supplier.ye">
                        </div>

                        <div class="col-12 mt-2">
                            <label for="supplierAddressInput" class="form-label tm-label mb-1">العنوان</label>
                            <input type="text"
                                   id="supplierAddressInput"
                                   name="address"
                                   class="form-control tm-control"
                                   placeholder="مثال: صنعاء — شارع الزبيري">
                        </div>

                        <div class="col-12 mt-2">
                            <label for="supplierNotesInput" class="form-label tm-label mb-1">ملاحظة</label>
                            <input type="text"
                                   id="supplierNotesInput"
                                   name="notes"
                                   class="form-control tm-control"
                                   placeholder="مثال: توريد أدوية عامة أو شروط التوريد">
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
                        <span>حفظ المورد</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>