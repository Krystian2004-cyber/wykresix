import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = [ 'button', 'menu'];

    toggle() {
        this.setOpen(!this.menuTarget.classList.contains('is-open'));
    }

    close() {
        if (this.menuTarget.classList.contains('is-open')) {
            this.setOpen(false);
            this.buttonTarget.focus();
        }
    }

    setOpen(open) {
        this.menuTarget.classList.toggle('is-open', open);
        this.buttonTarget.classList.toggle('is-active', open);
        this.buttonTarget.setAttribute('aria-expanded', String(open));
    }
}
