<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Atelier - photographer home page preset.
 *
 * Forces the photographer profile for this page, whatever the theme settings say.
 */
$GLOBALS['at_profile_override'] = 'photographer';
include __DIR__ . '/home.php';
