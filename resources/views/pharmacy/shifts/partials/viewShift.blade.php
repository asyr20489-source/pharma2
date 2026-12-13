<!-- نافذة منبثقة: تفاصيل الوردية (#viewShiftModal) -->
<div class="modal fade" id="viewShiftModal" tabindex="-1" aria-labelledby="viewShiftModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-eye"></i></span>
                    <h5 class="modal-title fw-bold mb-0" id="viewShiftModalLabel" style="font-size: 0.95rem;">
                        تفاصيل الوردية (<span class="tyq-ltr-en font-monospace">#SH-041</span>)
                    </h5>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- جسم النافذة -->
            <div class="modal-body px-4 py-3 tm-modal-body">

                <!-- ملخص معلومات الوردية -->
                <div class="tm-preview-box mb-3">
                    <div>
                        <span>الموظف والفترة</span>
                        <strong>أ. سارة الحمادي • وردية صباحية</strong>
                    </div>
                    <div>
                        <span>الفتح والإغلاق</span>
                        <strong class="tyq-ltr-en">08:00 AM — 02:00 PM</strong>
                    </div>
                    <div>
                        <span>الحالة</span>
                        <strong>مغلقة • مطابق</strong>
                    </div>
                </div>

                <div class="row g-2">
                    <div class="col-12 col-sm-6">
                        <label class="form-label tm-label mb-1">الرصيد الافتتاحي</label>
                        <input type="text"
                               class="form-control tm-control tyq-po-auto-field tyq-ltr-en fw-bold"
                               lang="en"
                               dir="ltr"
                               value="50,000 ر.ي"
                               disabled>
                    </div>

                    <div class="col-12 col-sm-6">
                        <label class="form-label tm-label mb-1">المبيعات / الصافي</label>
                        <input type="text"
                               class="form-control tm-control tyq-po-auto-field tyq-ltr-en fw-bold"
                               lang="en"
                               dir="ltr"
                               value="142,000 ر.ي"
                               disabled>
                    </div>

                    <div class="col-12 col-sm-6 mt-2">
                        <label class="form-label tm-label mb-1">الرصيد الفعلي</label>
                        <input type="text"
                               class="form-control tm-control tyq-po-auto-field tyq-ltr-en fw-bold"
                               lang="en"
                               dir="ltr"
                               value="192,000 ر.ي"
                               disabled>
                    </div>

                    <div class="col-12 col-sm-6 mt-2">
                        <label class="form-label tm-label mb-1">الفرق (عجز / زيادة)</label>
                        <input type="text"
                               class="form-control tm-control tyq-po-auto-field tyq-ltr-en fw-bold"
                               lang="en"
                               dir="ltr"
                               value="0 ر.ي (مطابق)"
                               disabled>
                    </div>

                    <div class="col-12 mt-2">
                        <label class="form-label tm-label mb-1">ملاحظة الإغلاق</label>
                        <input type="text"
                               class="form-control tm-control tyq-po-auto-field"
                               value="تم جرد الصندوق وتسليم النقدية للوردية التالية بدون أي ملاحظات."
                               disabled>
                    </div>
                </div>

            </div>

            <!-- تذييل النافذة المنبثقة -->
            <div class="modal-footer tm-divider px-4 py-2 border-top d-flex justify-content-end gap-2">
                <button type="button" class="tm-btn primary" data-bs-dismiss="modal">
                    <i class="bi bi-check2"></i>
                    <span>إغلاق</span>
                </button>
            </div>

        </div>
    </div>
</div>