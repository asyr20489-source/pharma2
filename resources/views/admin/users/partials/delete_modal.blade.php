<!-- نافذة تأكيد حذف المستخدم (#deleteUserModal-{{ $id }}) -->
<div class="modal fade" id="deleteUserModal-{{ $id }}" tabindex="-1" aria-labelledby="deleteUserModalLabel-{{ $id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4">
            <div class="modal-header tr-border-divider px-4 py-3">
                <h5 class="modal-title fw-bold text-danger mb-0" id="deleteUserModalLabel-{{ $id }}">
                    <i class="bi bi-exclamation-triangle-fill ms-1"></i> تأكيد حذف الحساب
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body p-4 text-center">
                    <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-inline-flex align-items-center justify-content-center p-3 mb-3">
                        <i class="bi bi-trash3-fill fs-2"></i>
                    </div>
                    <p class="tr-text-main fw-bold mb-1">
                        هل أنت متأكد من حذف حساب المستخدم
                        <span class="text-danger">{{ $name }}</span>؟
                    </p>
                    <p class="tr-text-muted small mb-0">
                        سيتم حذف بيانات الحساب وصلاحيات الوصول المرتبطة به نهائياً.
                    </p>
                </div>

                <div class="modal-footer tr-border-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-3 px-4" data-bs-dismiss="modal">تراجع</button>
                    <button type="submit" class="btn btn-danger fw-bold rounded-3 px-4">
                        <i class="bi bi-trash3 ms-1"></i> نعم، احذف الحساب
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>