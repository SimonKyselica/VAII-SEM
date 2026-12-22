/**
 * PlaytestHub – adding and deleting comments without loading the page again.
 * AI: generated with Claude (Anthropic).
 */
class CommentList {
    constructor(section) {
        this.section = section;
        this.list = document.getElementById('comments');
        this.count = document.getElementById('comments-count');
        this.errorBox = document.getElementById('comments-error');
    }

    start() {
        // The "Delete this comment?" question of script.js listens on the document too and it was added first.
        // When the user clicks Cancel, the event comes here already prevented.
        document.addEventListener('submit', (event) => {
            if (event.defaultPrevented || !this.section.contains(event.target)) {
                return;
            }
            event.preventDefault();
            this.send(event.target);
        });
    }

    async send(form) {
        const button = form.querySelector('button');
        button.disabled = true; // no double clicks
        this.errorBox.hidden = true;
        try {
            await (form.matches('#comment-form') ? this.add(form) : this.remove(form));
            this.count.textContent = this.list.children.length;
        } catch (error) {
            this.errorBox.textContent = error.message;
            this.errorBox.hidden = false;
        } finally {
            button.disabled = false;
        }
    }

    async add(form) {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }, // Request::isAjax() on the server looks for this
            body: new URLSearchParams(new FormData(form)),
        });
        if (response.redirected || !response.ok) {
            throw new Error('The comment was not saved. Check that you are still logged in and try it again.');
        }
        // The HTML comes from our own view, where e() has already escaped everything the user wrote
        this.list.insertAdjacentHTML('beforeend', await response.text());
        form.reset();
    }

    async remove(form) {
        await postJson(form.action, new FormData(form));
        form.closest('li').remove();
    }
}

const commentsSection = document.getElementById('comments-section');
if (commentsSection !== null) {
    new CommentList(commentsSection).start();
}