/**
 * PlaytestHub – small helpers used on every page.
 */

/**
 * Forms with data-confirm="Question?" (the Delete buttons) ask before they are sent.
 * One listener on the whole document handles every such form on every page.
 */
function initConfirmForms() {
    document.addEventListener('submit', (event) => {
        const message = event.target.dataset.confirm;
        if (message !== undefined && !window.confirm(message)) {
            event.preventDefault();
        }
    });
}

initConfirmForms();