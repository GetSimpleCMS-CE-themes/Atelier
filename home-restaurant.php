<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Atelier - restaurant home page preset.
 *
 * Forces the restaurant profile for this page, whatever the theme settings say.
 */
$GLOBALS['at_profile_override'] = 'restaurant';
include __DIR__ . '/home.php';
