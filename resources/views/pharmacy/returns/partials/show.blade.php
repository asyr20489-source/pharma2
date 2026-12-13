<!-- نافذة منبثقة: عرض تفاصيل فاتورة المرتجع (#showReturnInvoiceModal) -->
<div class="modal fade" id="showReturnInvoiceModal" tabindex="-1" aria-labelledby="showReturnInvoiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg tm-modal-dialog tyq-ph-modal-dialog">
        <div class="modal-content tm-modal tyq-ph-modal-content border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between flex-shrink-0">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-receipt"></i></span>
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h5 class="modal-title fw-bold mb-0" id="showReturnInvoiceModalLabel" style="font-size: 0.95rem;">
                                تفاصيل سند المرتجع <span class="font-monospace tyq-ltr-en">#RT-104</span>
                            </h5>
                            <span class="ph-pill-tag success">مرتجع مبيعات</span>
                            <span class="ph-badge-status success">معتمد</span>
                        </div>
                        <small class="tm-hint mt-0">بيانات الفاتورة المرجعية، الأصناف المعادة إلى المخزون، والتسوية المالية</small>
                    </div>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- جسم النافذة مع سكرول داخلي -->
            <div class="modal-body px-4 py-3 tm-modal-body tyq-ph-modal-scroll">

                <!-- القسم الأول: البيانات الأساسية للمرتجع -->
                <div class="tm-section-title mb-2">
                    <i class="bi bi-info-circle"></i>
                    <span>أولاً: بيانات المرتجع والفاتورة المرجعية</span>
                </div>

                <div class="tm-preview-box mb-3">
                    <div>
                        <span>رقم سند المرتجع</span>
                        <strong class="font-monospace tyq-ltr-en">#RT-104</strong>
                    </div>
                    <div>
                        <span>الفاتورة المرجعية</span>
                        <strong class="font-monospace tyq-ltr-en">#INV-882</strong>
                    </div>
                    <div>
                        <span>العميل / المورد</span>
                        <strong>أحمد محمد المنصور</strong>
                    </div>
                    <div>
                        <span>تاريخ ووقت الإرجاع</span>
                        <strong class="tyq-ltr-en">07/12/2026 • 04:15 PM</strong>
                    </div>
                    <div>
                        <span>طريقة التسوية المالية</span>
                        <strong>استرداد نقدي</strong>
                    </div>
                    <div>
                        <span>الموظف المسؤول</span>
                        <strong>د. عبدالرحمن صالح</strong>
                    </div>
                </div>

                <!-- سبب الإرجاع والملاحظات -->
                <div class="ph-pos-credit-box mb-3">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <small class="tm-hint mt-0">سبب الإرجاع المسجل</small>
                            <strong style="font-size: 0.82rem;">خطأ في الجرعة الموصوفة — تم فحص العبوات وإعادتها للرف A-02</strong>
                        </div>
                        <span class="ph-period-badge">أُعيدت للمخزون</span>
                    </div>
                </div>

                <!-- القسم الثاني: الأصناف المرتجعة -->
                <div class="tm-section-title mb-2">
                    <i class="bi bi-capsule-pill"></i>
                    <span>ثانياً: الأصناف المرتجعة</span>
                </div>

                <div class="table-responsive tyq-ph-alts-scroll mb-3">
                    <table class="table ph-activity-table tyq-pos-invoice-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-start" style="width: 34%;">الدواء</th>
                                <th class="text-center" style="width: 14%;">الكمية المرتجعة</th>
                                <th class="text-center text-nowrap" style="width: 18%;">سعر الوحدة</th>
                                <th class="text-center text-nowrap" style="width: 16%;">الصلاحية</th>
                                <th class="text-center text-nowrap" style="width: 18%;">الإجمالي</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-start">
                                    <span class="tyq-pos-inv-drug-name">باراسيتامول</span>
                                    <div class="tyq-pos-inv-sub">
                                        <span class="tyq-pos-inv-form">أقراص • <span class="tyq-pos-inv-strength tyq-ltr-en">500 mg</span></span>
                                    </div>
                                </td>
                                <td class="text-center fw-bold">
                                    <span class="tyq-ltr-en">10</span>
                                </td>
                                <td class="text-center text-nowrap">
                                    <span class="tyq-ltr-en">1,250 ر.ي</span>
                                </td>
                                <td class="text-center text-nowrap fw-semibold">
                                    <span class="tyq-ltr-en">2027-11-30</span>
                                </td>
                                <td class="text-center text-nowrap fw-bold">
                                    <span class="tyq-ltr-en">12,500 ر.ي</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- القسم الثالث: الملخص المالي للتسوية -->
                <div class="tm-section-title mb-2">
                    <i class="bi bi-calculator"></i>
                    <span>ثالثاً: الملخص المالي للتسوية</span>
                </div>

                <div class="row g-2 align-items-stretch">
                    <div class="col-12 col-md-6">
                        <div class="tm-preview-box h-100">
                            <div>
                                <span>إجمالي الفاتورة الأصلية</span>
                                <strong class="tyq-ltr-en">25,000 ر.ي</strong>
                            </div>
                            <div>
                                <span>المبلغ المسترد / المخصوم</span>
                                <strong class="tyq-ltr-en">12,500 ر.ي</strong>
                            </div>
                            <div>
                                <span>المتبقي للتسوية</span>
                                <strong class="tyq-ltr-en">0 ر.ي</strong>
                            </div>
                            <div>
                                <span>حالة المخزون</span>
                                <strong>تمت إضافة 10 وحدات للرصيد</strong>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="ph-pos-summary-box h-100 justify-content-center">
                            <div class="ph-pos-summary-row">
                                <span>إجمالي الأصناف المرتجعة</span>
                                <strong class="tyq-ltr-en">12,500 ر.ي</strong>
                            </div>
                            <div class="ph-pos-summary-row">
                                <span>رسوم / خصم إرجاع</span>
                                <strong class="tyq-ltr-en">0 ر.ي</strong>
                            </div>
                            <div class="ph-pos-summary-total">
                                <span>صافي قيمة المرتجع</span>
                                <strong class="tyq-ltr-en">12,500 <small>ر.ي</small></strong>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- تذييل النافذة المنبثقة -->
            <div class="modal-footer tm-divider px-4 py-2 border-top d-flex justify-content-between align-items-center gap-2 flex-shrink-0">
                <a href="#" target="_blank" class="tm-btn primary">
                    <i class="bi bi-printer"></i>
                    <span>طباعة سند المرتجع</span>
                </a>
                <button type="button" class="tm-btn" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i>
                    <span>إغلاق</span>
                </button>
            </div>

        </div>
    </div>
</div>