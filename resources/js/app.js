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

const initCustomConfirmModal = () => {
    const modal = document.getElementById('custom-confirm-modal');

    if (!modal) {
        return;
    }

    const panel = modal.querySelector('[data-confirm-panel]');
    const iconBox = modal.querySelector('[data-confirm-icon-box]');
    const icons = {
        danger: modal.querySelector('[data-confirm-icon="danger"]'),
        warning: modal.querySelector('[data-confirm-icon="warning"]'),
        info: modal.querySelector('[data-confirm-icon="info"]'),
    };
    const titleEl = document.getElementById('custom-confirm-title');
    const messageEl = document.getElementById('custom-confirm-message');
    const cancelBtn = modal.querySelector('[data-confirm-cancel]');
    const acceptBtn = modal.querySelector('[data-confirm-accept]');

    const variantStyles = {
        danger: {
            iconBox: 'mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-rose-50 text-rose-600',
            acceptBtn: 'inline-flex flex-1 items-center justify-center rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 focus-visible:ring-offset-2 disabled:cursor-wait disabled:opacity-70 cursor-pointer',
            icon: 'danger',
        },
        warning: {
            iconBox: 'mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-amber-50 text-amber-600',
            acceptBtn: 'inline-flex flex-1 items-center justify-center rounded-xl bg-amber-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-amber-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500 focus-visible:ring-offset-2 disabled:cursor-wait disabled:opacity-70 cursor-pointer',
            icon: 'warning',
        },
        info: {
            iconBox: 'mx-auto flex h-14 w-14 items-center justify-center rounded-xl bg-blue-50 text-blue-900',
            acceptBtn: 'inline-flex flex-1 items-center justify-center rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-blue-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-900 focus-visible:ring-offset-2 disabled:cursor-wait disabled:opacity-70 cursor-pointer',
            icon: 'info',
        },
    };

    let isOpen = false;
    let lastFocusedElement = null;
    let resolvePending = null;
    let pendingForm = null;

    const applyVariant = (variantKey) => {
        const style = variantStyles[variantKey] || variantStyles.danger;
        iconBox.className = style.iconBox;
        acceptBtn.className = style.acceptBtn;

        Object.entries(icons).forEach(([key, svg]) => {
            if (svg) {
                svg.classList.toggle('hidden', key !== style.icon);
            }
        });
    };

    const openDialog = ({
        title = 'Konfirmasi Tindakan',
        message = 'Apakah Anda yakin ingin melanjutkan?',
        confirmText = 'Ya, Lanjutkan',
        cancelText = 'Batal',
        variant = 'danger',
        alertOnly = false,
        form = null,
    } = {}) => {
        if (isOpen) {
            return Promise.resolve(false);
        }

        isOpen = true;
        pendingForm = form;
        lastFocusedElement = document.activeElement;

        applyVariant(variant);
        titleEl.textContent = title;
        messageEl.textContent = message;
        acceptBtn.disabled = false;
        acceptBtn.textContent = confirmText;
        cancelBtn.textContent = cancelText;
        cancelBtn.classList.toggle('hidden', alertOnly);

        modal.classList.replace('hidden', 'flex');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('overflow-hidden');

        requestAnimationFrame(() => {
            modal.classList.remove('opacity-0');
            panel.classList.remove('opacity-0', 'scale-95');
            panel.classList.add('scale-100');
        });

        window.setTimeout(() => {
            (alertOnly ? acceptBtn : cancelBtn).focus();
        }, 60);

        return new Promise((resolve) => {
            resolvePending = resolve;
        });
    };

    const closeDialog = (confirmed = false) => {
        if (!isOpen) {
            return;
        }

        isOpen = false;

        modal.classList.add('opacity-0');
        panel.classList.remove('scale-100');
        panel.classList.add('opacity-0', 'scale-95');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('overflow-hidden');

        const resolver = resolvePending;
        resolvePending = null;

        window.setTimeout(() => {
            modal.classList.replace('flex', 'hidden');

            if (!confirmed && lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
                lastFocusedElement.focus();
            }
        }, 200);

        if (typeof resolver === 'function') {
            resolver(confirmed);
        }
    };

    cancelBtn.addEventListener('click', () => {
        pendingForm = null;
        closeDialog(false);
    });

    acceptBtn.addEventListener('click', () => {
        if (pendingForm) {
            const targetForm = pendingForm;
            pendingForm = null;
            acceptBtn.disabled = true;
            acceptBtn.textContent = 'Memproses...';
            targetForm.dataset.confirmed = 'true';

            if (typeof targetForm.requestSubmit === 'function') {
                targetForm.requestSubmit();
            } else {
                targetForm.submit();
            }
            return;
        }

        closeDialog(true);
    });

    modal.addEventListener('click', (event) => {
        if (event.target === modal || event.target.hasAttribute('data-confirm-backdrop')) {
            pendingForm = null;
            closeDialog(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (!isOpen) {
            return;
        }

        if (event.key === 'Escape') {
            pendingForm = null;
            closeDialog(false);
        }
    });

    // Event delegation untuk seluruh <form data-confirm="..."> (statis maupun AJAX DataTables)
    document.addEventListener('submit', (event) => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm')) {
            return;
        }

        if (form.dataset.confirmed === 'true') {
            delete form.dataset.confirmed;
            return;
        }

        event.preventDefault();

        openDialog({
            title: form.dataset.confirmTitle || 'Konfirmasi Tindakan',
            message: form.dataset.confirm || 'Apakah Anda yakin ingin melanjutkan?',
            confirmText: form.dataset.confirmButton || 'Ya, Lanjutkan',
            cancelText: form.dataset.confirmCancel || 'Batal',
            variant: form.dataset.confirmVariant || 'danger',
            form,
        });
    });

    window.showCustomConfirm = (options = {}) => openDialog({ ...options, alertOnly: false });
    window.showCustomAlert = (options = {}) => openDialog({
        title: options.title || 'Informasi',
        confirmText: options.confirmText || 'Mengerti',
        variant: options.variant || 'info',
        ...options,
        alertOnly: true,
    });
};

document.addEventListener('DOMContentLoaded', () => {
    initLogoutModal();
    initCustomConfirmModal();
    initSidebar();
    initGeneralMobileMenu();
});

