<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Atelier - header and navigation
 *
 * Three layouts: overlay (transparent over the hero), classic bar and centred.
 */
global $LANG;

$at_config   = at_config();
$at_current  = at_slug();
$at_items    = at_menu_tree();
$at_nav      = (string) at_option('nav_style', 'overlay');
$at_nav      = in_array($at_nav, ['classic', 'centered', 'overlay'], true) ? $at_nav : 'overlay';
$at_mode     = at_mode();
$at_light    = at_palette('light');
$at_dark     = at_palette('dark');
$at_lang     = !empty($LANG) ? str_replace('_', '-', (string) $LANG) : 'en';
$at_home     = function_exists('get_site_url') ? get_site_url(false) : '/';
$at_cta      = isset($at_config['nav_cta']) ? $at_config['nav_cta'] : [];
$at_cta_on   = !isset($at_cta['enabled']) || $at_cta['enabled'];
$at_cta_lbl  = !empty($at_cta['label']) ? (string) $at_cta['label'] : at_str('book', 'Contact');
$at_contact  = $at_config['contact'];
$at_overlay  = $at_nav === 'overlay' && at_is_home();
$at_head_class = $at_overlay ? 'site-head--overlay' : ($at_nav === 'centered' ? 'site-head--centered' : 'site-head--classic');
$at_body     = 'page-' . ($at_current !== '' ? $at_current : 'home') . ' nav-' . $at_nav . ($at_overlay ? ' has-overlay-head' : '');
?>
<!DOCTYPE html>
<html lang="<?php echo at_e($at_lang); ?>" data-mode="<?php echo at_e($at_mode); ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php get_page_clean_title(); ?> &middot; <?php get_site_name(); ?></title>
<?php
/**
 * No-flash colour mode: stored choice first, then the profile default.
 */
?>
<script>
document.documentElement.classList.add('js');
(function () {
    try {
        var saved = localStorage.getItem('atelier-mode');
        var mode = saved === 'light' || saved === 'dark' ? saved : '<?php echo $at_mode === 'dark' ? 'dark' : 'light'; ?>';
        document.documentElement.setAttribute('data-mode', mode);
    } catch (e) {}
})();
</script>
<link rel="stylesheet" href="<?php echo at_e(at_theme_file('css/style.css')); ?>">
<style>
:root {
    --bg: <?php echo at_e($at_light['bg']); ?>;
    --surface: <?php echo at_e($at_light['surface']); ?>;
    --ink: <?php echo at_e($at_light['ink']); ?>;
    --muted: <?php echo at_e($at_light['muted']); ?>;
    --accent: <?php echo at_e($at_light['accent']); ?>;
    --accent-ink: <?php echo at_e($at_light['accent_ink']); ?>;
    --line: <?php echo at_e($at_light['line']); ?>;
}
html[data-mode="dark"] {
    --bg: <?php echo at_e($at_dark['bg']); ?>;
    --surface: <?php echo at_e($at_dark['surface']); ?>;
    --ink: <?php echo at_e($at_dark['ink']); ?>;
    --muted: <?php echo at_e($at_dark['muted']); ?>;
    --accent: <?php echo at_e($at_dark['accent']); ?>;
    --accent-ink: <?php echo at_e($at_dark['accent_ink']); ?>;
    --line: <?php echo at_e($at_dark['line']); ?>;
}
</style>
<?php if (function_exists('exec_action')) { exec_action('theme-header'); } ?>
</head>
<body class="<?php echo at_e($at_body); ?>">
<a class="skip" href="#main"><?php echo at_e(at_str('skip', 'Skip to content')); ?></a>

<header class="site-head <?php echo at_e($at_head_class); ?>" data-head>
    <div class="site-head__bar">
        <div class="<?php echo at_e(at_container_class()); ?> site-head__inner">
            <div class="site-head__lead">
                <?php echo at_brand_html('brand'); ?>
            </div>

            <?php if ($at_nav === 'centered'): ?>
            <nav class="site-nav site-nav--main" aria-label="Main">
                <?php echo at_nav_list($at_items, $at_current, 'nav'); ?>
            </nav>
            <div class="site-head__end">
                <button class="icon-btn mode-toggle" type="button" data-mode-toggle aria-label="<?php echo at_e(at_str('light', 'Switch colour mode')); ?>" aria-pressed="false">
                    <span class="mode-toggle__sun"><?php echo at_icon('sun'); ?></span>
                    <span class="mode-toggle__moon"><?php echo at_icon('moon'); ?></span>
                </button>
                <?php if ($at_cta_on): ?>
                <a class="btn btn--primary btn--sm head-cta" href="<?php echo at_e(at_contact_url()); ?>"><?php echo at_e($at_cta_lbl); ?></a>
                <?php endif; ?>
                <button class="icon-btn burger" type="button" data-drawer-open aria-label="<?php echo at_e(at_str('menu', 'Menu')); ?>" aria-expanded="false" aria-controls="site-drawer">
                    <?php echo at_icon('menu'); ?>
                </button>
            </div>
            <?php else: ?>
            <nav class="site-nav" aria-label="Main">
                <?php echo at_nav_list($at_items, $at_current, 'nav'); ?>
            </nav>
            <div class="site-head__end">
                <button class="icon-btn mode-toggle" type="button" data-mode-toggle aria-label="<?php echo at_e(at_str('light', 'Switch colour mode')); ?>" aria-pressed="false">
                    <span class="mode-toggle__sun"><?php echo at_icon('sun'); ?></span>
                    <span class="mode-toggle__moon"><?php echo at_icon('moon'); ?></span>
                </button>
                <?php if ($at_cta_on): ?>
                <a class="btn btn--primary btn--sm head-cta" href="<?php echo at_e(at_contact_url()); ?>"><?php echo at_e($at_cta_lbl); ?></a>
                <?php endif; ?>
                <button class="icon-btn burger" type="button" data-drawer-open aria-label="<?php echo at_e(at_str('menu', 'Menu')); ?>" aria-expanded="false" aria-controls="site-drawer">
                    <?php echo at_icon('menu'); ?>
                </button>
            </div>
            <?php endif; ?>
        </div>
    </div>
</header>

<div class="drawer" id="site-drawer" data-drawer hidden>
    <div class="drawer__panel" role="dialog" aria-modal="true" aria-label="<?php echo at_e(at_str('menu', 'Menu')); ?>">
        <div class="drawer__top">
            <?php echo at_brand_html('brand brand--drawer'); ?>
            <button class="icon-btn" type="button" data-drawer-close aria-label="<?php echo at_e(at_str('close', 'Close')); ?>"><?php echo at_icon('close'); ?></button>
        </div>
        <nav class="drawer__nav" aria-label="Mobile">
            <?php echo at_nav_list($at_items, $at_current, 'nav nav--drawer'); ?>
        </nav>
        <div class="drawer__foot">
            <?php if (!empty($at_contact['email'])): ?><a href="mailto:<?php echo at_e($at_contact['email']); ?>"><?php echo at_e($at_contact['email']); ?></a><?php endif; ?>
            <?php if (!empty($at_contact['phone'])): ?><a href="tel:<?php echo at_e(preg_replace('/[^0-9+]/', '', $at_contact['phone'])); ?>"><?php echo at_e($at_contact['phone']); ?></a><?php endif; ?>
            <?php if ($at_cta_on): ?>
            <a class="btn btn--primary" href="<?php echo at_e(at_contact_url()); ?>"><?php echo at_e($at_cta_lbl); ?></a>
            <?php endif; ?>
        </div>
    </div>
</div>

<main id="main">
