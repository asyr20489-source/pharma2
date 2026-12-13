<!-- نافذة منبثقة: عرض تفاصيل الإعلان (#viewAdModal) -->
<div class="modal fade" id="viewAdModal" tabindex="-1" aria-labelledby="viewAdModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-eye"></i></span>
                    <h5 class="modal-title fw-bold mb-0" id="viewAdModalLabel">
                        تفاصيل الإعلان
                    </h5>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- جسم النافذة -->
            <div class="modal-body px-4 py-3 tm-modal-body">

                <!-- صورة الإعلان -->
                <div class="mb-3">
                    <label class="form-label tm-label mb-1">صورة الإعلان</label>
                    <img src="https://lemon.sa/image/cache/catalog/jamieson%20App%20888%20forthsub-800x400.jpg"
                         alt="صورة الإعلان"
                         class="w-100 rounded-3 border object-fit-cover"
                         height="160">
                </div>

                <div class="row g-2">
                    <div class="col-12">
                        <label class="form-label tm-label mb-1">عنوان الإعلان</label>
                        <input type="text"
                               class="form-control tm-control fw-bold"
                               value="خدمة التوصيل السريع للأدوية على مدار الساعة"
                               readonly>
                    </div>

                    <div class="col-12 col-sm-7 mt-2">
                        <label class="form-label tm-label mb-1">موعد العرض والانتهاء</label>
                        <input type="text"
                               class="form-control tm-control tyq-ltr-en text-center"
                               lang="en"
                               dir="ltr"
                               value="2026-12-01 → 2026-12-25"
                               readonly>
                    </div>

                    <div class="col-12 col-sm-5 mt-2">
                        <label class="form-label tm-label mb-1">حالة الإعلان</label>
                        <input type="text"
                               class="form-control tm-control fw-bold"
                               value="نشط"
                               readonly>
                    </div>

                    <div class="col-12 mt-2">
                        <label class="form-label tm-label mb-1">تفاصيل الإعلان</label>
                        <textarea rows="2"
                                  class="form-control tm-control"
                                  readonly>نوفر خدمة توصيل الأدوية والمستلزمات الطبية إلى باب المنزل بسرعة وأمان على مدار 24 ساعة.</textarea>
                    </div>
                </div>

            </div>

            <!-- تذييل النافذة المنبثقة -->
            <div class="modal-footer tm-divider px-4 py-2 border-top d-flex justify-content-end gap-2">
                <button type="button" class="tm-btn primary" data-bs-dismiss="modal">
                    <i class="bi bi-check2"></i>
                    <span>إغلاق</span>
                </button>
            </div>

        </div>
    </div>
</div>