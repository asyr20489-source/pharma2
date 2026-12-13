

<!-- نافذة منبثقة: إدخال فاتورة شراء وتوريد جديدة (#createPurchaseInvoiceModal) -->
<div class="modal fade" id="createPurchaseInvoiceModal" tabindex="-1" aria-labelledby="createPurchaseInvoiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg tm-modal-dialog tyq-ph-modal-dialog">
        <div class="modal-content tm-modal tyq-ph-modal-content border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between flex-shrink-0">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-cart-plus"></i></span>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="createPurchaseInvoiceModalLabel" style="font-size: 0.95rem;">
                            إدخال فاتورة شراء وتوريد جديدة
                        </h5>
                        <small class="tm-hint mt-0">تسجيل توريد الأدوية إلى المخزون، تحديد المورد، وحساب الصافي والمدفوعات</small>
                    </div>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- نموذج إنشاء الفاتورة -->
            <form action="#" method="POST" id="createPurchaseForm" class="d-flex flex-column flex-grow-1 min-h-0">
                @csrf

                <!-- حقول مخفية لقيم رقم الفاتورة وتاريخ التوريد التلقائية -->
                <input type="hidden" name="purchase_code" value="PO-309">
                <input type="hidden" name="purchase_date" value="2026-12-07">

                <!-- جسم النافذة مع سكرول داخلي -->
                <div class="modal-body px-4 py-3 tm-modal-body tyq-ph-modal-scroll">

                    <!-- القسم الأول: بيانات التوريد والمورد -->
                    <div class="tm-section-title mb-2">
                        <i class="bi bi-info-circle"></i>
                        <span>أولاً: بيانات التوريد والمورد</span>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-12 col-sm-6 col-md-4">
                            <label for="poCodeDisplay" class="form-label tm-label mb-1">رقم الفاتورة (تلقائي)</label>
                            <input type="text"
                                   id="poCodeDisplay"
                                   class="form-control tm-control tyq-po-auto-field font-monospace"
                                   value="PO-309"
                                   disabled>
                        </div>

                        <div class="col-12 col-sm-6 col-md-4">
                            <label for="poDateDisplay" class="form-label tm-label mb-1">تاريخ التوريد (تلقائي)</label>
                            <input type="date"
                                   id="poDateDisplay"
                                   class="form-control tm-control tyq-po-auto-field"
                                   value="2026-12-07"
                                   disabled>
                        </div>

                        <!-- حقل المورد: بحث واقتراحات منسدلة + زر إضافة (+) -->
                        <div class="col-12 col-md-4">
                            <label for="poSupplierInput" class="form-label tm-label mb-1">المورد <span class="text-danger">*</span></label>
                            <input type="hidden" name="supplier_id" id="poSupplierIdHidden" value="2">

                            <div class="tyq-google-suggest">
                                <div class="d-flex align-items-stretch gap-1">
                                    <div class="tyq-gs-input-box flex-grow-1">
                                        <i class="bi bi-search tyq-gs-icon"></i>
                                        <input type="text"
                                               id="poSupplierInput"
                                               class="form-control form-control-sm tm-control tyq-gs-input"
                                               value="مؤسسة الشفاء للأدوية"
                                               placeholder="ابحث واختر المورد..."
                                               autocomplete="off">
                                        <button type="button" class="tyq-gs-clear" title="مسح الاختيار">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                    <button type="button"
                                            class="tm-btn primary px-2 flex-shrink-0"
                                            title="إضافة مورد غير موجود">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </div>

                                <!-- اقتراحات وهمية للموردين -->
                                <div class="tyq-gs-dropdown d-none">
                                    <button type="button" class="tyq-gs-item">
                                        <span class="tyq-gs-item-title">مؤسسة الشفاء للأدوية</span>
                                        <span class="tyq-gs-item-sub">صنعاء • أدوية ومستلزمات</span>
                                    </button>
                                    <button type="button" class="tyq-gs-item">
                                        <span class="tyq-gs-item-title">شركة الدواء اليمنية</span>
                                        <span class="tyq-gs-item-sub">صنعاء • توريد دوائي</span>
                                    </button>
                                    <button type="button" class="tyq-gs-item">
                                        <span class="tyq-gs-item-title">مستودع النجمة الطبية</span>
                                        <span class="tyq-gs-item-sub">تعز / صنعاء • جملة</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6 mt-2">
                            <label for="poPaymentMethod" class="form-label tm-label mb-1">طريقة الدفع <span class="text-danger">*</span></label>
                            <select id="poPaymentMethod" name="payment_method" class="form-select tm-control fw-bold" required>
                                <option value="cash">نقدي</option>
                                <option value="credit" selected>دفع آجل</option>
                                <option value="wallet">محفظة إلكترونية</option>
                            </select>
                        </div>

                        <div class="col-12 col-sm-6 mt-2">
                            <label for="poStatus" class="form-label tm-label mb-1">حالة الاستلام <span class="text-danger">*</span></label>
                            <select id="poStatus" name="status" class="form-select tm-control fw-bold" required>
                                <option value="received" selected>مستلمة بالكامل</option>
                                <option value="partial">مستلمة جزئياً</option>
                                <option value="none">غير مستلمة </option>
                            </select>
                        </div>
                    </div>

                    <!-- القسم الثاني: الأصناف الموردة -->
                    <div class="tm-section-title mb-2">
                        <i class="bi bi-capsule-pill"></i>
                        <span>ثانياً: الأصناف الموردة</span>
                    </div>

                    <div class="row g-2 align-items-end mb-2">
                        <!-- حقل الدواء: بحث واقتراحات منسدلة + زر إضافة (+) -->
                        <div class="col-12 col-md-5">
                            <label for="poDrugInput" class="form-label tm-label mb-1">الدواء</label>
                            <div class="tyq-google-suggest">
                                <div class="d-flex align-items-stretch gap-1">
                                    <div class="tyq-gs-input-box flex-grow-1">
                                        <i class="bi bi-search tyq-gs-icon"></i>
                                        <input type="text"
                                               id="poDrugInput"
                                               class="form-control form-control-sm tm-control tyq-gs-input"
                                               value="باراسيتامول — أقراص 500 mg"
                                               placeholder="ابحث واختر الدواء..."
                                               autocomplete="off">
                                        <button type="button" class="tyq-gs-clear" title="مسح الدواء">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                    <button type="button"
                                            class="tm-btn primary px-2 flex-shrink-0"
                                            title="إضافة دواء غير موجود">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </div>

                                <!-- اقتراحات وهمية للأدوية -->
                                <div class="tyq-gs-dropdown d-none">
                                    <button type="button" class="tyq-gs-item">
                                        <span class="tyq-gs-item-title">باراسيتامول</span>
                                        <span class="tyq-gs-item-sub">أقراص • 500 mg — شراء: 900 ر.ي</span>
                                    </button>
                                    <button type="button" class="tyq-gs-item">
                                        <span class="tyq-gs-item-title">أوجمنتين</span>
                                        <span class="tyq-gs-item-sub">أقراص مغلفة • 1 g — شراء: 6,500 ر.ي</span>
                                    </button>
                                    <button type="button" class="tyq-gs-item">
                                        <span class="tyq-gs-item-title">أموكسيسيلين</span>
                                        <span class="tyq-gs-item-sub">كبسولات • 500 mg — شراء: 1,400 ر.ي</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-4 col-md-2">
                            <label for="poItemQty" class="form-label tm-label mb-1">الكمية</label>
                            <input type="number" id="poItemQty" class="form-control tm-control" value="50" min="1">
                        </div>

                        <div class="col-4 col-md-2">
                            <label for="poItemPrice" class="form-label tm-label mb-1">سعر الشراء</label>
                            <input type="number" id="poItemPrice" class="form-control tm-control" value="900" min="0">
                        </div>

                        <div class="col-4 col-md-3">
                            <label for="poItemExpiry" class="form-label tm-label mb-1">الصلاحية</label>
                            <input type="date" id="poItemExpiry" class="form-control tm-control" value="2027-11-30">
                        </div>

                        <div class="col-12 d-flex justify-content-end mt-1">
                            <button type="button" class="tm-btn primary py-1 px-3">
                                <i class="bi bi-plus-lg"></i>
                                <span>إضافة الصنف إلى الفاتورة</span>
                            </button>
                        </div>
                    </div>

                    <!-- جدول الأصناف المضافة (محاذاة دقيقة لكل عمود تحت عنوانه) -->
<div class="table-responsive tyq-ph-alts-scroll mb-3">
    <table class="table ph-activity-table tyq-pos-invoice-table align-middle mb-0">
        <thead>
            <tr>
                <th class="text-start" style="width: 30%;">الدواء</th>
                <th class="text-center" style="width: 12%;">الكمية</th>
                <th class="text-center text-nowrap" style="width: 16%;">سعر الشراء</th>
                <th class="text-center text-nowrap" style="width: 16%;">الصلاحية</th>
                <th class="text-center text-nowrap" style="width: 16%;">الإجمالي</th>
                <th class="text-center" style="width: 10%;">حذف</th>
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
                    <span class="tyq-ltr-en">50</span>
                </td>
                <td class="text-center text-nowrap">
                    <span class="tyq-ltr-en">900 ر.ي</span>
                </td>
                <td class="text-center text-nowrap fw-semibold">
                    <span class="tyq-ltr-en">2027-11-30</span>
                </td>
                <td class="text-center text-nowrap fw-bold">
                    <span class="tyq-ltr-en">45,000 ر.ي</span>
                </td>
                <td class="text-center">
                    <button type="button" class="ph-row-action delete" title="حذف الصنف">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
            <tr>
                <td class="text-start">
                    <span class="tyq-pos-inv-drug-name">أوجمنتين</span>
                    <div class="tyq-pos-inv-sub">
                        <span class="tyq-pos-inv-form">أقراص مغلفة • <span class="tyq-pos-inv-strength tyq-ltr-en">1 g</span></span>
                    </div>
                </td>
                <td class="text-center fw-bold">
                    <span class="tyq-ltr-en">20</span>
                </td>
                <td class="text-center text-nowrap">
                    <span class="tyq-ltr-en">6,500 <small>ر.ي</small></span>
                </td>
                <td class="text-center text-nowrap fw-semibold">
                    <span class="tyq-ltr-en">2027-08-15</span>
                </td>
                <td class="text-center text-nowrap fw-bold">
                    <span class="tyq-ltr-en">130,000 <small>ر.ي</small></span>
                </td>
                <td class="text-center">
                    <button type="button" class="ph-row-action delete" title="حذف الصنف">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        </tbody>
    </table>
</div>

                    <!-- القسم الثالث: ملخص الحساب (بيانات وهمية) -->
                    <div class="tm-section-title mb-2">
                        <i class="bi bi-calculator"></i>
                        <span>ثالثاً: ملخص الحساب</span>
                    </div>

                    <div class="row g-2 align-items-start">
                        <div class="col-12 col-md-6">
                            <label for="poDiscountInput" class="form-label tm-label mb-1">الخصم على الفاتورة (ر.ي)</label>
                            <input type="number"
                                   id="poDiscountInput"
                                   name="discount_amount"
                                   class="form-control tm-control"
                                   value="5000"
                                   min="0">

                            <div class="row g-2 mt-2">
                                <div class="col-6">
                                    <label for="poPaidInput" class="form-label tm-label mb-1">المدفوع للمورد (ر.ي)</label>
                                    <input type="number" id="poPaidInput" name="paid_amount" class="form-control tm-control" value="90000" min="0">
                                </div>
                                <div class="col-6">
                                    <label class="form-label tm-label mb-1">المتبقي للمورد (ر.ي)</label>
                                    <input type="text" class="form-control tm-control fw-bold" value="80,000" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="ph-pos-summary-box">
                                <div class="ph-pos-summary-row">
                                    <span>الإجمالي قبل الخصم</span>
                                    <strong>175,000<small>ر.ي</small></strong>
                                </div>
                                <div class="ph-pos-summary-row">
                                    <span>الخصم</span>
                                    <strong> 5,000 <small>ر.ي</small></strong>
                                </div>
                                <div class="ph-pos-summary-total">
                                    <span>الصافي بعد الخصم</span>
                                    <strong>170,000 <small>ر.ي</small></strong>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- تذييل النافذة المنبثقة -->
                <div class="modal-footer tm-divider px-4 py-2 border-top d-flex justify-content-end gap-2 flex-shrink-0">
                    <button type="button" class="tm-btn" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i>
                        <span>إلغاء</span>
                    </button>
                    <button type="submit" class="tm-btn primary">
                        <i class="bi bi-check2-circle"></i>
                        <span>حفظ فاتورة الشراء</span>
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>