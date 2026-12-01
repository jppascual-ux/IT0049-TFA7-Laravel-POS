
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

/*
 * Interface behaviour. Progressive enhancement only: every page and form
 * works without JavaScript, and all validation happens in Laravel.
 */
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Frosted navigation gets a hairline once the page scrolls.
const nav = document.querySelector('.nav');
if (nav) {
    const onScroll = () => nav.classList.toggle('is-scrolled', window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}

// Reveal blocks and play illustrations when they scroll into view.
const watched = document.querySelectorAll('[data-reveal], [data-animate]');
if ('IntersectionObserver' in window && !reduceMotion) {
    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-in');
                io.unobserve(entry.target);
            }
        });
    }, { threshold: 0.18, rootMargin: '0px 0px -40px 0px' });
    watched.forEach((el) => io.observe(el));
} else {
    watched.forEach((el) => el.classList.add('is-in'));
}

// Toast: dismiss after a few seconds or on tap.
const island = document.querySelector('[data-island]');
if (island) {
    const dismiss = () => {
        if (island.classList.contains('is-out')) return;
        island.classList.add('is-out');
        setTimeout(() => island.remove(), 550);
    };
    island.addEventListener('click', dismiss);
    setTimeout(dismiss, 4200);
}

// Ask before deleting a record.
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});

// Avatar picker (user edit form): instant preview, drag and drop, early warning.
// The server still validates the file; this only helps before you submit.
const avatarInput = document.querySelector('[data-avatar-input]');
if (avatarInput) {
    const zone = document.querySelector('[data-avatar-zone]');
    const preview = document.querySelector('[data-avatar-preview]');
    const nameEl = document.querySelector('[data-avatar-name]');
    const note = document.querySelector('[data-avatar-note]');
    const allowed = ['image/jpeg', 'image/png', 'image/webp'];

    const handle = () => {
        const file = avatarInput.files && avatarInput.files[0];
        note.textContent = '';
        nameEl.textContent = file ? file.name : '';
        if (!file) return;
        if (!allowed.includes(file.type)) {
            note.textContent = 'This file will be rejected: choose a JPG, PNG or WebP image.';
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            note.textContent = 'This file will be rejected: it is larger than 2 MB.';
            return;
        }
        const reader = new FileReader();
        reader.onload = (e) => {
            preview.src = e.target.result;
            preview.animate(
                [{ transform: 'scale(.7) rotate(-8deg)', opacity: 0.3 }, { transform: 'none', opacity: 1 }],
                { duration: reduceMotion ? 1 : 600, easing: 'cubic-bezier(.34,1.56,.64,1)' },
            );
        };
        reader.readAsDataURL(file);
    };

    avatarInput.addEventListener('change', handle);
    ['dragenter', 'dragover'].forEach((type) => zone.addEventListener(type, (e) => {
        e.preventDefault();
        zone.classList.add('border-action', 'bg-action/5');
    }));
    ['dragleave', 'drop'].forEach((type) => zone.addEventListener(type, (e) => {
        e.preventDefault();
        zone.classList.remove('border-action', 'bg-action/5');
    }));
    zone.addEventListener('drop', (e) => {
        if (e.dataTransfer && e.dataTransfer.files.length) {
            avatarInput.files = e.dataTransfer.files;
            handle();
        }
    });
}
