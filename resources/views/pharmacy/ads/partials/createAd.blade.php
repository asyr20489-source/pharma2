<!-- نافذة منبثقة: إضافة إعلان جديد (#createAdModal) -->
<div class="modal fade" id="createAdModal" tabindex="-1" aria-labelledby="createAdModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-plus-circle"></i></span>
                    <h5 class="modal-title fw-bold mb-0" id="createAdModalLabel">
                        إضافة إعلان جديد
                    </h5>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- نموذج إضافة إعلان جديد -->
            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-body px-4 py-3 tm-modal-body">

                    <div class="row g-2">
                        <div class="col-12">
                            <label for="createAdTitleInput" class="form-label tm-label mb-1">عنوان الإعلان <span class="text-danger">*</span></label>
                            <input type="text"
                                   id="createAdTitleInput"
                                   name="title"
                                   class="form-control tm-control"
                                   placeholder="مثال: خدمة التوصيل السريع للأدوية على مدار الساعة"
                                   required>
                        </div>

                        <div class="col-12 col-sm-6 mt-2">
                            <label for="createAdStartDate" class="form-label tm-label mb-1">موعد بدء العرض <span class="text-danger">*</span></label>
                            <input type="date"
                                   id="createAdStartDate"
                                   name="start_date"
                                   class="form-control tm-control tyq-ltr-en"
                                   lang="en"
                                   dir="ltr"
                                   value="2026-12-10"
                                   required>
                        </div>

                        <div class="col-12 col-sm-6 mt-2">
                            <label for="createAdEndDate" class="form-label tm-label mb-1">موعد الانتهاء <span class="text-danger">*</span></label>
                            <input type="date"
                                   id="createAdEndDate"
                                   name="end_date"
                                   class="form-control tm-control tyq-ltr-en"
                                   lang="en"
                                   dir="ltr"
                                   value="2026-12-30"
                                   required>
                        </div>

                        <div class="col-12 mt-2">
                            <label for="createAdImageFile" class="form-label tm-label mb-1">صورة الإعلان <span class="text-danger">*</span></label>
                            <input type="file"
                                   id="createAdImageFile"
                                   name="image"
                                   class="form-control tm-control"
                                   accept="image/*"
                                   required>
                        </div>

                        <div class="col-12 mt-2">
                            <label for="createAdDetailsInput" class="form-label tm-label mb-1">تفاصيل الإعلان</label>
                            <textarea id="createAdDetailsInput"
                                      name="details"
                                      rows="2"
                                      class="form-control tm-control"
                                      placeholder="اكتب وصفاً مختصراً لمحتوى الإعلان أو مزايا الخدمة..."></textarea>
                        </div>
                    </div>

                </div>

                <!-- تذييل النافذة المنبثقة -->
                <div class="modal-footer tm-divider px-4 py-2 border-top d-flex justify-content-end gap-2">
                    <button type="button" class="tm-btn" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i>
                        <span>إلغاء</span>
                    </button>
                    <button type="submit" class="tm-btn primary">
                        <i class="bi bi-check2-circle"></i>
                        <span>نشر الإعلان</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>