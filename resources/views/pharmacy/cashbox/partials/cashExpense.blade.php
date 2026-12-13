<!-- نافذة منبثقة: سحب / مصروف من الصندوق (#cashExpenseModal) -->
<div class="modal fade" id="cashExpenseModal" tabindex="-1" aria-labelledby="cashExpenseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-dash-circle"></i></span>
                    <h5 class="modal-title fw-bold mb-0" id="cashExpenseModalLabel" style="font-size: 0.95rem;">
                        سحب / مصروف من الصندوق
                    </h5>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- نموذج السحب أو المصروف -->
            <form action="#" method="POST" id="cashExpenseForm">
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
                            <label for="expenseTypeSelect" class="form-label tm-label mb-1">نوع العملية <span class="text-danger">*</span></label>
                            <select id="expenseTypeSelect" name="type" class="form-select tm-control fw-bold" required>
                                <option value="expense" selected>مصروف تشغيلي</option>
                                <option value="withdraw">سحب نقدي من الصندوق</option>
                            </select>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label for="expenseAmountInput" class="form-label tm-label mb-1">المبلغ (ر.ي) <span class="text-danger">*</span></label>
                            <input type="number"
                                   id="expenseAmountInput"
                                   name="amount"
                                   class="form-control tm-control tyq-ltr-en fw-bold"
                                   lang="en"
                                   dir="ltr"
                                   value="10000"
                                   min="1"
                                   required>
                        </div>

                        <div class="col-12 mt-2">
                            <label for="expenseNotesInput" class="form-label tm-label mb-1">البيان / ملاحظة <span class="text-danger">*</span></label>
                            <input type="text"
                                   id="expenseNotesInput"
                                   name="notes"
                                   class="form-control tm-control"
                                   placeholder="مثال: نظافة، صيانة، أو مستلزمات مكتبية"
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
                        <span>تأكيد العملية</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>