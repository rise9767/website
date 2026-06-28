<?php
/**
 * header.php
 * ----------------------------------------------------------------------
 * Shared <head> + navbar, included at the top of every page. Each page
 * must set $pageTitle (and optionally $pageDescription) before requiring
 * this file. The navbar is styled like an editor's tab strip — each tab
 * literally is a "file" the visitor opens.
 * ----------------------------------------------------------------------
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$pageTitle       = $pageTitle ?? SITE_NAME;
$pageDescription = $pageDescription ?? SITE_TAGLINE;
$currentFile     = basename($_SERVER['SCRIPT_NAME']);

// Build a combined search index (Python + PHP lesson titles) once, used
// by the global search box on every page regardless of which tab it's on.
$pyLessons  = require __DIR__ . '/../data/lessons_python.php';
$phpLessons = require __DIR__ . '/../data/lessons_php.php';
$searchIndex = [];
foreach ($pyLessons as $l) {
    $searchIndex[] = ['title' => $l['title'], 'id' => $l['id'], 'page' => 'python.php', 'badge' => 'PY'];
}
foreach ($phpLessons as $l) {
    $searchIndex[] = ['title' => $l['title'], 'id' => $l['id'], 'page' => 'php.php', 'badge' => 'PHP'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= h($pageTitle) ?> · <?= h(SITE_NAME) ?></title>
<meta name="description" content="<?= h($pageDescription) ?>">

<!-- Theme is applied before paint to avoid a flash of the wrong colour scheme -->
<script>
    (function () {
        var saved = localStorage.getItem('dualstack-theme');
        var theme = saved || (window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark');
        document.documentElement.setAttribute('data-theme', theme);
    })();
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=IBM+Plex+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism-tomorrow.min.css">
<link rel="stylesheet" href="assets/css/style.css">

<link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><rect width=%22100%22 height=%22100%22 rx=%2222%22 fill=%22%23171a24%22/><text x=%2250%22 y=%2266%22 font-size=%2252%22 text-anchor=%22middle%22 fill=%22%234fb6e8%22 font-family=%22monospace%22>&lt;/&gt;</text></svg>">
</head>
<body>

<a class="skip-link" href="#main">Skip to content</a>

<header class="topbar">
    <div class="topbar__inner">
        <a href="index.php" class="brand">
            <span class="brand__bracket">&lt;</span>DualStack<span class="brand__bracket">/&gt;</span>
        </a>

        <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="tabnav">
            <span></span><span></span><span></span>
        </button>

        <nav class="tabnav" id="tabnav" aria-label="Primary">
            <ul class="tabnav__list">
                <?php foreach (NAV_ITEMS as $item): ?>
                    <?php $isActive = ($item['file'] === $currentFile); ?>
                    <li>
                        <a href="<?= h($item['file']) ?>" class="tab<?= $isActive ? ' tab--active' : '' ?>">
                            <span class="tab__dot" aria-hidden="true"></span>
                            <span class="tab__name"><?= h($item['tabname']) ?></span><span class="tab__ext">.<?= h($item['ext']) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="topbar__tools">
            <div class="search" role="search">
                <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2" fill="none"/><path d="M20 20l-3.5-3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                <input type="text" id="searchInput" placeholder="Search topics…" autocomplete="off" aria-label="Search tutorial topics">
                <div class="search__results" id="searchResults" hidden></div>
            </div>

            <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark or light mode" title="Toggle dark / light mode">
                <svg class="icon-sun" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><circle cx="12" cy="12" r="4.5" fill="currentColor"/><g stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v3M12 19v3M4.2 4.2l2.1 2.1M17.7 17.7l2.1 2.1M2 12h3M19 12h3M4.2 19.8l2.1-2.1M17.7 6.3l2.1-2.1"/></g></svg>
                <svg class="icon-moon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M20 14.5A8.5 8.5 0 1 1 9.5 4 7 7 0 0 0 20 14.5Z" fill="currentColor"/></svg>
            </button>
        </div>
    </div>
</header>

<script>window.__SEARCH_INDEX__ = <?= json_encode($searchIndex, JSON_UNESCAPED_SLASHES) ?>;</script>

<main id="main">
