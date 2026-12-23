/**
 * PlaytestHub – draft of a new report and dropping an image on the cover field.
 * AI: generated with Claude (Anthropic).
 */

/** Keeps an unsent report in localStorage, so closing the tab or an expired login does not lose the text. */
class ReportDraft {
    static FIELDS = ['title', 'type', 'severity', 'buildId', 'description', 'steps'];
    static SENT_KEY = 'report-draft-sent';

    constructor(form) {
        this.form = form;
        this.key = form.dataset.draftKey; // different for every user and game
        this.note = document.getElementById('draft-note');
    }

    start() {
        if (this.form.querySelector('.form-errors') === null) {
            this.restore();
        } else {
            this.save(); // the server refused the report, the form already has the newest texts
        }

        this.form.addEventListener('input', debounce(() => this.save(), 400));
        this.form.addEventListener('submit', () => {
            this.save();
            sessionStorage.setItem(ReportDraft.SENT_KEY, this.key);
        });
        document.getElementById('draft-discard').addEventListener('click', () => this.discard());
    }

    save() {
        const values = {};
        for (const name of ReportDraft.FIELDS) {
            values[name] = this.form.elements[name].value;
        }

        // Only a chosen type or build is not worth keeping
        if (values.title.trim() + values.description.trim() + values.steps.trim() === '') {
            localStorage.removeItem(this.key);
        } else {
            localStorage.setItem(this.key, JSON.stringify(values));
        }
    }

    restore() {
        const saved = localStorage.getItem(this.key);
        if (saved === null) {
            return;
        }

        const values = JSON.parse(saved);
        for (const name of ReportDraft.FIELDS) {
            this.form.elements[name].value = values[name] ?? '';
        }
        this.note.hidden = false;
    }

    discard() {
        localStorage.removeItem(this.key);
        this.form.reset();
        this.note.hidden = true;
        this.form.elements.title.focus();
    }

    /**
     * Deletes the draft only when the report was really saved: the server then redirects to the list. On any
     * other page (an error, the login form) the draft stays.
     */
    static clearSent() {
        const key = sessionStorage.getItem(ReportDraft.SENT_KEY);
        sessionStorage.removeItem(ReportDraft.SENT_KEY);

        const url = new URLSearchParams(location.search);
        if (key !== null && url.get('c') === 'report' && url.get('a') === null) {
            localStorage.removeItem(key);
        }
    }
}

/** Images can be dropped anywhere on the field with a file input, not only on its small button. */
class FileDrop {
    constructor(input) {
        this.input = input;
        this.zone = input.closest('.field');
    }

    start() {
        this.zone.classList.add('drop-zone');
        this.zone.addEventListener('dragover', (event) => {
            event.preventDefault(); // without this the browser would open the image instead
            this.zone.classList.add('is-dragover');
        });
        this.zone.addEventListener('dragleave', (event) => {
            if (!this.zone.contains(event.relatedTarget)) { // not when moving over a child element
                this.zone.classList.remove('is-dragover');
            }
        });
        this.zone.addEventListener('drop', (event) => this.drop(event));
    }

    drop(event) {
        event.preventDefault();
        this.zone.classList.remove('is-dragover');

        const files = [...event.dataTransfer.files];
        if (files.length === 0) {
            return; // a dragged text or link
        }

        // input.files accepts only a FileList and DataTransfer is the way to make one
        const chosen = new DataTransfer();
        for (const file of this.input.multiple ? files : files.slice(0, 1)) {
            chosen.items.add(file);
        }
        this.input.files = chosen.files;
        this.input.dispatchEvent(new Event('change')); // the checks of size and type listen to this event
    }
}

function initReportForm() {
    ReportDraft.clearSent();

    const form = document.getElementById('report-form');
    if (form !== null && form.dataset.draftKey !== '') {
        new ReportDraft(form).start();
    }

    for (const input of document.querySelectorAll('.cover-input')) {
        new FileDrop(input).start();
    }
}

initReportForm();