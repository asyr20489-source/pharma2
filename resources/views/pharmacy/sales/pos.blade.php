@extends('layouts.pharmacy')
@section('title', 'نقطة البيع (POS)')
@section('heading', 'نقطة البيع والكاشير السريع')

@push('styles')
    @vite(['resources/css/pharmacy/pos.css'])
@endpush

@section('content')
    <div class="ph-dashboard-page">

        <!-- 1. صف البطاقات الإحصائية الأربع -->
        <section class="row g-3">
            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">مبيعات الوردية</span>
                        <div class="ph-stat-value-row">
                            <strong>١٨٥,٤٠٠ <small>ر.ي</small></strong>
                            <span class="ph-trend-up">٢٤ فاتورة</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon mint">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">النقد في الصندوق</span>
                        <div class="ph-stat-value-row">
                            <strong>٢٢٠,٤٠٠ <small>ر.ي</small></strong>
                            <span class="ph-trend-up">وردية #SH-12</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon teal">
                        <i class="bi bi-safe2"></i>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">مبيعات آجلة اليوم</span>
                        <div class="ph-stat-value-row">
                            <strong>٣٤,٥٠٠ <small>ر.ي</small></strong>
                            <span class="ph-trend-muted">٣ عملاء</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon navy">
                        <i class="bi bi-person-lines-fill"></i>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="ph-surface-card ph-stat-card">
                    <div class="ph-stat-body">
                        <span class="ph-stat-label">مرتجعات اليوم</span>
                        <div class="ph-stat-value-row">
                            <strong>٥,٠٠٠ <small>ر.ي</small></strong>
                            <span class="ph-trend-muted">٢ مرتجع</span>
                        </div>
                    </div>
                    <div class="ph-stat-icon amber">
                        <i class="bi bi-arrow-return-left"></i>
                    </div>
                </article>
            </div>
        </section>

        <!-- 2. منطقة الكاشير: بطاقات الأدوية + فاتورة البيع بجانب بعض -->
        <section class="row g-3 align-items-stretch">

            <!-- يمين: البحث + فلتر التصنيف + بطاقات الأدوية (3 في الصف مع اسكرول) -->
            <div class="col-12 col-lg-7">
                <article class="ph-surface-card h-100 d-flex flex-column">
                    <div class="ph-card-header mb-2">
                        <div class="ph-card-title-group">
                            <span class="ph-mini-badge"><i class="bi bi-capsule"></i></span>
                            <div>
                                <h2>الأدوية المتاحة في المخزون</h2>
                                <p>اضغط على أي بطاقة لإضافتها إلى الفاتورة</p>
                            </div>
                        </div>
                        <span class="ph-period-badge">٩ أصناف</span>
                    </div>

                    <!-- شريط البحث وبجانبه فلتر التصنيف -->
                    <div class="row g-2 mb-3">
                        <div class="col-12 col-sm-7">
                            <div class="ph-pos-search-box">
                                <i class="bi bi-search"></i>
                                <input type="text" id="posDrugSearch" class="form-control ph-pos-input"
                                    placeholder="ابحث بالاسم التجاري أو العلمي أو الباركود...">
                            </div>
                        </div>
                        <div class="col-12 col-sm-5">
                            <select id="posCategoryFilter" class="form-select ph-pos-select" aria-label="تصنيف الدواء">
                                <option value="all" selected>جميع التصنيفات</option>
                                <option value="analgesic">مسكنات وخافضات حرارة</option>
                                <option value="antibiotic">مضادات حيوية</option>
                                <option value="gastro">الجهاز الهضمي</option>
                                <option value="vitamins">فيتامينات ومكملات</option>
                            </select>
                        </div>
                    </div>

                    <!-- حاوية بطاقات الأدوية ذات الاسكرول (3 بطاقات في الصف) -->
                    <div class="ph-pos-cards-scroll">
                        <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-2">

                            <!-- 1 -->
                            <div class="col">
                                <div class="tyq-pos-item-card" role="button" tabindex="0">
                                    <strong class="tyq-pos-item-title">باراسيتامول</strong>
                                    <span class="tyq-pos-item-sci">Paracetamol</span>
                                    <div class="tyq-pos-item-divider">
                                        <div class="tyq-pos-item-specs">
                                            <span class="tyq-pos-drug-form">أقراص</span>
                                            <span class="tyq-pos-drug-strength">٥٠٠ ملغ</span>
                                        </div>
                                        <div class="tyq-pos-item-footer">
                                            <span class="tyq-pos-item-shelf">رف A1</span>
                                            <span class="tyq-pos-item-price">١,٢٠٠ ر.ي</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 2 -->
                            <div class="col">
                                <div class="tyq-pos-item-card" role="button" tabindex="0">
                                    <strong class="tyq-pos-item-title">أوجمنتين</strong>
                                    <span class="tyq-pos-item-sci">Amoxicillin + Clavulanic</span>
                                    <div class="tyq-pos-item-divider">
                                        <div class="tyq-pos-item-specs">
                                            <span class="tyq-pos-drug-form">أقراص مغلفة</span>
                                            <span class="tyq-pos-drug-strength">١ جم</span>
                                        </div>
                                        <div class="tyq-pos-item-footer">
                                            <span class="tyq-pos-item-shelf">رف B2</span>
                                            <span class="tyq-pos-item-price">٦,٥٠٠ ر.ي</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 3 -->
                            <div class="col">
                                <div class="tyq-pos-item-card" role="button" tabindex="0">
                                    <strong class="tyq-pos-item-title">أوميبرازول</strong>
                                    <span class="tyq-pos-item-sci">Omeprazole</span>
                                    <div class="tyq-pos-item-divider">
                                        <div class="tyq-pos-item-specs">
                                            <span class="tyq-pos-drug-form">كبسولات</span>
                                            <span class="tyq-pos-drug-strength">٢٠ ملغ</span>
                                        </div>
                                        <div class="tyq-pos-item-footer">
                                            <span class="tyq-pos-item-shelf">رف C1</span>
                                            <span class="tyq-pos-item-price">٣,٨٠٠ ر.ي</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 4 -->
                            <div class="col">
                                <div class="tyq-pos-item-card" role="button" tabindex="0">
                                    <strong class="tyq-pos-item-title">إيبوبروفين</strong>
                                    <span class="tyq-pos-item-sci">Ibuprofen</span>
                                    <div class="tyq-pos-item-divider">
                                        <div class="tyq-pos-item-specs">
                                            <span class="tyq-pos-drug-form">أقراص</span>
                                            <span class="tyq-pos-drug-strength">٤٠٠ ملغ</span>
                                        </div>
                                        <div class="tyq-pos-item-footer">
                                            <span class="tyq-pos-item-shelf">رف A2</span>
                                            <span class="tyq-pos-item-price">١,٥٠٠ ر.ي</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 5 -->
                            <div class="col">
                                <div class="tyq-pos-item-card" role="button" tabindex="0">
                                    <strong class="tyq-pos-item-title">فيتامين C</strong>
                                    <span class="tyq-pos-item-sci">Ascorbic Acid</span>
                                    <div class="tyq-pos-item-divider">
                                        <div class="tyq-pos-item-specs">
                                            <span class="tyq-pos-drug-form">أقراص فوارة</span>
                                            <span class="tyq-pos-drug-strength">١٠٠٠ ملغ</span>
                                        </div>
                                        <div class="tyq-pos-item-footer">
                                            <span class="tyq-pos-item-shelf">رف D4</span>
                                            <span class="tyq-pos-item-price">٢,٤٠٠ ر.ي</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 6 -->
                            <div class="col">
                                <div class="tyq-pos-item-card" role="button" tabindex="0">
                                    <strong class="tyq-pos-item-title">سيتريزين</strong>
                                    <span class="tyq-pos-item-sci">Cetirizine</span>
                                    <div class="tyq-pos-item-divider">
                                        <div class="tyq-pos-item-specs">
                                            <span class="tyq-pos-drug-form">أقراص</span>
                                            <span class="tyq-pos-drug-strength">١٠ ملغ</span>
                                        </div>
                                        <div class="tyq-pos-item-footer">
                                            <span class="tyq-pos-item-shelf">رف B4</span>
                                            <span class="tyq-pos-item-price">١,٨٠٠ ر.ي</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 7 -->
                            <div class="col">
                                <div class="tyq-pos-item-card" role="button" tabindex="0">
                                    <strong class="tyq-pos-item-title">أموكسيسيلين</strong>
                                    <span class="tyq-pos-item-sci">Amoxicillin</span>
                                    <div class="tyq-pos-item-divider">
                                        <div class="tyq-pos-item-specs">
                                            <span class="tyq-pos-drug-form">شراب</span>
                                            <span class="tyq-pos-drug-strength">٢٥٠ ملغ</span>
                                        </div>
                                        <div class="tyq-pos-item-footer">
                                            <span class="tyq-pos-item-shelf">رف B1</span>
                                            <span class="tyq-pos-item-price">٢,٢٠٠ ر.ي</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 8 -->
                            <div class="col">
                                <div class="tyq-pos-item-card" role="button" tabindex="0">
                                    <strong class="tyq-pos-item-title">فولتارين</strong>
                                    <span class="tyq-pos-item-sci">Diclofenac Sodium</span>
                                    <div class="tyq-pos-item-divider">
                                        <div class="tyq-pos-item-specs">
                                            <span class="tyq-pos-drug-form">أمبولات</span>
                                            <span class="tyq-pos-drug-strength">٧٥ ملغ</span>
                                        </div>
                                        <div class="tyq-pos-item-footer">
                                            <span class="tyq-pos-item-shelf">رف A4</span>
                                            <span class="tyq-pos-item-price">٤,١٠٠ ر.ي</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 9 -->
                            <div class="col">
                                <div class="tyq-pos-item-card" role="button" tabindex="0">
                                    <strong class="tyq-pos-item-title">ميتفورمين</strong>
                                    <span class="tyq-pos-item-sci">Metformin</span>
                                    <div class="tyq-pos-item-divider">
                                        <div class="tyq-pos-item-specs">
                                            <span class="tyq-pos-drug-form">أقراص</span>
                                            <span class="tyq-pos-drug-strength">٨٥٠ ملغ</span>
                                        </div>
                                        <div class="tyq-pos-item-footer">
                                            <span class="tyq-pos-item-shelf">رف C3</span>
                                            <span class="tyq-pos-item-price">٢,٩٠٠ ر.ي</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </article>
            </div>

            <!-- يسار: فاتورة البيع الحالية -->
            <div class="col-12 col-lg-5">
                <article class="ph-surface-card h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="ph-card-header mb-2">
                            <div class="ph-card-title-group">
                                <span class="ph-mini-badge"><i class="bi bi-cart3"></i></span>
                                <div>
                                    <h2>فاتورة البيع الحالية</h2>
                                    <p>إدارة الأصناف والكميات والخصم وطريقة الدفع</p>
                                </div>
                            </div>
                        </div>

                        <!-- جدول بنود الفاتورة: الدواء (الاسم + تحته الشكل وبجانبه التركيز) | الكمية | السعر | الإجمالي | حذف -->
                        <div class="tyq-pos-invoice-table-wrap mb-3">
                            <table class="table ph-activity-table tyq-pos-invoice-table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>الدواء</th>
                                        <th class="text-center">الكمية</th>
                                        <th class="text-nowrap">السعر</th>
                                        <th class="text-nowrap">الإجمالي</th>
                                        <th class="text-center">حذف</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- صنف 1 -->
                                    <tr>
                                        <td>
                                            <span class="tyq-pos-inv-drug-name">باراسيتامول</span>
                                            <div class="tyq-pos-inv-sub">
                                                <span class="tyq-pos-inv-form">أقراص</span>
                                                <span class="tyq-pos-inv-strength">٥٠٠ ملغ</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="ph-qty-stepper">
                                                <button type="button" class="ph-step-btn" title="زيادة"><i
                                                        class="bi bi-plus"></i></button>
                                                <span class="ph-step-val">٢</span>
                                                <button type="button" class="ph-step-btn" title="إنقاص"><i
                                                        class="bi bi-dash"></i></button>
                                            </div>
                                        </td>
                                        <td class="text-nowrap">١,٢٠٠</td>
                                        <td class="text-nowrap fw-bold">٢,٤٠٠</td>
                                        <td class="text-center">
                                            <button type="button" class="ph-pos-remove-btn" title="حذف"><i
                                                    class="bi bi-trash3"></i></button>
                                        </td>
                                    </tr>

                                    <!-- صنف 2 -->
                                    <tr>
                                        <td>
                                            <span class="tyq-pos-inv-drug-name">أوجمنتين</span>
                                            <div class="tyq-pos-inv-sub">
                                                <span class="tyq-pos-inv-form">أقراص مغلفة</span>
                                                <span class="tyq-pos-inv-strength">١ جم</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="ph-qty-stepper">
                                                <button type="button" class="ph-step-btn" title="زيادة"><i
                                                        class="bi bi-plus"></i></button>
                                                <span class="ph-step-val">١</span>
                                                <button type="button" class="ph-step-btn" title="إنقاص"><i
                                                        class="bi bi-dash"></i></button>
                                            </div>
                                        </td>
                                        <td class="text-nowrap">٦,٥٠٠</td>
                                        <td class="text-nowrap fw-bold">٦,٥٠٠</td>
                                        <td class="text-center">
                                            <button type="button" class="ph-pos-remove-btn" title="حذف"><i
                                                    class="bi bi-trash3"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>


                <!-- الخصم والإجمالي واختيار طريقة الدفع -->
