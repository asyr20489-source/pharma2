<!-- نافذة تعديل بيانات التصنيف (#editCategoryModal-{{ $id }}) -->
<div class="modal fade" id="editCategoryModal-{{ $id }}" tabindex="-1" aria-labelledby="editCategoryModalLabel-{{ $id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">

            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-primary bg-opacity-10 text-primary p-2 d-inline-flex">
                        <i class="bi bi-pencil-square fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="editCategoryModalLabel-{{ $id }}">تعديل بيانات التصنيف</h5>
                        <small class="tr-text-muted">معرّف التصنيف: #CAT-0{{ $id }}</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="edit_category_name_{{ $id }}" class="form-label tr-text-main fw-bold small">
                            اسم التصنيف الدوائي (category_name) <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="edit_category_name_{{ $id }}"
                               name="category_name"
                               class="form-control tr-field rounded-3"
                               value="{{ $category_name }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_description_{{ $id }}" class="form-label tr-text-main fw-bold small">
                            وصف التصنيف (description)
                        </label>
                        <textarea id="edit_description_{{ $id }}"
                                  name="description"
                                  rows="4"
                                  class="form-control tr-field rounded-3">{{ $description }}</textarea>
                    </div>

                    <div class="tr-pharma-inner-box rounded-3 p-3 small">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="tr-text-muted">تاريخ الإنشاء:</span>
                            <span class="tr-text-main fw-semibold font-monospace">{{ $created_at }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="tr-text-muted">آخر تحديث:</span>
                            <span class="tr-text-main fw-semibold font-monospace">{{ $updated_at }}</span>
                        </div>
                    </div>
                </div>

                <div class="modal-footer tr-divider px-4 py-3 d-flex align-items-center justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">
                        إلغاء
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-save"></i>
                        <span>حفظ التعديلات</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>