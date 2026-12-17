document.querySelectorAll('[data-confirm]').forEach(form => {
    form.addEventListener('submit', event => {
        if (!confirm(form.dataset.confirm)) event.preventDefault();
    });
});

const form = document.querySelector('.customize');
if (form) {
    const sizes = [...form.querySelectorAll('.sizes input')];
    const recalculate = () => {
        const unit = Number(form.querySelector('[data-price]:checked')?.dataset.price || 0);
        const total = sizes.reduce((sum, input) => sum + (input.valueAsNumber || 0), 0);
        sizes[0].setCustomValidity(total > 0 ? '' : 'Masukkan minimal satu potong.');
        form.querySelector('output').value = 'Rp' + (unit * total).toLocaleString('id-ID');
    };
    form.querySelectorAll('[data-step]').forEach(button => {
        button.addEventListener('click', () => {
            const input = button.parentElement.querySelector('input');
            input.stepUp(Number(button.dataset.step));
            recalculate();
        });
    });
    form.addEventListener('input', recalculate);
    recalculate();

    const image = form.querySelector('.upload img');
    form.elements.design.addEventListener('change', event => {
        const file = event.target.files[0];
        if (image.src) URL.revokeObjectURL(image.src);
        image.hidden = !file;
        form.querySelector('.upload span').hidden = !!file;
        if (file) image.src = URL.createObjectURL(file);
    });
}

const checkout = document.querySelector('.checkout');
if (checkout && checkout.elements.metode) {
    const toggle = () => {
        checkout.querySelectorAll('[data-method]').forEach(section => {
            section.hidden = section.dataset.method !== checkout.elements.metode.value;
            const proof = section.querySelector('input');
            if (proof) {
                proof.disabled = section.hidden;
                proof.required = !section.hidden;
            }
        });
    };
    checkout.addEventListener('change', toggle);
    toggle();
}

document.querySelectorAll('[data-slide]').forEach(button => {
    button.addEventListener('click', () => {
        const photo = document.querySelector('[data-gallery]');
        [photo.src, photo.dataset.gallery] = [photo.dataset.gallery, photo.src];
    });
});