<div class="ph-pos-summary-box">
    <div class="row g-2 mb-1">
        <div class="col-6">
            <label for="posInvoiceDiscount" class="form-label ph-pos-label mb-1">إضافة خصم
                (ر.ي)</label>
            <input type="number" id="posInvoiceDiscount"
                class="form-control form-control-sm ph-pos-input" value="200" min="0">
        </div>
        <div class="col-6">
            <label for="posPaymentMethod" class="form-label ph-pos-label mb-1">طريقة الدفع</label>
            <select id="posPaymentMethod" class="form-select form-select-sm ph-pos-select">
                <option value="cash">دفع نقدي</option>
                <option value="credit" selected>دفع آجل</option>
                <option value="wallet">محفظة إلكترونية</option>
            </select>
        </div>
    </div>

    <!-- حقول الدفع الآجل: تظهر بوضوح عند اختيار "دفع آجل" -->
    <div id="posCreditSection" class="ph-pos-credit-box mt-1">
        <div class="row g-2">
            <div class="col-12 col-sm-6">
                <label for="posCustomerSearch" class="form-label ph-pos-label mb-1">اسم العميل</label>
                <div class="tyq-pos-combobox" id="posCustomerCombobox">
                    <div class="tyq-pos-combobox-input-wrap">
                        <i class="bi bi-search tyq-pos-combobox-icon"></i>
                        <input type="text"
                               id="posCustomerSearch"
                               class="form-control form-control-sm ph-pos-input tyq-pos-combobox-input"
                               value="سارة أحمد"
                               placeholder="ابحث بالاسم أو الجوال..."
                               autocomplete="off"
                               role="combobox"
                               aria-expanded="false"
                               aria-autocomplete="list"
                               aria-controls="posCustomerDropdown">
                        <button type="button"
                                id="posCustomerToggleBtn"
                                class="tyq-pos-combobox-toggle"
                                aria-label="عرض قائمة العملاء"
                                tabindex="-1">
                            <i class="bi bi-chevron-down"></i>
                        </button>
                    </div>

                    <!-- القيمة الفعلية المرسلة مع الفاتورة -->
                    <input type="hidden" id="posCustomerId" name="customer_id" value="1">

                    <!-- القائمة المنسدلة للنتائج -->
                    <ul id="posCustomerDropdown" class="tyq-pos-combobox-menu d-none" role="listbox">
                        <li class="tyq-pos-combobox-option is-selected"
                            role="option"
                            data-id="1"
                            data-name="سارة أحمد"
                            data-phone="771234567">
                            <span class="tyq-pos-option-name">سارة أحمد</span>
                            <small class="tyq-pos-option-meta">٧٧١٢٣٤٥٦٧</small>
                        </li>
                        <li class="tyq-pos-combobox-option"
                            role="option"
                            data-id="2"
                            data-name="محمد علي صالح"
                            data-phone="734567890">
                            <span class="tyq-pos-option-name">محمد علي صالح</span>
                            <small class="tyq-pos-option-meta">٧٣٤٥٦٧٨٩٠</small>
                        </li>
                        <li class="tyq-pos-combobox-option"
                            role="option"
                            data-id="3"
                            data-name="فاطمة عبدالله"
                            data-phone="779876543">
                            <span class="tyq-pos-option-name">فاطمة عبدالله</span>
                            <small class="tyq-pos-option-meta">٧٧٩٨٧٦٥٤٣</small>
                        </li>
                        <li class="tyq-pos-combobox-option"
                            role="option"
                            data-id="4"
                            data-name="أحمد حسن الحمادي"
                            data-phone="712345678">
                            <span class="tyq-pos-option-name">أحمد حسن الحمادي</span>
                            <small class="tyq-pos-option-meta">٧١٢٣٤٥٦٧٨</small>
                        </li>
                        <li class="tyq-pos-combobox-option"
                            role="option"
                            data-id="5"
                            data-name="نادية يحيى"
                            data-phone="780112233">
                            <span class="tyq-pos-option-name">نادية يحيى</span>
                            <small class="tyq-pos-option-meta">٧٨٠١١٢٢٣٣</small>
                        </li>
                        <li id="posCustomerEmpty" class="tyq-pos-combobox-empty d-none">
                            لا يوجد عميل مطابق للبحث
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-12 col-sm-6">
                <label for="posPaidAmount" class="form-label ph-pos-label mb-1">المبلغ المدفوع
                    (ر.ي)</label>
                <input type="number" id="posPaidAmount"
                    class="form-control form-control-sm ph-pos-input" value="3700" min="0">
            </div>
        </div>
        <div class="ph-pos-credit-note mt-2">
            <span>المبلغ المتبقي على العميل:</span>
            <strong id="posRemainingAmount">٥,٠٠٠ ر.ي</strong>
        </div>
    </div>

    <!-- الإجمالي قبل الخصم والسعر بعد الخصم -->
    <div class="ph-pos-summary-row mt-2">
        <span>الإجمالي قبل الخصم</span>
        <strong id="posTotalBeforeDiscount">٨,٩٠٠ ر.ي</strong>
    </div>

    <div class="ph-pos-summary-total">
        <span>السعر بعد الخصم</span>
        <strong id="posTotalAfterDiscount">٨,٧٠٠ <small>ر.ي</small></strong>
    </div>

    <div class="d-flex gap-2 mt-2">
        <button type="button" class="ph-action-tile primary flex-grow-1 justify-content-center py-2">
            <i class="bi bi-printer"></i>
            <span>إتمام وطباعة الفاتورة</span>
        </button>
        <button type="button" class="ph-action-tile justify-content-center py-2 text-danger">
            <i class="bi bi-x-circle text-danger"></i>
            <span>إفراغ</span>
        </button>
    </div>
