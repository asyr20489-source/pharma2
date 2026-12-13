<!-- نافذة منبثقة: تعديل العرض أو الإعلان (#editOfferModal) -->
<div class="modal fade" id="editOfferModal" tabindex="-1" aria-labelledby="editOfferModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-pencil-square"></i></span>
                    <h5 class="modal-title fw-bold mb-0" id="editOfferModalLabel" style="font-size: 0.95rem;">
                        تعديل العرض (<span class="tyq-ltr-en font-monospace">#OF-014</span>)
                    </h5>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- نموذج تعديل العرض -->
            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-body px-4 py-3 tm-modal-body">

                    <div class="row g-2">
                        <div class="col-12">
                            <label for="editOfferTitleInput" class="form-label tm-label mb-1">عنوان العرض <span class="text-danger">*</span></label>
                            <input type="text"
                                   id="editOfferTitleInput"
                                   name="title"
                                   class="form-control tm-control"
                                   value="خصم خاص على الفيتامينات والمكملات"
                                   required>
                        </div>

                        <div class="col-12 col-sm-7 mt-2">
                            <label for="editOfferCategorySelect" class="form-label tm-label mb-1">القسم / الفئة المشمولة <span class="text-danger">*</span></label>
                            <select id="editOfferCategorySelect" name="category" class="form-select tm-control fw-bold" required>
                                <option value="vitamins" selected>قسم الفيتامينات والمكملات</option>
                                <option value="devices">الأجهزة الطبية</option>
                                <option value="skincare">العناية اليومية والبشرة</option>
                                <option value="mother_baby">الأم والطفل</option>
                                <option value="all">جميع أصناف الصيدلية</option>
                            </select>
                        </div>

                        <div class="col-12 col-sm-5 mt-2">
                            <label for="editOfferDiscountInput" class="form-label tm-label mb-1">نسبة الخصم (%) <span class="text-danger">*</span></label>
                            <input type="number"
                                   id="editOfferDiscountInput"
                                   name="discount_percent"
                                   class="form-control tm-control tyq-ltr-en fw-bold"
                                   lang="en"
                                   dir="ltr"
                                   value="15"
                                   min="1"
                                   max="100"
                                   required>
                        </div>

                        <div class="col-12 col-sm-6 mt-2">
                            <label for="editOfferStartDate" class="form-label tm-label mb-1">تاريخ البدء <span class="text-danger">*</span></label>
                            <input type="date"
                                   id="editOfferStartDate"
                                   name="start_date"
                                   class="form-control tm-control tyq-ltr-en"
                                   lang="en"
                                   dir="ltr"
                                   value="2026-12-01"
                                   required>
                        </div>

                        <div class="col-12 col-sm-6 mt-2">
                            <label for="editOfferEndDate" class="form-label tm-label mb-1">تاريخ الانتهاء <span class="text-danger">*</span></label>
                            <input type="date"
                                   id="editOfferEndDate"
                                   name="end_date"
                                   class="form-control tm-control tyq-ltr-en"
                                   lang="en"
                                   dir="ltr"
                                   value="2026-12-20"
                                   required>
                        </div>

                        <div class="col-12 mt-2">
                            <label for="editOfferImageFile" class="form-label tm-label mb-1">تحديث صورة العرض (اختياري)</label>
                            <input type="file"
                                   id="editOfferImageFile"
                                   name="image"
                                   class="form-control tm-control"
                                   accept="image/*">
                        </div>

                        <div class="col-12 mt-2">
                            <label for="editOfferDescInput" class="form-label tm-label mb-1">تفاصيل وشروط العرض</label>
                            <input type="text"
                                   id="editOfferDescInput"
                                   name="description"
                                   class="form-control tm-control"
                                   value="يسري الخصم على كافة الفيتامينات والمكملات الغذائية طوال فترة العرض.">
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
                        <span>حفظ التعديلات</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>