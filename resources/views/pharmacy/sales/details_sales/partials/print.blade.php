<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طباعة فاتورة مبيعات - {{ $invoice_code ?? '#INV-1042' }}</title>

    <!-- Bootstrap 5 RTL & Icons & Cairo Font -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/pharmacy/invoice-print.css'])
</head>
<body class="tyq-print-body">

    <!-- شريط التحكم العلوي (يختفي تلقائياً عند الطباعة) -->
    <div class="tyq-print-toolbar no-print">
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="tyq-print-btn primary" onclick="window.print()">
                <i class="bi bi-printer"></i>
                <span>طباعة الفاتورة</span>
            </button>
            <button type="button" class="tyq-print-btn" onclick="toggleReceiptMode()">
                <i class="bi bi-receipt"></i>
                <span id="printModeLabel">تبديل إلى مقاس كاشير 80mm</span>
            </button>
        </div>
        <a href="{{ route('pharmacy.sales.details_sales.invoices') }}" class="tyq-print-btn">
            <i class="bi bi-arrow-right"></i>
            <span>رجوع</span>
        </a>
    </div>

    <!-- ورقة الفاتورة -->
    <main id="invoiceSheet" class="tyq-invoice-sheet">

        <!-- ترويسة الصيدلية -->
        <header class="tyq-inv-header">
            <div class="tyq-inv-brand">
                <div class="tyq-inv-logo-badge">
                    <i class="bi bi-capsule-pill"></i>
                </div>
                <div>
                    <h1 class="tyq-inv-pharmacy-name">{{ $pharmacy_name ?? 'صيدلية الشفاء الحديثة' }}</h1>
                    <p class="tyq-inv-pharmacy-meta">
                        {{ $pharmacy_address ?? 'صنعاء - شارع الستين' }} • هاتف: <span dir="ltr">{{ $pharmacy_phone ?? '01-234567' }}</span>
                    </p>
                </div>
            </div>

            <div class="tyq-inv-doc-badge">
                <span class="tyq-inv-doc-title">فاتورة مبيعات</span>
                <strong class="font-monospace" dir="ltr">{{ $invoice_code ?? '#INV-1042' }}</strong>
            </div>
        </header>

        <!-- بيانات الفاتورة والعميل -->
        <section class="tyq-inv-meta-grid">
            <div class="tyq-inv-meta-item">
                <span>التاريخ والوقت:</span>
                <strong dir="ltr">{{ $invoice_date ?? '07/12/2026' }} • {{ $invoice_time ?? '02:15 PM' }}</strong>
            </div>
            <div class="tyq-inv-meta-item">
                <span>اسم العميل:</span>
                <strong>{{ $customer_name ?? 'سارة أحمد' }}</strong>
            </div>
            <div class="tyq-inv-meta-item">
                <span>طريقة الدفع:</span>
                <strong>{{ $payment_method_label ?? 'دفع آجل' }}</strong>
            </div>
            <div class="tyq-inv-meta-item">
                <span>الكاشير / الصيدلي:</span>
                <strong>{{ $cashier_name ?? 'د. عبدالرحمن صالح' }}</strong>
            </div>
        </section>

        <!-- جدول الأصناف -->
        <section class="tyq-inv-table-wrap">
            <table class="table tyq-inv-table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 36px;">#</th>
                        <th>الدواء</th>
                        <th class="text-center">الكمية</th>
                        <th class="text-nowrap">السعر</th>
                        <th class="text-nowrap text-end">الإجمالي</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-muted">1</td>
                        <td>
                            <strong class="tyq-inv-drug-name">باراسيتامول</strong>
                            <small class="tyq-inv-drug-sub">أقراص • <span dir="ltr">500 mg</span></small>
                        </td>
                        <td class="text-center fw-bold">2</td>
                        <td class="text-nowrap">1,200 ر.ي</td>
                        <td class="text-nowrap text-end fw-bold">2,400 ر.ي</td>
                    </tr>
                    <tr>
                        <td class="text-muted">2</td>
                        <td>
                            <strong class="tyq-inv-drug-name">أوجمنتين</strong>
                            <small class="tyq-inv-drug-sub">أقراص مغلفة • <span dir="ltr">1 g</span></small>
                        </td>
                        <td class="text-center fw-bold">1</td>
                        <td class="text-nowrap">6,500 ر.ي</td>
                        <td class="text-nowrap text-end fw-bold">6,500 ر.ي</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <!-- ملخص الحساب -->
        <section class="tyq-inv-totals-wrap">
            <div class="tyq-inv-notes">
                <p class="mb-1 fw-bold">ملاحظات الصرف والاسترجاع:</p>
                <ul class="mb-0 ps-3">
                    <li>يرجى مراجعة الأدوية والكميات قبل مغادرة الصيدلية.</li>
                    <li>لا تُسترجع أدوية الثلاجة أو العبوات المفتوحة حفاظاً على السلامة.</li>
                </ul>
            </div>

            <div class="tyq-inv-totals-box">
                <div class="tyq-inv-total-row">
                    <span>الإجمالي قبل الخصم</span>
                    <strong>{{ $total_before_discount ?? '8,900 ر.ي' }}</strong>
                </div>
                <div class="tyq-inv-total-row">
                    <span>الخصم</span>
                    <strong>{{ $discount_amount ?? '200 ر.ي' }}</strong>
                </div>
                <div class="tyq-inv-total-final">
                    <span>الصافي المطلوب</span>
                    <strong>{{ $net_total ?? '8,700' }} <small>ر.ي</small></strong>
                </div>

                @if(($is_credit ?? true))
                    <div class="tyq-inv-credit-box">
                        <div>
                            <span>المدفوع:</span>
                            <strong>{{ $paid_amount ?? '3,700 ر.ي' }}</strong>
                        </div>
                        <div>
                            <span>المتبقي:</span>
                            <strong>{{ $remaining_amount ?? '5,000 ر.ي' }}</strong>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- تذييل الفاتورة -->
        <footer class="tyq-inv-footer">
            <span>نسأل الله لكم دوام الصحة والعافية</span>
        </footer>

    </main>

    <script>
        function toggleReceiptMode() {
            const sheet = document.getElementById('invoiceSheet');
            const label = document.getElementById('printModeLabel');
            const isThermal = sheet.classList.toggle('is-thermal');
            label.textContent = isThermal
                ? 'تبديل إلى مقاس صفحة A4'
                : 'تبديل إلى مقاس كاشير 80mm';
        }
    </script>
</body>
</html>