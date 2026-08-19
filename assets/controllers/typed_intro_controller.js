import { Controller } from '@hotwired/stimulus';
import Typed from 'typed.js';

export default class extends Controller {
    static targets = ['text', 'actions', 'container'];

    static values = {
        texts: Array,
    };

    connect() {
        this.index = 0;

        this.typeNext();
    }

    typeNext() {
        if (this.index >= this.textsValue.length) {
            this.actionsTarget.classList.remove('hidden');
            this.containerTarget.classList.add('hidden');

            return;
        }

        this.typed = new Typed(this.textTarget, {
            strings: [this.textsValue[this.index]],
            typeSpeed: 35,
            showCursor: true,
            cursorChar: '▮',

            onComplete: () => {
                this.index++;

                this.timeout = setTimeout(() => {
                    this.typed.destroy();
                    this.typeNext();
                }, 1800);
            },
        });
    }

    restart() {
        clearTimeout(this.timeout);
        this.typed?.destroy();

        this.index = 0;

        this.actionsTarget.classList.add('hidden');
        this.containerTarget.classList.remove('hidden');
        this.textTarget.textContent = '';

        this.typeNext();
    }

    disconnect() {
        clearTimeout(this.timeout);
        this.typed?.destroy();
    }
}
