<!-- نافذة منبثقة منفصلة: عرض تفاصيل الصيدلية وتوفر الصنف وبدائله (#showPharmacyDetailsModal-{{ $id ?? 1 }}) -->
<div class="modal fade" id="showPharmacyDetailsModal-{{ $id ?? 1 }}" tabindex="-1" aria-labelledby="showPharmacyDetailsModalLabel-{{ $id ?? 1 }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg tm-modal-dialog tyq-ph-modal-dialog">
        <div class="modal-content tm-modal tyq-ph-modal-content border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between flex-shrink-0">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-hospital"></i></span>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="showPharmacyDetailsModalLabel-{{ $id ?? 1 }}" style="font-size: 0.95rem;">
                            {{ $pharmacy_name ?? 'صيدلية النور المركزية' }}
                        </h5>

                    </div>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- جسم النافذة المنبثقة مع سكرول داخلي -->
            <div class="modal-body px-4 py-3 tm-modal-body tyq-ph-modal-scroll">

                <!-- القسم الأول: البيانات الأساسية ومعلومات التواصل -->
                <div class="tm-section-title mb-2">
                    <i class="bi bi-info-circle"></i>
                    <span>أولاً: بيانات الصيدلية والتواصل</span>
                </div>

                <div class="tm-preview-box mb-3">
                    <div>
                        <span>المنطقة والعنوان</span>
                        <strong>{{ $district ?? 'السبعين' }} • {{ $address ?? 'شارع الستين' }}</strong>
                    </div>
                    <div>
                        <span>ساعات الدوام</span>
                        <strong>{{ $working_hours ?? '٢٤ ساعة' }}</strong>
                    </div>
                    <div>
                        <span>رقم التواصل</span>
                        <strong dir="ltr" class="text-end">{{ $phone ?? '+967 771 234 567' }}</strong>
                    </div>
                    <div>
                        <span>حالة الدوام</span>
                        <div class="mt-1">
                            @if(($shift_status ?? 'open') === 'open')
                                <span class="ph-badge-status success">مفتوحة الآن</span>
                            @else
                                <span class="ph-badge-status warning">مناوبة</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- القسم الثاني: حالة الصنف المطلوب في هذه الصيدلية -->
                <div class="tm-section-title mb-2">
                    <i class="bi bi-capsule"></i>
                    <span>ثانياً: حالة الصنف المطلوب في الصيدلية</span>
                </div>

                <div class="tm-preview-box mb-3">
                    <div>
                        <span>الصنف المتوفر</span>
                        <strong>{{ $medicine_name ?? 'باراسيتامول ٥٠٠ ملغ' }}</strong>
                    </div>
                    <div>
                        <span>نوع المطابقة</span>
                        <strong>{{ $match_type ?? 'مطابق تماماً' }}</strong>
                    </div>
                    <div>
                        <span>سعر البيع</span>
                        <strong class="text-success">{{ $price_label ?? '١,٢٠٠ ر.ي' }}</strong>
                    </div>
                </div>

                <!-- القسم الثالث: بدائل بنفس المادة الفعالة لدى الصيدلية -->
                <div class="tm-section-title mb-2">
                    <i class="bi bi-diagram-3"></i>
                    <span>ثالثاً: البدائل المتوفرة بنفس المادة الفعالة ({{ $active_ingredient ?? 'Paracetamol' }})</span>
                </div>

                <div class="table-responsive tyq-ph-alts-scroll">
                    <table class="table ph-activity-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>اسم البديل</th>
                                <th>التركيز والشكل</th>
                                <th>سعر البيع</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold">بنادول أدفانس</td>
                                <td class="text-nowrap">٥٠٠ ملغ • أقراص</td>
                                <td class="fw-bold text-nowrap">١,٣٥٠ ر.ي</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">أدول</td>
                                <td class="text-nowrap">٥٠٠ ملغ • أقراص</td>
                                <td class="fw-bold text-nowrap">١,١٠٠ ر.ي</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">سيتامول</td>
                                <td class="text-nowrap">٥٠٠ ملغ • أقراص</td>
                                <td class="fw-bold text-nowrap">١,٠٠٠ ر.ي</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>

            <!-- تذييل النافذة المنبثقة -->
            <div class="modal-footer tm-divider px-4 py-2 border-top d-flex  flex-wrap gap-2 flex-shrink-0">
                <button type="button" class="tm-btn" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i>
                    <span>إغلاق</span>
                </button>

                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="tm-btn primary" data-bs-dismiss="modal">
                        <i class="bi bi-arrow-left-right"></i>
                        <span>التواصل مع الصيدليه  </span>
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>