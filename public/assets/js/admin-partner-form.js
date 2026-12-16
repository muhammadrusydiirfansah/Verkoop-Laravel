document.addEventListener('DOMContentLoaded', () => {
    const nameInput = document.querySelector('#partner-name');
    const slugInput = document.querySelector('#partner-slug');

    if (!nameInput || !slugInput) {
        return;
    }

    const slugify = value => value
        .normalize('NFKD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');

    let slugWasEdited = slugInput.value !== slugify(nameInput.value);

    slugInput.addEventListener('input', () => {
        slugWasEdited = slugInput.value.trim() !== ''
            && slugInput.value !== slugify(nameInput.value);
    });

    nameInput.addEventListener('input', () => {
        if (!slugWasEdited) {
            slugInput.value = slugify(nameInput.value);
        }
    });
});
