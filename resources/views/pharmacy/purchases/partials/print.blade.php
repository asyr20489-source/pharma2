<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طباعة فاتورة مشتريات - {{ $purchase_code ?? '#PO-308' }}</title>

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
                <span>طباعة فاتورة الشراء</span>
            </button>
            <button type="button" class="tyq-print-btn" onclick="toggleReceiptMode()">
                <i class="bi bi-receipt"></i>
                <span id="printModeLabel">تبديل إلى مقاس إيصال 80mm</span>
            </button>
        </div>
        <a href="{{ route('pharmacy.purchases.purchases') }}" class="tyq-print-btn">
            <i class="bi bi-arrow-right"></i>
            <span>رجوع</span>
        </a>
    </div>

    <!-- ورقة الفاتورة -->
    <main id="invoiceSheet" class="tyq-invoice-sheet">

        <!-- ترويسة الصيدلية والمستند -->
        <header class="tyq-inv-header">
            <div class="tyq-inv-brand">
                <div class="tyq-inv-logo-badge">
                    <i class="bi bi-truck"></i>
                </div>
                <div>
                    <h1 class="tyq-inv-pharmacy-name">{{ $pharmacy_name ?? 'صيدلية الشفاء الحديثة' }}</h1>
                    <p class="tyq-inv-pharmacy-meta">
                        {{ $pharmacy_address ?? 'صنعاء - شارع الستين' }} • هاتف: <span dir="ltr">{{ $pharmacy_phone ?? '01-234567' }}</span>
                    </p>
                </div>
            </div>

            <div class="tyq-inv-doc-badge">
                <span class="tyq-inv-doc-title">فاتورة مشتريات وتوريد</span>
                <strong class="font-monospace" dir="ltr">{{ $purchase_code ?? '#PO-308' }}</strong>
            </div>
        </header>

        <!-- بيانات التوريد والمورد -->
        <section class="tyq-inv-meta-grid">
            <div class="tyq-inv-meta-item">
                <span>التاريخ والوقت:</span>
                <strong dir="ltr">{{ $purchase_date ?? '07/12/2026' }} • {{ $purchase_time ?? '11:20 AM' }}</strong>
            </div>
            <div class="tyq-inv-meta-item">
                <span>اسم المورد:</span>
                <strong>{{ $supplier_name ?? 'مؤسسة الشفاء للأدوية' }}</strong>
            </div>
            <div class="tyq-inv-meta-item">
                <span>طريقة الدفع:</span>
                <strong>{{ $payment_method_label ?? 'دفع آجل' }}</strong>
            </div>
            <div class="tyq-inv-meta-item">
                <span>المستلم / المسؤول:</span>
                <strong>{{ $received_by ?? 'د. عبدالرحمن صالح' }}</strong>
            </div>
        </section>

        <!-- جدول الأصناف الموردة -->
        <section class="tyq-inv-table-wrap">
            <table class="table tyq-inv-table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 36px;">#</th>
                        <th>الدواء</th>
                        <th class="text-center">الكمية</th>
                        <th class="text-nowrap">سعر الشراء</th>
                        <th class="text-nowrap text-end">الإجمالي</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-muted">1</td>
                        <td>
                            <strong class="tyq-inv-drug-name">باراسيتامول</strong>
                            <small class="tyq-inv-drug-sub">
                                أقراص • <span dir="ltr">500 mg</span> • صلاحية: <span dir="ltr">11/2027</span>
                            </small>
                        </td>
                        <td class="text-center fw-bold">100</td>
                        <td class="text-nowrap">900 ر.ي</td>
                        <td class="text-nowrap text-end fw-bold">90,000 ر.ي</td>
                    </tr>
                    <tr>
                        <td class="text-muted">2</td>
                        <td>
                            <strong class="tyq-inv-drug-name">أوجمنتين</strong>
                            <small class="tyq-inv-drug-sub">
                                أقراص مغلفة • <span dir="ltr">1 g</span> • صلاحية: <span dir="ltr">08/2027</span>
                            </small>
                        </td>
                        <td class="text-center fw-bold">20</td>
                        <td class="text-nowrap">6,500 ر.ي</td>
                        <td class="text-nowrap text-end fw-bold">130,000 ر.ي</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <!-- ملخص الحساب والملاحظات -->
        <section class="tyq-inv-totals-wrap">
            <div class="tyq-inv-notes">
                <p class="mb-1 fw-bold">ملاحظات الاستلام والتوريد:</p>
                <ul class="mb-0 ps-3">
                    <li>تم فحص الكميات المطابقة للفاتورة ومطابقة تواريخ الصلاحية عند الاستلام.</li>
                    <li>يُعتمد هذا المستند كمرجع قيد مخزني ومالي ضمن حساب المورد.</li>
                </ul>
            </div>

            <div class="tyq-inv-totals-box">
                <div class="tyq-inv-total-row">
                    <span>الإجمالي قبل الخصم</span>
                    <strong>{{ $total_before_discount ?? '220,000 ر.ي' }}</strong>
                </div>
                <div class="tyq-inv-total-row">
                    <span>الخصم</span>
                    <strong>{{ $discount_amount ?? '0 ر.ي' }}</strong>
                </div>
                <div class="tyq-inv-total-final">
                    <span>الصافي بعد الخصم</span>
                    <strong>{{ $net_total ?? '220,000' }} <small>ر.ي</small></strong>
                </div>

                @if(($is_credit ?? true))
                    <div class="tyq-inv-credit-box">
                        <div>
                            <span>المدفوع:</span>
                            <strong>{{ $paid_amount ?? '135,000 ر.ي' }}</strong>
                        </div>
                        <div>
                            <span>المتبقي:</span>
                            <strong>{{ $remaining_amount ?? '85,000 ر.ي' }}</strong>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- تذييل الفاتورة -->
        <footer class="tyq-inv-footer">
            <span>سند توريد مخزني — {{ $purchase_code ?? '#PO-308' }}</span>
        </footer>

    </main>

    <script>
        function toggleReceiptMode() {
            const sheet = document.getElementById('invoiceSheet');
            const label = document.getElementById('printModeLabel');
            const isThermal = sheet.classList.toggle('is-thermal');
            label.textContent = isThermal
                ? 'تبديل إلى مقاس صفحة A4'
                : 'تبديل إلى مقاس إيصال 80mm';
        }
    </script>
</body>
</html>