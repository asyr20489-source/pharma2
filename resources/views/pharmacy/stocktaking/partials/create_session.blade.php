<!-- نافذة منبثقة منفصلة: بدء جلسة جرد جديدة (#createStocktakingSessionModal) -->
<div class="modal fade" id="createStocktakingSessionModal" tabindex="-1" aria-labelledby="createStocktakingSessionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered tm-modal-dialog">
        <div class="modal-content tm-modal border-0 rounded-4 overflow-hidden">

            <div class="modal-header tm-divider px-4 py-2 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="ph-mini-badge"><i class="bi bi-clipboard2-plus"></i></span>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="createStocktakingSessionModalLabel" style="font-size: 0.95rem;">
                            بدء جلسة جرد مخزني جديدة
                        </h5>
                        <small class="tm-hint mt-0">تحديد نطاق الجرد وتاريخه لمطابقة الأرصدة الفعلية مع النظام</small>
                    </div>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST" class="d-flex flex-column tm-modal-form">
                @csrf
                <div class="modal-body px-4 py-3 tm-modal-body">
                    <div class="row g-2">
                        <div class="col-12">
                            <label for="stocktakingTitle" class="form-label tm-label mb-1">
                                عنوان جلسة الجرد <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="stocktakingTitle"
                                   name="title"
                                   class="form-control tm-control"
                                   placeholder="مثال: جرد نهاية شهر ديسمبر ٢٠٢٦"
                                   required>
                        </div>

                        <div class="col-12 col-md-6 mt-2">
                            <label for="stocktakingScope" class="form-label tm-label mb-1">
                                نطاق الجرد <span class="text-danger">*</span>
                            </label>
                            <select id="stocktakingScope" name="scope" class="form-select tm-control" required>
                                <option value="all" selected>جرد شامل لجميع الأدوية</option>
                                <option value="category">جرد حسب صنف محدد</option>
                                <option value="medicine">جرد حسب دواء محدد</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6 mt-2">
                            <label for="stocktakingDate" class="form-label tm-label mb-1">
                                تاريخ الجرد <span class="text-danger">*</span>
                            </label>
                            <input type="date"
                                   id="stocktakingDate"
                                   name="inventory_date"
                                   class="form-control tm-control"
                                   value="2026-12-04"
                                   required>
                        </div>

                        <!-- يظهر فقط عند اختيار: جرد حسب صنف محدد -->
                        <div id="stocktakingCategoryWrap" class="col-12 mt-2 d-none">
                            <label for="stocktakingCategoryInput" class="form-label tm-label mb-1">
                                اختر الصنف الدوائي <span class="text-danger">*</span>
                            </label>
                            <div class="tm-searchable-wrap">
                                <i class="bi bi-search tm-search-icon"></i>
                                <input type="text"
                                       id="stocktakingCategoryInput"
                                       name="category_name"
                                       list="stocktakingCategoriesList"
                                       class="form-control tm-control tm-searchable-input"
                                       placeholder="ابحث واختر الصنف الدوائي..."
                                       autocomplete="off">
                                <datalist id="stocktakingCategoriesList">
                                    <option value="مسكنات وخافضات حرارة">
                                    <option value="مضادات حيوية">
                                    <option value="أدوية الجهاز الهضمي">
                                    <option value="فيتامينات ومكملات">
                                    <option value="أدوية القلب وضغط الدم">
                                </datalist>
                            </div>
                            <small class="tm-hint">اكتب اسم الصنف للبحث الفوري ثم اختره من القائمة.</small>
                        </div>

                        <!-- يظهر فقط عند اختيار: جرد حسب دواء محدد -->
                        <div id="stocktakingMedicineWrap" class="col-12 mt-2 d-none">
                            <label for="stocktakingMedicineInput" class="form-label tm-label mb-1">
                                اختر الدواء <span class="text-danger">*</span>
                            </label>
                            <div class="tm-searchable-wrap">
                                <i class="bi bi-upc-scan tm-search-icon"></i>
                                <input type="text"
                                       id="stocktakingMedicineInput"
                                       name="medicine_name"
                                       list="stocktakingMedicinesList"
                                       class="form-control tm-control tm-searchable-input"
                                       placeholder="ابحث باسم الدواء أو المادة الفعالة أو الباركود..."
                                       autocomplete="off">
                                <datalist id="stocktakingMedicinesList">
                                    <option value="باراسيتامول ٥٠٠ ملغ — أقراص (Paracetamol)">
                                    <option value="أوجمنتين ١ جم — أقراص مغلفة (Amoxicillin + Clavulanic Acid)">
                                    <option value="أوميبرازول ٢٠ ملغ — كبسولات (Omeprazole)">
                                    <option value="إيبوبروفين ٤٠٠ ملغ — أقراص (Ibuprofen)">
                                    <option value="فيتامين C ١٠٠٠ ملغ — أقراص فوارة (Ascorbic Acid)">
                                </datalist>
                            </div>
                            <small class="tm-hint">ابحث عن الدواء بالاسم أو المادة الفعالة أو الباركود واختره.</small>
                        </div>

                        <div class="col-12 mt-2">
                            <label for="stocktakingNotes" class="form-label tm-label mb-1">ملاحظات الجلسة</label>
                            <textarea id="stocktakingNotes"
                                      name="notes"
                                      rows="2"
                                      class="form-control tm-control"
                                      placeholder="ملاحظات أو تعليمات لفريق الصيدلية..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer tm-divider px-4 py-2 border-top d-flex justify-content-end gap-2">
                    <button type="button" class="tm-btn" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i>
                        <span>إلغاء</span>
                    </button>
                    <button type="submit" class="tm-btn primary">
                        <i class="bi bi-play-circle"></i>
                        <span>بدء الجلسة</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const scopeSelect = document.getElementById('stocktakingScope');
        const categoryWrap = document.getElementById('stocktakingCategoryWrap');
        const medicineWrap = document.getElementById('stocktakingMedicineWrap');
        const categoryInput = document.getElementById('stocktakingCategoryInput');
        const medicineInput = document.getElementById('stocktakingMedicineInput');

        function toggleStocktakingScopeFields() {
            const scope = scopeSelect ? scopeSelect.value : 'all';

            const isCategory = scope === 'category';
            const isMedicine = scope === 'medicine';

            categoryWrap?.classList.toggle('d-none', !isCategory);
            medicineWrap?.classList.toggle('d-none', !isMedicine);

            if (categoryInput) {
                categoryInput.required = isCategory;
                if (!isCategory) categoryInput.value = '';
            }

            if (medicineInput) {
                medicineInput.required = isMedicine;
                if (!isMedicine) medicineInput.value = '';
            }
        }

        scopeSelect?.addEventListener('change', toggleStocktakingScopeFields);
        toggleStocktakingScopeFields();
    });
</script>