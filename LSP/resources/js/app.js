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

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeAlerts, { once: true });
} else {
    initializeAlerts();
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
