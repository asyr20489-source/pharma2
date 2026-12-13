<!-- نافذة منبثقة: سداد دفعة لمورد (#paySupplierModal) -->
<div class="modal fade" id="paySupplierModal" tabindex="-1" aria-labelledby="paySupplierModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-wallet2"></i></span>
                    <h5 class="modal-title fw-bold mb-0" id="paySupplierModalLabel" style="font-size: 0.95rem;">
                        سداد دفعة للمورد
                    </h5>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- نموذج سداد الدفعة -->
            <form action="#" method="POST" id="paySupplierForm">
                @csrf

                <div class="modal-body px-4 py-3 tm-modal-body">

                    <!-- بيانات المورد والرصيد المستحق الحالي -->
                    <div class="tm-preview-box mb-3">
                        <div>
                            <span>المورد</span>
                            <strong>مؤسسة الشفاء للأدوية</strong>
                        </div>
                        <div>
                            <span>الرصيد المستحق الحالي</span>
                            <strong class="tyq-ltr-en">395,000 ر.ي</strong>
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-12 col-sm-6">
                            <label for="supplierPaymentDateInput" class="form-label tm-label mb-1">تاريخ السداد</label>
                            <input type="date"
                                   id="supplierPaymentDateInput"
                                   name="payment_date"
                                   class="form-control tm-control tyq-po-auto-field tyq-ltr-en"
                                   lang="en"
                                   dir="ltr"
                                   value="2026-12-08"
                                   disabled>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label for="supplierPaymentMethodSelect" class="form-label tm-label mb-1">طريقة السداد <span class="text-danger">*</span></label>
                            <select id="supplierPaymentMethodSelect" name="payment_method" class="form-select tm-control fw-bold" required>
                                <option value="cash" selected>نقدي (الصندوق)</option>
                                <option value="wallet">محفظة إلكترونية</option>
                                <option value="bank">تحويل بنكي</option>
                            </select>
                        </div>

                        <div class="col-12 col-sm-6 mt-2">
                            <label for="supplierPaidAmountInput" class="form-label tm-label mb-1">المبلغ المسدد (ر.ي) <span class="text-danger">*</span></label>
                            <input type="number"
                                   id="supplierPaidAmountInput"
                                   name="amount"
                                   class="form-control tm-control tyq-ltr-en fw-bold"
                                   lang="en"
                                   dir="ltr"
                                   value="100000"
                                   min="1"
                                   required>
                        </div>

                        <div class="col-12 col-sm-6 mt-2">
                            <label for="supplierRemainingBalanceDisplay" class="form-label tm-label mb-1">الرصيد المتبقي بعد السداد</label>
                            <input type="text"
                                   id="supplierRemainingBalanceDisplay"
                                   class="form-control tm-control tyq-ltr-en fw-bold"
                                   lang="en"
                                   dir="ltr"
                                   value="295,000 ر.ي"
                                   disabled>
                        </div>

                        <div class="col-12 mt-2">
                            <label for="supplierPaymentNotesInput" class="form-label tm-label mb-1">ملاحظة (اختياري)</label>
                            <input type="text"
                                   id="supplierPaymentNotesInput"
                                   name="notes"
                                   class="form-control tm-control"
                                   placeholder="مثال: سداد جزئي من فاتورة توريد سابقة">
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
                        <span>تأكيد السداد</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>