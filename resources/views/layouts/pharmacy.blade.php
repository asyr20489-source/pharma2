<!DOCTYPE html>
<html lang="ar" dir="rtl" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'لوحة تحكم الصيدلية') | منصة ترياق TERYAQ</title>

    <!-- منع وميض الشاشة البيضاء عند تحديث الصفحة في الوضع الليلي -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('teryaq-theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>

    <!-- استعادة حالة طي القائمة الجانبية قبل الرسم لمنع القفز البصري -->
    <script>
        (function() {
            if (localStorage.getItem('teryaq-sidebar-collapsed') === 'true') {
                document.documentElement.classList.add('sidebar-collapsed-state');
            }
        })();
    </script>

    <!-- Google Fonts: Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 RTL CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom CSS & JS via Vite -->
    @vite(['resources/css/admin/admin.css', 'resources/js/admin.js'])
    @stack('styles')
</head>

<body>

    <!-- غطاء التعتيم للهواتف عند فتح القائمة الجانبية -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="admin-wrapper">
        <!-- ================= القائمة الجانبية للصيدلية ================= -->
        <aside class="admin-sidebar" id="adminSidebar">

            <!-- 1. ترويسة القائمة الجانبية والشعار + شارة لوحة تحكم الصيدلية -->
            <div class="sidebar-header">
                <a href="#" class="brand-logo text-decoration-none" title="منصة ترياق">
                    <div class="brand-text">
                        <span class="brand-ar">ترياق</span>
                        <span class="brand-en">TERYAQ</span>
                    </div>
                    <div class="brand-icon-box">
                        <i class="bi bi-capsule-pill"></i>
                    </div>
                </a>

                <!-- شارة لوحة تحكم الصيدلية -->
                <div class="admin-panel-badge mt-3">
                    <i class="bi bi-hospital"></i>
                    <span>صيدلية الشفاء الحديثة</span>
                </div>

                <!-- زر إغلاق القائمة في الجوال -->
                <button type="button" class="btn-close-sidebar d-lg-none" id="closeSidebarBtn"
                    aria-label="إغلاق القائمة">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <!-- 2. روابط القائمة الجانبية للصيدلية -->
            <div class="sidebar-menu-container">
                <ul class="sidebar-nav list-unstyled mb-0">
                    <!-- الرئيسية -->
                    <li class="nav-item">
                        <a href="{{ route('pharmacy.dashboard') }}" title="الرئيسية" class="nav-link active">
                            <i class="bi bi-house-door-fill"></i>
                            <span>الرئيسية</span>
                        </a>
                    </li>

                    <!-- نقطة البيع السريعة (POS) -->
                    <li class="nav-item">
                        <a href="{{ route('pharmacy.sales.pos') }}" title="نقطة البيع (الكاشير)" class="nav-link">
                            <i class="bi bi-upc-scan"></i>
                            <span>نقطة البيع (POS)</span>
                        </a>
                    </li>

                    <!-- 1. المخزون والأدوية والبحث -->
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center justify-content-between" data-bs-toggle="collapse"
                            href="#inventoryMenu" role="button" title="المخزون والأدوية" aria-expanded="false"
                            aria-controls="inventoryMenu">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <i class="bi bi-capsule"></i>
                                <span>المخزون والأدوية</span>
                            </div>
                            <i class="bi bi-chevron-down small transition-icon"></i>
                        </a>

                        <div class="collapse" id="inventoryMenu">
                            <ul class="nav flex-column mt-1 gap-1">
                                <li class="nav-item">
                                    <a href="{{ route('pharmacy.medicines.index') }}" title="أدوية ومخزون الصيدلية"
                                        class="nav-link py-2 small">
                                        <i class="bi bi-box-seam-fill"></i>
                                        <span>قائمة الأدوية والمخزون</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('pharmacy.stocktaking.index') }}" title="جرد وتسوية المخزون"
                                        class="nav-link py-2 small">
                                        <i class="bi bi-clipboard2-check-fill"></i>
                                        <span>إدارة عملية الجرد</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('pharmacy.search.index') }}" title="البحث في الصيدليات الأخرى"
                                        class="nav-link py-2 small">
                                        <i class="bi bi-search"></i>
                                        <span>البحث في الصيدليات</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <!-- 2. المبيعات والمشتريات والمرتجعات -->
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center justify-content-between" data-bs-toggle="collapse"
                            href="#transactionsMenu" role="button" title="المبيعات والمشتريات" aria-expanded="false"
                            aria-controls="transactionsMenu">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <i class="bi bi-receipt-cutoff"></i>
                                <span>المبيعات والمشتريات</span>
                            </div>
                            <i class="bi bi-chevron-down small transition-icon"></i>
                        </a>

                        <div class="collapse" id="transactionsMenu">
                            <ul class="nav flex-column mt-1 gap-1">
                                <li class="nav-item">
                                    <a href="{{ route('pharmacy.sales.details_sales.invoices') }}"
                                        title="سجل المبيعات والفواتير" class="nav-link py-2 small">
                                        <i class="bi bi-bag-check-fill"></i>
                                        <span>فواتير المبيعات</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('pharmacy.purchases.purchases') }}"
                                        title="فواتير المشتريات وطلبات التوريد" class="nav-link py-2 small">
                                        <i class="bi bi-cart-plus-fill"></i>
                                        <span>المشتريات والتوريد</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('pharmacy.returns.returns') }}"
                                        title="مرتجع المبيعات والمشتريات" class="nav-link py-2 small">
                                        <i class="bi bi-arrow-return-left"></i>
                                        <span>إدارة المرتجعات</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <!-- 3. العملاء والموردون -->
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center justify-content-between"
                            data-bs-toggle="collapse" href="#partnersMenu" role="button" title="العملاء والموردون"
                            aria-expanded="false" aria-controls="partnersMenu">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <i class="bi bi-people-fill"></i>
                                <span>العملاء والموردون</span>
                            </div>
                            <i class="bi bi-chevron-down small transition-icon"></i>
                        </a>

                        <div class="collapse" id="partnersMenu">
                            <ul class="nav flex-column mt-1 gap-1">
                                <li class="nav-item">
                                    <a href="{{ route('pharmacy.customers.index') }}"
                                        title="سجل العملاء والحسابات الآجلة" class="nav-link py-2 small">
                                        <i class="bi bi-person-lines-fill"></i>
                                        <span>إدارة العملاء</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('pharmacy.suppliers.index') }}" title="شركات الأدوية والموردون"
                                        class="nav-link py-2 small">
                                        <i class="bi bi-truck"></i>
                                        <span>إدارة الموردين</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <!-- 4. المالية والصندوق والورديات -->
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center justify-content-between"
                            data-bs-toggle="collapse" href="#financeMenu" role="button" title="المالية والصندوق"
                            aria-expanded="false" aria-controls="financeMenu">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <i class="bi bi-safe2-fill"></i>
                                <span>المالية والصندوق</span>
                            </div>
                            <i class="bi bi-chevron-down small transition-icon"></i>
                        </a>

                        <div class="collapse" id="financeMenu">
                            <ul class="nav flex-column mt-1 gap-1">
                                <li class="nav-item">
                                    <a href="{{ route('pharmacy.shifts.index') }}" title="فتح وإغلاق وردية الصندوق"
                                        class="nav-link py-2 small">
                                        <i class="bi bi-clock-history"></i>
                                        <span>إدارة الورديات</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('pharmacy.cashbox.index') }}"
                                        title="سندات القبض والصرف والمصروفات" class="nav-link py-2 small">
                                        <i class="bi bi-cash-coin"></i>
                                        <span>حركة الصندوق</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <!-- 5. التواصل والدردشة مع المرضى -->
                    <li class="nav-item">
                        <a href="{{ route('pharmacy.chats.index') }}" title="محادثات واستفسارات المرضى"
                            class="nav-link d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <i class="bi bi-chat-dots-fill"></i>
                                <span>محادثات المرضى</span>
                            </div>
                            <span class="badge bg-success rounded-pill">4</span>
                        </a>
                    </li>

                    <!-- 6. العروض والباقات الإعلانية -->
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center justify-content-between"
                            data-bs-toggle="collapse" href="#marketingMenu" role="button" title="العروض والباقات"
                            aria-expanded="false" aria-controls="marketingMenu">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <i class="bi bi-megaphone-fill"></i>
                                <span>العروض والباقات</span>
                            </div>
                            <i class="bi bi-chevron-down small transition-icon"></i>
                        </a>

                        <div class="collapse" id="marketingMenu">
                            <ul class="nav flex-column mt-1 gap-1">
                                <li class="nav-item">
                                    <a href="{{ route('pharmacy.offers.index') }}" title="العروض الخاصة "
                                        class="nav-link py-2 small">
                                        <i class="bi bi-percent"></i>
                                        <span>العروض </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('pharmacy.ads.index') }}" title="الإعلانات" class="nav-link py-2 small">
                                        <i class="bi bi-megaphone"></i>
                                        <span>الإعلانات</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('pharmacy.package_subscriptions.index') }}" title="باقات الاشتراك" class="nav-link py-2 small">
                                        <i class="bi bi-gem"></i>
                                        <span>الباقات والاشتراكات</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" title="المدفوعات الإلكترونية" class="nav-link py-2 small">
                                        <i class="bi bi-credit-card-2-front-fill"></i>
                                        <span>عمليات الدفع</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <!-- 7. التقارير والإحصائيات -->
                    <li class="nav-item">
                        <a href="#" title="التقارير والإحصائيات" class="nav-link">
                            <i class="bi bi-bar-chart-line-fill"></i>
                            <span>التقارير والإحصائيات</span>
                        </a>
                    </li>

                    <!-- 8. الموظفون والصلاحيات والإعدادات -->
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center justify-content-between"
                            data-bs-toggle="collapse" href="#pharmacySystemMenu" role="button"
                            title="الإدارة والنظام" aria-expanded="false" aria-controls="pharmacySystemMenu">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <i class="bi bi-gear-fill"></i>
                                <span>الإدارة والنظام</span>
                            </div>
                            <i class="bi bi-chevron-down small transition-icon"></i>
                        </a>

                        <div class="collapse" id="pharmacySystemMenu">
                            <ul class="nav flex-column mt-1 gap-1">
                                <li class="nav-item">
                                    <a href="#" title="حسابات الموظفين" class="nav-link py-2 small">
                                        <i class="bi bi-person-badge-fill"></i>
                                        <span>موظفو الصيدلية</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" title="الأدوار والصلاحيات" class="nav-link py-2 small">
                                        <i class="bi bi-shield-lock-fill"></i>
                                        <span>الأدوار والصلاحيات</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" title="التنبيهات والشكاوى" class="nav-link py-2 small">
                                        <i class="bi bi-bell-fill"></i>
                                        <span>التنبيهات والشكاوى</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" title="النسخ الاحتياطي" class="nav-link py-2 small">
                                        <i class="bi bi-database-fill-gear"></i>
                                        <span>النسخ الاحتياطي</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" title="إعدادات الصيدلية" class="nav-link py-2 small">
                                        <i class="bi bi-sliders"></i>
                                        <span>بيانات الصيدلية</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- 3. تذييل القائمة (زر تسجيل الخروج + التموج السفلي الأخضر والأبيض) -->
            <div class="sidebar-footer">
                <form action="#" method="POST" class="logout-form">
                    @csrf
                    <button type="submit" class="btn-logout" title="تسجيل الخروج">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>تسجيل الخروج</span>
                    </button>
                </form>

                <div class="sidebar-wave-decoration" aria-hidden="true">
                    <svg viewBox="0 0 245 78" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="teryaqEmeraldWave" x1="0%" y1="0%" x2="100%"
                                y2="0%">
                                <stop offset="0%" stop-color="#14b88a" />
                                <stop offset="50%" stop-color="#109488" />
                                <stop offset="100%" stop-color="#0d7a70" />
                            </linearGradient>
                        </defs>
                        <path d="M0,12 C28,46 82,8 148,22 C195,32 225,46 245,56 L245,78 L0,78 Z"
                            fill="url(#teryaqEmeraldWave)"></path>
                        <path class="wave-base-fill"
                            d="M0,70 C45,76 92,38 152,36 C198,35 228,48 245,58 L245,78 L0,78 Z"></path>
                    </svg>
                </div>
            </div>
        </aside>

        <!-- ================= المحتوى الرئيسي والشريط العلوي ================= -->
        <div class="admin-main-wrapper">

            <!-- الشريط العلوي (Top Navbar) -->
            <header class="admin-navbar">
                <div class="navbar-container">

                    <!-- القسم الأيمن: زر طي القائمة للديسكتوب + زر الجوال + التاريخ وحالة الوردية -->
                    <div class="navbar-right d-flex align-items-center gap-3">
                        <button type="button" class="btn-sidebar-toggle d-none d-lg-flex"
                            id="desktopSidebarToggleBtn" title="طي / توسيع القائمة الجانبية"
                            aria-label="طي / توسيع القائمة الجانبية">
                            <i class="bi bi-layout-sidebar-inset-reverse"></i>
                        </button>

                        <button type="button" class="btn-sidebar-toggle d-lg-none" id="openSidebarBtn"
                            aria-label="فتح القائمة">
                            <i class="bi bi-list"></i>
                        </button>

                        <div class="date-display-box d-none d-sm-flex align-items-center">
                            <div class="date-icon">
                                <i class="bi bi-calendar3"></i>
                            </div>
                            <div class="date-text" id="topNavbarDate">
                                <span class="gregorian-date">4 ديسمبر 2026</span>
                                <span class="date-separator mx-1">|</span>
                                <span class="hijri-date">24 جمادى الآخرة 1448 هـ</span>
                            </div>
                        </div>


                    </div>

                    <!-- المنتصف: حقل البحث السريع في الأدوية والباركود -->
                    <div class="navbar-center d-none d-md-block">
                        <form action="#" method="GET" class="navbar-search-form">
                            <div class="search-input-group">
                                <i class="bi bi-search search-icon"></i>
                                <input type="text" name="q" class="form-control search-input"
                                    placeholder="ابحث باسم الدواء، المادة الفعالة، أو الباركود..." autocomplete="off">
                            </div>
                        </form>
                    </div>

                    <!-- القسم الأيسر: الأدوات وقائمة حساب الصيدلي -->
                    <div class="navbar-left d-flex align-items-center gap-2 gap-sm-3">

                        <button type="button" class="nav-action-btn d-md-none" id="mobileSearchBtn" title="بحث">
                            <i class="bi bi-search"></i>
                        </button>

                        <button type="button" class="nav-action-btn theme-toggle-btn" id="themeToggleBtn"
                            title="الوضع الليلي/النهاري" aria-label="الوضع الليلي/النهاري">
                            <i class="bi bi-moon-fill theme-icon-moon"></i>
                            <i class="bi bi-sun-fill theme-icon-sun d-none text-warning"></i>
                        </button>

                        <!-- رسائل المرضى -->
                        <div class="dropdown">
                            <button type="button" class="nav-action-btn position-relative" data-bs-toggle="dropdown"
                                aria-expanded="false" title="رسائل المرضى">
                                <i class="bi bi-chat-dots"></i>
                                <span class="notification-badge">4</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 custom-dropdown">
                                <li class="dropdown-header d-flex justify-content-between align-items-center">
                                    <span class="fw-bold">استفسارات المرضى</span>
                                    <span class="badge bg-success rounded-pill">4 جديدة</span>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item small py-2" href="#"><strong>أحمد محمد:</strong> هل
                                        يتوفر دواء Augmentin 1g؟</a></li>
                                <li><a class="dropdown-item small py-2" href="#"><strong>سارة علي:</strong>
                                        أرسلت صورة وصفة طبية</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-center small text-success fw-bold" href="#">عرض
                                        جميع المحادثات</a></li>
                            </ul>
                        </div>

                        <!-- تنبيهات المخزون والصلاحية -->
                        <div class="dropdown">
                            <button type="button" class="nav-action-btn position-relative" data-bs-toggle="dropdown"
                                aria-expanded="false" title="تنبيهات المخزون">
                                <i class="bi bi-bell"></i>
                                <span class="notification-badge">3</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 custom-dropdown">
                                <li class="dropdown-header d-flex justify-content-between align-items-center">
                                    <span class="fw-bold">تنبيهات المخزون</span>
                                    <span class="badge bg-danger rounded-pill">3 تنبيهات</span>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item small py-2 text-warning" href="#"><i
                                            class="bi bi-exclamation-triangle me-1"></i> 5 أصناف وصلت للحد الأدنى</a>
                                </li>
                                <li><a class="dropdown-item small py-2 text-danger" href="#"><i
                                            class="bi bi-calendar-x me-1"></i> دواء Amoxil يقترب من الانتهاء</a></li>
                            </ul>
                        </div>

                        <!-- حساب الصيدلي / الموظف -->
                        <div class="dropdown user-profile-dropdown">
                            <button type="button" class="btn user-profile-btn d-flex align-items-center gap-2"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="user-avatar">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                                <div class="user-info text-start d-none d-xl-block">
                                    <span class="user-name d-block">د. عبدالرحمن صالح</span>
                                    <span class="user-role d-block">مدير الصيدلية</span>
                                </div>
                                <i class="bi bi-chevron-down dropdown-arrow d-none d-sm-inline"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 custom-dropdown">
                                <li class="px-3 py-2 d-xl-none border-bottom">
                                    <div class="fw-bold small">د. عبدالرحمن صالح</div>
                                    <div class="text-muted small">مدير الصيدلية</div>
                                </li>
                                <li><a class="dropdown-item py-2" href="#"><i
                                            class="bi bi-shop me-2 text-success"></i> ملف الصيدلية</a></li>
                                <li><a class="dropdown-item py-2" href="#"><i
                                            class="bi bi-person-gear me-2 text-success"></i> الملف الشخصي</a></li>
                                <li><a class="dropdown-item py-2" href="#"><i
                                            class="bi bi-shield-lock me-2 text-success"></i> تغيير كلمة المرور</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form action="#" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i> تسجيل الخروج
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>

                    </div>
                </div>

                <div class="mobile-search-bar d-md-none" id="mobileSearchBar">
                    <form action="#" method="GET" class="p-2 border-top mobile-search-form">
                        <div class="search-input-group">
                            <i class="bi bi-search search-icon"></i>
                            <input type="text" name="q" class="form-control search-input"
                                placeholder="ابحث باسم الدواء، المادة الفعالة، أو الباركود...">
                        </div>
                    </form>
                </div>
            </header>

            <!-- ================= منطقة محتوى الصفحات ================= -->
            <main class="admin-content">
                @yield('content')
            </main>

        </div>
    </div>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
