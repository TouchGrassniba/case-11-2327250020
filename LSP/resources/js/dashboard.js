function initDashboardSidebar() {

    const dialog = document.querySelector(
        '[data-sidebar-dialog]'
    );

    const openButton = document.querySelector(
        '[data-open-sidebar]'
    );

    if (!dialog || !openButton) return;

    function openSidebar() {

        if (dialog.open) return;

        dialog.showModal();

        openButton.setAttribute(
            'aria-expanded',
            'true'
        );

        document.documentElement.classList.add(
            'overflow-hidden'
        );

    }

    function closeSidebar() {

        if (dialog.open) {
            dialog.close();
        }

    }

    openButton.addEventListener(
        'click',
        openSidebar
    );

    dialog.querySelector('[data-close-sidebar]')
        ?.addEventListener('click', closeSidebar);

    // Menutup ketika backdrop diklik
    dialog.addEventListener('click', (event) => {

        if (event.target === dialog) {
            closeSidebar();
        }

    });

    // Reset setelah dialog ditutup
    dialog.addEventListener('close', () => {

        document.documentElement.classList.remove(
            'overflow-hidden'
        );

        openButton.setAttribute(
            'aria-expanded',
            'false'
        );

        if (window.innerWidth < 1024) {
            openButton.focus();
        }

    });

    // Menutup sidebar saat masuk ke desktop
    const desktop = window.matchMedia(
        '(min-width: 1024px)'
    );

    desktop.addEventListener('change', (event) => {

        if (event.matches) {
            closeSidebar();
        }

    });

}

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initDashboardSidebar
    );

} else {

    initDashboardSidebar();

}