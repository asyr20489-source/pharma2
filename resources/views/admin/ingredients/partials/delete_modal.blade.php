<!-- نافذة تأكيد الحذف (#deleteIngredientModal-{{ $id }}) -->
<div class="modal fade" id="deleteIngredientModal-{{ $id }}" tabindex="-1" aria-labelledby="deleteIngredientModalLabel-{{ $id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-danger mb-0" id="deleteIngredientModalLabel-{{ $id }}">
                    <i class="bi bi-exclamation-triangle-fill ms-1"></i> تأكيد حذف المادة الفعالة
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body p-4 text-center">
                    <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-inline-flex align-items-center justify-content-center p-3 mb-3">
                        <i class="bi bi-trash3-fill fs-1"></i>
                    </div>
                    <h6 class="tr-text-main fw-bolder mb-2">
                        هل أنت متأكد من حذف المادة الفعالة <span class="text-danger font-monospace" dir="ltr">{{ $ingredient_name }}</span>؟
                    </h6>

                    <div class="alert alert-warning border-0 rounded-3 text-end small py-2 px-3 mb-0">
                        <i class="bi bi-info-circle-fill ms-1"></i>
                        <strong>تنبيه هام:</strong> هذه المادة الفعالة مرتبطة حالياً بـ <strong>{{ $medicines_count }} دواء</strong> في جدول <code class="text-dark">Medicine_Ingredients</code>. سيؤدي حذفها إلى فك ارتباط البدائل الدوائية لهذه الأدوية.
                    </div>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">
                        تراجع
                    </button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-trash3"></i>
                        <span>نعم، احذف المادة الفعالة</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>