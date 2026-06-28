/**
 * main.js
 * ----------------------------------------------------------------------
 * All client-side behaviour for DualStack. Organised into small,
 * independent init functions called once on DOMContentLoaded so each
 * feature can be read (and edited) in isolation.
 * ----------------------------------------------------------------------
 */
document.addEventListener('DOMContentLoaded', function () {
    initThemeToggle();
    initMobileNav();
    initCollapsibleLessons();
    initCopyButtons();
    initSearch();
    initProgressTracking();
    initBackToTop();
    initHeroTerminal();
    initExerciseSolutions();
    initExerciseFilters();
    openLessonFromHash();
    window.addEventListener('hashchange', openLessonFromHash);
});

/* ------------------------------------------------------------------ */
/* Dark / light mode                                                   */
/* ------------------------------------------------------------------ */
function initThemeToggle() {
    var btn = document.getElementById('themeToggle');
    if (!btn) return;

    btn.addEventListener('click', function () {
        var root = document.documentElement;
        var current = root.getAttribute('data-theme') || 'dark';
        var next = current === 'dark' ? 'light' : 'dark';
        root.setAttribute('data-theme', next);
        try { localStorage.setItem('dualstack-theme', next); } catch (e) { /* storage unavailable, ignore */ }
    });
}

/* ------------------------------------------------------------------ */
/* Mobile nav toggle                                                   */
/* ------------------------------------------------------------------ */
function initMobileNav() {
    var toggle = document.getElementById('navToggle');
    var nav = document.getElementById('tabnav');
    if (!toggle || !nav) return;

    toggle.addEventListener('click', function () {
        var isOpen = nav.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    // Close the menu once a tab is chosen, so it doesn't stay open on next page.
    nav.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () { nav.classList.remove('is-open'); });
    });
}

/* ------------------------------------------------------------------ */
/* Collapsible lesson cards                                            */
/* ------------------------------------------------------------------ */
function setLessonOpen(lessonEl, shouldOpen) {
    var body = lessonEl.querySelector('.lesson__body');
    var head = lessonEl.querySelector('.lesson__head');
    if (!body) return;

    if (shouldOpen) {
        lessonEl.classList.add('is-open');
        body.style.maxHeight = body.scrollHeight + 'px';
        if (head) head.setAttribute('aria-expanded', 'true');
    } else {
        body.style.maxHeight = '0px';
        lessonEl.classList.remove('is-open');
        if (head) head.setAttribute('aria-expanded', 'false');
    }
}

function initCollapsibleLessons() {
    var lessons = document.querySelectorAll('.lesson');
    if (!lessons.length) return;

    lessons.forEach(function (lesson) {
        var head = lesson.querySelector('.lesson__head');
        if (!head) return;

        head.addEventListener('click', function () {
            setLessonOpen(lesson, !lesson.classList.contains('is-open'));
        });

        // Start any lesson flagged "is-open" (server-rendered) fully expanded.
        if (lesson.classList.contains('is-open')) {
            setLessonOpen(lesson, true);
        }
    });

    // Re-measure open lesson heights after fonts/images settle or on resize,
    // so the max-height cap never clips content.
    window.addEventListener('resize', debounce(function () {
        document.querySelectorAll('.lesson.is-open').forEach(function (lesson) {
            var body = lesson.querySelector('.lesson__body');
            if (body) body.style.maxHeight = body.scrollHeight + 'px';
        });
    }, 150));
}

/* Opens (and scrolls to) the lesson matching the current #hash, e.g. from search or a prev/next link. */
function openLessonFromHash() {
    if (!location.hash) return;
    var target = document.querySelector(location.hash);
    if (!target || !target.classList.contains('lesson')) return;

    setLessonOpen(target, true);
    target.classList.add('is-highlighted');
    setTimeout(function () { target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }, 50);
    setTimeout(function () { target.classList.remove('is-highlighted'); }, 2600);
}

