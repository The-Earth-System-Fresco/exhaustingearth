import './stimulus_bootstrap.js';
/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
 */
import './styles/app.css';

function mobileMenuTrigger() {
    const toggle = document.getElementById('mobile-menu-toggle');
    const menu = document.getElementById('header-menu');

    if (!toggle || !menu) return;

    // remove any existing listener before adding a new one
    toggle.removeEventListener('click', toggle._handler || (() => {
    }));

    const handler = () => {
        menu.classList.toggle('menu-open');
    };

    toggle.addEventListener('click', handler);
    toggle._handler = handler; // store reference to remove later
}

(function () {
    mobileMenuTrigger();
})();
