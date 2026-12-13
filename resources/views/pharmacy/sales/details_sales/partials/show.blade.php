<!-- نافذة منبثقة: عرض تفاصيل فاتورة المبيعات (#showSalesInvoiceModal-{{ $invoice_id ?? 1042 }}) -->
<div class="modal fade" id="showSalesInvoiceModal-{{ $invoice_id ?? 1042 }}" tabindex="-1" aria-labelledby="showSalesInvoiceModalLabel-{{ $invoice_id ?? 1042 }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg tm-modal-dialog tyq-ph-modal-dialog">
        <div class="modal-content tm-modal tyq-ph-modal-content border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between flex-shrink-0">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-receipt"></i></span>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="showSalesInvoiceModalLabel-{{ $invoice_id ?? 1042 }}" style="font-size: 0.95rem;">
                            تفاصيل الفاتورة: <span class="font-monospace">{{ $invoice_code ?? '#INV-1042' }}</span>
                        </h5>
                        <small class="tm-hint mt-0" dir="ltr">
                            {{ $invoice_date ?? '07/12/2026' }} • {{ $invoice_time ?? '02:15 PM' }}
                        </small>
                    </div>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- جسم النافذة المنبثقة مع سكرول داخلي -->
            <div class="modal-body px-4 py-3 tm-modal-body tyq-ph-modal-scroll">

                <!-- القسم الأول: بيانات الفاتورة والعميل والدفع -->
                <div class="tm-section-title mb-2">
                    <i class="bi bi-info-circle"></i>
                    <span>أولاً: بيانات الفاتورة والدفع</span>
                </div>

                <div class="tm-preview-box tyq-med-show-stock-grid mb-3">
                    <div>
                        <span>رقم الفاتورة</span>
                        <strong class="font-monospace">{{ $invoice_code ?? '#INV-1042' }}</strong>
                    </div>
                    <div>
                        <span>التاريخ والوقت</span>
                        <strong dir="ltr" class="text-end">{{ $invoice_date ?? '07/12/2026' }} — {{ $invoice_time ?? '02:15 PM' }}</strong>
                    </div>
                    <div>
                        <span>العميل</span>
                        <strong>{{ $customer_name ?? 'سارة أحمد' }}</strong>
                    </div>
                    <div>
                        <span>طريقة الدفع</span>
                        <strong>{{ $payment_method_label ?? 'دفع آجل' }}</strong>
                    </div>
                </div>

                <!-- القسم الثاني: الأدوية المشتراة في الفاتورة -->
                <div class="tm-section-title mb-2">
                    <i class="bi bi-capsule-pill"></i>
                    <span>ثانياً: الأدوية المشتراة في الفاتورة</span>
                </div>

                <div class="table-responsive tyq-ph-alts-scroll mb-3">
                    <table class="table ph-activity-table tyq-pos-invoice-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>الدواء</th>
                                <th class="text-center">الكمية</th>
                                <th class="text-nowrap">السعر</th>
                                <th class="text-nowrap">إجمالي الدواء</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <span class="tyq-pos-inv-drug-name">باراسيتامول</span>
                                    <div class="tyq-pos-inv-sub">
                                        <span class="tyq-pos-inv-form">أقراص</span>
                                        <span class="tyq-pos-inv-strength">500 mg</span>
                                    </div>
                                </td>
                                <td class="text-center fw-bold">2</td>
                                <td class="text-nowrap">1,200 ر.ي</td>
                                <td class="text-nowrap fw-bold">2,400 ر.ي</td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="tyq-pos-inv-drug-name">أوجمنتين</span>
                                    <div class="tyq-pos-inv-sub">
                                        <span class="tyq-pos-inv-form">أقراص مغلفة</span>
                                        <span class="tyq-pos-inv-strength">1 g</span>
                                    </div>
                                </td>
                                <td class="text-center fw-bold">1</td>
                                <td class="text-nowrap">6,500 ر.ي</td>
                                <td class="text-nowrap fw-bold">6,500 ر.ي</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- القسم الثالث: ملخص الإجمالي والخصم والصافي -->
                <div class="tm-section-title mb-2">
                    <i class="bi bi-calculator"></i>
                    <span>ثالثاً: ملخص الحساب</span>
                </div>

                <div class="ph-pos-summary-box">
                    <div class="ph-pos-summary-row">
                        <span>الإجمالي قبل الخصم</span>
                        <strong>{{ $total_before_discount ?? '8,900 ر.ي' }}</strong>
                    </div>
                    <div class="ph-pos-summary-row">
                        <span>الخصم</span>
                        <strong>{{ $discount_amount ?? '200 ر.ي' }}</strong>
                    </div>
                    <div class="ph-pos-summary-total">
                        <span>الصافي بعد الخصم</span>
                        <strong>{{ $net_total ?? '8,700' }} <small>ر.ي</small></strong>
                    </div>
                    @if(($is_credit ?? true))
                        <div class="ph-pos-credit-note mt-1">
                            <span>المدفوع: <strong>{{ $paid_amount ?? '3,700 ر.ي' }}</strong></span>
                            <span>المتبقي: <strong>{{ $remaining_amount ?? '5,000 ر.ي' }}</strong></span>
                        </div>
                    @endif
                </div>

            </div>

            <!-- تذييل النافذة المنبثقة -->
            <div class="modal-footer tm-divider px-4 py-2 border-top d-flex flex-wrap gap-2 flex-shrink-0">
                <button type="button" class="tm-btn" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i>
                    <span>إغلاق</span>
                </button>


            </div>

        </div>
    </div>
</div>