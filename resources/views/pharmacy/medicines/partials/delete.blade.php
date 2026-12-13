<!-- نافذة منبثقة: تأكيد حذف دواء من مخزون الصيدلية (#deletePharmacyMedicineModal-{{ $id ?? 1 }}) -->
<div class="modal fade" id="deletePharmacyMedicineModal-{{ $id ?? 1 }}" tabindex="-1" aria-labelledby="deletePharmacyMedicineModalLabel-{{ $id ?? 1 }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-danger bg-opacity-10 text-danger p-2 d-inline-flex align-items-center justify-content-center">
                        <i class="bi bi-trash3"></i>
                    </span>
                    <div>
                        <h5 class="modal-title fw-bold mb-0 text-danger" id="deletePharmacyMedicineModalLabel-{{ $id ?? 1 }}" style="font-size: 0.95rem;">
                            حذف دواء من مخزون الصيدلية
                        </h5>
                        <small class="tm-hint mt-0">تأكيد إزالة الصنف نهائياً من سجل مخزون الصيدلية</small>
                    </div>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- نموذج الحذف -->
            <form action="#" method="POST" class="d-flex flex-column tm-modal-form">
                @csrf
                @method('DELETE')

                <div class="modal-body px-4 py-3 tm-modal-body">
                    <p class="mb-3" style="font-size: 0.86rem;">
                        هل أنت متأكد من رغبتك في حذف الدواء التالي من مخزون الصيدلية؟ لا يمكن التراجع عن هذا الإجراء بعد التنفيذ.
                    </p>

                    <div class="tm-preview-box">
                        <div>
                            <span>اسم الدواء</span>
                            <strong>{{ $name ?? 'باراسيتامول' }}</strong>
                        </div>
                        <div>
                            <span>التركيز والشكل</span>
                            <strong>{{ $dosage ?? '٥٠٠ ملغ • أقراص' }}</strong>
                        </div>
                        <div>
                            <span>الكمية الحالية</span>
                            <strong>{{ $quantity ?? '٤٨' }} علبة</strong>
                        </div>
                        <div>
                            <span>الباركود</span>
                            <strong class="font-monospace">{{ $barcode ?? '628100112233' }}</strong>
                        </div>
                    </div>
                </div>

                <!-- تذييل النافذة المنبثقة -->
                <div class="modal-footer tm-divider px-4 py-2 border-top d-flex justify-content-end gap-2">
                    <button type="button" class="tm-btn" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i>
                        <span>تراجع</span>
                    </button>
                    <button type="submit" class="btn btn-danger rounded-3 px-3 fw-bold d-inline-flex align-items-center gap-2" style="font-size: 0.8rem;">
                        <i class="bi bi-trash3"></i>
                        <span>تأكيد الحذف</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>