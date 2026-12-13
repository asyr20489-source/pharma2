<!-- نافذة منبثقة: عرض تفاصيل العرض (#viewOfferModal) -->
<div class="modal fade" id="viewOfferModal" tabindex="-1" aria-labelledby="viewOfferModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered tm-modal-dialog" style="max-width: 560px;">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-eye"></i></span>
                    <h5 class="modal-title fw-bold mb-0" id="viewOfferModalLabel" style="font-size: 0.95rem;">
                        تفاصيل العرض
                    </h5>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- جسم النافذة -->
            <div class="modal-body px-4 py-3 tm-modal-body" style="max-height: 76vh; overflow-y: auto;">

                <!-- الصف العلوي: صورة صغيرة بجانب نسبة الخصم والحالة فوق بعض -->
                <div class="row g-2 align-items-center mb-2">
                    <div class="col-12 col-sm-4">
                        <div class="rounded-3 overflow-hidden border bg-light" style="height: 84px;">
                            <img src="https://lemon.sa/image/cache/catalog/jamieson%20App%20888%20forthsub-800x400.jpg"
                                 alt="صورة عرض الفيتامينات والمكملات"
                                 class="w-100 h-100 object-fit-cover d-block">
                        </div>
                    </div>

                    <div class="col-12 col-sm-8">
                        <div class="row g-2">
                            <div class="col-12">
                                <label class="form-label tm-label mb-1">نسبة الخصم (%)</label>
                                <input type="text"
                                       class="form-control tm-control tyq-ltr-en fw-bold"
                                       lang="en"
                                       dir="ltr"
                                       value="15%"
                                       readonly>
                            </div>

                            <div class="col-12">
                                <label class="form-label tm-label mb-1">الحالة</label>
                                <input type="text"
                                       class="form-control tm-control fw-bold"
                                       value="نشط"
                                       readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- بقية حقول العرض بنفس نمط نافذة التعديل -->
                <div class="row g-2">
                    <div class="col-12 mt-1">
                        <label class="form-label tm-label mb-1">عنوان العرض</label>
                        <input type="text"
                               class="form-control tm-control"
                               value="خصم خاص على الفيتامينات والمكملات"
                               readonly>
                    </div>

                    <div class="col-12 col-sm-6 mt-2">
                        <label class="form-label tm-label mb-1">القسم / الفئة المشمولة</label>
                        <input type="text"
                               class="form-control tm-control"
                               value="قسم الفيتامينات والمكملات"
                               readonly>
                    </div>

                    <div class="col-12 col-sm-6 mt-2">
                        <label class="form-label tm-label mb-1">فترة سريان العرض</label>
                        <input type="text"
                               class="form-control tm-control tyq-ltr-en text-center"
                               lang="en"
                               dir="ltr"
                               value="2026-12-01 → 2026-12-20"
                               readonly>
                    </div>

                    <div class="col-12 mt-2">
                        <label class="form-label tm-label mb-1">تفاصيل وشروط العرض</label>
                        <input type="text"
                               class="form-control tm-control"
                               value="يسري الخصم على كافة الفيتامينات والمكملات الغذائية طوال فترة العرض."
                               readonly>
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