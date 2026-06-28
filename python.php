<?php
/**
 * python.php — Python tutorial
 * ----------------------------------------------------------------------
 * Renders every record in data/lessons_python.php through
 * functions.php::render_lesson(). To add a topic, just add an entry to
 * that data file — nothing here needs to change.
 * ----------------------------------------------------------------------
 */
$pageTitle = 'Python Tutorial';
$pageDescription = 'A beginner-friendly Python tutorial: variables, data types, loops, functions, classes, file handling, and more.';
require __DIR__ . '/includes/header.php';

$lessons = require __DIR__ . '/data/lessons_python.php';
?>

<section class="tutorial-head">
    <div class="container">
        <span class="eyebrow">// python.py · <?= count($lessons) ?> lessons</span>
        <h1>Python, from <code>print()</code> to classes</h1>
        <p>Work through these in order if you're brand new, or use the search bar to jump straight to a topic. Tick the checkbox on a lesson once you've finished its exercise — your progress is saved automatically.</p>

        <div class="progress-bar-wrap">
            <div class="progress-bar-wrap__label">
                <span>Your progress</span>
                <span class="progress-bar-wrap__count" data-track="python">0 / <?= count($lessons) ?> complete (0%)</span>
            </div>
            <div class="progress-bar">
                <div class="progress-bar__fill progress-bar__fill--py" data-track="python"></div>
            </div>
        </div>
    </div>
</section>

<section style="padding-top:0;">
    <div class="container">
        <div class="lessons-list">
            <?php foreach ($lessons as $i => $lesson): ?>
                <?= render_lesson($lesson, 'python', $i === 0, $lessons) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
