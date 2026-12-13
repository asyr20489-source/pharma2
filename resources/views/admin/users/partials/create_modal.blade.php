<!-- نافذة إضافة مشرف نظام جديد (#createAdminModal) -->
<div class="modal fade" id="createAdminModal" tabindex="-1" aria-labelledby="createAdminModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4">
            <div class="modal-header tr-border-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-2 bg-success bg-opacity-10 text-success p-2 d-inline-flex">
                        <i class="bi bi-shield-plus"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bold mb-0" id="createAdminModalLabel">إضافة حساب مشرف جديد</h5>
                        <small class="tr-text-muted">يتم إنشاء الحساب بصلاحية مشرف نظام وحالة نشطة تلقائياً</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                <input type="hidden" name="role" value="admin">
                <input type="hidden" name="status" value="active">

                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="create_full_name" class="form-label tr-text-main fw-bold small">
                                الاسم الكامل <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="create_full_name"
                                   name="full_name"
                                   class="form-control tr-field rounded-3"
                                   placeholder="مثال: أ. محمد صالح العولقي"
                                   required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="create_username" class="form-label tr-text-main fw-bold small">
                                اسم المستخدم <span class="text-danger">*</span>
                            </label>
                            <div class="input-group" dir="ltr">
                                <span class="input-group-text tr-field-addon rounded-start-3">@</span>
                                <input type="text"
                                       id="create_username"
                                       name="username"
                                       class="form-control tr-field rounded-end-3"
                                       placeholder="username"
                                       required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="create_email" class="form-label tr-text-main fw-bold small">
                                البريد الإلكتروني <span class="text-danger">*</span>
                            </label>
                            <input type="email"
                                   id="create_email"
                                   name="email"
                                   class="form-control tr-field rounded-3"
                                   placeholder="admin@teryaq.ye"
                                   dir="ltr"
                                   required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="create_phone" class="form-label tr-text-main fw-bold small">
                                رقم الهاتف <span class="text-danger">*</span>
                            </label>
                            <input type="tel"
                                   id="create_phone"
                                   name="phone"
                                   class="form-control tr-field rounded-3"
                                   placeholder="+967 777 000 000"
                                   dir="ltr"
                                   required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="create_password" class="form-label tr-text-main fw-bold small">
                                كلمة المرور <span class="text-danger">*</span>
                            </label>
                            <input type="password"
                                   id="create_password"
                                   name="password"
                                   class="form-control tr-field rounded-3"
                                   placeholder="••••••••"
                                   minlength="8"
                                   required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="create_password_confirmation" class="form-label tr-text-main fw-bold small">
                                تأكيد كلمة المرور <span class="text-danger">*</span>
                            </label>
                            <input type="password"
                                   id="create_password_confirmation"
                                   name="password_confirmation"
                                   class="form-control tr-field rounded-3"
                                   placeholder="••••••••"
                                   minlength="8"
                                   required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer tr-border-divider px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-3 px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn tr-btn-primary fw-bold rounded-3 px-4">
                        <i class="bi bi-check2-circle ms-1"></i> إنشاء حساب المشرف
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>