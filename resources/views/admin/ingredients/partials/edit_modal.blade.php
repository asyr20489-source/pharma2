<!-- نافذة تعديل مادة فعالة (#editIngredientModal-{{ $id }}) -->
<div class="modal fade" id="editIngredientModal-{{ $id }}" tabindex="-1" aria-labelledby="editIngredientModalLabel-{{ $id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">
            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-primary bg-opacity-10 text-primary p-2 d-inline-flex">
                        <i class="bi bi-pencil-square fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="editIngredientModalLabel-{{ $id }}">تعديل بيانات المادة الفعالة</h5>
                        <small class="tr-text-muted">معرّف المادة: #ING-00{{ $id }}</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="edit_ingredient_name_{{ $id }}" class="form-label tr-text-main fw-bold small">
                            الاسم العلمي للمادة الفعالة (ingredient_name) <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="edit_ingredient_name_{{ $id }}"
                               name="ingredient_name"
                               class="form-control tr-field rounded-3 font-monospace"
                               value="{{ $ingredient_name }}"
                               dir="ltr"
                               required>
                    </div>

                    <div class="mb-0">
                        <label for="edit_ingredient_description_{{ $id }}" class="form-label tr-text-main fw-bold small">
                            الوصف الطبي والاستخدامات (description)
                        </label>
                        <textarea id="edit_ingredient_description_{{ $id }}"
                                  name="description"
                                  rows="4"
                                  class="form-control tr-field rounded-3">{{ $description }}</textarea>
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