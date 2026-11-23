import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';

Alpine.plugin(focus);
window.Alpine = Alpine;

/**
 * Toast stack — dispatch a toast from anywhere:
 *   window.toast('Saved!', 'success')
 * or from Blade/Alpine: $dispatch('toast', { message: 'Saved!', type: 'success' })
 */
window.toast = (message, type = 'success') => {
    window.dispatchEvent(new CustomEvent('toast', { detail: { message, type } }));
};

Alpine.data('toasts', () => ({
    items: [],
    init() {
        window.addEventListener('toast', (e) => this.push(e.detail));
    },
    push({ message, type = 'success' }) {
        const id = Date.now() + Math.random();
        this.items.push({ id, message, type });
        setTimeout(() => this.remove(id), 4000);
    },
    remove(id) {
        this.items = this.items.filter((t) => t.id !== id);
    },
}));

/**
 * Global confirm dialog — any form/button with data-confirm="Message"
 * is intercepted and must be confirmed in the styled modal first.
 */
Alpine.data('confirmDialog', () => ({
    open: false,
    message: '',
    _pending: null,

    init() {
        document.addEventListener('submit', (e) => {
            const msg = e.target.dataset?.confirm;
            if (!msg || this.open) return;
            e.preventDefault();
            this.ask(msg, () => {
                delete e.target.dataset.confirm;
                e.target.requestSubmit();
            });
        });

        document.addEventListener('click', (e) => {
            const el = e.target.closest('[data-confirm]');
            if (!el || el.tagName === 'FORM' || this.open) return;
            e.preventDefault();
            this.ask(el.dataset.confirm, () => {
                delete el.dataset.confirm;
                el.click();
            });
        });
    },

    ask(message, onConfirm) {
        this.message = message;
        this._pending = onConfirm;
        this.open = true;
    },

    confirm() {
        this.open = false;
        this._pending?.();
        this._pending = null;
    },

    cancel() {
        this.open = false;
        this._pending = null;
    },
}));

/** Prevent double-submit: disable submit buttons while a form is submitting. */
document.addEventListener('submit', (e) => {
    const btn = e.target.querySelector('[type="submit"]');
    if (!btn || btn.disabled) return;
    btn.disabled = true;
    btn.classList.add('opacity-70', 'cursor-not-allowed');
    const label = btn.querySelector('[data-label]');
    if (label) {
        label.dataset.original = label.textContent;
        label.textContent = btn.dataset.loading || 'Working…';
    }
});

Alpine.start();
