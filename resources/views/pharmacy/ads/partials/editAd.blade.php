<!-- نافذة منبثقة: تعديل الإعلان (#editAdModal) -->
<div class="modal fade" id="editAdModal" tabindex="-1" aria-labelledby="editAdModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-pencil-square"></i></span>
                    <h5 class="modal-title fw-bold mb-0" id="editAdModalLabel">
                        تعديل الإعلان
                    </h5>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- نموذج تعديل الإعلان -->
            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-body px-4 py-3 tm-modal-body">

                    <!-- صورة الإعلان الحالية + زر تبديل الصورة -->
                    <div class="mb-2">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                            <label class="form-label tm-label mb-0">صورة الإعلان</label>
                            <label for="editAdImageFile" class="tm-btn mb-0">
                                <i class="bi bi-arrow-repeat"></i>
                                <span>تبديل الصورة</span>
                            </label>
                        </div>

                        <img src="https://lemon.sa/image/cache/catalog/jamieson%20App%20888%20forthsub-800x400.jpg"
                             alt="الصورة الحالية للإعلان"
                             class="w-100 rounded-3 border object-fit-cover"
                             height="120">

                        <input type="file"
                               id="editAdImageFile"
                               name="image"
                               class="d-none"
                               accept="image/*">
                    </div>

                    <!-- حقول بيانات الإعلان -->
                    <div class="row g-2">
                        <div class="col-12">
                            <label for="editAdTitleInput" class="form-label tm-label mb-1">عنوان الإعلان <span class="text-danger">*</span></label>
                            <input type="text"
                                   id="editAdTitleInput"
                                   name="title"
                                   class="form-control tm-control"
                                   value="خدمة التوصيل السريع للأدوية على مدار الساعة"
                                   required>
                        </div>

                        <div class="col-12 col-sm-4 mt-2">
                            <label for="editAdStartDate" class="form-label tm-label mb-1">موعد بدء العرض <span class="text-danger">*</span></label>
                            <input type="date"
                                   id="editAdStartDate"
                                   name="start_date"
                                   class="form-control tm-control tyq-ltr-en"
                                   lang="en"
                                   dir="ltr"
                                   value="2026-12-01"
                                   required>
                        </div>

                        <div class="col-12 col-sm-4 mt-2">
                            <label for="editAdEndDate" class="form-label tm-label mb-1">موعد الانتهاء <span class="text-danger">*</span></label>
                            <input type="date"
                                   id="editAdEndDate"
                                   name="end_date"
                                   class="form-control tm-control tyq-ltr-en"
                                   lang="en"
                                   dir="ltr"
                                   value="2026-12-25"
                                   required>
                        </div>

                        <div class="col-12 col-sm-4 mt-2">
                            <label for="editAdStatusSelect" class="form-label tm-label mb-1">حالة الإعلان <span class="text-danger">*</span></label>
                            <select id="editAdStatusSelect" name="status" class="form-select tm-control fw-bold" required>
                                <option value="active" selected>نشط</option>
                                <option value="stopped">متوقف</option>
                                <option value="expired">منتهي</option>
                            </select>
                        </div>

                        <div class="col-12 mt-2">
                            <label for="editAdDetailsInput" class="form-label tm-label mb-1">تفاصيل الإعلان</label>
                            <textarea id="editAdDetailsInput"
                                      name="details"
                                      rows="2"
                                      class="form-control tm-control">نوفر خدمة توصيل الأدوية والمستلزمات الطبية إلى باب المنزل بسرعة وأمان على مدار 24 ساعة.</textarea>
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