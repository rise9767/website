<?php
/**
 * exercises.php — Practice challenges
 * ----------------------------------------------------------------------
 * Loops through data/exercises.php (both 'python' and 'php' lists) and
 * renders a challenge card for each, with a "Show Solution" button
 * wired up by assets/js/main.js (initExerciseSolutions / initExerciseFilters).
 * ----------------------------------------------------------------------
 */
$pageTitle = 'Exercises';
$pageDescription = 'Beginner programming challenges for Python and PHP, with expected output and toggleable solutions.';
require __DIR__ . '/includes/header.php';

$exercises = require __DIR__ . '/data/exercises.php';
$all = array_merge(
    array_map(fn($e) => $e + ['lang' => 'python'], $exercises['python']),
    array_map(fn($e) => $e + ['lang' => 'php'], $exercises['php'])
);

/** Render one challenge card. Kept local to this page since it's only used here. */
function render_challenge(array $ex): string
{
    $lang     = $ex['lang'];
    $prismLang = $lang === 'python' ? 'python' : 'php';
    $langLabel = $lang === 'python' ? 'PYTHON' : 'PHP';
    $code     = render_code_block($ex['solution'], $prismLang, $ex['id'] . ($lang === 'python' ? '.py' : '.php'));
    $title    = h($ex['title']);
    $diff     = h($ex['difficulty']);
    $prompt   = h($ex['prompt']);
    $expected = h($ex['expected']);

    return <<<HTML
    <article class="challenge" data-lang="{$lang}" id="{$ex['id']}">
        <div class="challenge__top">
            <span class="challenge__lang challenge__lang--{$lang}">{$langLabel}</span>
            <span class="challenge__diff">{$diff}</span>
        </div>
        <h3>{$title}</h3>
        <p class="challenge__prompt">{$prompt}</p>
        <div class="expected-output">
            <span class="expected-output__label">Expected output</span>
            <pre>{$expected}</pre>
        </div>
        <button type="button" class="btn btn--sm btn--ghost show-solution-btn" data-toggle-solution>Show Solution</button>
        <div class="solution">{$code}</div>
    </article>
    HTML;
}
?>

<section class="tutorial-head">
    <div class="container">
        <span class="eyebrow">// exercises.spec · <?= count($all) ?> challenges</span>
        <h1>Practice challenges</h1>
        <p>Short, self-contained problems for both languages. Try to solve each one yourself first — the expected output tells you what your program should print — then reveal the solution to check your work.</p>

        <div class="exercise-filters" role="group" aria-label="Filter exercises by language">
            <button type="button" class="filter-btn is-active" data-filter="all">All</button>
            <button type="button" class="filter-btn" data-filter="python">Python</button>
            <button type="button" class="filter-btn" data-filter="php">PHP</button>
        </div>
    </div>
</section>

<section style="padding-top:0;">
    <div class="container">
        <div class="challenge-grid">
            <?php foreach ($all as $ex): ?>
                <?= render_challenge($ex) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
