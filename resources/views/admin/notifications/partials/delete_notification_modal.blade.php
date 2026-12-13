<!-- نافذة تأكيد حذف الإشعار من السجل (#deleteNotificationModal-{{ $id }}) -->
<div class="modal fade" id="deleteNotificationModal-{{ $id }}" tabindex="-1" aria-labelledby="deleteNotificationModalLabel-{{ $id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">

            <div class="modal-header tr-divider px-4 py-3">
                <h5 class="modal-title fw-bolder text-danger mb-0" id="deleteNotificationModalLabel-{{ $id }}">
                    <i class="bi bi-exclamation-triangle-fill ms-1"></i> تأكيد حذف الإشعار من السجل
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
                        هل أنت متأكد من حذف إشعار <span class="text-danger">"{{ $title }}"</span>؟
                    </h6>
                    <p class="tr-text-muted small mb-0">
                        سيتم حذف سجل هذا الإشعار من أرشيف لوحة التحكم نهائياً.
                    </p>
                </div>

                <div class="modal-footer tr-divider justify-content-center px-4 py-3 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">
                        تراجع
                    </button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-trash3"></i>
                        <span>نعم، احذف من السجل</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>