/* ------------------------------------------------------------------ */
/* Copy-code buttons                                                    */
/* ------------------------------------------------------------------ */
function initCopyButtons() {
    document.querySelectorAll('[data-copy-btn]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var block = btn.closest('.code-block');
            var codeEl = block ? block.querySelector('code') : null;
            if (!codeEl) return;

            var text = codeEl.textContent;
            var label = btn.querySelector('[data-copy-label]');

            var done = function () {
                btn.classList.add('is-copied');
                if (label) label.textContent = 'Copied!';
                setTimeout(function () {
                    btn.classList.remove('is-copied');
                    if (label) label.textContent = 'Copy';
                }, 1600);
            };

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(done).catch(function () { fallbackCopy(text, done); });
            } else {
                fallbackCopy(text, done);
            }
        });
    });
}

function fallbackCopy(text, onDone) {
    var ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try { document.execCommand('copy'); } catch (e) { /* unsupported, ignore */ }
    document.body.removeChild(ta);
    onDone();
}

/* ------------------------------------------------------------------ */
/* Global search (combined Python + PHP index, set by header.php)      */
/* ------------------------------------------------------------------ */
function initSearch() {
    var input = document.getElementById('searchInput');
    var resultsBox = document.getElementById('searchResults');
    var index = window.__SEARCH_INDEX__ || [];
    if (!input || !resultsBox) return;

    var activeIndex = -1;

    function render(items) {
        if (!items.length) {
            resultsBox.innerHTML = '<div class="search__empty">No matching topics</div>';
            resultsBox.hidden = false;
            return;
        }
        resultsBox.innerHTML = items.slice(0, 8).map(function (item, i) {
            var badgeClass = item.badge === 'PHP' ? ' search__result-badge--php' : '';
            return '<a class="search__result" href="' + item.page + '#' + item.id + '" data-index="' + i + '">' +
                '<span class="search__result-badge' + badgeClass + '">' + item.badge + '</span>' +
                '<span>' + item.title + '</span></a>';
        }).join('');
        resultsBox.hidden = false;
        activeIndex = -1;
    }

    input.addEventListener('input', function () {
        var q = input.value.trim().toLowerCase();

        // On lesson-heavy pages (Python/PHP), also live-filter the cards on the page itself.
        filterPageLessons(q);

        if (q.length === 0) { resultsBox.hidden = true; return; }
        var matches = index.filter(function (item) { return item.title.toLowerCase().indexOf(q) !== -1; });
        render(matches);
    });

    input.addEventListener('keydown', function (e) {
        var links = resultsBox.querySelectorAll('.search__result');
        if (!links.length) return;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            activeIndex = Math.min(activeIndex + 1, links.length - 1);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            activeIndex = Math.max(activeIndex - 1, 0);
        } else if (e.key === 'Enter' && activeIndex >= 0) {
            e.preventDefault();
            links[activeIndex].click();
            return;
        } else {
            return;
        }
        links.forEach(function (l) { l.classList.remove('is-active'); });
        links[activeIndex].classList.add('is-active');
    });

    document.addEventListener('click', function (e) {
        if (!resultsBox.contains(e.target) && e.target !== input) resultsBox.hidden = true;
    });
}

/** Filters the .lesson cards on the current page by title/explanation text. */
function filterPageLessons(query) {
    var lessons = document.querySelectorAll('.lesson');
    if (!lessons.length) return;

    lessons.forEach(function (lesson) {
        var haystack = (lesson.getAttribute('data-lesson-title') + ' ' + lesson.textContent).toLowerCase();
        lesson.style.display = (query === '' || haystack.indexOf(query) !== -1) ? '' : 'none';
    });
}

/* ------------------------------------------------------------------ */
/* Progress tracking (per-lesson "mark as complete" checkboxes)        */
/* ------------------------------------------------------------------ */
function getCompletedSet(track) {
    try {
        var raw = localStorage.getItem('dualstack-progress-' + track);
        return raw ? JSON.parse(raw) : [];
    } catch (e) { return []; }
}

function saveCompletedSet(track, arr) {
    try { localStorage.setItem('dualstack-progress-' + track, JSON.stringify(arr)); } catch (e) { /* ignore */ }
}

