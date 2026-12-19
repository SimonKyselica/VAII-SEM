const SEVERITY_RANK = {low: 1, medium: 2, high: 3, critical: 4 };

const SORTERS = {
    newest: (a, b) => b.createdAt.localeCompare(a.createdAt),
    oldest: (a, b) => a.createdAt.localeCompare(b.createdAt),
    severity: (a, b) => SEVERITY_RANK[b.severity] - SEVERITY_RANK[a.severity] || SORTERS.newest(a, b),
    title: (a, b) => a.title.localeCompare(b.title),
};

function normalizeText(text) {
    return text.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().trim();
}



class ReportRow {
    constructor(element) {
        this.element = element;
        this.type = element.dataset.type;
        this.severity = element.dataset.severity;
        this.buildId = element.dataset.build;
        this.createdAt = element.dataset.created;
        this.title = element.querySelector('.report-link').textContent.trim();
        this.searchText = normalizeText(this.title);
    }

    /** Read from the page every time, because StatusEditor changes it */
    get status() {
        return this.element.dataset.status;
    }

    matchesFilters(filters) {
        return (filters.build === '' || this.buildId === filters.build)
            && (filters.type === '' || this.type === filters.type)
            && (filters.severity === '' || this.severity === filters.severity)
            && this.searchText.includes(filters.q);
    }

    matches(filters) {
        return this.matchesFilters(filters) && (filters.status === '' || this.status === filters.status);
    }
}

class ReportTable {
    constructor(table) {
        this.tbody = table.tBodies[0];
        this.rows = [...this.tbody.querySelectorAll('tr[data-status]')].map((tr) => new ReportRow(tr));
        this.emptyRow = this.createEmptyRow(table.querySelectorAll('thead th').length);
    }

    /** The row shown when nothing matches. Only JavaScript needs it, so JavaScript creates it. */
    createEmptyRow(columns) {
        const button = document.createElement('button');
        button.type = 'reset';
        button.className = 'filter-reset';
        button.setAttribute('form', 'filters'); // the button is outside the form, this links it to the form
        button.textContent = 'Clear filters';

        const cell = document.createElement('td');
        cell.colSpan = columns;
        cell.append('No reports match the filters. ', button);

        const row = document.createElement('tr');
        row.hidden = true;
        row.append(cell);
        this.tbody.append(row);
        return row;
    }

    update(filters) {
        const perStatus = { '': 0 };
        let visible = 0;

        for (const row of this.rows) {
            if (row.matchesFilters(filters)) {
                perStatus[''] += 1;
                perStatus[row.status] = (perStatus[row.status] ?? 0) + 1;
            }
            const show = row.matches(filters);
            row.element.hidden = !show;
            if (show) {
                visible += 1;
            }
        }

        this.sort(filters.sort);
        this.emptyRow.hidden = visible > 0;
        return { visible, perStatus };
    }

    sort(key) {
        this.rows.sort(SORTERS[key] ?? SORTERS.newest);
        this.tbody.append(...this.rows.map((row) => row.element));
    }
}

class ReportSummary {
    constructor(resultsCount, tabCounts) {
        this.number = resultsCount.querySelector('strong');
        this.noun = resultsCount.querySelector('[data-noun]');
        this.tabCounts = tabCounts;
    }

    render({ visible, perStatus }) {
        this.number.textContent = visible;
        this.noun.textContent = visible === 1 ? 'report' : 'reports';
        for (const span of this.tabCounts) {
            span.textContent = perStatus[span.dataset.countFor] ?? 0;
        }
    }
}

class ReportFilters {
    constructor(form) {
        this.form = form;
    }

    /** Current values of the form as a plain object */
    getValues() {
        const data = new FormData(this.form);
        return {
            status: data.get('status') ?? '',
            q: normalizeText(data.get('q') ?? ''),
            build: data.get('build') ?? '',
            type: data.get('type') ?? '',
            severity: data.get('severity') ?? '',
            sort: data.get('sort') ?? 'newest',
        };
    }

