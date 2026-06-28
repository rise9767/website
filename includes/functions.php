<?php
/**
 * functions.php
 * ----------------------------------------------------------------------
 * Small, focused helper functions shared by every page. Keeping render
 * logic here (instead of repeating markup on each page) is what lets
 * python.php and php.php stay short data files.
 * ----------------------------------------------------------------------
 */

/** Shorthand HTML-escape helper. */
function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Render one syntax-highlighted, copy-able code block.
 *
 * @param string $code     Raw source code (will be escaped here).
 * @param string $lang     Prism language class, e.g. "python" / "php".
 * @param string $filename Fake filename shown in the block's tab bar.
 */
function render_code_block(string $code, string $lang, string $filename = ''): string
{
    $code = h(trim($code, "\n"));
    $tab  = $filename !== '' ? '<span class="code-block__file">' . h($filename) . '</span>' : '';

    return <<<HTML
    <div class="code-block">
        <div class="code-block__bar">
            <span class="code-block__dots" aria-hidden="true"><i></i><i></i><i></i></span>
            {$tab}
            <button type="button" class="code-block__copy" data-copy-btn>
                <span data-copy-label>Copy</span>
            </button>
        </div>
        <pre class="line-numbers"><code class="language-{$lang}">{$code}</code></pre>
    </div>
    HTML;
}

/**
 * Render a single collapsible lesson card from a lesson data array.
 * Expected keys: id, num, ext, title, explanation, examples[], exercise
 *
 * @param array  $lesson    The lesson record.
 * @param string $track     "python" or "php" — used for accent colour + prefix.
 * @param bool   $openFirst Whether this card should start expanded.
 * @param array  $allLessons The full ordered list for this track, used to find prev/next.
 */
function render_lesson(array $lesson, string $track, bool $openFirst = false, array $allLessons = []): string
{
    $num    = str_pad((string)$lesson['num'], 2, '0', STR_PAD_LEFT);
    $fname  = $num . '_' . $lesson['id'] . '.' . $lesson['ext'];
    $open   = $openFirst ? ' is-open' : '';
    $expanded = $openFirst ? 'true' : 'false';

    $examplesHtml = '';
    foreach ($lesson['examples'] as $ex) {
        $examplesHtml .= render_code_block($ex['code'], $lesson['ext'] === 'py' ? 'python' : 'php', $fname);
        $examplesHtml .= '<p class="lesson__desc"><span class="lesson__desc-label">What this does</span>' . $ex['desc'] . '</p>';
    }

    $pagerHtml = '';
    if ($allLessons) {
        [$prev, $next] = lesson_neighbours($allLessons, $lesson['id']);
        $prevHtml = $prev
            ? '<a class="pager-btn pager-btn--prev" href="#' . h($prev['id']) . '"><span class="pager-btn__label">&larr; Previous</span><span class="pager-btn__title">' . h($prev['title']) . '</span></a>'
            : '<span class="pager-spacer"></span>';
        $nextHtml = $next
            ? '<a class="pager-btn pager-btn--next" href="#' . h($next['id']) . '"><span class="pager-btn__label">Next &rarr;</span><span class="pager-btn__title">' . h($next['title']) . '</span></a>'
            : '<span class="pager-spacer"></span>';
        $pagerHtml = '<div class="lesson-pager">' . $prevHtml . $nextHtml . '</div>';
    }

    return <<<HTML
    <article class="lesson lesson--{$track}{$open}" id="{$lesson['id']}" data-lesson-title="{$num}. {$lesson['title']}">
        <button type="button" class="lesson__head" aria-expanded="{$expanded}">
            <span class="lesson__tabicon">{$num}</span>
            <span class="lesson__filename">{$fname}</span>
            <span class="lesson__title">{$lesson['title']}</span>
            <input type="checkbox" class="lesson__done" data-track="{$track}" data-lesson="{$lesson['id']}" title="Mark as complete" onclick="event.stopPropagation()">
            <svg class="lesson__chev" viewBox="0 0 16 16" width="16" height="16" aria-hidden="true"><path d="M4 6l4 4 4-4" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div class="lesson__body">
            <div class="lesson__explanation">{$lesson['explanation']}</div>
            {$examplesHtml}
            <div class="exercise-box">
                <p class="exercise-box__label">Practice exercise</p>
                <p>{$lesson['exercise']}</p>
            </div>
            {$pagerHtml}
        </div>
    </article>
    HTML;
}

/** Find the previous/next lesson titles for the prev/next nav bar. */
function lesson_neighbours(array $lessons, string $currentId): array
{
    $ids  = array_column($lessons, 'id');
    $idx  = array_search($currentId, $ids, true);
    $prev = $idx > 0 ? $lessons[$idx - 1] : null;
    $next = ($idx !== false && $idx < count($lessons) - 1) ? $lessons[$idx + 1] : null;
    return [$prev, $next];
}
