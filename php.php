<?php
/**
 * php.php — PHP tutorial
 * ----------------------------------------------------------------------
 * Renders every record in data/lessons_php.php through
 * functions.php::render_lesson(). To add a topic, just add an entry to
 * that data file — nothing here needs to change.
 * ----------------------------------------------------------------------
 */
$pageTitle = 'PHP Tutorial';
$pageDescription = 'A beginner-friendly PHP tutorial: syntax, forms, sessions, MySQL with PDO, security basics, and more.';
require __DIR__ . '/includes/header.php';

$lessons = require __DIR__ . '/data/lessons_php.php';
?>

<section class="tutorial-head">
    <div class="container">
        <span class="eyebrow">// index.php · <?= count($lessons) ?> lessons</span>
        <h1>PHP, from <code>echo</code> to MySQL with PDO</h1>
        <p>Work through these in order if you're brand new, or use the search bar to jump straight to a topic. Tick the checkbox on a lesson once you've finished its exercise — your progress is saved automatically.</p>

        <div class="progress-bar-wrap">
            <div class="progress-bar-wrap__label">
                <span>Your progress</span>
                <span class="progress-bar-wrap__count" data-track="php">0 / <?= count($lessons) ?> complete (0%)</span>
            </div>
            <div class="progress-bar">
                <div class="progress-bar__fill progress-bar__fill--php" data-track="php"></div>
            </div>
        </div>
    </div>
</section>

<section style="padding-top:0;">
    <div class="container">
        <div class="lessons-list">
            <?php foreach ($lessons as $i => $lesson): ?>
                <?= render_lesson($lesson, 'php', $i === 0, $lessons) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
