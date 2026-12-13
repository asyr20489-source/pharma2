<!-- نافذة منبثقة منفصلة: عرض جميع بيانات الدواء في المخزون (#showPharmacyMedicineModal-{{ $id ?? 1 }}) -->
<div class="modal fade" id="showPharmacyMedicineModal-{{ $id ?? 1 }}" tabindex="-1" aria-labelledby="showPharmacyMedicineModalLabel-{{ $id ?? 1 }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-eye"></i></span>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="showPharmacyMedicineModalLabel-{{ $id ?? 1 }}" style="font-size: 0.95rem;">
                            تفاصيل الدواء: {{ $name ?? 'باراسيتامول' }}
                        </h5>
                        <small class="tm-hint mt-0">عرض كامل للبيانات الدوائية والتسعير والمخزون وموقع التخزين</small>
                    </div>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- جسم النافذة المنبثقة -->
            <div class="modal-body px-4 py-3 tm-modal-body">

                <div class="tm-section-title mb-2">
                    <i class="bi bi-capsule-pill"></i>
                    <span>أولاً: البيانات الدوائية والتصنيف</span>
                </div>

                <div class="tyq-med-show-top-grid mb-3">
                    <!-- بطاقة صورة الدواء (بجانب الشكل والتركيز وضمن صفين) -->
                    <div class="tyq-med-show-img-card">
                        @if(!empty($image_url ?? null))
                            <img src="{{ $image_url }}" alt="{{ $name ?? 'صورة الدواء' }}">
                        @else
                            <div class="tyq-med-show-img-placeholder">
                                <i class="bi bi-capsule"></i>
                                <span>صورة الدواء</span>
                            </div>
                        @endif
                    </div>

                    <!-- الحقول الدوائية المنظمة -->
                    <div class="tyq-med-show-info-grid">
                        <div class="tyq-med-show-cell">
                            <span>الاسم التجاري</span>
                            <strong>{{ $name ?? 'باراسيتامول' }}</strong>
                        </div>
                        <div class="tyq-med-show-cell">
                            <span>الاسم العلمي / المادة الفعالة</span>
                            <strong>{{ $active_ingredient ?? 'Paracetamol' }}</strong>
                        </div>
                        <div class="tyq-med-show-cell">
                            <span>التصنيف الدوائي</span>
                            <strong>{{ $category ?? 'مسكنات وخافضات حرارة' }}</strong>
                        </div>
                        <div class="tyq-med-show-cell">
                            <span>الشركة المنتجة</span>
                            <strong>{{ $manufacturer ?? 'GSK' }}</strong>
                        </div>
                        <div class="tyq-med-show-cell">
                            <span>الشكل الصيدلاني والتركيز</span>
                            <strong>{{ $dosage ?? 'أقراص • ٥٠٠ ملغ' }}</strong>
                        </div>
                        <div class="tyq-med-show-cell">
                            <span>الباركود</span>
                            <strong class="font-monospace">{{ $barcode ?? '628100112233' }}</strong>
                        </div>
                    </div>
                </div>

                <div class="tm-section-title mb-2">
                    <i class="bi bi-box-seam"></i>
                    <span>ثانياً: بيانات المخزون والتسعير والصلاحية</span>
                </div>

                <div class="tm-preview-box tyq-med-show-stock-grid">
                    <div>
                        <span>موقع الدواء</span>
                        <strong>{{ $location ?? 'رف A1 • المسكنات' }}</strong>
                    </div>
                    <div>
                        <span>الكمية المتوفرة</span>
                        <strong>{{ $quantity_label ?? '٤٨ علبة' }}</strong>
                    </div>
                    <div>
                        <span>الحد الأدنى للتنبيه</span>
                        <strong>{{ $min_stock ?? 10 }} علب</strong>
                    </div>
                    <div>
                        <span>تاريخ الانتهاء</span>
                        <strong>{{ $expiry_label ?? '١١ / ٢٠٢٧' }}</strong>
                    </div>
                    <div>
                        <span>سعر الشراء</span>
                        <strong>{{ $purchase_price_label ?? '٩٠٠ ر.ي' }}</strong>
                    </div>
                    <div>
                        <span>سعر البيع</span>
                        <strong class="text-success">{{ $selling_price_label ?? '١,٢٠٠ ر.ي' }}</strong>
                    </div>
                    <div>
                        <span>إجمالي الشراء</span>
                        <strong>{{ $total_purchase_label ?? '٤٣,٢٠٠ ر.ي' }}</strong>
                    </div>
                    <div>
                        <span>حالة التوفر</span>
                        <strong>
                            @if(($status ?? 'available') === 'available')
                                <span class="ph-badge-status success">متوفر</span>
                            @else
                                <span class="ph-badge-status danger">غير متوفر</span>
                            @endif
                        </strong>
                    </div>
                </div>

            </div>

            <!-- تذييل النافذة المنبثقة -->
            <div class="modal-footer tm-divider px-4 py-2 border-top d-flex justify-content-end gap-2">
                <button type="button" class="tm-btn" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i>
                    <span>إغلاق</span>
                </button>
            </div>

        </div>
    </div>
</div>