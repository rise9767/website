<?php
/**
 * about.php — About
 * ----------------------------------------------------------------------
 */
$pageTitle = 'About';
$pageDescription = 'What DualStack is, who it is for, and how to get the most out of it.';
require __DIR__ . '/includes/header.php';
?>

<section class="about-hero">
    <div class="container">
        <span class="eyebrow">// readme.md</span>
        <h1>A side-by-side starting point for two very different, very useful languages</h1>
        <p class="lede">DualStack exists for one reason: to get someone with zero programming experience writing, running, and actually understanding their first real code — in both a general-purpose language (Python) and a web-server language (PHP) — without needing a classroom or a subscription.</p>
    </div>
</section>

<section>
    <div class="container">
        <div class="cards cards--2">
            <div class="card">
                <h3>Why two languages?</h3>
                <p>Python and PHP solve different problems and feel different to write, but the core ideas — variables, loops, functions, data structures — are the same underneath. Learning them side by side makes those core ideas click faster, and you come away able to write a script <em>and</em> understand how a web page gets generated on the server.</p>
            </div>
            <div class="card">
                <h3>Who it's for</h3>
                <p>Students working through their first programming course, hobbyists who want to automate something or build a small website, career-switchers brushing up before a bootcamp or interview, and anyone who just learns better by reading an explanation, seeing real code, and then trying it themselves.</p>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">// how to use this site</span>
            <h2>Four ways to move through the lessons</h2>
        </div>
        <div class="steps">
            <div class="step">
                <span class="step__num">01</span>
                <div>
                    <h3>Pick a track from the navbar</h3>
                    <p>The <strong>Python</strong> and <strong>PHP</strong> tabs each hold a full set of lessons, ordered from "what is this language" through to more advanced topics like classes or databases.</p>
                </div>
            </div>
            <div class="step">
                <span class="step__num">02</span>
                <div>
                    <h3>Read, run, and tweak each example</h3>
                    <p>Every lesson has a plain-language explanation, one or more runnable code examples with a line-by-line description, and a copy button so you can paste the code straight into your own editor.</p>
                </div>
            </div>
            <div class="step">
                <span class="step__num">03</span>
                <div>
                    <h3>Do the exercise, then check it off</h3>
                    <p>Each lesson ends with a small practice exercise. Once you've solved it, tick the checkbox in that lesson's header — your progress bar at the top of the page updates automatically and is remembered next time you visit.</p>
                </div>
            </div>
            <div class="step">
                <span class="step__num">04</span>
                <div>
                    <h3>Stretch yourself on the Exercises page</h3>
                    <p>The <strong>Exercises</strong> tab has standalone challenges for both languages with an expected output to check against, and a "Show Solution" button for when you're stuck or want to compare approaches.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="card" style="padding:2rem;">
            <h3>A note on pace</h3>
            <p style="margin:0;">There's no clock running and no test at the end. Skim a topic you already know, slow down on one that's tricky, and use the search bar any time you need to find something again. The goal is understanding, not finishing fast.</p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
