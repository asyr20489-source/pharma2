<!-- نافذة منبثقة: عرض تفاصيل فاتورة المشتريات (#showPurchaseInvoiceModal-{{ $purchase_id ?? 308 }}) -->
<div class="modal fade" id="showPurchaseInvoiceModal-{{ $purchase_id ?? 308 }}" tabindex="-1" aria-labelledby="showPurchaseInvoiceModalLabel-{{ $purchase_id ?? 308 }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg tm-modal-dialog tyq-ph-modal-dialog">
        <div class="modal-content tm-modal tyq-ph-modal-content border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between flex-shrink-0">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-truck"></i></span>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="showPurchaseInvoiceModalLabel-{{ $purchase_id ?? 308 }}" style="font-size: 0.95rem;">
                            تفاصيل فاتورة الشراء: <span class="font-monospace">{{ $purchase_code ?? '#PO-308' }}</span>
                        </h5>
                        <small class="tm-hint mt-0" dir="ltr">
                            {{ $purchase_date ?? '07/12/2026' }} • {{ $purchase_time ?? '11:20 AM' }}
                        </small>
                    </div>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- جسم النافذة المنبثقة مع سكرول داخلي -->
            <div class="modal-body px-4 py-3 tm-modal-body tyq-ph-modal-scroll">

                <!-- القسم الأول: بيانات التوريد والمورد والدفع -->
                <div class="tm-section-title mb-2">
                    <i class="bi bi-info-circle"></i>
                    <span>أولاً: بيانات التوريد والمورد والدفع</span>
                </div>

                <div class="tm-preview-box tyq-med-show-stock-grid mb-3">
                    <div>
                        <span>رقم الفاتورة</span>
                        <strong class="font-monospace">{{ $purchase_code ?? '#PO-308' }}</strong>
                    </div>
                    <div>
                        <span>التاريخ والوقت</span>
                        <strong dir="ltr" class="text-end">{{ $purchase_date ?? '07/12/2026' }} — {{ $purchase_time ?? '11:20 AM' }}</strong>
                    </div>
                    <div>
                        <span>المورد</span>
                        <strong>{{ $supplier_name ?? 'مؤسسة الشفاء للأدوية' }}</strong>
                    </div>
                    <div>
                        <span>طريقة الدفع</span>
                        <strong>{{ $payment_method_label ?? 'دفع آجل' }}</strong>
                    </div>
                </div>

                <!-- القسم الثاني: الأدوية الموردة في الفاتورة -->
                <div class="tm-section-title mb-2">
                    <i class="bi bi-capsule-pill"></i>
                    <span>ثانياً: الأدوية الموردة في الفاتورة</span>
                </div>

                <div class="table-responsive tyq-ph-alts-scroll mb-3">
                    <table class="table ph-activity-table tyq-pos-invoice-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>الدواء</th>
                                <th class="text-center">الكمية</th>
                                <th class="text-nowrap">سعر الشراء</th>
                                <th class="text-nowrap">إجمالي الصنف</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <span class="tyq-pos-inv-drug-name">باراسيتامول</span>
                                    <div class="tyq-pos-inv-sub">
                                        <span class="tyq-pos-inv-form">أقراص • صلاحية: <span dir="ltr">11/2027</span></span>
                                        <span class="tyq-pos-inv-strength">500 mg</span>
                                    </div>
                                </td>
                                <td class="text-center fw-bold">100</td>
                                <td class="text-nowrap">900 ر.ي</td>
                                <td class="text-nowrap fw-bold">90,000 ر.ي</td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="tyq-pos-inv-drug-name">أوجمنتين</span>
                                    <div class="tyq-pos-inv-sub">
                                        <span class="tyq-pos-inv-form">أقراص مغلفة • صلاحية: <span dir="ltr">08/2027</span></span>
                                        <span class="tyq-pos-inv-strength">1 g</span>
                                    </div>
                                </td>
                                <td class="text-center fw-bold">20</td>
                                <td class="text-nowrap">6,500 ر.ي</td>
                                <td class="text-nowrap fw-bold">130,000 ر.ي</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- القسم الثالث: ملخص الحساب -->
                <div class="tm-section-title mb-2">
                    <i class="bi bi-calculator"></i>
                    <span>ثالثاً: ملخص الحساب</span>
                </div>

                <div class="ph-pos-summary-box">
                    <div class="ph-pos-summary-row">
                        <span>الإجمالي قبل الخصم</span>
                        <strong>{{ $total_before_discount ?? '220,000 ر.ي' }}</strong>
                    </div>
                    <div class="ph-pos-summary-row">
                        <span>الخصم</span>
                        <strong>{{ $discount_amount ?? '0 ر.ي' }}</strong>
                    </div>
                    <div class="ph-pos-summary-total">
                        <span>الصافي بعد الخصم</span>
                        <strong>{{ $net_total ?? '220,000' }} <small>ر.ي</small></strong>
                    </div>
                    @if(($is_credit ?? true))
                        <div class="ph-pos-credit-note mt-1">
                            <span>المدفوع للمورد: <strong>{{ $paid_amount ?? '135,000 ر.ي' }}</strong></span>
                            <span>المتبقي للمورد: <strong>{{ $remaining_amount ?? '85,000 ر.ي' }}</strong></span>
                        </div>
                    @endif
                </div>

            </div>

            <!-- تذييل النافذة المنبثقة -->
            <div class="modal-footer tm-divider px-4 py-2 border-top d-flex justify-content-between flex-wrap gap-2 flex-shrink-0">
                <button type="button" class="tm-btn" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i>
                    <span>إغلاق</span>
                </button>

                <a href="{{ url('/pharmacy/purchases/invoices/' . ($purchase_id ?? 308) . '/print') }}" target="_blank" class="tm-btn primary">
                    <i class="bi bi-printer"></i>
                    <span>طباعة فاتورة الشراء</span>
                </a>
            </div>

        </div>
    </div>
</div>