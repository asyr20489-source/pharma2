<!-- نافذة منبثقة: تسجيل فاتورة إرجاع جديدة (#createReturnModal) -->
<div class="modal fade" id="createReturnModal" tabindex="-1" aria-labelledby="createReturnModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg tm-modal-dialog tyq-ph-modal-dialog">
        <div class="modal-content tm-modal tyq-ph-modal-content border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between flex-shrink-0">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-arrow-return-left"></i></span>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="createReturnModalLabel" style="font-size: 0.95rem;">
                            تسجيل فاتورة إرجاع جديدة
                        </h5>
                        <small class="tm-hint mt-0">إدخال رقم الفاتورة المرجعية لجلب بياناتها وأصنافها ثم تحديد الأصناف والكميات المرتجعة</small>
                    </div>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- نموذج تسجيل الإرجاع -->
            <form action="#" method="POST" id="createReturnForm" class="d-flex flex-column flex-grow-1 min-h-0">
                @csrf

                <!-- حقول مخفية لقيم رقم المرتجع وتاريخه التلقائية -->
                <input type="hidden" name="return_code" value="RT-105">
                <input type="hidden" name="return_date" value="2026-12-07">

                <!-- جسم النافذة مع سكرول داخلي -->
                <div class="modal-body px-4 py-3 tm-modal-body tyq-ph-modal-scroll">

                    <!-- القسم الأول: بيانات المرتجع وجلب الفاتورة المرجعية -->
                    <div class="tm-section-title mb-2">
                        <i class="bi bi-receipt-cutoff"></i>
                        <span>أولاً: رقم الفاتورة المرجعية وبياناتها</span>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-12 col-sm-6 col-md-3">
                            <label for="rtCodeDisplay" class="form-label tm-label mb-1">رقم المرتجع (تلقائي)</label>
                            <input type="text"
                                   id="rtCodeDisplay"
                                   class="form-control tm-control tyq-po-auto-field tyq-ltr-en font-monospace"
                                   lang="en"
                                   dir="ltr"
                                   value="RT-105"
                                   disabled>
                        </div>

                        <div class="col-12 col-sm-6 col-md-3">
                            <label for="rtDateDisplay" class="form-label tm-label mb-1">تاريخ الإرجاع (تلقائي)</label>
                            <input type="date"
                                   id="rtDateDisplay"
                                   class="form-control tm-control tyq-po-auto-field tyq-ltr-en"
                                   lang="en"
                                   dir="ltr"
                                   value="2026-12-07"
                                   disabled>
                        </div>

                        <div class="col-12 col-sm-6 col-md-3">
                            <label for="rtTypeSelect" class="form-label tm-label mb-1">نوع المرتجع <span class="text-danger">*</span></label>
                            <select id="rtTypeSelect" name="return_type" class="form-select tm-control fw-bold" required>
                                <option value="sales" selected>مرتجع مبيعات</option>
                                <option value="purchases">مرتجع مشتريات</option>
                            </select>
                        </div>

                        <!-- حقل رقم الفاتورة المرجعية مع زر جلب بياناتها -->
                        <div class="col-12 col-sm-6 col-md-3">
                            <label for="rtInvoiceInput" class="form-label tm-label mb-1">رقم الفاتورة <span class="text-danger">*</span></label>
                            <div class="tyq-google-suggest">
                                <div class="d-flex align-items-stretch gap-1">
                                    <div class="tyq-gs-input-box flex-grow-1">
                                        <i class="bi bi-search tyq-gs-icon"></i>
                                        <input type="text"
                                               id="rtInvoiceInput"
                                               name="reference_invoice"
                                               class="form-control form-control-sm tm-control tyq-gs-input tyq-ltr-en"
                                               lang="en"
                                               dir="ltr"
                                               value="INV-882"
                                               placeholder="INV-882..."
                                               autocomplete="off"
                                               required>
                                        <button type="button" class="tyq-gs-clear" title="مسح رقم الفاتورة">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                    <button type="button"
                                            class="tm-btn primary px-2 flex-shrink-0"
                                            title="جلب بيانات الفاتورة">
                                        <i class="bi bi-arrow-down-circle"></i>
                                    </button>
                                </div>

                                <!-- اقتراحات وهمية للفواتير -->
                                <div class="tyq-gs-dropdown d-none">
                                    <button type="button" class="tyq-gs-item">
                                        <span class="tyq-gs-item-title tyq-ltr-en">INV-882</span>
                                        <span class="tyq-gs-item-sub">مبيعات • أحمد محمد المنصور — 25,000 ر.ي</span>
                                    </button>
                                    <button type="button" class="tyq-gs-item">
                                        <span class="tyq-gs-item-title tyq-ltr-en">PO-305</span>
                                        <span class="tyq-gs-item-sub">مشتريات • مؤسسة الشفاء للأدوية — 175,000 ر.ي</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- بطاقة ملخص الفاتورة المرجعية المسترجعة تلقائياً (وهمية) -->
                    <div class="tm-preview-box mb-3">
                        <div>
                            <span id="rtPartyLabel">العميل</span>
                            <strong id="rtPartyName">أحمد محمد المنصور</strong>
                        </div>
                        <div>
                            <span>تاريخ الفاتورة الأصلية</span>
                            <strong class="tyq-ltr-en" id="rtOrigDate">2026-12-05</strong>
                        </div>
                        <div>
                            <span>طريقة الدفع</span>
                            <strong id="rtOrigPayment">نقدي</strong>
                        </div>
                        <div>
                            <span>إجمالي الفاتورة الأصلية</span>
                            <strong class="tyq-ltr-en" id="rtOrigTotal">25,000 ر.ي</strong>
                        </div>
                    </div>

                    <!-- القسم الثاني: اختيار الأصناف والكميات المرتجعة من الفاتورة -->
                    <div class="tm-section-title mb-2">
                        <i class="bi bi-capsule-pill"></i>
                        <span>ثانياً: أصناف الفاتورة وتحديد المرتجع</span>
                    </div>

                    <div class="table-responsive tyq-ph-alts-scroll mb-3">
                        <table class="table ph-activity-table tyq-pos-invoice-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="text-start" style="width: 30%;">الدواء</th>
                                    <th class="text-center" id="rtOrigQtyHeader" style="width: 14%;">المباع</th>
                                    <th class="text-center text-nowrap" style="width: 15%;">سعر الوحدة</th>
                                    <th class="text-center text-nowrap" style="width: 15%;">المرتجع الآن</th>
                                    <th class="text-center text-nowrap" style="width: 16%;">إجمالي المرتجع</th>
                                    <th class="text-center" style="width: 10%;">إدراج</th>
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
                                        <span class="tyq-ltr-en">12</span>
                                    </td>
                                    <td class="text-center text-nowrap">
                                        <span class="tyq-ltr-en">1,250 ر.ي</span>
                                    </td>
                                    <td class="text-center">
                                        <input type="number"
                                               class="form-control form-control-sm tm-control tyq-ltr-en text-center mx-auto"
                                               style="max-width: 72px;"
                                               lang="en"
                                               dir="ltr"
                                               value="10"
                                               min="0"
                                               max="12">
                                    </td>
                                    <td class="text-center text-nowrap fw-bold">
                                        <span class="tyq-ltr-en">12,500 ر.ي</span>
                                    </td>
                                    <td class="text-center">
                                        <input type="checkbox" class="form-check-input" checked title="مشمول في المرتجع">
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
                                        <span class="tyq-ltr-en">2</span>
                                    </td>
                                    <td class="text-center text-nowrap">
                                        <span class="tyq-ltr-en">6,250 ر.ي</span>
                                    </td>
                                    <td class="text-center">
                                        <input type="number"
                                               class="form-control form-control-sm tm-control tyq-ltr-en text-center mx-auto"
                                               style="max-width: 72px;"
                                               lang="en"
                                               dir="ltr"
                                               value="0"
                                               min="0"
                                               max="2">
                                    </td>
                                    <td class="text-center text-nowrap fw-bold">
                                        <span class="tyq-ltr-en">0 ر.ي</span>
                                    </td>
                                    <td class="text-center">
                                        <input type="checkbox" class="form-check-input" title="مشمول في المرتجع">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- القسم الثالث: سبب الإرجاع والتسوية المالية -->
                    <div class="tm-section-title mb-2">
                        <i class="bi bi-calculator"></i>
                        <span>ثالثاً: السبب والتسوية المالية</span>
                    </div>

                    <div class="row g-2 align-items-start">
                        <div class="col-12 col-md-6">
                            <div class="row g-2">
                                <div class="col-12 col-sm-6">
                                    <label for="rtReasonSelect" class="form-label tm-label mb-1">سبب الإرجاع <span class="text-danger">*</span></label>
                                    <select id="rtReasonSelect" name="return_reason" class="form-select tm-control fw-bold" required>
                                        <option value="wrong_dosage" selected>خطأ في الجرعة الموصوفة</option>
                                        <option value="not_needed">عدم حاجة العميل للصنف</option>
                                        <option value="near_expiry">قرب انتهاء الصلاحية</option>
                                        <option value="damaged">تلف العبوة أو سوء التخزين</option>
                                    </select>
                                </div>

                                <div class="col-12 col-sm-6">
                                    <label for="rtRefundMethod" class="form-label tm-label mb-1">طريقة التسوية <span class="text-danger">*</span></label>
                                    <select id="rtRefundMethod" name="refund_method" class="form-select tm-control fw-bold" required>
                                        <option value="cash" selected>استرداد نقدي</option>
                                        <option value="credit">خصم من الذمم / الحساب</option>
                                        <option value="wallet">محفظة إلكترونية</option>
                                    </select>
                                </div>

                                <div class="col-6">
                                    <label for="rtRefundedInput" id="rtRefundedLabel" class="form-label tm-label mb-1">المبلغ المسترد للعميل (ر.ي)</label>
                                    <input type="number"
                                           id="rtRefundedInput"
                                           name="refunded_amount"
                                           class="form-control tm-control tyq-ltr-en"
                                           lang="en"
                                           dir="ltr"
                                           value="12500"
                                           min="0">
                                </div>

                                <div class="col-6">
                                    <label class="form-label tm-label mb-1">المتبقي للتسوية (ر.ي)</label>
                                    <input type="text"
                                           class="form-control tm-control fw-bold tyq-ltr-en"
                                           lang="en"
                                           dir="ltr"
                                           value="0"
                                           readonly>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="ph-pos-summary-box">
                                <div class="ph-pos-summary-row">
                                    <span>إجمالي الفاتورة الأصلية</span>
                                    <strong class="tyq-ltr-en">25,000 ر.ي</strong>
                                </div>
                                <div class="ph-pos-summary-row">
                                    <span>الأثر المخزني</span>
                                    <strong id="rtStockEffectText">إضافة إلى مخزون الصيدلية</strong>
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
                <div class="modal-footer tm-divider px-4 py-2 border-top d-flex justify-content-end gap-2 flex-shrink-0">
                    <button type="button" class="tm-btn" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i>
                        <span>إلغاء</span>
                    </button>
                    <button type="submit" class="tm-btn primary">
                        <i class="bi bi-check2-circle"></i>
                        <span>حفظ فاتورة الإرجاع</span>
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const typeSelect = document.getElementById('rtTypeSelect');
        if (!typeSelect) return;

        const partyLabel = document.getElementById('rtPartyLabel');
        const partyName = document.getElementById('rtPartyName');
        const invoiceInput = document.getElementById('rtInvoiceInput');
        const origDate = document.getElementById('rtOrigDate');
        const origPayment = document.getElementById('rtOrigPayment');
        const origTotal = document.getElementById('rtOrigTotal');
        const origQtyHeader = document.getElementById('rtOrigQtyHeader');
        const refundedLabel = document.getElementById('rtRefundedLabel');
        const stockEffectText = document.getElementById('rtStockEffectText');

        const presets = {
            sales: {
                partyLabel: 'العميل',
                partyName: 'أحمد محمد المنصور',
                invoiceCode: 'INV-882',
                origDate: '2026-12-05',
                origPayment: 'نقدي',
                origTotal: '25,000 ر.ي',
                origQtyHeader: 'المباع',
                refundedLabel: 'المبلغ المسترد للعميل (ر.ي)',
                stockEffect: 'إضافة إلى مخزون الصيدلية'
            },
            purchases: {
                partyLabel: 'المورد',
                partyName: 'مؤسسة الشفاء للأدوية',
                invoiceCode: 'PO-305',
                origDate: '2026-12-01',
                origPayment: 'دفع آجل',
                origTotal: '175,000 ر.ي',
                origQtyHeader: 'المورد',
                refundedLabel: 'المبلغ المسترد / المخصوم من المورد (ر.ي)',
                stockEffect: 'خصم من مخزون الصيدلية'
            }
        };

        function applyReturnTypeLabels() {
            const cfg = presets[typeSelect.value] || presets.sales;
            partyLabel.textContent = cfg.partyLabel;
            partyName.textContent = cfg.partyName;
            invoiceInput.value = cfg.invoiceCode;
            origDate.textContent = cfg.origDate;
            origPayment.textContent = cfg.origPayment;
            origTotal.textContent = cfg.origTotal;
            origQtyHeader.textContent = cfg.origQtyHeader;
            refundedLabel.textContent = cfg.refundedLabel;
            stockEffectText.textContent = cfg.stockEffect;
        }

        typeSelect.addEventListener('change', applyReturnTypeLabels);
        applyReturnTypeLabels();
    });
</script>