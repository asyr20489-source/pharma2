<!-- نافذة منبثقة: إغلاق الوردية الحالية (#closeShiftModal) -->
<div class="modal fade" id="closeShiftModal" tabindex="-1" aria-labelledby="closeShiftModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-lock"></i></span>
                    <h5 class="modal-title fw-bold mb-0" id="closeShiftModalLabel" style="font-size: 0.95rem;">
                        إغلاق الوردية الحالية (<span class="tyq-ltr-en font-monospace">#SH-042</span>)
                    </h5>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- نموذج إغلاق الوردية -->
            <form action="#" method="POST" id="closeShiftForm">
                @csrf

                <div class="modal-body px-4 py-3 tm-modal-body">

                    <!-- ملخص أرصدة الوردية -->
                    <div class="tm-preview-box mb-3">
                        <div>
                            <span>الرصيد الافتتاحي</span>
                            <strong class="tyq-ltr-en">50,000 ر.ي</strong>
                        </div>
                        <div>
                            <span>صافي مبيعات وتحصيلات الوردية</span>
                            <strong class="tyq-ltr-en">184,500 ر.ي</strong>
                        </div>
                        <div>
                            <span>الرصيد المتوقع في الصندوق</span>
                            <strong class="tyq-ltr-en">234,500 ر.ي</strong>
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-12 col-sm-6">
                            <label for="shiftActualCashInput" class="form-label tm-label mb-1">الرصيد الفعلي المجرود (ر.ي) <span class="text-danger">*</span></label>
                            <input type="number"
                                   id="shiftActualCashInput"
                                   name="closing_cash"
                                   class="form-control tm-control tyq-ltr-en fw-bold"
                                   lang="en"
                                   dir="ltr"
                                   value="234500"
                                   min="0"
                                   required>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label for="shiftDiffDisplay" class="form-label tm-label mb-1">الفرق (عجز / زيادة)</label>
                            <input type="text"
                                   id="shiftDiffDisplay"
                                   class="form-control tm-control tyq-po-auto-field tyq-ltr-en fw-bold"
                                   lang="en"
                                   dir="ltr"
                                   value="0 ر.ي (مطابق)"
                                   disabled>
                        </div>

                        <div class="col-12 mt-2">
                            <label for="shiftCloseNotesInput" class="form-label tm-label mb-1">ملاحظة الإغلاق</label>
                            <input type="text"
                                   id="shiftCloseNotesInput"
                                   name="notes"
                                   class="form-control tm-control"
                                   placeholder="مثال: تسليم النقدية للمحاسب أو ملاحظة حول الجرد">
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
                        <span>تأكيد إغلاق الوردية</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>