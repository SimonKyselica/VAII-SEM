/**
 * PlaytestHub – adding, moving and removing questions in the form of a questionnaire.
 * AI: generated with Claude (Anthropic).
 */
class QuestionEditor {
    constructor(list, template, addButton) {
        this.list = list;
        this.template = template;
        this.addButton = addButton;
        this.nextIndex = list.children.length; // only grows, so two rows never have the same name
    }

    start() {
        this.addButton.addEventListener('click', () => this.add());
        // One listener for all rows, so it works also for those added later
        this.list.addEventListener('click', (event) => {
            const row = event.target.closest('li');
            if (event.target.matches('[data-remove]')) {
                row.remove();
            } else if (event.target.matches('[data-move-up]')) {
                row.previousElementSibling?.before(row);
            }
        });
    }

    add() {
        const html = this.template.innerHTML.replaceAll('__INDEX__', this.nextIndex);
        this.nextIndex += 1;
        this.list.insertAdjacentHTML('beforeend', html);
        this.list.lastElementChild.querySelector('input').focus();
    }
}

const questionList = document.getElementById('questions');
if (questionList !== null) {
    new QuestionEditor(
        questionList,
        document.getElementById('question-template'),
        document.getElementById('add-question'),
    ).start();
}