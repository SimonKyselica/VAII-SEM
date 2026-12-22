/**
 * PlaytestHub – catalog search, joining the testing and the cover preview.
 * AI: generated with Claude (Anthropic).
 */

/** Searches the catalog while the user types. The server filters and sends back finished cards. */
class CatalogSearch {
    constructor(form, grid) {
        this.form = form;
        this.grid = grid;
        this.request = null; // AbortController of the request that is still running
    }

    start() {
        this.form.elements.q.addEventListener('input', debounce(() => this.search(), 250));
        this.form.addEventListener('change', () => this.search());
        this.form.addEventListener('submit', (event) => {
            event.preventDefault();
            this.search();
        });
    }

    async search() {
        // A slow answer to an older question must not overwrite a newer one
        this.request?.abort();
        this.request = new AbortController();

        const params = this.getParams();
        try {
            const response = await fetch(`${this.form.dataset.searchUrl}&${params}`, { signal: this.request.signal });
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }
            // The HTML comes from our own view, where e() has already escaped everything users wrote
            this.grid.innerHTML = await response.text();
            history.replaceState(null, '', `?${params}`); // a reload or a shared link keeps the filters
        } catch (error) {
            if (error.name !== 'AbortError') {
                this.grid.textContent = 'The search did not work. Try it again.';
            }
        }
    }

    /** Filled filters only, so the URL stays short */
    getParams() {
        const params = new URLSearchParams();
        for (const [name, value] of new FormData(this.form)) {
            if (value.trim() !== '') {
                params.set(name, value);
            }
        }
        return params;
    }
}

/** The Join / Leave testing button on the page of a game. */
class JoinForm {
    constructor(form) {
        this.form = form;
        this.button = form.querySelector('button');
        this.testersCount = document.getElementById('testers-count');
    }

    start() {
        this.form.addEventListener('submit', (event) => {
            event.preventDefault();
            this.send();
        });
    }

    async send() {
        this.button.disabled = true; // no double clicks
        try {
            this.render(await postJson(this.form.action, new FormData(this.form)));
        } catch (error) {
            window.alert(error.message);
        } finally {
            this.button.disabled = false;
        }
    }

    render({ joined, testers }) {
        this.form.action = joined ? this.form.dataset.leaveUrl : this.form.dataset.joinUrl;
        this.button.textContent = joined ? 'Leave testing' : 'Join testing';
        this.button.classList.toggle('btn--primary', !joined);
        this.testersCount.textContent = testers;
        for (const element of document.querySelectorAll('[data-testers-only]')) {
            element.hidden = !joined;
        }
    }
}

/** Checks the chosen cover before it is sent and shows its preview. The server checks it again. */
class CoverInput {
    constructor(input, preview) {
        this.input = input;
        this.preview = preview;
        this.originalSrc = preview.src;
    }

    start() {
        this.input.addEventListener('change', () => this.update());
    }

    update() {
        const file = this.input.files[0];
        const error = file === undefined ? '' : this.getError(file);

        this.input.setCustomValidity(error); // a non-empty message stops the form from being sent
        this.input.reportValidity();
        this.preview.src = file === undefined || error !== '' ? this.originalSrc : URL.createObjectURL(file);
    }

    getError(file) {
        if (!this.input.accept.split(',').includes(file.type)) {
            return 'The image must be a JPG, PNG or WebP file.';
        }
        if (file.size > Number(this.input.dataset.maxSize)) {
            return 'The image can have at most 2 MB.';
        }
        return '';
    }
}


/** The file is loaded on every page, so each part starts only where its elements exist. */
function initProjects() {
    const filters = document.getElementById('catalog-filters');
    if (filters !== null) {
        new CatalogSearch(filters, document.getElementById('catalog')).start();
    }

    const joinForm = document.getElementById('join-form');
    if (joinForm !== null) {
        new JoinForm(joinForm).start();
    }

    const cover = document.getElementById('cover');
    if (cover !== null) {
        new CoverInput(cover, document.getElementById('cover-preview')).start();
    }
}

initProjects();
