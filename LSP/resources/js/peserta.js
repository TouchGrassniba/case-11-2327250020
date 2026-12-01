// ==================================================
// 1. NAVBAR DROPDOWNS
// ==================================================

function initPesertaNavigation() {

    const dropdowns = document.querySelectorAll(
        '[data-peserta-dropdown]'
    );

    if (!dropdowns.length) return;

    // Tutup dropdown lain saat salah satunya dibuka
    dropdowns.forEach((dropdown) => {

        dropdown.addEventListener('toggle', () => {

            if (!dropdown.open) return;

            dropdowns.forEach((other) => {

                if (other !== dropdown) {

                    other.removeAttribute('open');

                }

            });

        });

        // Tutup menu setelah link diklik
        dropdown.querySelectorAll('a')
            .forEach((link) => {

                link.addEventListener('click', () => {

                    dropdown.removeAttribute('open');

                });

            });

    });

    // Outside click
    document.addEventListener('click', (event) => {

        dropdowns.forEach((dropdown) => {

            if (
                dropdown.open &&
                !dropdown.contains(event.target)
            ) {

                dropdown.removeAttribute('open');

            }

        });

    });

    // Escape key
    document.addEventListener('keydown', (event) => {

        if (event.key !== 'Escape') return;

        dropdowns.forEach((dropdown) => {

            if (dropdown.open) {

                dropdown.removeAttribute('open');

                dropdown.querySelector('summary')
                    ?.focus();

            }

        });

    });

    // Reset dropdown saat breakpoint berubah
    const desktop = window.matchMedia(
        '(min-width: 1280px)'
    );

    desktop.addEventListener('change', () => {

        dropdowns.forEach((dropdown) => {

            dropdown.removeAttribute('open');

        });

    });

}


// ==================================================
// 2. FLOATING NOTIFICATION PANEL
// ==================================================

function initPesertaNotifications() {

    const dialog = document.querySelector(
        '[data-notification-dialog]'
    );

    const openButton = document.querySelector(
        '[data-open-notifications]'
    );

    if (!dialog || !openButton) return;

    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    function openNotifications() {

        if (dialog.open) return;

        document.querySelectorAll(
            '[data-peserta-dropdown]'
        ).forEach((dropdown) => {

            dropdown.removeAttribute('open');

        });

        if (!reducedMotion.matches) {

            dialog.classList.add(
                'opacity-0',
                'translate-y-4',
                'transition',
                'duration-200',
                'ease-out',
                'motion-reduce:transition-none'
            );

        }

        dialog.showModal();

        openButton.setAttribute(
            'aria-expanded',
            'true'
        );

        document.documentElement.classList.add(
            'overflow-hidden'
        );

        // Slide-up dan fade-in
        requestAnimationFrame(() => {

            requestAnimationFrame(() => {

                if (!dialog.open) return;

                dialog.classList.remove(
                    'opacity-0',
                    'translate-y-4'
                );

            });

        });

    }

    function closeNotifications() {

        if (dialog.open) {

            dialog.close();

        }

    }

    openButton.addEventListener(
        'click',
        openNotifications
    );

    dialog.querySelector(
        '[data-close-notifications]'
    )?.addEventListener(
        'click',
        closeNotifications
    );

    // Tutup ketika backdrop diklik
    dialog.addEventListener('click', (event) => {

        if (event.target === dialog) {

            closeNotifications();

        }

    });

    // Reset setelah dialog ditutup
    dialog.addEventListener('close', () => {

        dialog.classList.remove(
            'opacity-0',
            'translate-y-4'
        );

        document.documentElement.classList.remove(
            'overflow-hidden'
        );

        openButton.setAttribute(
            'aria-expanded',
            'false'
        );

        openButton.focus();

    });

}


// ==================================================
// 3. PESERTA SCROLL REVEAL
// ==================================================

function initPesertaReveal() {

    const elements = document.querySelectorAll(
        '[data-peserta-reveal]'
    );

    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    if (
        !elements.length ||
        reducedMotion.matches ||
        !('IntersectionObserver' in window)
    ) {

        return;

    }

    const delays = [
        'delay-0',
        'delay-100',
        'delay-200',
    ];

    function reveal(element, immediate = false) {

        if (immediate) {

            element.classList.remove(
                'transition',
                'duration-700',
                ...delays
            );

        }

        element.classList.remove(
            'opacity-0',
            'translate-y-4'
        );

        observer.unobserve(element);

    }

    const observer = new IntersectionObserver(
        (entries) => {

            entries.forEach((entry) => {

                if (entry.isIntersecting) {

                    reveal(entry.target);

                }

            });

        },
        {
            threshold: 0.05,
        }
    );

    // Kondisi awal
    elements.forEach((element, index) => {

        element.classList.add(
            'opacity-0',
            'translate-y-4',
            'transition',
            'duration-700',
            'ease-out',
            'motion-reduce:transition-none',
            delays[index % delays.length]
        );

        element.addEventListener('focusin', () => {

            reveal(element, true);

        });

    });

    // Mulai observasi setelah kondisi awal diterapkan
    requestAnimationFrame(() => {

        requestAnimationFrame(() => {

            elements.forEach((element) => {

                if (element.classList.contains('opacity-0')) {

                    observer.observe(element);

                }

            });

        });

    });

    // Mendukung perubahan preferensi reduced motion
    reducedMotion.addEventListener('change', (event) => {

        if (event.matches) {

            elements.forEach((element) => {

                reveal(element, true);

            });

            observer.disconnect();

        }

    });

}


// ==================================================
// 4. INITIALIZATION
// ==================================================

function initPesertaPage() {

    const notificationDialog = document.querySelector(
        '[data-notification-dialog]'
    );

    // Hanya berjalan pada halaman dengan peserta-layout
    if (!notificationDialog) return;

    initPesertaNavigation();

    initPesertaNotifications();

    initPesertaReveal();

}

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initPesertaPage
    );

} else {

    initPesertaPage();

}