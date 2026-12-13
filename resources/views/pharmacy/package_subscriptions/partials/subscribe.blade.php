<!-- نافذة منبثقة: تجديد أو ترقية الباقة (#subscribeModal) -->
<div class="modal fade" id="subscribeModal" tabindex="-1" aria-labelledby="subscribeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <!-- رأس النافذة المنبثقة -->
            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-gem"></i></span>
                    <h5 class="modal-title fw-bold mb-0" id="subscribeModalLabel">
                        تجديد الإشتراك  
                    </h5>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <!-- نموذج الاشتراك -->
            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-body px-4 py-3 tm-modal-body">

                    <div class="row g-2">
                        <div class="col-12">
                            <label for="subPackageSelect" class="form-label tm-label mb-1">اختر الباقة <span class="text-danger">*</span></label>
                            <select id="subPackageSelect" name="package_id" class="form-select tm-control fw-bold" required>
                                <option value="basic">الباقة الأساسية — 15,000 ر.ي / شهر</option>
                                <option value="pro" selected>الباقة الاحترافية — 25,000 ر.ي / شهر</option>
                                <option value="annual">الباقة السنوية — 250,000 ر.ي / سنة</option>
                            </select>
                        </div>

                        <div class="col-12 col-sm-6 mt-2">
                            <label for="subWalletSelect" class="form-label tm-label mb-1">المحفظة الإلكترونية <span class="text-danger">*</span></label>
                            <select id="subWalletSelect" name="wallet_type" class="form-select tm-control fw-bold" required>
                                <option value="jawali" selected>جوالي (Jawali)</option>
                                <option value="onecash">ون كاش (OneCash)</option>
                                <option value="floosak">فلوسك (Floosak)</option>
                                <option value="mobile_money">موبايل موني (Mobile Money)</option>
                                <option value="kuraimi">الكريمي جوال</option>
                            </select>
                        </div>

                        <div class="col-12 col-sm-6 mt-2">
                            <label for="subReferenceInput" class="form-label tm-label mb-1">رقم العملية / الحوالة <span class="text-danger">*</span></label>
                            <input type="text"
                                   id="subReferenceInput"
                                   name="transaction_reference"
                                   class="form-control tm-control tyq-ltr-en"
                                   lang="en"
                                   dir="ltr"
                                   placeholder="مثال: TXN-984512"
                                   required>
                        </div>

                        <div class="col-12 mt-2">
                            <label for="subReceiptFile" class="form-label tm-label mb-1">إرفاق إشعار التحويل <span class="text-danger">*</span></label>
                            <input type="file"
                                   id="subReceiptFile"
                                   name="receipt_image"
                                   class="form-control tm-control"
                                   accept="image/*"
                                   required>
                        </div>

                        <div class="col-12 mt-2">
                            <label for="subNotesInput" class="form-label tm-label mb-1">ملاحظات إضافية (اختياري)</label>
                            <input type="text"
                                   id="subNotesInput"
                                   name="notes"
                                   class="form-control tm-control"
                                   placeholder="أي ملاحظات تخص عملية الدفع...">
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
                        <span>إرسال طلب التفعيل</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>