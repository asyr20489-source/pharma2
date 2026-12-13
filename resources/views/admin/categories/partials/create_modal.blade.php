<!-- نافذة إضافة تصنيف دوائي جديد (#createCategoryModal) -->
<div class="modal fade" id="createCategoryModal" tabindex="-1" aria-labelledby="createCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">

            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-success bg-opacity-10 text-success p-2 d-inline-flex">
                        <i class="bi bi-tags-fill fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="createCategoryModalLabel">إضافة تصنيف دوائي جديد</h5>
                        <small class="tr-text-muted">جدول Medicine_Categories</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="create_category_name" class="form-label tr-text-main fw-bold small">
                            اسم التصنيف الدوائي (category_name) <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="create_category_name"
                               name="category_name"
                               class="form-control tr-field rounded-3"
                               placeholder="مثال: المضادات الحيوية"
                               required>
                    </div>

                    <div class="mb-0">
                        <label for="create_description" class="form-label tr-text-main fw-bold small">
                            وصف التصنيف (description)
                        </label>
                        <textarea id="create_description"
                                  name="description"
                                  rows="4"
                                  class="form-control tr-field rounded-3"
                                  placeholder="اكتب وصفاً موجزاً يوضح أنواع الأدوية والمستحضرات التي تندرج ضمن هذا التصنيف..."></textarea>
                    </div>
                </div>

                <div class="modal-footer tr-divider px-4 py-3 d-flex align-items-center justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">
                        إلغاء
                    </button>
                    <button type="submit" class="btn tr-btn-teal rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-check2-circle"></i>
                        <span>حفظ التصنيف</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>