    /** Writes the filters to the URL (?c=report&status=new&q=crash…) without loading the page again */
    saveToUrl() {
        const params = new URLSearchParams(new FormData(this.form));
        for (const [name, value] of [...params]) {
            if (value === '') {
                params.delete(name);
            }
        }
        history.replaceState(null, '', '?' + params);
    }

    /** Fills the form from the URL, so a reload or a link like ?c=report&build=3 keeps the filters */
    loadFromUrl() {
        const params = new URLSearchParams(location.search);
        for (const [name, value] of params) {
            const field = this.form.elements.namedItem(name);
            if (field !== null && ReportFilters.accepts(field, value)) {
                field.value = value;
            }
        }
    }

    /** A select or a group of radios accepts only one of its own values; a text field accepts anything */
    static accepts(field, value) {
        if (field instanceof RadioNodeList) {
            return [...field].some((radio) => radio.value === value);
        }
        if (field instanceof HTMLSelectElement) {
            return [...field.options].some((option) => option.value === value);
        }
        return true;
    }
}

class ReportListPage {
    constructor(form, table, summary) {
        this.form = form;
        this.filters = new ReportFilters(form);
        this.table = table;
        this.summary = summary;
    }

    start() {
        this.filters.loadFromUrl();
        // One listener for all radios and selects in the form: the change event bubbles up to the <form>
        this.form.addEventListener('change', () => this.update());
        // The sort select is outside the <form> (linked by form="filters"), so its events don't reach the form
        this.form.elements.sort.addEventListener('change', () => this.update());
        // While typing, wait for a short pause instead of filtering after every key
        this.form.elements.q.addEventListener('input', debounce(() => this.update(), 200));
        // Enter in the search field sends the form and loads the page again; the filters are already applied
        this.form.addEventListener('submit', (event) => {
            event.preventDefault();
            this.update();
        });
        // The reset event comes before the browser clears the fields, so update only after that has happened
        this.form.addEventListener('reset', () => setTimeout(() => this.update()));

        this.update();
    }

    update() {
        const counts = this.table.update(this.filters.getValues());
        this.summary.render(counts);
        this.filters.saveToUrl();
    }
}

/**
 * Saves the status as soon as the owner of the game chooses it in the table.
 * AI: generated with Claude (Anthropic).
 */
class StatusEditor {
    constructor(table, errorBox, onSaved) {
        this.table = table;
        this.errorBox = errorBox;
        this.onSaved = onSaved;
    }

    start() {
        // One listener for all selects: the change event bubbles up to the table
        this.table.addEventListener('change', (event) => {
            if (event.target.matches('[data-status-select]')) {
                this.save(event.target);
            }
        });
    }

    async save(select) {
        const row = select.closest('tr');
        select.disabled = true;
        this.errorBox.hidden = true;
        try {
            const report = await postJson(this.table.dataset.statusUrl, { id: row.dataset.id, status: select.value });
            row.dataset.status = report.status;
            this.onSaved();
        } catch (error) {
            select.value = row.dataset.status; // back to what is really in the database
            this.errorBox.textContent = `The status was not saved: ${error.message}`;
            this.errorBox.hidden = false;
        } finally {
            select.disabled = false;
        }
    }
}

/**
 * Starts the report list. The file is loaded on every page, so it first checks that this is the report list.
 */
function initReportList() {
    const form = document.getElementById('filters');
    const table = document.getElementById('report-table');
    if (form === null || table === null || table.querySelector('tr[data-status]') === null) {
        return; // another page, or no reports at all (the view already says "No reports yet.")
    }

    const summary = new ReportSummary(
        document.getElementById('results-count'),
        form.querySelectorAll('[data-count-for]'),
    );
    const page = new ReportListPage(form, new ReportTable(table), summary);
    page.start();
    // After a change count the tabs again and hide the row if it no longer matches the filters
    new StatusEditor(table, document.getElementById('status-error'), () => page.update()).start();
}

// Loaded with defer: the script runs after the whole HTML is parsed, so the elements above already exist
initReportList();