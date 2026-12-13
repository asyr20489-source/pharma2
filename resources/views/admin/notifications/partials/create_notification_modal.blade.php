<!-- نافذة إنشاء وبث إشعار جديد (#createNotificationModal) -->
<div class="modal fade" id="createNotificationModal" tabindex="-1" aria-labelledby="createNotificationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tr-modal shadow rounded-4 overflow-hidden">

            <div class="modal-header tr-divider px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 bg-success bg-opacity-10 text-success p-2 d-inline-flex">
                        <i class="bi bi-broadcast fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title tr-text-main fw-bolder mb-0" id="createNotificationModalLabel">إنشاء وبث إشعار أو تعميم جديد</h5>
                        <small class="tr-text-muted">جدول Notifications — إرسال فوري إلى المستهدفين</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <form action="#" method="POST">
                @csrf
                <div class="modal-body p-4">

                    <!-- 1. الفئة المستهدفة (target_audience) -->
                    <div class="mb-3">
                        <label class="form-label tr-text-main fw-bold small d-block mb-2">
                            الفئة المستهدفة (target_audience) <span class="text-danger">*</span>
                        </label>
                        <div class="row g-2" role="group" aria-label="اختيار الفئة المستهدفة">
                            <div class="col-6 col-md-3">
                                <input type="radio" class="btn-check" name="target_audience" id="audience_all" value="all" checked>
                                <label class="btn btn-outline-success rounded-pill w-100 py-2 fw-bold small d-inline-flex align-items-center justify-content-center gap-1" for="audience_all">
                                    <i class="bi bi-globe2"></i>
                                    <span>الجميع</span>
                                </label>
                            </div>
                            <div class="col-6 col-md-3">
                                <input type="radio" class="btn-check" name="target_audience" id="audience_pharmacies" value="pharmacies">
                                <label class="btn btn-outline-success rounded-pill w-100 py-2 fw-bold small d-inline-flex align-items-center justify-content-center gap-1" for="audience_pharmacies">
                                    <i class="bi bi-shop"></i>
                                    <span>الصيدليات</span>
                                </label>
                            </div>
                            <div class="col-6 col-md-3">
                                <input type="radio" class="btn-check" name="target_audience" id="audience_patients" value="patients">
                                <label class="btn btn-outline-success rounded-pill w-100 py-2 fw-bold small d-inline-flex align-items-center justify-content-center gap-1" for="audience_patients">
                                    <i class="bi bi-person-heart"></i>
                                    <span>المرضى</span>
                                </label>
                            </div>
                            <div class="col-6 col-md-3">
                                <input type="radio" class="btn-check" name="target_audience" id="audience_specific" value="specific_user">
                                <label class="btn btn-outline-success rounded-pill w-100 py-2 fw-bold small d-inline-flex align-items-center justify-content-center gap-1" for="audience_specific">
                                    <i class="bi bi-person-check-fill"></i>
                                    <span>مستخدم محدد</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- 2. صندوق تحديد المستخدم/الصيدلية (يظهر تلقائياً عند الضغط على "مستخدم محدد") -->
                    <div class="tr-specific-user-box tr-pharma-inner-box rounded-3 p-3 mb-3 border border-success border-opacity-25">
                        <label for="target_user_id" class="form-label text-success fw-bold small mb-2">
                            <i class="bi bi-person-bounding-box ms-1"></i>حدد من هو المستخدم أو الصيدلية المستهدفة <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text tr-field-addon border-end-0 rounded-start-3">
                                <i class="bi bi-search text-success"></i>
                            </span>
                            <select id="target_user_id" name="target_user_id" class="form-select tr-field border-start-0 rounded-end-3">
                                <option value="" selected disabled>اختر الصيدلية أو المستخدم من القائمة...</option>
                                <optgroup label="الصيدليات المعتمدة">
                                    <option value="101">صيدلية الشفاء الحديثة — صنعاء (#PH-101)</option>
                                    <option value="102">صيدلية النور الطبية — عدن (#PH-102)</option>
                                    <option value="103">صيدلية الساحل التخصصية — عدن (#PH-103)</option>
                                    <option value="104">صيدلية بلقيس المركزية — تعز (#PH-104)</option>
                                </optgroup>
                                <optgroup label="حسابات المرضى والمستخدمين">
                                    <option value="501">أحمد عبدالله المقطري — مريض (#USR-501)</option>
                                    <option value="502">خالد عبدالله الحميري — مريض (#USR-502)</option>
                                    <option value="503">أمل سعيد المقطري — مريض (#USR-503)</option>
                                </optgroup>
                            </select>
                        </div>
                    </div>

                    <!-- 3. نوع الإشعار وعنوانه -->
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-5">
                            <label for="notification_type" class="form-label tr-text-main fw-bold small">
                                نوع الإشعار (type) <span class="text-danger">*</span>
                            </label>
                            <select id="notification_type" name="type" class="form-select tr-field rounded-3 fw-semibold" required>
                                <option value="announcement" selected>📢 تعميم إداري (Announcement)</option>
                                <option value="alert">⚠️ تنبيه هام وعاجل (Alert)</option>
                                <option value="promo">✨ عرض / تحديث ميزة (Promo)</option>
                                <option value="maintenance">🛠️ صيانة النظام (Maintenance)</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-7">
                            <label for="notification_title" class="form-label tr-text-main fw-bold small">
                                عنوان الإشعار (title) <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="notification_title"
                                   name="title"
                                   class="form-control tr-field rounded-3"
                                   placeholder="مثال: تحديث قائمة الأسعار الدوائية المعتمدة"
                                   maxlength="100"
                                   required>
                        </div>
                    </div>

                    <!-- 4. نص الرسالة -->
                    <div class="mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <label for="notification_message" class="form-label tr-text-main fw-bold small mb-0">
                                نص الإشعار / التعميم (message) <span class="text-danger">*</span>
                            </label>
                            <span class="tr-text-muted small font-monospace">350 حرفاً كحد أقصى</span>
                        </div>
                        <textarea id="notification_message"
                                  name="message"
                                  rows="3"
                                  maxlength="350"
                                  class="form-control tr-field rounded-3"
                                  placeholder="اكتب محتوى الرسالة بوضوح ليصل إلى المستلمين في التطبيق ولوحة التحكم..."
                                  required></textarea>
                    </div>

                    <!-- 5. معاينة حية مصغّرة -->
                    <div class="mb-0">
                        <span class="tr-text-muted small fw-bold d-block mb-2">
                            <i class="bi bi-phone text-success ms-1"></i>معاينة شكل الإشعار لدى المستلم:
                        </span>
                        <div class="tr-pharma-inner-box rounded-4 p-3">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="rounded-2 bg-success text-white d-inline-flex align-items-center justify-content-center p-1">
                                        <i class="bi bi-capsule-pill small"></i>
                                    </span>
                                    <span class="tr-text-main fw-bolder small">منصة ترياق • TERYAQ</span>
                                </div>
                                <span class="tr-text-muted small">الآن</span>
                            </div>
                            <p class="tr-text-muted small mb-0">
                                سيظهر عنوان الإشعار ونصه هنا مباشرة على شاشة هاتف المستلم ولوحة التحكم الخاصة به.
                            </p>
                        </div>
                    </div>

                </div>

                <div class="modal-footer tr-divider px-4 py-3 d-flex align-items-center justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">
                        إلغاء
                    </button>
                    <button type="submit" class="btn tr-btn-teal rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-broadcast"></i>
                        <span>بث الإشعار الآن</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>