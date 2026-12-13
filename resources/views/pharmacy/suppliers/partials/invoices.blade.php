<!-- نافذة منبثقة: فواتير وكشف حساب المورد (#viewSupplierInvoicesModal) -->
<div class="modal fade" id="viewSupplierInvoicesModal" tabindex="-1" aria-labelledby="viewSupplierInvoicesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-receipt"></i></span>
                    <h5 class="modal-title fw-bold mb-0" id="viewSupplierInvoicesModalLabel" style="font-size: 0.95rem;">
                        فواتير المورد — مؤسسة الشفاء للأدوية
                    </h5>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- جسم النافذة -->
            <div class="modal-body px-4 py-3 tm-modal-body">

                <!-- ملخص حساب المورد الإجمالي -->
                <div class="tm-preview-box mb-3">
                    <div>
                        <span>رقم الهاتف</span>
                        <strong class="tyq-ltr-en">+967-1-512-300</strong>
                    </div>
                    <div>
                        <span>إجمالي المشتريات</span>
                        <strong class="tyq-ltr-en">645,000 ر.ي</strong>
                    </div>
                    <div>
                        <span>إجمالي المدفوع</span>
                        <strong class="tyq-ltr-en">250,000 ر.ي</strong>
                    </div>
                    <div>
                        <span>إجمالي المتبقي</span>
                        <strong class="tyq-ltr-en">395,000 ر.ي</strong>
                    </div>
                </div>

                <!-- جدول فواتير الشراء من المورد -->
                <div class="table-responsive">
                    <table class="table ph-activity-table align-middle mb-0" id="supplierInvoicesAccordion">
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

                            <!-- فاتورة شراء 1 -->
                            <tr>
                                <td class="text-start fw-bold font-monospace tyq-ltr-en">#PUR-208</td>
                                <td class="text-center text-nowrap"><span class="tyq-ltr-en">2026-12-07</span></td>
                                <td class="text-center fw-bold text-nowrap"><span class="tyq-ltr-en">320,000 ر.ي</span></td>
                                <td class="text-center fw-bold text-nowrap text-success"><span class="tyq-ltr-en">120,000 ر.ي</span></td>
                                <td class="text-center fw-bold text-nowrap text-danger"><span class="tyq-ltr-en">200,000 ر.ي</span></td>
                                <td class="text-center"><span class="ph-badge-status warning">آجل جزئي</span></td>
                                <td class="text-center">
                                    <button type="button"
                                            class="ph-row-action view"
                                            title="عرض تفاصيل الفاتورة"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#purDetails208"
                                            aria-expanded="true"
                                            aria-controls="purDetails208">
                                        <i class="bi bi-chevron-down"></i>
                                    </button>
                                </td>
                            </tr>
                            <!-- تفاصيل فاتورة الشراء 1 -->
                            <tr class="collapse show" id="purDetails208" data-bs-parent="#supplierInvoicesAccordion">
                                <td colspan="7" class="p-2" style="background: rgba(16, 148, 136, 0.04);">
                                    <div class="rounded-3 border p-2">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 px-1 pb-2 border-bottom">
                                            <small class="fw-bold">أصناف فاتورة الشراء <span class="tyq-ltr-en font-monospace">#PUR-208</span></small>
                                            <div class="d-flex flex-wrap align-items-center gap-3 small">
                                                <span>الإجمالي: <strong class="tyq-ltr-en">320,000 ر.ي</strong></span>
                                                <span>المدفوع: <strong class="tyq-ltr-en text-success">120,000 ر.ي</strong></span>
                                                <span>المتبقي: <strong class="tyq-ltr-en text-danger">200,000 ر.ي</strong></span>
                                            </div>
                                        </div>
                                        <table class="table table-sm align-middle mb-0">
                                            <thead>
                                                <tr class="text-muted" style="font-size: 0.78rem;">
                                                    <th class="text-start">اسم الصنف</th>
                                                    <th class="text-center">الكمية الموردة</th>
                                                    <th class="text-center">تكلفة الوحدة</th>
                                                    <th class="text-center">الإجمالي</th>
                                                </tr>
                                            </thead>
                                            <tbody style="font-size: 0.82rem;">
                                                <tr>
                                                    <td class="text-start fw-bold tyq-ltr-en">Augmentin 1g Tab</td>
                                                    <td class="text-center tyq-ltr-en">40 علبة</td>
                                                    <td class="text-center tyq-ltr-en">4,000 ر.ي</td>
                                                    <td class="text-center fw-bold tyq-ltr-en">160,000 ر.ي</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-start fw-bold tyq-ltr-en">Nexium 40mg Tab</td>
                                                    <td class="text-center tyq-ltr-en">20 علبة</td>
                                                    <td class="text-center tyq-ltr-en">8,000 ر.ي</td>
                                                    <td class="text-center fw-bold tyq-ltr-en">160,000 ر.ي</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>

                            <!-- فاتورة شراء 2 -->
                            <tr>
                                <td class="text-start fw-bold font-monospace tyq-ltr-en">#PUR-194</td>
                                <td class="text-center text-nowrap"><span class="tyq-ltr-en">2026-11-28</span></td>
                                <td class="text-center fw-bold text-nowrap"><span class="tyq-ltr-en">195,000 ر.ي</span></td>
                                <td class="text-center fw-bold text-nowrap text-success"><span class="tyq-ltr-en">0 ر.ي</span></td>
                                <td class="text-center fw-bold text-nowrap text-danger"><span class="tyq-ltr-en">195,000 ر.ي</span></td>
                                <td class="text-center"><span class="ph-badge-status danger">غير مسددة</span></td>
                                <td class="text-center">
                                    <button type="button"
                                            class="ph-row-action view"
                                            title="عرض تفاصيل الفاتورة"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#purDetails194"
                                            aria-expanded="false"
                                            aria-controls="purDetails194">
                                        <i class="bi bi-chevron-down"></i>
                                    </button>
                                </td>
                            </tr>
                            <!-- تفاصيل فاتورة الشراء 2 -->
                            <tr class="collapse" id="purDetails194" data-bs-parent="#supplierInvoicesAccordion">
                                <td colspan="7" class="p-2" style="background: rgba(16, 148, 136, 0.04);">
                                    <div class="rounded-3 border p-2">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 px-1 pb-2 border-bottom">
                                            <small class="fw-bold">أصناف فاتورة الشراء <span class="tyq-ltr-en font-monospace">#PUR-194</span></small>
                                            <div class="d-flex flex-wrap align-items-center gap-3 small">
                                                <span>الإجمالي: <strong class="tyq-ltr-en">195,000 ر.ي</strong></span>
                                                <span>المدفوع: <strong class="tyq-ltr-en text-success">0 ر.ي</strong></span>
                                                <span>المتبقي: <strong class="tyq-ltr-en text-danger">195,000 ر.ي</strong></span>
                                            </div>
                                        </div>
                                        <table class="table table-sm align-middle mb-0">
                                            <thead>
                                                <tr class="text-muted" style="font-size: 0.78rem;">
                                                    <th class="text-start">اسم الصنف</th>
                                                    <th class="text-center">الكمية الموردة</th>
                                                    <th class="text-center">تكلفة الوحدة</th>
                                                    <th class="text-center">الإجمالي</th>
                                                </tr>
                                            </thead>
                                            <tbody style="font-size: 0.82rem;">
                                                <tr>
                                                    <td class="text-start fw-bold tyq-ltr-en">Concor 5mg Tab</td>
                                                    <td class="text-center tyq-ltr-en">15 علبة</td>
                                                    <td class="text-center tyq-ltr-en">6,000 ر.ي</td>
                                                    <td class="text-center fw-bold tyq-ltr-en">90,000 ر.ي</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-start fw-bold tyq-ltr-en">Lipitor 20mg Tab</td>
                                                    <td class="text-center tyq-ltr-en">10 علب</td>
                                                    <td class="text-center tyq-ltr-en">10,500 ر.ي</td>
                                                    <td class="text-center fw-bold tyq-ltr-en">105,000 ر.ي</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>

                            <!-- فاتورة شراء 3 -->
                            <tr>
                                <td class="text-start fw-bold font-monospace tyq-ltr-en">#PUR-180</td>
                                <td class="text-center text-nowrap"><span class="tyq-ltr-en">2026-11-15</span></td>
                                <td class="text-center fw-bold text-nowrap"><span class="tyq-ltr-en">130,000 ر.ي</span></td>
                                <td class="text-center fw-bold text-nowrap text-success"><span class="tyq-ltr-en">130,000 ر.ي</span></td>
                                <td class="text-center fw-bold text-nowrap text-danger"><span class="tyq-ltr-en">0 ر.ي</span></td>
                                <td class="text-center"><span class="ph-badge-status success">مسددة</span></td>
                                <td class="text-center">
                                    <button type="button"
                                            class="ph-row-action view"
                                            title="عرض تفاصيل الفاتورة"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#purDetails180"
                                            aria-expanded="false"
                                            aria-controls="purDetails180">
                                        <i class="bi bi-chevron-down"></i>
                                    </button>
                                </td>
                            </tr>
                            <!-- تفاصيل فاتورة الشراء 3 -->
                            <tr class="collapse" id="purDetails180" data-bs-parent="#supplierInvoicesAccordion">
                                <td colspan="7" class="p-2" style="background: rgba(16, 148, 136, 0.04);">
                                    <div class="rounded-3 border p-2">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 px-1 pb-2 border-bottom">
                                            <small class="fw-bold">أصناف فاتورة الشراء <span class="tyq-ltr-en font-monospace">#PUR-180</span></small>
                                            <div class="d-flex flex-wrap align-items-center gap-3 small">
                                                <span>الإجمالي: <strong class="tyq-ltr-en">130,000 ر.ي</strong></span>
                                                <span>المدفوع: <strong class="tyq-ltr-en text-success">130,000 ر.ي</strong></span>
                                                <span>المتبقي: <strong class="tyq-ltr-en text-danger">0 ر.ي</strong></span>
                                            </div>
                                        </div>
                                        <table class="table table-sm align-middle mb-0">
                                            <thead>
                                                <tr class="text-muted" style="font-size: 0.78rem;">
                                                    <th class="text-start">اسم الصنف</th>
                                                    <th class="text-center">الكمية الموردة</th>
                                                    <th class="text-center">تكلفة الوحدة</th>
                                                    <th class="text-center">الإجمالي</th>
                                                </tr>
                                            </thead>
                                            <tbody style="font-size: 0.82rem;">
                                                <tr>
                                                    <td class="text-start fw-bold tyq-ltr-en">Panadol Extra Tab</td>
                                                    <td class="text-center tyq-ltr-en">50 علبة</td>
                                                    <td class="text-center tyq-ltr-en">1,800 ر.ي</td>
                                                    <td class="text-center fw-bold tyq-ltr-en">90,000 ر.ي</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-start fw-bold tyq-ltr-en">Brufen 400mg Tab</td>
                                                    <td class="text-center tyq-ltr-en">20 علبة</td>
                                                    <td class="text-center tyq-ltr-en">2,000 ر.ي</td>
                                                    <td class="text-center fw-bold tyq-ltr-en">40,000 ر.ي</td>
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