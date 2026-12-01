import './landing';
import './peserta';
import './dashboard';
import './file-upload';

const initializeAlerts = () => {
    document.querySelectorAll('[data-alert]').forEach((alert) => {
        const dismiss = () => {
            if (alert.dataset.dismissed === 'true') return;

            alert.dataset.dismissed = 'true';
            alert.classList.add('translate-y-1', 'opacity-0');

            window.setTimeout(() => alert.remove(), 300);
        };

        const timeout = Number(alert.dataset.autoDismiss || 4500);
        window.setTimeout(dismiss, timeout);
        alert.querySelector('[data-dismiss-alert]')?.addEventListener('click', dismiss);
    });
};

const initializeConfirmationModal = () => {
    const modal = document.getElementById('site-confirmation-modal');

    if (!modal) return;

    const title = modal.querySelector('[data-confirm-title]');
    const message = modal.querySelector('[data-confirm-message]');
    const icon = modal.querySelector('[data-confirm-icon]');
    const submitButton = modal.querySelector('[data-confirm-submit]');
    let pendingForm = null;

    const variants = {
        default: {
            icon: ['bg-indigo-50', 'text-indigo-600'],
            button: ['bg-indigo-600', 'hover:bg-indigo-700'],
        },
        success: {
            icon: ['bg-emerald-50', 'text-emerald-600'],
            button: ['bg-emerald-600', 'hover:bg-emerald-700'],
        },
        danger: {
            icon: ['bg-rose-50', 'text-rose-600'],
            button: ['bg-rose-600', 'hover:bg-rose-700'],
        },
        warning: {
            icon: ['bg-amber-50', 'text-amber-600'],
            button: ['bg-amber-600', 'hover:bg-amber-700'],
        },
    };

    const close = () => {
        if (modal.open) modal.close();

        pendingForm = null;
        document.documentElement.classList.remove('overflow-hidden');
    };

    const open = (form) => {
        const variant = variants[form.dataset.confirmVariant] ?? variants.default;

        title.textContent = form.dataset.confirmTitle || 'Konfirmasi tindakan';
        message.textContent = form.dataset.confirmMessage ||
            'Periksa kembali tindakan ini sebelum melanjutkan.';

        icon.classList.remove(
            ...Object.values(variants).flatMap((item) => item.icon)
        );
        icon.classList.add(...variant.icon);

        submitButton.classList.remove(
            ...Object.values(variants).flatMap((item) => item.button)
        );
        submitButton.classList.add(...variant.button);

        pendingForm = form;
        document.documentElement.classList.add('overflow-hidden');
        modal.showModal();
    };

    document.addEventListener('submit', (event) => {
        const form = event.target.closest?.('[data-confirm-form]');

        if (!form) return;

        if (form.dataset.confirmed === 'true') {
            delete form.dataset.confirmed;
            return;
        }

        event.preventDefault();
        event.stopPropagation();
        open(form);
    }, true);

    modal.addEventListener('click', (event) => {
        if (event.target === modal || event.target.closest('[data-confirm-cancel]')) {
            close();
        }
    });

    modal.addEventListener('cancel', (event) => {
        event.preventDefault();
        close();
    });

    submitButton.addEventListener('click', () => {
        if (!pendingForm) return;

        const form = pendingForm;
        pendingForm = null;
        form.dataset.confirmed = 'true';
        close();
        form.requestSubmit();
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        initializeAlerts();
        initializeConfirmationModal();
    }, { once: true });
} else {
    initializeAlerts();
    initializeConfirmationModal();
}

document.addEventListener('click', (event) => {

    const button = event.target.closest(
        '[data-password-toggle]'
    );

    if (!button) return;

    const input = document.getElementById(
        button.dataset.passwordToggle
    );

    if (!input) return;

    const isHidden = input.type === 'password';

    input.type = isHidden ? 'text' : 'password';

    button.querySelector('[data-eye-open]')
        ?.classList.toggle('hidden', isHidden);

    button.querySelector('[data-eye-closed]')
        ?.classList.toggle('hidden', !isHidden);

    button.setAttribute(
        'aria-label',
        isHidden
            ? 'Sembunyikan password'
            : 'Tampilkan password'
    );

    button.setAttribute(
        'aria-pressed',
        String(isHidden)
    );

});
