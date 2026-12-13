<!-- نافذة إضافة مادة فعالة جديدة (#addIngredientModal) -->
<div class="modal fade" id="addIngredientModal" tabindex="-1" aria-labelledby="addIngredientModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-success bg-opacity-10 text-success p-2 d-inline-flex">
                        <i class="bi bi-eyedropper fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="addIngredientModalLabel">إضافة مادة فعالة جديدة</h5>
                        <small class="tr-text-muted">جدول Active_Ingredients</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="add_ingredient_name" class="form-label tr-text-main fw-bold small">
                            الاسم العلمي للمادة الفعالة (ingredient_name) <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="add_ingredient_name"
                               name="ingredient_name"
                               class="form-control tr-field rounded-3 font-monospace"
                               placeholder="مثال: Paracetamol"
                               dir="ltr"
                               required>
                        <div class="tr-text-muted small mt-1">
                            <i class="bi bi-lightbulb text-warning ms-1"></i>
                            يُفضل كتابة الاسم العلمي بالإنجليزية بدقة لتسهيل مطابقة البدائل الدوائية تلقائياً.
                        </div>
                    </div>

                    <div class="mb-0">
                        <label for="add_ingredient_description" class="form-label tr-text-main fw-bold small">
                            الوصف الطبي والاستخدامات (description)
                        </label>
                        <textarea id="add_ingredient_description"
                                  name="description"
                                  rows="4"
                                  class="form-control tr-field rounded-3"
                                  placeholder="اكتب وصفاً موجزاً يوضح التصنيف الدوائي للمادة الفعالة وأبرز استخداماتها العلاجية..."></textarea>
                    </div>
                </div>

                <div class="modal-footer tr-divider px-4 py-3 d-flex align-items-center justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">
                        إلغاء
                    </button>
                    <button type="submit" class="btn tr-btn-teal rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-check2-circle"></i>
                        <span>حفظ المادة الفعالة</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>