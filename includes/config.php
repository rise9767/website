<?php
/**
 * config.php
 * ----------------------------------------------------------------------
 * Site-wide constants and the navigation map. Editing the NAV_ITEMS
 * array is all that's needed to add/remove/reorder a tab in the navbar.
 * ----------------------------------------------------------------------
 */

define('SITE_NAME', 'DualStack');
define('SITE_TAGLINE', 'Learn Python & PHP, one file at a time.');

/**
 * Each nav item mimics an editor "tab": a filename + extension.
 * `file` powers the active-tab highlight (matched against the current
 * basename of the script being run).
 */
const NAV_ITEMS = [
    ['label' => 'Home',      'file' => 'index.php',     'tabname' => 'home',       'ext' => 'home'],
    ['label' => 'Python',    'file' => 'python.php',    'tabname' => 'tutorial',   'ext' => 'py'],
    ['label' => 'PHP',       'file' => 'php.php',       'tabname' => 'index',      'ext' => 'php'],
    ['label' => 'Exercises', 'file' => 'exercises.php', 'tabname' => 'exercises',  'ext' => 'spec'],
    ['label' => 'About',     'file' => 'about.php',     'tabname' => 'readme',     'ext' => 'md'],
];
