<?php

// AI: generated with Claude (Anthropic).

use App\Models\Question;

/** @var \App\Models\Question $question Set by the view before the require */
/** @var int|string $index Number of the row, __INDEX__ in the template for questionnaire.js */
$name = "questions[$index]";
?>
<li class="question-row">
  <div class="field">
    <label class="field__label" for="question-<?= e($index) ?>">Question</label>
    <input class="input" type="text" id="question-<?= e($index) ?>" name="<?= e($name) ?>[text]"
           value="<?= e($question->getText()) ?>" maxlength="<?= Question::TEXT_MAX ?>">
  </div>
  <div class="question-row__options">
    <div class="select">
      <select name="<?= e($name) ?>[type]" aria-label="Type of the answer">
        <?php foreach (Question::TYPES as $code => $label) : ?>
          <option value="<?= e($code) ?>" <?= $question->getType() === $code ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach ?>
      </select>
    </div>
    <label><input type="checkbox" name="<?= e($name) ?>[required]" value="1" <?= $question->isRequired() ? 'checked' : '' ?>> Required</label>
    <button class="btn btn--small" type="button" data-move-up>Move up</button>
    <button class="btn btn--small btn--danger" type="button" data-remove>Remove</button>
  </div>
</li>