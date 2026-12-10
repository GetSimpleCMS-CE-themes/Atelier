<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Atelier - architect home page preset.
 *
 * Forces the architect profile for this page, whatever the theme settings say.
 */
$GLOBALS['at_profile_override'] = 'architect';
include __DIR__ . '/home.php';
