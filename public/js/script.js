/**
 * PlaytestHub – small helpers used on every page.
 */

/** Runs fn only after a pause of `delay` ms, so typing does not start it after every key. */
function debounce(fn, delay) {
    let timer;
    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), delay);
    };
}

/**
 * Sends data with POST and returns the JSON answer of the server.
 * AI: generated with Claude (Anthropic).
 *
 * @throws Error with a message for the user when the server refuses the request.
 */
async function postJson(url, data) {
    const response = await fetch(url, {
        method: 'POST',
        headers: {
            Accept: 'application/json', // Request::wantsJson() on the server looks for exactly this
            'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: new URLSearchParams(data),
    });

    // authorize() sends a logged-out user to the login page and fetch() follows the redirect by itself
    if (response.redirected) {
        throw new Error('You are not logged in any more. Log in and try again.');
    }

    const answer = await response.json();
    if (!response.ok) {
        throw new Error(answer.status); // e.g. "Forbidden"
    }
    return answer;
}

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

/** The sign-up form is not sent until both passwords are the same. The server checks it again. */
function initPasswordAgain() {
    const password = document.getElementById('password');
    const again = document.getElementById('passwordAgain');
    if (password === null || again === null) {
        return; // not the sign-up page
    }

    const check = () => {
        // A non-empty message stops the form from being sent, an empty one means the field is valid
        again.setCustomValidity(again.value === password.value ? '' : 'The passwords do not match.');
    };
    password.addEventListener('input', check);
    again.addEventListener('input', check);
}

initConfirmForms();
initPasswordAgain();
