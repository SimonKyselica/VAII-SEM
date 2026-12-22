<?php

// AI: generated with Claude (Anthropic).

/** @var \Framework\Support\View $view */
/** @var \App\Models\Comment $comment */

// Only the new comment, without the header and footer: comments.js adds it to the page that is already open
$view->setLayout(null);
require __DIR__ . '/../_Shared/comment.php';