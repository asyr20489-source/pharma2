<!-- نافذة منبثقة: تحصيل دفعة من عميل (#collectPaymentModal) -->
<div class="modal fade" id="collectPaymentModal" tabindex="-1" aria-labelledby="collectPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-cash-coin"></i></span>
                    <h5 class="modal-title fw-bold mb-0" id="collectPaymentModalLabel" style="font-size: 0.95rem;">
                        تحصيل دفعة من العميل
                    </h5>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- نموذج تحصيل الدفعة -->
            <form action="#" method="POST" id="collectPaymentForm">
                @csrf

                <div class="modal-body px-4 py-3 tm-modal-body">

                    <!-- بيانات العميل والرصيد الآجل الحالي -->
                    <div class="tm-preview-box mb-3">
                        <div>
                            <span>العميل</span>
                            <strong>أحمد محمد المنصور</strong>
                        </div>
                        <div>
                            <span>الرصيد الآجل الحالي</span>
                            <strong class="tyq-ltr-en">54,500 ر.ي</strong>
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-12 col-sm-6">
                            <label for="paymentDateInput" class="form-label tm-label mb-1">تاريخ التحصيل</label>
                            <input type="date"
                                   id="paymentDateInput"
                                   name="payment_date"
                                   class="form-control tm-control tyq-po-auto-field tyq-ltr-en"
                                   lang="en"
                                   dir="ltr"
                                   value="2026-12-08"
                                   disabled>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label for="paymentMethodSelect" class="form-label tm-label mb-1">طريقة التحصيل <span class="text-danger">*</span></label>
                            <select id="paymentMethodSelect" name="payment_method" class="form-select tm-control fw-bold" required>
                                <option value="cash" selected>نقدي (الصندوق)</option>
                                <option value="wallet">محفظة إلكترونية</option>
                                <option value="bank">تحويل بنكي</option>
                            </select>
                        </div>

                        <div class="col-12 col-sm-6 mt-2">
                            <label for="collectedAmountInput" class="form-label tm-label mb-1">المبلغ المحصّل (ر.ي) <span class="text-danger">*</span></label>
                            <input type="number"
                                   id="collectedAmountInput"
                                   name="amount"
                                   class="form-control tm-control tyq-ltr-en fw-bold"
                                   lang="en"
                                   dir="ltr"
                                   value="20000"
                                   min="1"
                                   required>
                        </div>

                        <div class="col-12 col-sm-6 mt-2">
                            <label for="remainingBalanceDisplay" class="form-label tm-label mb-1">الرصيد المتبقي بعد التحصيل</label>
                            <input type="text"
                                   id="remainingBalanceDisplay"
                                   class="form-control tm-control tyq-ltr-en fw-bold"
                                   lang="en"
                                   dir="ltr"
                                   value="34,500 ر.ي"
                                   disabled>
                        </div>

                        <div class="col-12 mt-2">
                            <label for="paymentNotesInput" class="form-label tm-label mb-1">ملاحظات (اختياري)</label>
                            <input type="text"
                                   id="paymentNotesInput"
                                   name="notes"
                                   class="form-control tm-control"
                                   placeholder="مثال: سداد جزئي من فاتورة بيع آجلة">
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
                        <span>تأكيد التحصيل</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>