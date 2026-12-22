document.addEventListener('DOMContentLoaded', () => {
    const themeToggles = document.querySelectorAll('[data-theme-toggle]');
    const updateThemeIcons = () => {
        const isDark = document.documentElement.classList.contains('dark');
        document.querySelectorAll('[data-theme-icon-sun]').forEach((el) => {
            el.classList.toggle('hidden', !isDark);
        });
        document.querySelectorAll('[data-theme-icon-moon]').forEach((el) => {
            el.classList.toggle('hidden', isDark);
        });
    };

    themeToggles.forEach((btn) => {
        btn.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('sf-theme', isDark ? 'dark' : 'light');
            updateThemeIcons();
        });
    });
    updateThemeIcons();

    const sidebar = document.querySelector('[data-sidebar]');
    const sidebarBackdrop = document.querySelector('[data-sidebar-backdrop]');
    const openSidebar = () => {
        if (!sidebar || !sidebarBackdrop) return;
        sidebar.classList.remove('-translate-x-full');
        sidebarBackdrop.classList.remove('hidden');
    };
    const closeSidebar = () => {
        if (!sidebar || !sidebarBackdrop) return;
        sidebar.classList.add('-translate-x-full');
        sidebarBackdrop.classList.add('hidden');
    };

    document.querySelectorAll('[data-sidebar-open]').forEach((btn) => btn.addEventListener('click', openSidebar));
    document.querySelectorAll('[data-sidebar-close]').forEach((btn) => btn.addEventListener('click', closeSidebar));

    document.querySelectorAll('[data-dropdown-toggle]').forEach((toggle) => {
        toggle.addEventListener('click', (event) => {
            event.stopPropagation();
            const targetId = toggle.getAttribute('data-dropdown-toggle');
            const menu = targetId ? document.getElementById(targetId) : null;
            document.querySelectorAll('[data-dropdown-menu]').forEach((other) => {
                if (other !== menu) other.classList.add('hidden');
            });
            if (menu) menu.classList.toggle('hidden');
        });
    });

    document.addEventListener('click', () => {
        document.querySelectorAll('[data-dropdown-menu]').forEach((menu) => menu.classList.add('hidden'));
    });

    document.querySelectorAll('[data-dropdown-menu]').forEach((menu) => {
        menu.addEventListener('click', (event) => event.stopPropagation());
    });

    document.querySelectorAll('[data-toast]').forEach((toast) => {
        const closeBtn = toast.querySelector('[data-toast-close]');
        const dismiss = () => {
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 220);
        };
        if (closeBtn) closeBtn.addEventListener('click', dismiss);
        setTimeout(dismiss, 5000);
    });

    const confirmModal = document.getElementById('sf-confirm-modal');
    const confirmMessage = document.getElementById('sf-confirm-message');
    const confirmTitle = document.getElementById('sf-confirm-title');
    const confirmActionBtn = document.getElementById('sf-confirm-accept');
    let pendingForm = null;

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!confirmModal || form.dataset.confirmed === 'true') {
                return;
            }
            event.preventDefault();
            pendingForm = form;
            if (confirmTitle) confirmTitle.textContent = form.dataset.confirmTitle || 'Confirm action';
            if (confirmMessage) confirmMessage.textContent = form.dataset.confirm || 'Are you sure you want to continue?';
            confirmModal.classList.remove('hidden');
            confirmModal.classList.add('flex');
        });
    });

    const closeConfirmModal = () => {
        if (!confirmModal) return;
        confirmModal.classList.add('hidden');
        confirmModal.classList.remove('flex');
        pendingForm = null;
    };

    document.querySelectorAll('[data-confirm-cancel]').forEach((btn) => btn.addEventListener('click', closeConfirmModal));

    if (confirmActionBtn) {
        confirmActionBtn.addEventListener('click', () => {
            if (pendingForm) {
                pendingForm.dataset.confirmed = 'true';
                pendingForm.submit();
            }
            closeConfirmModal();
        });
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeConfirmModal();
            closeSidebar();
            document.querySelectorAll('[data-dropdown-menu]').forEach((menu) => menu.classList.add('hidden'));
        }
    });

    const replyTabs = document.querySelectorAll('[data-reply-mode]');
    const internalInput = document.getElementById('reply-is-internal');
    const replySubmit = document.getElementById('reply-submit-btn');
    const replyTextarea = document.getElementById('reply-body');
    const replyNotice = document.getElementById('reply-mode-notice');

    replyTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const isInternal = tab.getAttribute('data-reply-mode') === 'internal';
            if (internalInput) internalInput.value = isInternal ? '1' : '0';

            replyTabs.forEach((other) => {
                const active = other === tab;
                other.classList.toggle('bg-white', active && !isInternal);
                other.classList.toggle('dark:bg-slate-800', active && !isInternal);
                other.classList.toggle('text-slate-900', active && !isInternal);
                other.classList.toggle('dark:text-white', active && !isInternal);
                other.classList.toggle('shadow-xs', active);
                other.classList.toggle('bg-amber-50', active && other.getAttribute('data-reply-mode') === 'internal');
                other.classList.toggle('dark:bg-amber-500/15', active && other.getAttribute('data-reply-mode') === 'internal');
                other.classList.toggle('text-amber-800', active && other.getAttribute('data-reply-mode') === 'internal');
                other.classList.toggle('dark:text-amber-300', active && other.getAttribute('data-reply-mode') === 'internal');
                other.classList.toggle('text-slate-600', !active);
                other.classList.toggle('dark:text-slate-400', !active);
            });

            if (replySubmit) {
                replySubmit.textContent = isInternal ? 'Add internal note' : 'Send reply';
                replySubmit.classList.toggle('bg-amber-600', isInternal);
                replySubmit.classList.toggle('hover:bg-amber-700', isInternal);
                replySubmit.classList.toggle('bg-indigo-600', !isInternal);
                replySubmit.classList.toggle('hover:bg-indigo-700', !isInternal);
            }

            if (replyTextarea) {
                replyTextarea.placeholder = isInternal
                    ? 'Write a private note visible only to staff and admins...'
                    : 'Write a reply visible to the customer...';
            }

            if (replyNotice) {
                replyNotice.classList.toggle('hidden', !isInternal);
            }
        });
    });

    document.querySelectorAll('form[data-loading-submit]').forEach((form) => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.classList.add('opacity-70', 'cursor-not-allowed');
            }
        });
    });
});
