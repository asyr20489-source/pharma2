<!-- نافذة منبثقة: إيداع نقدي في الصندوق (#cashDepositModal) -->
<div class="modal fade" id="cashDepositModal" tabindex="-1" aria-labelledby="cashDepositModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-plus-circle"></i></span>
                    <h5 class="modal-title fw-bold mb-0" id="cashDepositModalLabel" style="font-size: 0.95rem;">
                        إيداع نقدي في الصندوق
                    </h5>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- نموذج الإيداع النقدي -->
            <form action="#" method="POST" id="cashDepositForm">
                @csrf

                <div class="modal-body px-4 py-3 tm-modal-body">

                    <!-- ملخص الصندوق والوردية -->
                    <div class="tm-preview-box mb-3">
                        <div>
                            <span>الوردية الحالية</span>
                            <strong class="tyq-ltr-en font-monospace">#SH-042</strong>
                        </div>
                        <div>
                            <span>الرصيد الحالي في الصندوق</span>
                            <strong class="tyq-ltr-en">234,500 ر.ي</strong>
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-12 col-sm-6">
                            <label for="depositDateInput" class="form-label tm-label mb-1">التاريخ</label>
                            <input type="date"
                                   id="depositDateInput"
                                   name="date"
                                   class="form-control tm-control tyq-po-auto-field tyq-ltr-en"
                                   lang="en"
                                   dir="ltr"
                                   value="2026-12-08"
                                   disabled>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label for="depositAmountInput" class="form-label tm-label mb-1">مبلغ الإيداع (ر.ي) <span class="text-danger">*</span></label>
                            <input type="number"
                                   id="depositAmountInput"
                                   name="amount"
                                   class="form-control tm-control tyq-ltr-en fw-bold"
                                   lang="en"
                                   dir="ltr"
                                   value="25000"
                                   min="1"
                                   required>
                        </div>

                        <div class="col-12 mt-2">
                            <label for="depositNotesInput" class="form-label tm-label mb-1">البيان / ملاحظة <span class="text-danger">*</span></label>
                            <input type="text"
                                   id="depositNotesInput"
                                   name="notes"
                                   class="form-control tm-control"
                                   placeholder="مثال: تغذية نقدية للصندوق أو فكة عملات"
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
                        <span>تأكيد الإيداع</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>