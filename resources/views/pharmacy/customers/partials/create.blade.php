<!-- نافذة منبثقة: إضافة عميل جديد (#createCustomerModal) -->
<div class="modal fade" id="createCustomerModal" tabindex="-1" aria-labelledby="createCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-person-plus"></i></span>
                    <h5 class="modal-title fw-bold mb-0" id="createCustomerModalLabel" style="font-size: 0.95rem;">
                        إضافة عميل جديد
                    </h5>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- نموذج إضافة العميل -->
            <form action="#" method="POST" id="createCustomerForm">
                @csrf

                <div class="modal-body px-4 py-3 tm-modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="customerNameInput" class="form-label tm-label mb-1">اسم العميل <span class="text-danger">*</span></label>
                            <input type="text"
                                   id="customerNameInput"
                                   name="name"
                                   class="form-control tm-control"
                                   placeholder="مثال: خالد حسن المقبلي"
                                   required>
                        </div>

                        <div class="col-12">
                            <label for="customerPhoneInput" class="form-label tm-label mb-1">رقم الهاتف <span class="text-danger">*</span></label>
                            <input type="tel"
                                   id="customerPhoneInput"
                                   name="phone"
                                   class="form-control tm-control tyq-ltr-en"
                                   lang="en"
                                   dir="ltr"
                                   placeholder="+967-777-000-000"
                                   required>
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
                        <span>حفظ العميل</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>