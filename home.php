<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Atelier - home page
 *
 * Renders every enabled section of the active profile, in config order.
 */
include __DIR__ . '/header.inc.php';
at_render_sections();
include __DIR__ . '/footer.inc.php';
