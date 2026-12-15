import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = [ 'button', 'menu'];

    toggle() {
        const open = this.menuTarget.classList.toggle('is-open');
        this.buttonTarget.setAttribute('aria-expanded', String(open));
    }
}
