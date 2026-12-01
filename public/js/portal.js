document.querySelectorAll('[data-flash]').forEach((toast) => {
    let timeout;

    function dismiss() {
        window.clearTimeout(timeout);
        if (toast.hasAttribute('data-closing')) return;

        toast.setAttribute('data-closing', '');
        window.setTimeout(() => toast.remove(), 220);
    }

    function schedule() {
        if (toast.dataset.flash !== 'success' || toast.hasAttribute('data-closing')) return;

        window.clearTimeout(timeout);
        timeout = window.setTimeout(dismiss, 6000);
    }

    toast.querySelector('[data-close-flash]').addEventListener('click', dismiss);
    toast.addEventListener('mouseenter', () => window.clearTimeout(timeout));
    toast.addEventListener('mouseleave', schedule);
    toast.addEventListener('focusin', () => window.clearTimeout(timeout));
    toast.addEventListener('focusout', schedule);
    schedule();
});

document.querySelectorAll('[data-cover-upload]').forEach((upload) => {
    const input = upload.querySelector('[data-cover-input]');
    const remove = upload.querySelector('[data-cover-remove]');
    const preview = upload.querySelector('[data-cover-preview]');
    const image = upload.querySelector('[data-cover-preview-image]');
    let localUrl;

    function refresh() {
        if (localUrl) URL.revokeObjectURL(localUrl);

        const file = input.files[0];
        localUrl = file ? URL.createObjectURL(file) : null;
        const source = localUrl || (remove?.checked ? '' : image.dataset.currentCover);
        preview.hidden = !source;

        if (source) {
            image.src = source;
        } else {
            image.removeAttribute('src');
        }
    }

    input.addEventListener('change', () => {
        if (input.files.length && remove) remove.checked = false;
        refresh();
    });
    remove?.addEventListener('change', () => {
        if (remove.checked) input.value = '';
        refresh();
    });
});

document.querySelectorAll('[data-image-fallback]').forEach((image) => {
    function restore() {
        const fallback = image.dataset.imageFallback;
        if (image.getAttribute('src') !== fallback) image.src = fallback;
    }

    image.addEventListener('error', restore);
    if (image.complete && image.naturalWidth === 0) restore();
});
