<?php
/**
 * index.php — Home
 * ----------------------------------------------------------------------
 */
$pageTitle = 'Home';
$pageDescription = 'An interactive, beginner-friendly tutorial for learning Python and PHP side by side.';
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container hero__grid">
        <div>
            <span class="eyebrow hero__eyebrow">// beginner-friendly · self-paced · free</span>
            <h1>Learn <span class="accent-py">Python</span> and <span class="accent-php">PHP</span><br>one lesson-file at a time.</h1>
            <p class="lede">DualStack is a hands-on tutorial site that teaches both languages from scratch — clear explanations, runnable examples, and a practice exercise in every lesson. No account, no cost, just open a tab and start typing.</p>
            <div class="hero__ctas">
                <a href="python.php" class="btn btn--primary">Start Python tutorial</a>
                <a href="php.php" class="btn btn--php">Start PHP tutorial</a>
                <a href="exercises.php" class="btn btn--ghost">Browse exercises</a>
            </div>
        </div>

        <div class="terminal" aria-hidden="true">
            <div class="terminal__bar">
                <span class="terminal__dots"><i></i><i></i><i></i></span>
                <span class="terminal__title">welcome.sh</span>
            </div>
            <div class="terminal__body">
                <p class="terminal__line"><span class="terminal__prompt">$</span> import tutorial</p>
                <p class="terminal__output" id="heroTyped" data-text="Welcome! You're about to learn two of the most useful languages on the web: Python, the friendly all-rounder, and PHP, the engine behind a huge share of websites. Pick a tab above, work through the lessons in order or jump to whatever you need, and check things off as you go."></p>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">// two languages, one starting point</span>
            <h2>What are Python and PHP?</h2>
        </div>
        <div class="cards cards--2">
            <a href="python.php" class="lang-card lang-card--py">
                <span class="lang-card__tag">Python</span>
                <h3>A friendly, general-purpose language</h3>
                <p>Python reads almost like plain English and is famous for being a great first language. It's used for web backends, data science, automation, and almost anything else you can think of. This track covers everything from your first <code>print()</code> to classes and file handling.</p>
                <span class="lang-card__cta">21 lessons <svg viewBox="0 0 16 16" width="14" height="14"><path d="M4 8h8M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            </a>
            <a href="php.php" class="lang-card lang-card--php">
                <span class="lang-card__tag">PHP</span>
                <h3>The language built for the web</h3>
                <p>PHP runs on the server and is what generates much of the web you browse every day, including most WordPress sites. This track covers syntax, forms, sessions and cookies, databases with PDO, and the security basics every PHP developer needs.</p>
                <span class="lang-card__cta">22 lessons <svg viewBox="0 0 16 16" width="14" height="14"><path d="M4 8h8M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            </a>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">// built into every lesson</span>
            <h2>Everything you need to actually learn, not just read</h2>
        </div>
        <div class="cards cards--3">
            <div class="card">
                <div class="card__icon" style="background:rgba(79,182,232,.15); color:var(--accent-py);">Aa</div>
                <h3>Explain → Example → Exercise</h3>
                <p>Every topic follows the same rhythm: a plain-language explanation, runnable code with a walkthrough, then a small exercise so it actually sticks.</p>
            </div>
            <div class="card">
                <div class="card__icon" style="background:rgba(95,217,156,.15); color:var(--accent-success);">✓</div>
                <h3>Track your progress</h3>
                <p>Tick off lessons as you finish them. A progress bar on each tutorial page shows exactly how far through the track you are — saved right in your browser.</p>
            </div>
            <div class="card">
                <div class="card__icon" style="background:rgba(160,124,240,.15); color:var(--accent-php);">⧉</div>
                <h3>Copy code in one click</h3>
                <p>Every code block has a copy button, so you can drop examples straight into your own editor and start experimenting immediately.</p>
            </div>
            <div class="card">
                <div class="card__icon" style="background:rgba(244,197,66,.15); color:var(--accent-py-2);">⌕</div>
                <h3>Search across both tracks</h3>
                <p>Use the search bar in the navigation to jump straight to any topic — "loops", "sessions", "try/except" — from anywhere on the site.</p>
            </div>
            <div class="card">
                <div class="card__icon" style="background:rgba(242,105,126,.15); color:var(--accent-danger);">◐</div>
                <h3>Dark or light, your call</h3>
                <p>Toggle the theme from the navbar — your preference is remembered automatically next time you visit.</p>
            </div>
            <div class="card">
                <div class="card__icon" style="background:rgba(255,255,255,.08); color:var(--text);">↦</div>
                <h3>Prev / Next navigation</h3>
                <p>Move through each track in order with prev/next buttons at the bottom of every lesson list, or jump around freely — it's entirely self-paced.</p>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="card" style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:1.5rem; padding:2.2rem;">
            <div>
                <h2 style="font-size:1.5rem; margin-bottom:.4rem;">Ready to write your first line of code?</h2>
                <p style="margin:0;">Pick a language above, or head straight to the exercises if you already know the basics.</p>
            </div>
            <div style="display:flex; gap:.8rem; flex-wrap:wrap;">
                <a href="python.php" class="btn btn--primary">Python tutorial</a>
                <a href="php.php" class="btn btn--php">PHP tutorial</a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
