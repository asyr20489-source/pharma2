<!DOCTYPE html>
<html lang="ar" dir="rtl" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'لوحة تحكم الأدمن') | منصة ترياق TERYAQ</title>

    <!-- منع وميض الشاشة البيضاء عند تحديث الصفحة في الوضع الليلي -->
    <script>
        (function () {
            const savedTheme = localStorage.getItem('teryaq-theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>

    <!-- استعادة حالة طي القائمة الجانبية قبل الرسم لمنع القفز البصري -->
    <script>
        (function () {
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

    <!-- Custom Admin CSS & JS via Vite -->
    @vite(['resources/css/admin/admin.css', 'resources/js/admin.js'])
    @stack('styles')
</head>
<body>

    <!-- غطاء التعتيم للهواتف عند فتح القائمة الجانبية -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="admin-wrapper">
        <!-- ================= القائمة الجانبية ================= -->
        <aside class="admin-sidebar" id="adminSidebar">

            <!-- 1. ترويسة القائمة الجانبية والشعار + شارة لوحة تحكم الأدمن -->
            <div class="sidebar-header">
                <a href="{{ route('admin.dashboard') }}" class="brand-logo text-decoration-none" title="منصة ترياق">
                    <div class="brand-text">
                        <span class="brand-ar">ترياق</span>
                        <span class="brand-en">TERYAQ</span>
                    </div>
                    <div class="brand-icon-box">
                        <i class="bi bi-capsule-pill"></i>
                    </div>
                </a>

                <!-- شارة لوحة تحكم الأدمن -->
                <div class="admin-panel-badge mt-3">
                    <i class="bi bi-shield-check"></i>
                    <span>لوحة تحكم الأدمن</span>
                </div>

                <!-- زر إغلاق القائمة في الجوال -->
                <button type="button" class="btn-close-sidebar d-lg-none" id="closeSidebarBtn" aria-label="إغلاق القائمة">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <!-- 2. روابط القائمة -->
            <div class="sidebar-menu-container">
                <ul class="sidebar-nav list-unstyled mb-0">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}"
                           title="الرئيسية"
                           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-house-door-fill"></i>
                            <span>الرئيسية</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.pharmacies.pharmacies') }}"
                           title="إدارة الصيدليات"
                           class="nav-link {{ request()->routeIs('admin.pharmacies*') ? 'active' : '' }}">
                            <i class="bi bi-shop-window"></i>
                            <span>إدارة الصيدليات</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.users.index') }}"
                           title="إدارة المستخدمين"
                           class="nav-link {{ request()->routeIs('admin.users.index') ? 'active' : '' }}">
                            <i class="bi bi-people-fill"></i>
                            <span>إدارة المستخدمين</span>
                        </a>
                    </li>

                    @php
                        $isMedicinesSection = request()->routeIs('admin.medicines*', 'admin.ingredients*', 'admin.categories*');
                    @endphp
                    
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center justify-content-between {{ $isMedicinesSection ? 'active' : '' }}"
                           data-bs-toggle="collapse"
                           href="#medicinesMenu"
                           role="button"
                           title="إدارة الأدوية"
                           aria-expanded="{{ $isMedicinesSection ? 'true' : 'false' }}"
                           aria-controls="medicinesMenu">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <i class="bi bi-capsule"></i>
                                <span>إدارة الأدوية</span>
                            </div>
                            <i class="bi bi-chevron-down small transition-icon"></i>
                        </a>

                        <div class="collapse {{ $isMedicinesSection ? 'show' : '' }}" id="medicinesMenu">
                            <ul class="nav flex-column mt-1 gap-1">
                                <li class="nav-item">
                                    <a href="{{ route('admin.medicines.index') }}"
                                       title="قاعدة الأدوية المركزية"
                                       class="nav-link py-2 small {{ request()->routeIs('admin.medicines.index') ? 'active' : '' }}">
                                        <i class="bi bi-database-fill"></i>
                                        <span>قاعدة الأدوية المركزية</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.ingredients.index') }}"
                                       title="المواد الفعالة"
                                       class="nav-link py-2 small {{ request()->routeIs('admin.ingredients.index') ? 'active' : '' }}">
                                        <i class="bi bi-eyedropper"></i>
                                        <span>المواد الفعالة</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.categories.index') }}"
                                       title="تصنيفات الأدوية"
                                       class="nav-link py-2 small {{ request()->routeIs('admin.categories.index') ? 'active' : '' }}">
                                        <i class="bi bi-tags-fill"></i>
                                        <span>تصنيفات الأدوية</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('admin.ads*') ? 'active' : '' }}"
                           data-bs-toggle="collapse"
                           href="#adsMenu"
                           role="button"
                           title="العروض والإعلانات"
                           aria-expanded="{{ request()->routeIs('admin.ads*') ? 'true' : 'false' }}"
                           aria-controls="adsMenu">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <i class="bi bi-megaphone"></i>
                                <span>العروض والإعلانات</span>
                            </div>
                            <i class="bi bi-chevron-down small transition-icon"></i>
                        </a>

                        <div class="collapse {{ request()->routeIs('admin.ads*') ? 'show' : '' }}" id="adsMenu">
                            <ul class="nav flex-column mt-1 gap-1">
                                <li class="nav-item">
                                    <a href="{{ route('admin.ads.packages') }}"
                                       title="الباقات الإعلانية"
                                       class="nav-link py-2 small {{ request()->routeIs('admin.ads.packages*') ? 'active' : '' }}">
                                        <i class="bi bi-box-seam-fill"></i>
                                        <span>الباقات الإعلانية</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.ads.payments') }}"
                                       title="المدفوعات والاشتراكات"
                                       class="nav-link py-2 small d-flex align-items-center justify-content-between {{ request()->routeIs('admin.ads.payments*') ? 'active' : '' }}">
                                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                                            <i class="bi bi-credit-card-2-front-fill"></i>
                                            <span>المدفوعات والاشتراكات</span>
                                        </div>
                                        <span class="badge bg-danger rounded-pill">3</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.ads.advertisements') }}"
                                       title="الإعلانات المنشورة"
                                       class="nav-link py-2 small {{ request()->routeIs('admin.ads.advertisements*') ? 'active' : '' }}">
                                        <i class="bi bi-badge-ad-fill"></i>
                                        <span>الإعلانات المنشورة</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.complaints.complaints') }}"
                           title="الشكاوى والبلاغات"
                           class="nav-link {{ request()->routeIs('admin.complaints*') ? 'active' : '' }}">
                            <i class="bi bi-headset"></i>
                            <span>الشكاوى والبلاغات</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.notifications.notifications') }}"
                           title="الإشعارات والتعميمات"
                           class="nav-link {{ request()->routeIs('admin.notifications.notifications') ? 'active' : '' }}">
                            <i class="bi bi-bell"></i>
                            <span>الإشعارات والتعميمات</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.reports.reports') }}"
                           title="التقارير والإحصائيات"
                           class="nav-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
                            <i class="bi bi-bar-chart-line"></i>
                            <span>التقارير والإحصائيات</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('admin.system*') ? 'active' : '' }}"
                           data-bs-toggle="collapse"
                           href="#systemMenu"
                           role="button"
                           title="إعدادات المنصة"
                           aria-expanded="{{ request()->routeIs('admin.system*') ? 'true' : 'false' }}"
                           aria-controls="systemMenu">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <i class="bi bi-gear"></i>
                                <span>إعدادات المنصة</span>
                            </div>
                            <i class="bi bi-chevron-down small transition-icon"></i>
                        </a>

                        <div class="collapse {{ request()->routeIs('admin.system*') ? 'show' : '' }}" id="systemMenu">
                            <ul class="nav flex-column mt-1 gap-1">
                                <li class="nav-item">
                                    <a href="{{ route('admin.system.logs') }}"
                                       title="سجلات الإدارة"
                                       class="nav-link py-2 small {{ request()->routeIs('admin.system.logs*') ? 'active' : '' }}">
                                        <i class="bi bi-journal-check"></i>
                                        <span>سجلات الإدارة</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.system.backups') }}"
                                       title="النسخ الاحتياطي"
                                       class="nav-link py-2 small {{ request()->routeIs('admin.system.backups*') ? 'active' : '' }}">
                                        <i class="bi bi-database-fill-gear"></i>
                                        <span>النسخ الاحتياطي</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.system.settings') }}"
                                       title="إعدادات النظام"
                                       class="nav-link py-2 small {{ request()->routeIs('admin.system.settings*') ? 'active' : '' }}">
                                        <i class="bi bi-sliders"></i>
                                        <span>إعدادات النظام</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- 3. تذييل القائمة (زر تسجيل الخروج + التموج السفلي الأخضر والأبيض) -->
            <div class="sidebar-footer">
                <!-- زر تسجيل الخروج -->
                <form action="#" method="POST" class="logout-form">
                    @csrf
                    <button type="submit" class="btn-logout" title="تسجيل الخروج">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>تسجيل الخروج</span>
                    </button>
                </form>

                <!-- التموج السفلي الأخضر والأبيض المتعرج طبق الأصل -->
                <div class="sidebar-wave-decoration" aria-hidden="true">
                    <svg viewBox="0 0 245 78" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="teryaqEmeraldWave" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#14b88a" />
                                <stop offset="50%" stop-color="#109488" />
                                <stop offset="100%" stop-color="#0d7a70" />
                            </linearGradient>
                        </defs>
                        <path d="M0,12 C28,46 82,8 148,22 C195,32 225,46 245,56 L245,78 L0,78 Z" fill="url(#teryaqEmeraldWave)"></path>
                        <path class="wave-base-fill" d="M0,70 C45,76 92,38 152,36 C198,35 228,48 245,58 L245,78 L0,78 Z"></path>
                    </svg>
                </div>
            </div>
        </aside>

        <!-- ================= المحتوى الرئيسي والشريط العلوي ================= -->
        <div class="admin-main-wrapper">

            <!-- الشريط العلوي (Top Navbar) -->
            <header class="admin-navbar">
                <div class="navbar-container">

                    <!-- القسم الأيمن: زر طي القائمة للديسكتوب + زر الجوال + التاريخ -->
                    <div class="navbar-right d-flex align-items-center gap-3">
                        <!-- زر طي وتوسيع القائمة الجانبية في الشاشات الكبيرة والمتوسطة -->
                        <button type="button"
                                class="btn-sidebar-toggle d-none d-lg-flex"
                                id="desktopSidebarToggleBtn"
                                title="طي / توسيع القائمة الجانبية"
                                aria-label="طي / توسيع القائمة الجانبية">
                            <i class="bi bi-layout-sidebar-inset-reverse"></i>
                        </button>

                        <!-- زر فتح القائمة في الجوال -->
                        <button type="button" class="btn-sidebar-toggle d-lg-none" id="openSidebarBtn" aria-label="فتح القائمة">
                            <i class="bi bi-list"></i>
                        </button>

                        <div class="date-display-box d-none d-sm-flex align-items-center">
                            <div class="date-icon">
                                <i class="bi bi-calendar3"></i>
                            </div>
                            <div class="date-text" id="topNavbarDate">
                                <span class="gregorian-date">30 نوفمبر 2026</span>
                                <span class="date-separator mx-1">|</span>
                                <span class="hijri-date">20 جمادى الآخرة 1448 هـ</span>
                            </div>
                        </div>
                    </div>

                    <!-- المنتصف: حقل البحث الدائري -->
                    <div class="navbar-center d-none d-md-block">
                        <form action="#" method="GET" class="navbar-search-form">
                            <div class="search-input-group">
                                <i class="bi bi-search search-icon"></i>
                                <input type="text" name="q" class="form-control search-input" placeholder="البحث في الصيدليات، الأدوية، المستخدمين..." autocomplete="off">
                            </div>
                        </form>
                    </div>

                    <!-- القسم الأيسر: الأدوات وقائمة الحساب -->
                    <div class="navbar-left d-flex align-items-center gap-2 gap-sm-3">

                        <button type="button" class="nav-action-btn d-md-none" id="mobileSearchBtn" title="بحث">
                            <i class="bi bi-search"></i>
                        </button>

                        <button type="button" class="nav-action-btn theme-toggle-btn" id="themeToggleBtn" title="الوضع الليلي/النهاري" aria-label="الوضع الليلي/النهاري">
                            <i class="bi bi-moon-fill theme-icon-moon"></i>
                            <i class="bi bi-sun-fill theme-icon-sun d-none text-warning"></i>
                        </button>

                        <div class="dropdown">
                            <button type="button" class="nav-action-btn" data-bs-toggle="dropdown" aria-expanded="false" title="الرسائل">
                                <i class="bi bi-chat-dots"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 custom-dropdown">
                                <li class="dropdown-header fw-bold">الرسائل الواردة</li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-muted small text-center py-2" href="#">لا توجد رسائل جديدة حالياً</a></li>
                            </ul>
                        </div>

                        <div class="dropdown">
                            <button type="button" class="nav-action-btn position-relative" data-bs-toggle="dropdown" aria-expanded="false" title="الإشعارات">
                                <i class="bi bi-bell"></i>
                                <span class="notification-badge">5</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 custom-dropdown">
                                <li class="dropdown-header d-flex justify-content-between align-items-center">
                                    <span class="fw-bold">الإشعارات</span>
                                    <span class="badge bg-danger rounded-pill">5 جديد</span>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item small py-2" href="#">طلب ترخيص صيدلية جديد بانتظار المراجعة</a></li>
                                <li><a class="dropdown-item small py-2" href="#">تمت إضافة 12 دواءً جديداً للمراجعة</a></li>
                            </ul>
                        </div>

                        <div class="dropdown user-profile-dropdown">
                            <button type="button" class="btn user-profile-btn d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="user-avatar">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                                <div class="user-info text-start d-none d-xl-block">
                                    <span class="user-name d-block">مدير النظام</span>
                                    <span class="user-role d-block">أدمن المنصة</span>
                                </div>
                                <i class="bi bi-chevron-down dropdown-arrow d-none d-sm-inline"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 custom-dropdown">
                                <li class="px-3 py-2 d-xl-none border-bottom">
                                    <div class="fw-bold small">مدير النظام</div>
                                    <div class="text-muted small">أدمن المنصة</div>
                                </li>
                                <li><a class="dropdown-item py-2" href="{{ route('admin.profiles.profile') }}"><i class="bi bi-person-gear me-2 text-success"></i> الملف الشخصي</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('admin.profiles.password') }}"><i class="bi bi-shield-lock me-2 text-success"></i> الأمان وكلمة المرور</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="" method="POST">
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
                            <input type="text" name="q" class="form-control search-input" placeholder="البحث في الصيدليات، الأدوية، المستخدمين...">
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