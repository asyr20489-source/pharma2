/**
 * TERYAQ Dashboard - Interactive Scripts (Admin & Pharmacy)
 */
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const openSidebarBtn = document.getElementById('openSidebarBtn');
    const closeSidebarBtn = document.getElementById('closeSidebarBtn');
    const desktopSidebarToggleBtn = document.getElementById('desktopSidebarToggleBtn');
    const themeToggleBtn = document.getElementById('themeToggleBtn');
    const themeIconSun = document.querySelector('.theme-icon-sun');
    const themeIconMoon = document.querySelector('.theme-icon-moon');
    const mobileSearchBtn = document.getElementById('mobileSearchBtn');
    const mobileSearchBar = document.getElementById('mobileSearchBar');
    const html = document.documentElement;

    const SIDEBAR_KEY = 'teryaq-sidebar-collapsed';
    const THEME_KEY = 'teryaq-theme';

    // 1. نقل التحديد الأخضر (.active) إلى الرابط المطابق للصفحة الحالية وفتح قائمته الفرعية
    function syncActiveLink() {
        if (!sidebar) return;

        const currentUrl = window.location.href.split('#')[0].split('?')[0].replace(/\/+$/, '');
        const links = sidebar.querySelectorAll('.sidebar-nav a.nav-link[href]');
        let activeTarget = null;

        sidebar.querySelectorAll('.sidebar-nav .nav-link').forEach((link) => {
            link.classList.remove('active');
        });

        links.forEach((link) => {
            const href = link.getAttribute('href');
            if (!href || href === '#') return;

            const cleanHref = href.split('#')[0].split('?')[0].replace(/\/+$/, '');
            if (cleanHref === currentUrl) {
                activeTarget = link;
            }
        });

        if (activeTarget) {
            activeTarget.classList.add('active');

            const parentCollapse = activeTarget.closest('.collapse');
            if (parentCollapse) {
                parentCollapse.classList.add('show');
                const parentToggle = sidebar.querySelector(
                    `[href="#${parentCollapse.id}"], [data-bs-target="#${parentCollapse.id}"]`
                );
                if (parentToggle) {
                    parentToggle.setAttribute('aria-expanded', 'true');
                    parentToggle.classList.add('active');
                }
            }
        }
    }

    syncActiveLink();

    // 2. فتح وإغلاق القائمة الجانبية في الشاشات الصغيرة (Mobile/Tablet < 992px)
    function openSidebar() {
        if (sidebar && overlay) {
            sidebar.classList.add('open');
            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeSidebar() {
        if (sidebar && overlay) {
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }
    }

    if (openSidebarBtn) openSidebarBtn.addEventListener('click', openSidebar);
    if (closeSidebarBtn) closeSidebarBtn.addEventListener('click', closeSidebar);
    if (overlay) overlay.addEventListener('click', closeSidebar);

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 992) {
            closeSidebar();
        } else if (sidebar) {
            sidebar.classList.remove('hover-expanded');
            html.classList.remove('sidebar-hover-expanded');
        }
    });

    // 3. طيّ وتوسيع القائمة الجانبية في الشاشات الكبيرة (Mini-Sidebar >= 992px)
    function isSidebarCollapsed() {
        return (
            html.classList.contains('sidebar-collapsed-state') ||
            (sidebar && sidebar.classList.contains('collapsed'))
        );
    }

    function setSidebarCollapsed(collapsed) {
        html.classList.toggle('sidebar-collapsed-state', collapsed);
        if (sidebar) {
            sidebar.classList.toggle('collapsed', collapsed);
            if (!collapsed) {
                sidebar.classList.remove('hover-expanded');
                html.classList.remove('sidebar-hover-expanded');
            }
        }
        localStorage.setItem(SIDEBAR_KEY, collapsed ? 'true' : 'false');
    }

    if (desktopSidebarToggleBtn) {
        desktopSidebarToggleBtn.addEventListener('click', function () {
            setSidebarCollapsed(!isSidebarCollapsed());
        });
    }

    // إظهار القائمة عند تمرير الماوس وهي مطوية، وطيّها تلقائياً عند خروج الماوس
    if (sidebar) {
        sidebar.addEventListener('mouseenter', function () {
            if (window.innerWidth >= 992 && isSidebarCollapsed()) {
                sidebar.classList.add('hover-expanded');
                html.classList.add('sidebar-hover-expanded');
            }
        });

        sidebar.addEventListener('mouseleave', function () {
            if (window.innerWidth >= 992 && isSidebarCollapsed()) {
                sidebar.classList.remove('hover-expanded');
                html.classList.remove('sidebar-hover-expanded');

                sidebar.querySelectorAll('.collapse.show').forEach((collapseEl) => {
                    const hasActiveChild = collapseEl.querySelector('.nav-link.active');
                    if (!hasActiveChild && window.bootstrap && window.bootstrap.Collapse) {
                        const collapseInstance = window.bootstrap.Collapse.getOrCreateInstance(collapseEl, { toggle: false });
                        collapseInstance.hide();
                    }
                });
            }
        });
    }

    // 4. التبديل بين الوضع الليلي والنهاري (Dark/Light Mode)
    function applyTheme(theme) {
        html.setAttribute('data-bs-theme', theme);
        localStorage.setItem(THEME_KEY, theme);

        if (theme === 'dark') {
            if (themeIconMoon) themeIconMoon.classList.add('d-none');
            if (themeIconSun) themeIconSun.classList.remove('d-none');
        } else {
            if (themeIconMoon) themeIconMoon.classList.remove('d-none');
            if (themeIconSun) themeIconSun.classList.add('d-none');
        }
    }

    const savedTheme = localStorage.getItem(THEME_KEY) || 'light';
    applyTheme(savedTheme);

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', function () {
            const currentTheme = html.getAttribute('data-bs-theme');
            applyTheme(currentTheme === 'dark' ? 'light' : 'dark');
        });
    }

    // 5. إظهار/إخفاء شريط البحث في الهواتف
    if (mobileSearchBtn && mobileSearchBar) {
        mobileSearchBtn.addEventListener('click', function () {
            mobileSearchBar.classList.toggle('show');
            if (mobileSearchBar.classList.contains('show')) {
                const input = mobileSearchBar.querySelector('input');
                if (input) input.focus();
            }
        });
    }

    // 6. تحديث التاريخ الهجري والميلادي تلقائياً
    const dateContainer = document.getElementById('topNavbarDate');
    if (dateContainer) {
        try {
            const now = new Date();
            const gregorianStr = new Intl.DateTimeFormat('ar-EG', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            }).format(now);

            const hijriStr = new Intl.DateTimeFormat('ar-SA-u-ca-islamic', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            }).format(now);

            dateContainer.innerHTML = `
                <span class="gregorian-date">${gregorianStr}</span>
                <span class="date-separator mx-1">|</span>
                <span class="hijri-date">${hijriStr}</span>
            `;
        } catch (e) {
            // الإبقاء على التاريخ الافتراضي في HTML
        }
    }
});