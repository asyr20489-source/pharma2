<!-- نافذة منبثقة: فواتير وكشف حساب العميل (#viewCustomerInvoicesModal) -->
<div class="modal fade" id="viewCustomerInvoicesModal" tabindex="-1" aria-labelledby="viewCustomerInvoicesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-receipt"></i></span>
                    <h5 class="modal-title fw-bold mb-0" id="viewCustomerInvoicesModalLabel" style="font-size: 0.95rem;">
                        فواتير العميل — أحمد محمد المنصور
                    </h5>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- جسم النافذة -->
            <div class="modal-body px-4 py-3 tm-modal-body">

                <!-- ملخص حساب العميل الإجمالي -->
                <div class="tm-preview-box mb-3">
                    <div>
                        <span>رقم الهاتف</span>
                        <strong class="tyq-ltr-en">+967-777-123-456</strong>
                    </div>
                    <div>
                        <span>إجمالي المشتريات الآجلة</span>
                        <strong class="tyq-ltr-en">84,500 ر.ي</strong>
                    </div>
                    <div>
                        <span>إجمالي المدفوع</span>
                        <strong class="tyq-ltr-en">30,000 ر.ي</strong>
                    </div>
                    <div>
                        <span>إجمالي المتبقي</span>
                        <strong class="tyq-ltr-en">54,500 ر.ي</strong>
                    </div>
                </div>

                <!-- جدول فواتير العميل مع تفاصيل الأصناف والمدفوع والمتبقي لكل فاتورة -->
                <div class="table-responsive">
                    <table class="table ph-activity-table align-middle mb-0" id="customerInvoicesAccordion">
                        <thead>
                            <tr>
                                <th class="text-start">رقم الفاتورة</th>
                                <th class="text-center">التاريخ</th>
                                <th class="text-center">الإجمالي</th>
                                <th class="text-center">المدفوع</th>
                                <th class="text-center">المتبقي</th>
                                <th class="text-center">الحالة</th>
                                <th class="text-center">التفاصيل</th>
                            </tr>
                        </thead>
                        <tbody>

                            <!-- الفاتورة 1 -->
                            <tr>
                                <td class="text-start fw-bold font-monospace tyq-ltr-en">#INV-1042</td>
                                <td class="text-center text-nowrap"><span class="tyq-ltr-en">2026-12-08</span></td>
                                <td class="text-center fw-bold text-nowrap"><span class="tyq-ltr-en">35,000 ر.ي</span></td>
                                <td class="text-center fw-bold text-nowrap text-success"><span class="tyq-ltr-en">10,000 ر.ي</span></td>
                                <td class="text-center fw-bold text-nowrap text-danger"><span class="tyq-ltr-en">25,000 ر.ي</span></td>
                                <td class="text-center"><span class="ph-badge-status warning">آجل جزئي</span></td>
                                <td class="text-center">
                                    <button type="button"
                                            class="ph-row-action view"
                                            title="عرض تفاصيل الفاتورة"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#invDetails1042"
                                            aria-expanded="true"
                                            aria-controls="invDetails1042">
                                        <i class="bi bi-chevron-down"></i>
                                    </button>
                                </td>
                            </tr>
                            <!-- تفاصيل الفاتورة 1 -->
                            <tr class="collapse show" id="invDetails1042" data-bs-parent="#customerInvoicesAccordion">
                                <td colspan="7" class="p-2" style="background: rgba(16, 148, 136, 0.04);">
                                    <div class="rounded-3 border p-2">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 px-1 pb-2 border-bottom">
                                            <small class="fw-bold">أصناف الفاتورة <span class="tyq-ltr-en font-monospace">#INV-1042</span></small>
                                            <div class="d-flex flex-wrap align-items-center gap-3 small">
                                                <span>الإجمالي: <strong class="tyq-ltr-en">35,000 ر.ي</strong></span>
                                                <span>المدفوع: <strong class="tyq-ltr-en text-success">10,000 ر.ي</strong></span>
                                                <span>المتبقي: <strong class="tyq-ltr-en text-danger">25,000 ر.ي</strong></span>
                                            </div>
                                        </div>
                                        <table class="table table-sm align-middle mb-0">
                                            <thead>
                                                <tr class="text-muted" style="font-size: 0.78rem;">
                                                    <th class="text-start">اسم الصنف</th>
                                                    <th class="text-center">الكمية</th>
                                                    <th class="text-center">سعر الوحدة</th>
                                                    <th class="text-center">الإجمالي</th>
                                                </tr>
                                            </thead>
                                            <tbody style="font-size: 0.82rem;">
                                                <tr>
                                                    <td class="text-start fw-bold tyq-ltr-en">Augmentin 1g Tab</td>
                                                    <td class="text-center tyq-ltr-en">3 علب</td>
                                                    <td class="text-center tyq-ltr-en">5,000 ر.ي</td>
                                                    <td class="text-center fw-bold tyq-ltr-en">15,000 ر.ي</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-start fw-bold tyq-ltr-en">Nexium 40mg Tab</td>
                                                    <td class="text-center tyq-ltr-en">2 علبة</td>
                                                    <td class="text-center tyq-ltr-en">10,000 ر.ي</td>
                                                    <td class="text-center fw-bold tyq-ltr-en">20,000 ر.ي</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>

                            <!-- الفاتورة 2 -->
                            <tr>
                                <td class="text-start fw-bold font-monospace tyq-ltr-en">#INV-1029</td>
                                <td class="text-center text-nowrap"><span class="tyq-ltr-en">2026-12-02</span></td>
                                <td class="text-center fw-bold text-nowrap"><span class="tyq-ltr-en">29,500 ر.ي</span></td>
                                <td class="text-center fw-bold text-nowrap text-success"><span class="tyq-ltr-en">0 ر.ي</span></td>
                                <td class="text-center fw-bold text-nowrap text-danger"><span class="tyq-ltr-en">29,500 ر.ي</span></td>
                                <td class="text-center"><span class="ph-badge-status danger">غير مسددة</span></td>
                                <td class="text-center">
                                    <button type="button"
                                            class="ph-row-action view"
                                            title="عرض تفاصيل الفاتورة"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#invDetails1029"
                                            aria-expanded="false"
                                            aria-controls="invDetails1029">
                                        <i class="bi bi-chevron-down"></i>
                                    </button>
                                </td>
                            </tr>
                            <!-- تفاصيل الفاتورة 2 -->
                            <tr class="collapse" id="invDetails1029" data-bs-parent="#customerInvoicesAccordion">
                                <td colspan="7" class="p-2" style="background: rgba(16, 148, 136, 0.04);">
                                    <div class="rounded-3 border p-2">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 px-1 pb-2 border-bottom">
                                            <small class="fw-bold">أصناف الفاتورة <span class="tyq-ltr-en font-monospace">#INV-1029</span></small>
                                            <div class="d-flex flex-wrap align-items-center gap-3 small">
                                                <span>الإجمالي: <strong class="tyq-ltr-en">29,500 ر.ي</strong></span>
                                                <span>المدفوع: <strong class="tyq-ltr-en text-success">0 ر.ي</strong></span>
                                                <span>المتبقي: <strong class="tyq-ltr-en text-danger">29,500 ر.ي</strong></span>
                                            </div>
                                        </div>
                                        <table class="table table-sm align-middle mb-0">
                                            <thead>
                                                <tr class="text-muted" style="font-size: 0.78rem;">
                                                    <th class="text-start">اسم الصنف</th>
                                                    <th class="text-center">الكمية</th>
                                                    <th class="text-center">سعر الوحدة</th>
                                                    <th class="text-center">الإجمالي</th>
                                                </tr>
                                            </thead>
                                            <tbody style="font-size: 0.82rem;">
                                                <tr>
                                                    <td class="text-start fw-bold tyq-ltr-en">Concor 5mg Tab</td>
                                                    <td class="text-center tyq-ltr-en">2 علبة</td>
                                                    <td class="text-center tyq-ltr-en">7,500 ر.ي</td>
                                                    <td class="text-center fw-bold tyq-ltr-en">15,000 ر.ي</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-start fw-bold tyq-ltr-en">Lipitor 20mg Tab</td>
                                                    <td class="text-center tyq-ltr-en">1 علبة</td>
                                                    <td class="text-center tyq-ltr-en">14,500 ر.ي</td>
                                                    <td class="text-center fw-bold tyq-ltr-en">14,500 ر.ي</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>

                            <!-- الفاتورة 3 -->
                            <tr>
                                <td class="text-start fw-bold font-monospace tyq-ltr-en">#INV-1015</td>
                                <td class="text-center text-nowrap"><span class="tyq-ltr-en">2026-11-24</span></td>
                                <td class="text-center fw-bold text-nowrap"><span class="tyq-ltr-en">20,000 ر.ي</span></td>
                                <td class="text-center fw-bold text-nowrap text-success"><span class="tyq-ltr-en">20,000 ر.ي</span></td>
                                <td class="text-center fw-bold text-nowrap text-danger"><span class="tyq-ltr-en">0 ر.ي</span></td>
                                <td class="text-center"><span class="ph-badge-status success">مسددة</span></td>
                                <td class="text-center">
                                    <button type="button"
                                            class="ph-row-action view"
                                            title="عرض تفاصيل الفاتورة"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#invDetails1015"
                                            aria-expanded="false"
                                            aria-controls="invDetails1015">
                                        <i class="bi bi-chevron-down"></i>
                                    </button>
                                </td>
                            </tr>
                            <!-- تفاصيل الفاتورة 3 -->
                            <tr class="collapse" id="invDetails1015" data-bs-parent="#customerInvoicesAccordion">
                                <td colspan="7" class="p-2" style="background: rgba(16, 148, 136, 0.04);">
                                    <div class="rounded-3 border p-2">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 px-1 pb-2 border-bottom">
                                            <small class="fw-bold">أصناف الفاتورة <span class="tyq-ltr-en font-monospace">#INV-1015</span></small>
                                            <div class="d-flex flex-wrap align-items-center gap-3 small">
                                                <span>الإجمالي: <strong class="tyq-ltr-en">20,000 ر.ي</strong></span>
                                                <span>المدفوع: <strong class="tyq-ltr-en text-success">20,000 ر.ي</strong></span>
                                                <span>المتبقي: <strong class="tyq-ltr-en text-danger">0 ر.ي</strong></span>
                                            </div>
                                        </div>
                                        <table class="table table-sm align-middle mb-0">
                                            <thead>
                                                <tr class="text-muted" style="font-size: 0.78rem;">
                                                    <th class="text-start">اسم الصنف</th>
                                                    <th class="text-center">الكمية</th>
                                                    <th class="text-center">سعر الوحدة</th>
                                                    <th class="text-center">الإجمالي</th>
                                                </tr>
                                            </thead>
                                            <tbody style="font-size: 0.82rem;">
                                                <tr>
                                                    <td class="text-start fw-bold tyq-ltr-en">Panadol Extra Tab</td>
                                                    <td class="text-center tyq-ltr-en">4 علب</td>
                                                    <td class="text-center tyq-ltr-en">2,500 ر.ي</td>
                                                    <td class="text-center fw-bold tyq-ltr-en">10,000 ر.ي</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-start fw-bold tyq-ltr-en">Vitamin D3 5000 IU</td>
                                                    <td class="text-center tyq-ltr-en">1 علبة</td>
                                                    <td class="text-center tyq-ltr-en">10,000 ر.ي</td>
                                                    <td class="text-center fw-bold tyq-ltr-en">10,000 ر.ي</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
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