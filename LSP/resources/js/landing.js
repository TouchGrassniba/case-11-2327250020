// ==================================================
// 1. PRELOADER ANIMATION
// ==================================================

function playHomePreloader() {

    const preloader = document.getElementById(
        'home-preloader'
    );

    if (!preloader || preloader.hidden) {
        return Promise.resolve();
    }

    const track = preloader.querySelector(
        '[data-preloader-track]'
    );

    const percentage = preloader.querySelector(
        '[data-preloader-percent]'
    );

    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    function finish() {
        preloader.hidden = true;

        document.documentElement.classList.remove(
            'overflow-hidden'
        );
    }

    if (!track || !percentage || reducedMotion.matches) {
        finish();

        return Promise.resolve();
    }

    const duration = 1600;

    return new Promise((resolve) => {

        const startTime = performance.now();

        function animate(currentTime) {

            // Berhenti jika preloader sudah ditutup
            if (preloader.hidden || reducedMotion.matches) {
                finish();
                resolve();
                return;
            }

            const elapsed = currentTime - startTime;

            const progress = Math.min(
                elapsed / duration,
                1
            );

            // Easing animation
            const eased = 1 - Math.pow(
                1 - progress,
                1.5
            );

            const value = Math.floor(eased * 100);

            // Update progress bar
            track.style.setProperty(
                '--loading-progress',
                `${value}%`
            );

            // Update persentase
            percentage.textContent = `${value}%`;

            if (progress < 1) {

                requestAnimationFrame(animate);

            } else {

                percentage.textContent = '100%';

                track.style.setProperty(
                    '--loading-progress',
                    '100%'
                );

                // Fade-out animation
                setTimeout(() => {

                    preloader.classList.add(
                        'opacity-0',
                        'pointer-events-none'
                    );

                    setTimeout(() => {

                        finish();

                        resolve();

                    }, 350);

                }, 100);

            }

        }

        requestAnimationFrame(animate);

    });

}


// ==================================================
// 2. STICKY NAVBAR ANIMATION
// ==================================================

function initStickyNavbar(navbar) {

    function updateNavbar() {

        const scrolled = window.scrollY > 20;

        navbar.classList.toggle(
            'shadow-sm',
            scrolled
        );

        navbar.classList.toggle(
            'border-slate-200',
            scrolled
        );

        navbar.classList.toggle(
            'border-transparent',
            !scrolled
        );

    }

    updateNavbar();

    window.addEventListener(
        'scroll',
        updateNavbar,
        { passive: true }
    );

}


// ==================================================
// 3. MOBILE NAVIGATION
// ==================================================

function initMobileNavigation() {

    const mobileNav = document.querySelector(
        '[data-mobile-nav]'
    );

    if (!mobileNav) return;

    // Menutup menu ketika link diklik
    mobileNav.querySelectorAll('a').forEach((link) => {

        link.addEventListener('click', () => {

            mobileNav.removeAttribute('open');

        });

    });

    // Menutup menu ketika klik di luar navbar
    document.addEventListener('click', (event) => {

        if (
            mobileNav.open &&
            !mobileNav.contains(event.target)
        ) {

            mobileNav.removeAttribute('open');

        }

    });

    // Menutup menu menggunakan tombol Escape
    document.addEventListener('keydown', (event) => {

        if (event.key === 'Escape' && mobileNav.open) {

            mobileNav.removeAttribute('open');

            mobileNav.querySelector('summary')?.focus();

        }

    });

    // Menutup menu ketika beralih ke desktop
    window.addEventListener('resize', () => {

        if (window.innerWidth >= 1024) {

            mobileNav.removeAttribute('open');

        }

    });

}


// ==================================================
// 4. SCROLL REVEAL ANIMATION
// ==================================================

function initScrollReveal(preloaderFinished) {

    const elements = document.querySelectorAll(
        '[data-reveal]'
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

    const revealed = new WeakSet();

    // Menampilkan elemen
    function reveal(element) {

        element.classList.remove(
            'opacity-0',
            'translate-y-8'
        );

        element.classList.add(
            'opacity-100',
            'translate-y-0'
        );

        revealed.add(element);

        observer.unobserve(element);

    }

    // Intersection Observer
    const observer = new IntersectionObserver(
        (entries) => {

            entries.forEach((entry) => {

                if (entry.isIntersecting) {

                    reveal(entry.target);

                }

            });

        },
        {
            threshold: 0.1,
            rootMargin: '0px 0px -30px 0px',
        }
    );

    // Menentukan kondisi awal elemen
    elements.forEach((element) => {

        element.classList.add(
            'opacity-0',
            'translate-y-8',
            'transition',
            'duration-700',
            'ease-out',
            'motion-reduce:transition-none'
        );

        // Mendukung navigasi keyboard
        element.addEventListener('focusin', () => {

            reveal(element);

        });

    });

    // Menunggu preloader selesai sebelum memulai animasi
    preloaderFinished.then(() => {

        requestAnimationFrame(() => {

            requestAnimationFrame(() => {

                elements.forEach((element) => {

                    if (revealed.has(element)) return;

                    if (reducedMotion.matches) {
                        reveal(element);
                        return;
                    }

                    observer.observe(element);

                });

            });

        });

    });

    // Menangani perubahan preferensi animasi
    reducedMotion.addEventListener('change', (event) => {

        if (event.matches) {

            elements.forEach((element) => {

                reveal(element);

            });

            observer.disconnect();

        }

    });

}


// ==================================================
// 5. LANDING PAGE INITIALIZATION
// ==================================================

function initLandingPage() {

    const navbar = document.querySelector(
        '[data-public-navbar]'
    );

    // Jangan dijalankan pada halaman selain landing page
    if (!navbar) return;

    // Jalankan preloader
    const preloaderFinished = playHomePreloader();

    // Inisialisasi sticky navbar
    initStickyNavbar(navbar);

    // Inisialisasi navigasi mobile
    initMobileNavigation();

    // Inisialisasi scroll reveal
    initScrollReveal(preloaderFinished);

}


// ==================================================
// 6. DOM INITIALIZATION
// ==================================================

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initLandingPage
    );

} else {

    initLandingPage();

}