</div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const paymentSelect = document.getElementById('posPaymentMethod');
            const creditSection = document.getElementById('posCreditSection');
            const discountInput = document.getElementById('posInvoiceDiscount');
            const paidInput = document.getElementById('posPaidAmount');
            const remainingEl = document.getElementById('posRemainingAmount');
            const afterDiscountEl = document.getElementById('posTotalAfterDiscount');

            const subtotal = 8900;

            function formatArNumber(num) {
                return Math.max(0, Math.round(num)).toLocaleString('ar-YE');
            }

            function recalculatePos() {
                const discount = Math.max(0, parseFloat(discountInput?.value || 0));
                const netTotal = Math.max(0, subtotal - discount);

                if (afterDiscountEl) {
                    afterDiscountEl.innerHTML = `${formatArNumber(netTotal)} <small>ر.ي</small>`;
                }

                const isCredit = paymentSelect?.value === 'credit';
                if (creditSection) {
                    creditSection.classList.toggle('d-none', !isCredit);
                }

                if (isCredit && remainingEl) {
                    const paid = Math.max(0, parseFloat(paidInput?.value || 0));
                    const remaining = Math.max(0, netTotal - paid);
                    remainingEl.textContent = `${formatArNumber(remaining)} ر.ي`;
                }
            }

            paymentSelect?.addEventListener('change', recalculatePos);
            discountInput?.addEventListener('input', recalculatePos);
            paidInput?.addEventListener('input', recalculatePos);
            recalculatePos();
        });

        // البحث والفلتره في حقل العميل الاجل
        const combobox = document.getElementById('posCustomerCombobox');
