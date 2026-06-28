<?php
/**
 * footer.php
 * ----------------------------------------------------------------------
 * Closes <main>, renders the site footer, and loads scripts. Required
 * at the bottom of every page, after $pyLessons/$phpLessons etc. are
 * no longer needed.
 * ----------------------------------------------------------------------
 */
?>
</main>

<button id="backToTop" class="back-to-top" aria-label="Back to top" title="Back to top">
    <svg viewBox="0 0 16 16" width="16" height="16" aria-hidden="true"><path d="M8 3l5 5-1.4 1.4L8 5.8l-3.6 3.6L3 8z" fill="currentColor"/></svg>
</button>

<footer class="site-footer">
    <div class="site-footer__inner">
        <p>
            <span class="brand brand--small"><span class="brand__bracket">&lt;</span>DualStack<span class="brand__bracket">/&gt;</span></span>
            &mdash; <?= h(SITE_TAGLINE) ?>
        </p>
        <nav class="site-footer__links" aria-label="Footer">
            <?php foreach (NAV_ITEMS as $item): ?>
                <a href="<?= h($item['file']) ?>"><?= h($item['label']) ?></a>
            <?php endforeach; ?>
        </nav>
        <p class="site-footer__meta">Built with PHP, HTML, CSS &amp; JavaScript &middot; <?= date('Y') ?></p>
    </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-core.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/plugins/autoloader/prism-autoloader.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
