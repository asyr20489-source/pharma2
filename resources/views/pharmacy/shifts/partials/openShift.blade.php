<!-- نافذة منبثقة: فتح وردية جديدة (#openShiftModal) -->
<div class="modal fade" id="openShiftModal" tabindex="-1" aria-labelledby="openShiftModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-door-open"></i></span>
                    <h5 class="modal-title fw-bold mb-0" id="openShiftModalLabel" style="font-size: 0.95rem;">
                        فتح وردية جديدة
                    </h5>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- نموذج فتح الوردية -->
            <form action="#" method="POST" id="openShiftForm">
                @csrf

                <div class="modal-body px-4 py-3 tm-modal-body">
                    <div class="row g-2">
                        <div class="col-12 col-sm-6">
                            <label for="shiftCodeInput" class="form-label tm-label mb-1">رقم الوردية (تلقائي)</label>
                            <input type="text"
                                   id="shiftCodeInput"
                                   class="form-control tm-control tyq-po-auto-field tyq-ltr-en font-monospace"
                                   lang="en"
                                   dir="ltr"
                                   value="#SH-043"
                                   disabled>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label for="shiftPeriodSelect" class="form-label tm-label mb-1">فترة الوردية <span class="text-danger">*</span></label>
                            <select id="shiftPeriodSelect" name="period" class="form-select tm-control fw-bold" required>
                                <option value="morning">وردية صباحية</option>
                                <option value="evening" selected>وردية مسائية</option>
                                <option value="night">وردية ليلية</option>
                            </select>
                        </div>

                        <div class="col-12 col-sm-6 mt-2">
                            <label for="shiftCashierInput" class="form-label tm-label mb-1">الموظف المسؤول</label>
                            <input type="text"
                                   id="shiftCashierInput"
                                   class="form-control tm-control tyq-po-auto-field"
                                   value="د. عبدالرحمن صالح"
                                   disabled>
                        </div>

                        <div class="col-12 col-sm-6 mt-2">
                            <label for="shiftOpeningCashInput" class="form-label tm-label mb-1">رصيد بداية الوردية (ر.ي) <span class="text-danger">*</span></label>
                            <input type="number"
                                   id="shiftOpeningCashInput"
                                   name="opening_cash"
                                   class="form-control tm-control tyq-ltr-en fw-bold"
                                   lang="en"
                                   dir="ltr"
                                   value="50000"
                                   min="0"
                                   required>
                        </div>

                        <div class="col-12 mt-2">
                            <label for="shiftOpenNotesInput" class="form-label tm-label mb-1">ملاحظة (اختياري)</label>
                            <input type="text"
                                   id="shiftOpenNotesInput"
                                   name="notes"
                                   class="form-control tm-control"
                                   placeholder="مثال: استلام عهدة الصندوق النقدية">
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
                        <span>فتح الوردية</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>