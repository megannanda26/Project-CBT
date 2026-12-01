const initLogoutModal = () => {
    const modal = document.getElementById('logout-modal');
    const form = document.getElementById('logout-form');

    if (!modal || !form) {
        return;
    }

    const panel = modal.querySelector('[data-logout-panel]');
    const cancelButton = modal.querySelector('[data-logout-cancel]');
    const confirmButton = modal.querySelector('[data-logout-confirm]');
    const triggers = document.querySelectorAll('[data-logout-trigger]');

    let lastFocusedElement = null;
    let isOpen = false;

    const open = () => {
        if (isOpen) {
            return;
        }

        isOpen = true;
        lastFocusedElement = document.activeElement;

        modal.classList.replace('hidden', 'flex');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('overflow-hidden');

        requestAnimationFrame(() => {
            modal.classList.remove('opacity-0');
            panel.classList.remove('opacity-0', 'scale-95');
            panel.classList.add('scale-100');
        });

        window.setTimeout(() => cancelButton.focus(), 60);
    };

    const close = () => {
        if (!isOpen) {
            return;
        }

        isOpen = false;

        modal.classList.add('opacity-0');
        panel.classList.remove('scale-100');
        panel.classList.add('opacity-0', 'scale-95');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('overflow-hidden');

        window.setTimeout(() => {
            modal.classList.replace('flex', 'hidden');

            if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
                lastFocusedElement.focus();
            }
        }, 200);
    };

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            open();
        });
    });

    cancelButton.addEventListener('click', close);
    confirmButton.addEventListener('click', () => {
        confirmButton.disabled = true;
        confirmButton.textContent = 'Keluar...';
        form.requestSubmit();
    });

    // Klik area gelap di luar panel untuk menutup.
    modal.addEventListener('click', (event) => {
        if (event.target === modal || event.target.hasAttribute('data-logout-backdrop')) {
            close();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (!isOpen) {
            return;
        }

        if (event.key === 'Escape') {
            close();
            return;
        }

        // Jaga fokus tetap di dalam modal.
        if (event.key === 'Tab') {
            const focusable = [cancelButton, confirmButton];
            const first = focusable[0];
            const last = focusable[focusable.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });
};

const initSidebar = () => {
    const toggleBtn = document.getElementById('sidebar-toggle-btn');
    const closeBtn = document.getElementById('sidebar-close-btn');
    const panel = document.getElementById('sidebar-panel');
    const backdrop = document.getElementById('sidebar-backdrop');
    const collapseToggleBtn = document.getElementById('sidebar-collapse-toggle-btn');
    const collapseIcon = document.getElementById('sidebar-collapse-icon');

    if (!panel) {
        return;
    }

    // --- Mode Mobile Drawer (Slide in/out) ---
    const openMobileDrawer = () => {
        panel.classList.remove('-translate-x-full');
        if (backdrop) {
            backdrop.classList.remove('hidden');
        }
        document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
    };

    const closeMobileDrawer = () => {
        panel.classList.add('-translate-x-full');
        if (backdrop) {
            backdrop.classList.add('hidden');
        }
        document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
    };

    if (toggleBtn) {
        toggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            openMobileDrawer();
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', closeMobileDrawer);
    }

    if (backdrop) {
        backdrop.addEventListener('click', closeMobileDrawer);
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !panel.classList.contains('-translate-x-full')) {
            closeMobileDrawer();
        }
    });

    // --- Mode Desktop Floating: Collapse / Expand & Hover ---
    let hoverTimer = null;
    let suppressHoverUntilLeave = false;

    const expandSidebar = () => {
        clearTimeout(hoverTimer);
        panel.classList.remove('is-collapsed');
        panel.dataset.collapsed = 'false';
        if (collapseIcon) {
            collapseIcon.classList.remove('rotate-180');
        }
    };

    const collapseSidebar = () => {
        clearTimeout(hoverTimer);
        panel.classList.add('is-collapsed');
        panel.dataset.collapsed = 'true';
        if (collapseIcon) {
            collapseIcon.classList.add('rotate-180');
        }
    };

    if (collapseToggleBtn) {
        collapseToggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isCurrentlyCollapsed = panel.classList.contains('is-collapsed');

            if (isCurrentlyCollapsed) {
                panel.dataset.manualPinned = 'true';
                suppressHoverUntilLeave = false;
                expandSidebar();
            } else if (panel.dataset.manualPinned === 'true') {
                panel.dataset.manualPinned = 'false';
                suppressHoverUntilLeave = true;
                collapseSidebar();
            } else {
                // Sedang terbuka karena hover, user klik tombol tutup -> tutup hingga cursor keluar
                suppressHoverUntilLeave = true;
                collapseSidebar();
            }
        });
    }

    // Auto-expand saat kursor masuk ke sidebar di desktop (jika tidak ditekan tutup sementara)
    panel.addEventListener('mouseenter', () => {
        if (window.innerWidth >= 1024 && !suppressHoverUntilLeave && panel.dataset.manualPinned !== 'true') {
            expandSidebar();
        }
    });

    // Auto-collapse saat kursor keluar dari sidebar menuju ke tengah halaman
    panel.addEventListener('mouseleave', () => {
        suppressHoverUntilLeave = false;
        if (window.innerWidth >= 1024 && panel.dataset.manualPinned !== 'true' && !panel.classList.contains('is-collapsed')) {
            hoverTimer = setTimeout(() => {
                collapseSidebar();
            }, 150);
        }
    });
};

const initGeneralMobileMenu = () => {
    const toggleBtn = document.getElementById('general-menu-toggle-btn');
    const menu = document.getElementById('general-mobile-menu');

    if (!toggleBtn || !menu) {
        return;
    }

    toggleBtn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });
};

document.addEventListener('DOMContentLoaded', () => {
    initLogoutModal();
    initSidebar();
    initGeneralMobileMenu();
});