const searchInput = document.getElementById('posCustomerSearch');
const hiddenIdInput = document.getElementById('posCustomerId');
const dropdown = document.getElementById('posCustomerDropdown');
const toggleBtn = document.getElementById('posCustomerToggleBtn');
const emptyItem = document.getElementById('posCustomerEmpty');
const options = dropdown ? Array.from(dropdown.querySelectorAll('.tyq-pos-combobox-option')) : [];

function normalizeArabicDigits(str) {
    return (str || '')
        .toLowerCase()
        .replace(/[٠-٩]/g, d => String(d.charCodeAt(0) - 1632))
        .trim();
}

function openCustomerMenu() {
    if (!dropdown || !searchInput) return;
    dropdown.classList.remove('d-none');
    searchInput.setAttribute('aria-expanded', 'true');
    filterCustomerOptions(searchInput.value, true);
}

function closeCustomerMenu() {
    if (!dropdown || !searchInput) return;
    dropdown.classList.add('d-none');
    searchInput.setAttribute('aria-expanded', 'false');
}

function filterCustomerOptions(query, showAllWhenExact = false) {
    const q = normalizeArabicDigits(query);
    let visibleCount = 0;

    options.forEach(opt => {
        const name = normalizeArabicDigits(opt.dataset.name);
        const phone = normalizeArabicDigits(opt.dataset.phone);
        const matches = !q || (showAllWhenExact && q === name) || name.includes(q) || phone.includes(q);
        opt.classList.toggle('d-none', !matches);
        if (matches) visibleCount++;
    });

    if (emptyItem) {
        emptyItem.classList.toggle('d-none', visibleCount > 0);
    }
}

function selectCustomerOption(opt) {
    if (!opt || !searchInput || !hiddenIdInput) return;
    options.forEach(item => item.classList.remove('is-selected'));
    opt.classList.add('is-selected');
    searchInput.value = opt.dataset.name || '';
    hiddenIdInput.value = opt.dataset.id || '';
    closeCustomerMenu();
}

searchInput?.addEventListener('focus', openCustomerMenu);
searchInput?.addEventListener('input', () => {
    if (hiddenIdInput) hiddenIdInput.value = '';
    openCustomerMenu();
    filterCustomerOptions(searchInput.value, false);
});

toggleBtn?.addEventListener('click', (e) => {
    e.preventDefault();
    if (dropdown?.classList.contains('d-none')) {
        searchInput?.focus();
        openCustomerMenu();
    } else {
        closeCustomerMenu();
    }
});

options.forEach(opt => {
    opt.addEventListener('click', () => selectCustomerOption(opt));
});

document.addEventListener('click', (e) => {
    if (combobox && !combobox.contains(e.target)) {
        closeCustomerMenu();
    }
});
    </script>
@endsection
