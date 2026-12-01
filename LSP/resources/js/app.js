import './landing';
import './peserta';
import './dashboard';
import './file-upload';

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