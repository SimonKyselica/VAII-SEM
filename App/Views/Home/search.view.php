<?php

// AI: generated with Claude (Anthropic).

/** @var \Framework\Support\View $view */
/** @var \App\Models\Project[] $projects */

// Only the cards, without the header and footer: projects.js puts them into the page that is already open
$view->setLayout(null);
require __DIR__ . '/../_Shared/projectCards.php';