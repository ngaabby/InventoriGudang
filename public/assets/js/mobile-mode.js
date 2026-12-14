/**
 * ERP UD. Erick Tobing — Automatic Dual-Mode Controller (Auto / Desktop / Mobile)
 * - Auto mode switches automatically based on screen width (<= 768px) or mobile UA
 * - Manual mode lets users preview Mobile App Mode right on desktop (or Desktop on tablet)
 * - Enhances tables into stacked mobile cards dynamically (supports DataTables & AJAX rows)
 */
(function () {
    const STORAGE_KEY = 'erp_view_mode';
    const MOBILE_BREAKPOINT = 768;

    function getSavedMode() {
        try {
            return localStorage.getItem(STORAGE_KEY) || 'auto';
        } catch (e) {
            return 'auto';
        }
    }

    function isMobileViewport() {
        return window.innerWidth <= MOBILE_BREAKPOINT;
    }

    function shouldUseMobile(mode) {
        if (mode === 'mobile') return true;
        if (mode === 'desktop') return false;
        return isMobileViewport();
    }

    function applyMode(mode) {
        const useMobile = shouldUseMobile(mode);
        if (useMobile) {
            document.body.classList.add('erp-mobile-mode');
        } else {
            document.body.classList.remove('erp-mobile-mode');
            closeMobileDrawer();
        }
        updateModeIndicators(mode, useMobile);
        if (useMobile) {
            enhanceTablesForMobile();
        }
    }

    function updateModeIndicators(mode, useMobile) {
        const labelEl = document.getElementById('modeSwitcherLabel');
        const iconEl = document.getElementById('modeSwitcherIcon');
        if (labelEl) {
            if (mode === 'auto') {
                labelEl.textContent = useMobile ? 'Auto (Mobile)' : 'Auto (Desktop)';
            } else if (mode === 'mobile') {
                labelEl.textContent = 'Mobile';
            } else {
                labelEl.textContent = 'Desktop';
            }
        }
        if (iconEl) {
            iconEl.className = useMobile ? 'fas fa-mobile-alt' : 'fas fa-desktop';
        }
        document.querySelectorAll('[data-set-mode]').forEach(function (el) {
            el.classList.toggle('active', el.getAttribute('data-set-mode') === mode);
        });
    }

    function setMode(mode) {
        try {
            localStorage.setItem(STORAGE_KEY, mode);
        } catch (e) {}
        applyMode(mode);
    }

    function enhanceTablesForMobile() {
        document.querySelectorAll('table').forEach(function (table) {
            // Skip tables that explicitly opt out or have no thead
            if (table.classList.contains('no-mobile-card')) return;
            const headers = Array.from(table.querySelectorAll('thead th')).map(function (th) {
                return th.textContent.trim();
            });
            if (headers.length < 2) return;

            table.classList.add('mobile-card-table');
            table.querySelectorAll('tbody tr').forEach(function (tr) {
                const cells = tr.querySelectorAll('td');
                if (cells.length === 1 && cells[0].hasAttribute('colspan')) return;
                cells.forEach(function (td, idx) {
                    if (headers[idx] && !td.getAttribute('data-label')) {
                        td.setAttribute('data-label', headers[idx]);
                    }
                });
            });
        });
    }

    function openMobileDrawer() {
        const sheet = document.getElementById('mobileDrawerSheet');
        const backdrop = document.getElementById('mobileDrawerBackdrop');
        if (sheet) sheet.classList.add('open');
        if (backdrop) backdrop.classList.add('open');
    }

    function closeMobileDrawer() {
        const sheet = document.getElementById('mobileDrawerSheet');
        const backdrop = document.getElementById('mobileDrawerBackdrop');
        if (sheet) sheet.classList.remove('open');
        if (backdrop) backdrop.classList.remove('open');
    }

    // Expose globally for onclick / debugging
    window.ERPViewMode = {
        set: setMode,
        get: getSavedMode,
        openDrawer: openMobileDrawer,
        closeDrawer: closeMobileDrawer,
        refreshTables: enhanceTablesForMobile
    };

    document.addEventListener('DOMContentLoaded', function () {
        applyMode(getSavedMode());

        // Mode switcher click handlers
        document.querySelectorAll('[data-set-mode]').forEach(function (el) {
            el.addEventListener('click', function (e) {
                e.preventDefault();
                setMode(this.getAttribute('data-set-mode'));
            });
        });

        // Mobile Drawer triggers
        const btnMenu = document.getElementById('btnMobileDrawerOpen');
        const btnClose = document.getElementById('btnMobileDrawerClose');
        const backdrop = document.getElementById('mobileDrawerBackdrop');
        if (btnMenu) btnMenu.addEventListener('click', openMobileDrawer);
        if (btnClose) btnClose.addEventListener('click', closeMobileDrawer);
        if (backdrop) backdrop.addEventListener('click', closeMobileDrawer);

        // Re-evaluate on window resize when in 'auto' mode
        let resizeTimer = null;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function () {
                if (getSavedMode() === 'auto') {
                    applyMode('auto');
                }
            }, 120);
        });

        // Re-tag cells after DataTables redraws or AJAX inserts rows
        if (window.jQuery) {
            window.jQuery(document).on('draw.dt', function () {
                if (document.body.classList.contains('erp-mobile-mode')) {
                    enhanceTablesForMobile();
                }
            });
            window.jQuery(document).ajaxComplete(function () {
                if (document.body.classList.contains('erp-mobile-mode')) {
                    setTimeout(enhanceTablesForMobile, 60);
                }
            });
        }
    });
})();
