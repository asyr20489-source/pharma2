<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طباعة سند المرتجع #RT-104 | منصة ترياق</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/pharmacy/invoice-print.css'])
    <style>
        .tyq-ltr-en {
            direction: ltr !important;
            unicode-bidi: isolate;
            font-variant-numeric: tabular-nums;
        }
    </style>
</head>
<body class="tyq-print-body">

    <!-- شريط أدوات الطباعة -->
    <div class="tyq-print-toolbar no-print">
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="tyq-print-btn" id="toggleThermalBtn" title="تبديل بين العرض القياسي والورق الحراري 80mm">
                <i class="bi bi-receipt"></i>
                <span>وضع حراري 80mm</span>
            </button>
            <button type="button" class="tyq-print-btn" onclick="window.close()">
                <i class="bi bi-x-circle"></i>
                <span>إغلاق</span>
            </button>
        </div>

        <button type="button" class="tyq-print-btn primary" onclick="window.print()">
            <i class="bi bi-printer"></i>
            <span>طباعة السند</span>
        </button>
    </div>

    <!-- ورقة سند المرتجع -->
    <div class="tyq-invoice-sheet" id="returnPrintSheet">

        <!-- ترويسة السند -->
        <div class="tyq-inv-header">
            <div class="tyq-inv-brand">
                <div class="tyq-inv-logo-badge">
                    <i class="bi bi-arrow-return-left"></i>
                </div>
                <div>
                    <h1 class="tyq-inv-pharmacy-name">ترياق • صيدلية الشفاء الحديثة</h1>
                    <p class="tyq-inv-pharmacy-meta">صنعاء — شارع الستين • <span class="tyq-ltr-en">Tel: +967-1-450120</span></p>
                </div>
            </div>

            <div class="tyq-inv-doc-badge">
                <span class="tyq-inv-doc-title">سند إرجاع مبيعات</span>
                <strong class="font-monospace tyq-ltr-en">#RT-104</strong>
            </div>
        </div>

        <!-- بيانات المرتجع والفاتورة المرجعية -->
        <div class="tyq-inv-meta-grid">
            <div class="tyq-inv-meta-item">
                <span>الفاتورة المرجعية</span>
                <strong class="font-monospace tyq-ltr-en">#INV-882</strong>
            </div>
            <div class="tyq-inv-meta-item">
                <span>تاريخ ووقت الإرجاع</span>
                <strong class="tyq-ltr-en">07/12/2026 • 04:15 PM</strong>
            </div>
            <div class="tyq-inv-meta-item">
                <span>طريقة التسوية</span>
                <strong>استرداد نقدي</strong>
            </div>
            <div class="tyq-inv-meta-item">
                <span>العميل / المورد</span>
                <strong>أحمد محمد المنصور</strong>
            </div>
            <div class="tyq-inv-meta-item">
                <span>الموظف المسؤول</span>
                <strong>د. عبدالرحمن صالح</strong>
            </div>
            <div class="tyq-inv-meta-item">
                <span>الأثر المخزني</span>
                <strong>إضافة إلى المخزون</strong>
            </div>
        </div>

        <!-- جدول الأصناف المرتجعة -->
        <div class="tyq-inv-table-wrap">
            <table class="table tyq-inv-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-start">الصنف / الدواء</th>
                        <th class="text-center">الكمية</th>
                        <th class="text-center">سعر الوحدة</th>
                        <th class="text-center">الصلاحية</th>
                        <th class="text-center">الإجمالي</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-start">
                            <span class="tyq-inv-drug-name">باراسيتامول</span>
                            <span class="tyq-inv-drug-sub">أقراص • <span class="tyq-ltr-en">500 mg</span></span>
                        </td>
                        <td class="text-center fw-bold">
                            <span class="tyq-ltr-en">10</span>
                        </td>
                        <td class="text-center">
                            <span class="tyq-ltr-en">1,250 ر.ي</span>
                        </td>
                        <td class="text-center">
                            <span class="tyq-ltr-en">2027-11-30</span>
                        </td>
                        <td class="text-center fw-bold">
                            <span class="tyq-ltr-en">12,500 ر.ي</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- السبب والملخص المالي -->
        <div class="tyq-inv-totals-wrap">
            <div class="tyq-inv-notes">
                <div class="fw-bold mb-1" style="color: var(--inv-navy);">سبب الإرجاع والملاحظات:</div>
                <div>خطأ في الجرعة الموصوفة — تم فحص العبوات والتأكد من سلامتها وإعادتها للرف A-02.</div>
                <div class="tyq-inv-credit-box mt-2">
                    <span>حالة التسوية</span>
                    <strong>معتمد ومسوى بالكامل</strong>
                </div>
            </div>

            <div class="tyq-inv-totals-box">
                <div class="tyq-inv-total-row">
                    <span>إجمالي الأصناف المرتجعة</span>
                    <strong class="tyq-ltr-en">12,500 ر.ي</strong>
                </div>
                <div class="tyq-inv-total-row">
                    <span>المبلغ المسترد / المخصوم</span>
                    <strong class="tyq-ltr-en">12,500 ر.ي</strong>
                </div>
                <div class="tyq-inv-total-row">
                    <span>المتبقي للتسوية</span>
                    <strong class="tyq-ltr-en">0 ر.ي</strong>
                </div>
                <div class="tyq-inv-total-final">
                    <span>صافي قيمة المرتجع</span>
                    <strong class="tyq-ltr-en">12,500 <small>ر.ي</small></strong>
                </div>
            </div>
        </div>

        <!-- تذييل السند -->
        <div class="tyq-inv-footer">
            <span>شكراً لتعاملكم مع منصة ترياق الصيدلانية</span>
            <span class="tyq-ltr-en">Printed: 07/12/2026</span>
        </div>

    </div>

    <script>
        document.getElementById('toggleThermalBtn').addEventListener('click', function () {
            document.getElementById('returnPrintSheet').classList.toggle('is-thermal');
        });
    </script>
</body>
</html>