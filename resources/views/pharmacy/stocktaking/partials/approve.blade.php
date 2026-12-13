<!-- نافذة منبثقة منفصلة: اعتماد تسوية الجرد (#approveStocktakingModal) -->
<div class="modal fade" id="approveStocktakingModal" tabindex="-1" aria-labelledby="approveStocktakingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-shield-check"></i></span>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="approveStocktakingModalLabel" style="font-size: 0.95rem;">
                            اعتماد تسوية الجرد #STK-2026-12
                        </h5>
                        <small class="tm-hint mt-0">تحديث الأرصدة الدفترية في النظام لتطابق الكميات الفعلية المعتمدة</small>
                    </div>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST" class="d-flex flex-column tm-modal-form">
                @csrf
                <div class="modal-body px-4 py-3 tm-modal-body">
                    <div class="tm-preview-box mb-3">
                        <div>
                            <span>إجمالي الأصناف</span>
                            <strong>١٢٠ صنف</strong>
                        </div>
                        <div>
                            <span>أصناف مطابقة</span>
                            <strong class="text-success">١١٢ صنف</strong>
                        </div>
                        <div>
                            <span>أصناف بها فروقات</span>
                            <strong class="text-warning">٨ أصناف</strong>
                        </div>
                        <div>
                            <span>صافي الفروقات</span>
                            <strong class="text-danger">-٤,٢٠٠ ر.ي</strong>
                        </div>
                    </div>

                    <p class="mb-0" style="font-size: 0.84rem;">
                        عند تأكيد الاعتماد، سيتم تحديث كميات المخزون في النظام تلقائياً وفق الكمية الفعلية المدخلة وحفظ الجلسة في سجل الجرد.
                    </p>
                </div>

                <div class="modal-footer tm-divider px-4 py-2 border-top d-flex justify-content-end gap-2">
                    <button type="button" class="tm-btn" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i>
                        <span>تراجع</span>
                    </button>
                    <button type="submit" class="tm-btn primary">
                        <i class="bi bi-check2-all"></i>
                        <span>تأكيد واعتماد التسوية</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>