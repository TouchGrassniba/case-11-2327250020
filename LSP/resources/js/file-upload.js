function initFileUploads() {

    document.querySelectorAll('[data-file-upload]')
        .forEach((container) => {

            const input = container.querySelector(
                '[data-file-input]'
            );

            const preview = container.querySelector(
                '[data-file-preview]'
            );

            const placeholder = container.querySelector(
                '[data-file-placeholder]'
            );

            const reset = container.querySelector(
                '[data-file-reset]'
            );

            if (!input || !preview || !placeholder || !reset) {
                return;
            }

            const existingUrl = preview.dataset.existingUrl;

            let objectUrl = null;

            function releasePreview() {

                if (objectUrl) {

                    URL.revokeObjectURL(objectUrl);

                    objectUrl = null;

                }

            }

            function restorePreview() {

                releasePreview();

                if (existingUrl) {

                    preview.src = existingUrl;
                    preview.hidden = false;
                    placeholder.hidden = true;

                } else {

                    preview.removeAttribute('src');
                    preview.hidden = true;
                    placeholder.hidden = false;

                }

                reset.hidden = true;

            }

            input.addEventListener('change', () => {

                const file = input.files?.[0];

                restorePreview();

                if (!file) return;

                reset.hidden = false;

                const supportedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp',
                ];

                if (!supportedTypes.includes(file.type)) {
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    return;
                }

                objectUrl = URL.createObjectURL(file);

                preview.src = objectUrl;

                preview.hidden = false;

                placeholder.hidden = true;

            });

            reset.addEventListener('click', () => {

                input.value = '';

                restorePreview();

            });

        });

}

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initFileUploads
    );

} else {

    initFileUploads();

}