<!-- نافذة تعديل بيانات مستخدم (#editUserModal-{{ $id }}) -->
<div class="modal fade" id="editUserModal-{{ $id }}" tabindex="-1" aria-labelledby="editUserModalLabel-{{ $id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4">
            <div class="modal-header tr-border-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-2 bg-primary bg-opacity-10 text-primary p-2 d-inline-flex">
                        <i class="bi bi-pencil-square"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bold mb-0" id="editUserModalLabel-{{ $id }}">تعديل بيانات الحساب</h5>
                        <small class="tr-text-muted">نوع الحساب: <strong class="tr-text-main">{{ $roleLabel }}</strong></small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="edit_full_name_{{ $id }}" class="form-label tr-text-main fw-bold small">
                                الاسم الكامل <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="edit_full_name_{{ $id }}"
                                   name="full_name"
                                   class="form-control tr-field rounded-3"
                                   value="{{ $name }}"
                                   required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="edit_username_{{ $id }}" class="form-label tr-text-main fw-bold small">
                                اسم المستخدم <span class="text-danger">*</span>
                            </label>
                            <div class="input-group" dir="ltr">
                                <span class="input-group-text tr-field-addon rounded-start-3">@</span>
                                <input type="text"
                                       id="edit_username_{{ $id }}"
                                       name="username"
                                       class="form-control tr-field rounded-end-3"
                                       value="{{ $username }}"
                                       required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="edit_email_{{ $id }}" class="form-label tr-text-main fw-bold small">
                                البريد الإلكتروني <span class="text-danger">*</span>
                            </label>
                            <input type="email"
                                   id="edit_email_{{ $id }}"
                                   name="email"
                                   class="form-control tr-field rounded-3"
                                   value="{{ $email }}"
                                   dir="ltr"
                                   required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="edit_phone_{{ $id }}" class="form-label tr-text-main fw-bold small">
                                رقم الهاتف <span class="text-danger">*</span>
                            </label>
                            <input type="tel"
                                   id="edit_phone_{{ $id }}"
                                   name="phone"
                                   class="form-control tr-field rounded-3"
                                   value="{{ $phone }}"
                                   dir="ltr"
                                   required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="edit_city_{{ $id }}" class="form-label tr-text-main fw-bold small">
                                الجهة / المدينة
                            </label>
                            <input type="text"
                                   id="edit_city_{{ $id }}"
                                   name="city"
                                   class="form-control tr-field rounded-3"
                                   value="{{ $city }}">
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="edit_status_{{ $id }}" class="form-label tr-text-main fw-bold small">
                                حالة الحساب <span class="text-danger">*</span>
                            </label>
                            <select id="edit_status_{{ $id }}" name="status" class="form-select tr-field rounded-3" required>
                                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>نشط (Active)</option>
                                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>قيد التحقق (Pending)</option>
                                <option value="suspended" {{ $status === 'suspended' ? 'selected' : '' }}>موقوف (Suspended)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="edit_password_{{ $id }}" class="form-label tr-text-main fw-bold small">
                                إعادة تعيين كلمة المرور (اختياري)
                            </label>
                            <input type="password"
                                   id="edit_password_{{ $id }}"
                                   name="password"
                                   class="form-control tr-field rounded-3"
                                   placeholder="••••••••"
                                   minlength="8">
                            <div class="tr-text-muted small mt-1">
                                اترك الحقل فارغاً للإبقاء على كلمة المرور الحالية للمستخدم دون تغيير.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer tr-border-divider px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-3 px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary fw-bold rounded-3 px-4">
                        <i class="bi bi-save ms-1"></i> حفظ التعديلات
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>