function initProgressTracking() {
    var checkboxes = document.querySelectorAll('.lesson__done');
    if (!checkboxes.length) return;

    ['python', 'php'].forEach(function (track) {
        var completed = getCompletedSet(track);
        var trackBoxes = document.querySelectorAll('.lesson__done[data-track="' + track + '"]');
        trackBoxes.forEach(function (box) {
            box.checked = completed.indexOf(box.getAttribute('data-lesson')) !== -1;
        });
        updateProgressBar(track, trackBoxes);
    });

    checkboxes.forEach(function (box) {
        box.addEventListener('change', function () {
            var track = box.getAttribute('data-track');
            var lessonId = box.getAttribute('data-lesson');
            var completed = getCompletedSet(track);
            var idx = completed.indexOf(lessonId);

            if (box.checked && idx === -1) completed.push(lessonId);
            if (!box.checked && idx !== -1) completed.splice(idx, 1);

            saveCompletedSet(track, completed);
            updateProgressBar(track, document.querySelectorAll('.lesson__done[data-track="' + track + '"]'));
        });
    });
}

function updateProgressBar(track, boxes) {
    var fill = document.querySelector('.progress-bar__fill[data-track="' + track + '"]');
    var label = document.querySelector('.progress-bar-wrap__count[data-track="' + track + '"]');
    if (!fill || !boxes.length) return;

    var done = Array.prototype.filter.call(boxes, function (b) { return b.checked; }).length;
    var pct = Math.round((done / boxes.length) * 100);
    fill.style.width = pct + '%';
    if (label) label.textContent = done + ' / ' + boxes.length + ' complete (' + pct + '%)';
}

/* ------------------------------------------------------------------ */
/* Back to top                                                         */
/* ------------------------------------------------------------------ */
function initBackToTop() {
    var btn = document.getElementById('backToTop');
    if (!btn) return;

    window.addEventListener('scroll', debounce(function () {
        btn.classList.toggle('is-visible', window.scrollY > 480);
    }, 80));

    btn.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

/* ------------------------------------------------------------------ */
/* Home page hero "terminal" typewriter                                */
/* ------------------------------------------------------------------ */
function initHeroTerminal() {
    var el = document.getElementById('heroTyped');
    if (!el) return;

    var message = el.getAttribute('data-text') || '';
    var i = 0;

    function tick() {
        el.textContent = message.slice(0, i);
        i++;
        if (i <= message.length) {
            setTimeout(tick, 28);
        } else {
            var cursor = document.createElement('span');
            cursor.className = 'terminal__cursor';
            el.parentNode.appendChild(cursor);
        }
    }
    tick();
}

/* ------------------------------------------------------------------ */
/* Exercises page: show/hide solutions + difficulty filters             */
/* ------------------------------------------------------------------ */
function initExerciseSolutions() {
    document.querySelectorAll('[data-toggle-solution]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var card = btn.closest('.challenge');
            var solution = card ? card.querySelector('.solution') : null;
            if (!solution) return;

            var isVisible = solution.classList.toggle('is-visible');
            btn.textContent = isVisible ? 'Hide Solution' : 'Show Solution';
        });
    });
}

function initExerciseFilters() {
    var filterBtns = document.querySelectorAll('.filter-btn');
    var challenges = document.querySelectorAll('.challenge');
    if (!filterBtns.length || !challenges.length) return;

    filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            filterBtns.forEach(function (b) { b.classList.remove('is-active'); });
            btn.classList.add('is-active');

            var filter = btn.getAttribute('data-filter');
            challenges.forEach(function (card) {
                var lang = card.getAttribute('data-lang');
                card.style.display = (filter === 'all' || filter === lang) ? '' : 'none';
            });
        });
    });
}

/* ------------------------------------------------------------------ */
/* Utility                                                              */
/* ------------------------------------------------------------------ */
function debounce(fn, wait) {
    var t;
    return function () {
        clearTimeout(t);
        var args = arguments;
        t = setTimeout(function () { fn.apply(null, args); }, wait);
    };
}
