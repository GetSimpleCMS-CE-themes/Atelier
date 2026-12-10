<?php
/**
 * Atelier - helpers and SimplePress integration
 *
 * Every function is prefixed with at_ to avoid clashes with GetSimple, plugins
 * and other themes. The theme runs with or without SimplePress.
 *
 * @package Atelier
 */

/* -------------------------------------------------------------------------
 * CONFIGURATION
 * ---------------------------------------------------------------------- */

if (!function_exists('at_defaults')) {
    /**
     * Raw contents of config.inc.php, loaded once.
     */
    function at_defaults()
    {
        static $defaults = null;
        if ($defaults === null) {
            $file = __DIR__ . '/config.inc.php';
            $defaults = is_file($file) ? include $file : [];
            $defaults = is_array($defaults) ? $defaults : [];
        }
        return $defaults;
    }
}

if (!function_exists('at_simplepress_active')) {
    /**
     * True when SimplePress is active and currently uses this theme.
     */
    function at_simplepress_active()
    {
        if (!function_exists('sp_theme_option') || !function_exists('sp_active_theme')) {
            return false;
        }
        return sp_active_theme() === basename(__DIR__);
    }
}

if (!function_exists('at_profile_key')) {
    /**
     * Active profile slug, lower case, always valid.
     */
    function at_profile_key()
    {
        $defaults = at_defaults();
        $profiles = isset($defaults['profiles']) && is_array($defaults['profiles']) ? $defaults['profiles'] : [];
        $key = isset($GLOBALS['at_profile_override']) ? (string) $GLOBALS['at_profile_override'] : '';

        if ($key === '') {
            $key = (string) at_option('profile', isset($defaults['profile']) ? $defaults['profile'] : 'photographer');
        }
        $key = strtolower(trim($key));

        if (!isset($profiles[$key])) {
            $key = isset($defaults['profile']) && isset($profiles[$defaults['profile']]) ? (string) $defaults['profile'] : 'photographer';
        }
        return $key;
    }
}

if (!function_exists('at_plugin_option')) {
    /**
     * Value saved by SimplePress, or null when unavailable.
     */
    function at_plugin_option($key)
    {
        if (!at_simplepress_active()) {
            return null;
        }
        $theme = sp_active_theme();
        $name = 'at_' . $key;

        // Live customizer values take priority.
        if (function_exists('sp_theme_preview_values')) {
            $preview = sp_theme_preview_values($theme);
            if (is_array($preview) && array_key_exists($name, $preview)) {
                return is_string($preview[$name]) ? trim($preview[$name]) : $preview[$name];
            }
        }

        // Only values actually saved by the user override the config file.
        if (function_exists('sp_theme_option_raw')) {
            $value = sp_theme_option_raw($theme, $name);
            if ($value === null) {
                return null;
            }
            return is_string($value) ? trim($value) : $value;
        }

        $value = sp_theme_option($name, null);
        if (is_string($value)) {
            $value = trim($value);
        }
        return $value;
    }
}

if (!function_exists('at_option_file')) {
    /**
     * Value stored in config.inc.php, without plugin overrides.
     */
    function at_option_file($key, $default = '')
    {
        $defaults = at_defaults();
        return array_key_exists($key, $defaults) ? $defaults[$key] : $default;
    }
}

if (!function_exists('at_option')) {
    /**
     * Plugin value first, then the config file, then $default.
     */
    function at_option($key, $default = '')
    {
        $value = at_plugin_option($key);
        if ($value === null || $value === '' || $value === []) {
            $value = at_option_file($key, $default);
        }
        return $value;
    }
}

if (!function_exists('at_config')) {
    /**
     * Fully merged configuration for the active profile.
     */
    function at_config()
    {
        static $config = null;
        if ($config !== null) {
            return $config;
        }

        $defaults = at_defaults();
        $profiles = isset($defaults['profiles']) && is_array($defaults['profiles']) ? $defaults['profiles'] : [];
        $key = at_profile_key();
        $profile = isset($profiles[$key]) && is_array($profiles[$key]) ? $profiles[$key] : [];

        $config = $defaults;
        unset($config['profiles']);
        $config['profile'] = $key;
        $config['profile_label'] = isset($profile['label']) ? $profile['label'] : ucfirst($key);

        // Brand: profile defaults, then a file override, then the plugin.
        $brand = isset($profile['brand']) ? $profile['brand'] : ['name' => '', 'tagline' => ''];
        foreach (['name', 'tagline'] as $field) {
            $file = isset($defaults['brand'][$field]) ? trim((string) $defaults['brand'][$field]) : '';
            if ($file !== '') {
                $brand[$field] = $file;
            }
            $saved = at_plugin_option('brand_' . $field);
            if ($saved !== null && $saved !== '') {
                $brand[$field] = $saved;
            }
        }
        if (trim((string) $brand['name']) === '' && function_exists('get_site_name')) {
            $brand['name'] = (string) get_site_name(false);
        }
        $config['brand'] = $brand;

        // Contact details.
        $contact = isset($profile['contact']) ? $profile['contact'] : [];
        $contact = array_merge(['email' => '', 'phone' => '', 'address' => '', 'hours' => '', 'map' => ''], $contact);
        foreach ($contact as $field => $value) {
            $file = isset($defaults['contact'][$field]) ? trim((string) $defaults['contact'][$field]) : '';
            if ($file !== '') {
                $contact[$field] = $file;
            }
            $saved = at_plugin_option('contact_' . $field);
            if ($saved !== null && $saved !== '') {
                $contact[$field] = $saved;
            }
        }
        $config['contact'] = $contact;

        // Header call to action.
        $cta = isset($profile['nav_cta']) ? $profile['nav_cta'] : ['label' => '', 'url' => '', 'enabled' => true];
        $savedLabel = at_plugin_option('nav_cta_label');
        if ($savedLabel !== null && $savedLabel !== '') {
            $cta['label'] = $savedLabel;
        }
        $savedUrl = at_plugin_option('nav_cta_url');
        if ($savedUrl !== null && $savedUrl !== '') {
            $cta['url'] = $savedUrl;
        }
        $config['nav_cta'] = $cta;

        // Sections with plugin overrides and toggles.
        $sections = isset($profile['sections']) && is_array($profile['sections']) ? $profile['sections'] : [];
        $heroTitle = at_plugin_option('hero_title');
        $heroLead = at_plugin_option('hero_lead');
        $heroImage = at_plugin_option('hero_image');
        $hidden = [];
        foreach (['gallery', 'projects', 'packages', 'menu', 'process', 'quotes', 'hours', 'logos', 'cta'] as $type) {
            if (at_plugin_option('hide_' . $type) === '1') {
                $hidden[$type] = true;
            }
        }
        $filtered = [];
        foreach ($sections as $section) {
            if (!is_array($section) || empty($section['type'])) {
                continue;
            }
            $type = (string) $section['type'];
            if (isset($hidden[$type])) {
                continue;
            }
            if ($type === 'hero') {
                if ($heroTitle !== null && $heroTitle !== '') {
                    $section['title'] = $heroTitle;
                }
                if ($heroLead !== null && $heroLead !== '') {
                    $section['lead'] = $heroLead;
                }
                if ($heroImage !== null && $heroImage !== '') {
                    $section['image'] = $heroImage;
                }
            }
            $filtered[] = $section;
        }
        $config['sections'] = $filtered;

        // Palette: profile colours, plugin accents on top.
        $mode = isset($profile['theme']['mode']) ? (string) $profile['theme']['mode'] : 'light';
        $palette = isset($profile['palette']) ? $profile['palette'] : [];
        $light = isset($palette['light']) ? $palette['light'] : [];
        $dark = isset($palette['dark']) ? $palette['dark'] : [];
        $defaultsPalette = [
            'bg' => '#ffffff', 'surface' => '#f2f2f2', 'ink' => '#111111', 'muted' => '#666666',
            'accent' => '#8a2f24', 'accent_ink' => '#ffffff', 'line' => '#dddddd',
        ];
        $config['palette'] = [
            'light' => array_merge($defaultsPalette, $light),
            'dark' => array_merge($defaultsPalette, $dark),
        ];
        $accentLight = at_plugin_option('accent_light');
        if ($accentLight !== null && $accentLight !== '') {
            $config['palette']['light']['accent'] = $accentLight;
        }
        $accentDark = at_plugin_option('accent_dark');
        if ($accentDark !== null && $accentDark !== '') {
            $config['palette']['dark']['accent'] = $accentDark;
        }

        $config['theme'] = [
            'mode' => in_array($mode, ['light', 'dark'], true) ? $mode : 'light',
            'serif' => !isset($profile['theme']['serif']) || $profile['theme']['serif'],
        ];

        // Footer note.
        $note = at_plugin_option('footer_note');
        $config['footer_note'] = $note !== null && $note !== '' ? $note : (isset($defaults['footer_note']) ? (string) $defaults['footer_note'] : '');

        return $config;
    }
}

if (!function_exists('at_mode')) {
    /**
     * Starting colour mode: auto follows the profile.
     */
    function at_mode()
    {
        $choice = (string) at_option('color_mode', 'auto');
        if (in_array($choice, ['light', 'dark'], true)) {
            return $choice;
        }
        $config = at_config();
        return $config['theme']['mode'];
    }
}

if (!function_exists('at_palette')) {
    /**
     * Palette for a mode: light or dark.
     */
    function at_palette($mode = null)
    {
        $config = at_config();
        $mode = $mode === 'dark' ? 'dark' : 'light';
        return $config['palette'][$mode];
    }
}

if (!function_exists('at_opt')) {
    /**
     * Shorthand for any top level option.
     */
    function at_opt($key, $default = '')
    {
        return at_option($key, $default);
    }
}

if (!function_exists('at_str')) {
    /**
     * Interface string from the strings table.
     */
    function at_str($key, $fallback = '')
    {
        $strings = at_option_file('strings', []);
        if (is_array($strings) && isset($strings[$key]) && $strings[$key] !== '') {
            return (string) $strings[$key];
        }
        return $fallback !== '' ? $fallback : $key;
    }
}

if (!function_exists('at_e')) {
    function at_e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

/* -------------------------------------------------------------------------
 * URLS AND MEDIA
 * ---------------------------------------------------------------------- */

if (!function_exists('at_theme_url')) {
    function at_theme_url()
    {
        return function_exists('get_theme_url') ? rtrim(get_theme_url(false), '/') : '';
    }
}

if (!function_exists('at_theme_file')) {
    /**
     * Adds a cache busting version based on the file time.
     */
    function at_theme_file($relative)
    {
        $relative = ltrim((string) $relative, '/');
        $path = __DIR__ . '/' . $relative;
        $version = is_file($path) ? '?v=' . filemtime($path) : '';
        return at_theme_url() . '/' . $relative . $version;
    }
}

if (!function_exists('at_media_url')) {
    /**
     * Accepts a theme path, an absolute URL, a media library path or an ID.
     */
    function at_media_url($path)
    {
        $path = trim((string) $path);
        if ($path === '') {
            return '';
        }
        if (preg_match('#^(https?:)?//#i', $path) || strpos($path, 'data:') === 0) {
            return $path;
        }
        if (strpos($path, 'data/uploads/') === 0 || strpos($path, '/data/uploads/') === 0) {
            $root = function_exists('get_site_url') ? rtrim(get_site_url(false), '/') : '';
            return $root . '/' . ltrim($path, '/');
        }
        if (ctype_digit($path)) {
            $file = function_exists('get_upload_path') ? get_upload_path($path) : '';
            if ($file) {
                $root = function_exists('get_site_url') ? rtrim(get_site_url(false), '/') : '';
                return $root . '/' . ltrim(str_replace(GSROOTPATH, '', $file), '/');
            }
        }
        return at_theme_url() . '/' . ltrim($path, '/');
    }
}

if (!function_exists('at_slug')) {
    function at_slug()
    {
        return function_exists('return_page_slug') ? (string) return_page_slug() : '';
    }
}

if (!function_exists('at_is_home')) {
    function at_is_home()
    {
        $slug = at_slug();
        return $slug === '' || $slug === 'index';
    }
}

if (!function_exists('at_is_admin')) {
    function at_is_admin()
    {
        return function_exists('is_logged_in') ? (bool) is_logged_in() : false;
    }
}

if (!function_exists('at_url_for_slug')) {
    function at_url_for_slug($slug)
    {
        foreach (at_menu_flat() as $item) {
            if ($item['slug'] === $slug) {
                return $item['url'];
            }
        }
        return function_exists('find_url') ? find_url($slug, '', 'relative') : '#';
    }
}

if (!function_exists('at_contact_url')) {
    /**
     * Header button URL: saved value, else the contact page, else mailto.
     */
    function at_contact_url()
    {
        $config = at_config();
        $url = isset($config['nav_cta']['url']) ? trim((string) $config['nav_cta']['url']) : '';
        if ($url !== '') {
            if (preg_match('#^(https?:)?//#i', $url) || strpos($url, 'mailto:') === 0 || strpos($url, 'tel:') === 0 || strpos($url, '#') === 0) {
                return $url;
            }
            return at_url_for_slug(ltrim($url, '/'));
        }
        foreach (['contact', 'kontakt'] as $slug) {
            if (at_url_for_slug($slug) !== '#') {
                return at_url_for_slug($slug);
            }
        }
        $email = isset($config['contact']['email']) ? trim((string) $config['contact']['email']) : '';
        return $email !== '' ? 'mailto:' . $email : '#contact';
    }
}

/* -------------------------------------------------------------------------
 * NAVIGATION
 * ---------------------------------------------------------------------- */

if (!function_exists('at_menu_flat')) {
    function at_menu_flat()
    {
        static $items = null;
        if ($items !== null) {
            return $items;
        }
        $items = [];
        if (!function_exists('menu_data')) {
            return $items;
        }
        $data = menu_data();
        if (!is_array($data)) {
            return $items;
        }
        foreach ($data as $page) {
            if ((string) $page['menu_status'] !== 'Y') {
                continue;
            }
            if ((string) $page['private'] === 'Y' && !at_is_admin()) {
                continue;
            }
            $label = trim((string) $page['menu_text']) !== '' ? trim((string) $page['menu_text']) : (string) $page['title'];
            $items[] = [
                'slug'   => (string) $page['slug'],
                'title'  => (string) $page['title'],
                'label'  => $label,
                'url'    => (string) $page['url'],
                'parent' => trim((string) $page['parent_slug']),
            ];
        }
        return $items;
    }
}

if (!function_exists('at_menu_branch')) {
    function at_menu_branch(array $items, $parent, $depth = 0)
    {
        $out = [];
        if ($depth > 4) {
            return $out;
        }
        foreach ($items as $item) {
            if ($item['parent'] !== $parent) {
                continue;
            }
            $out[] = [
                'slug'     => $item['slug'],
                'title'    => $item['title'],
                'label'    => $item['label'],
                'url'      => $item['url'],
                'children' => at_menu_branch($items, $item['slug'], $depth + 1),
            ];
        }
        return $out;
    }
}

if (!function_exists('at_menu_tree')) {
    function at_menu_tree()
    {
        static $tree = null;
        if ($tree !== null) {
            return $tree;
        }
        $flat = at_menu_flat();
        foreach ($flat as $index => $item) {
            if ($item['parent'] === '0') {
                $flat[$index]['parent'] = '';
            }
        }
        $tree = at_menu_branch($flat, '');
        return $tree;
    }
}

if (!function_exists('at_nav_is_active')) {
    function at_nav_is_active(array $item, $current)
    {
        if ($item['slug'] === $current) {
            return true;
        }
        foreach ($item['children'] as $child) {
            if (at_nav_is_active($child, $current)) {
                return true;
            }
        }
        return false;
    }
}

if (!function_exists('at_nav_list')) {
    /**
     * Navigation list with one level of dropdown.
     */
    function at_nav_list(array $items, $current, $class = 'nav', $depth = 0)
    {
        if (!$items) {
            return '';
        }
        $html = '<ul class="' . at_e($class) . '">';
        foreach ($items as $item) {
            $active = at_nav_is_active($item, $current);
            $children = isset($item['children']) ? $item['children'] : [];
            $linkClass = 'nav__link' . ($active ? ' is-active' : '');
            $html .= '<li class="nav__item' . ($children ? ' has-children' : '') . '">';
            $html .= '<a class="' . $linkClass . '" href="' . at_e($item['url']) . '"' . ($active ? ' aria-current="page"' : '') . '>' . at_e($item['label']);
            if ($children) {
                $html .= at_icon('chevron', 'nav__caret');
            }
            $html .= '</a>';
            if ($children) {
                $html .= '<button class="nav__sub-toggle" type="button" aria-expanded="false" aria-label="' . at_e('Open submenu: ' . $item['label']) . '">' . at_icon('chevron') . '</button>';
                $html .= at_nav_list($children, $current, 'nav__sub', $depth + 1);
            }
            $html .= '</li>';
        }
        $html .= '</ul>';
        return $html;
    }
}

if (!function_exists('at_brand_html')) {
    function at_brand_html($class = 'brand')
    {
        $config = at_config();
        $name = isset($config['brand']['name']) ? (string) $config['brand']['name'] : '';
        $tagline = isset($config['brand']['tagline']) ? (string) $config['brand']['tagline'] : '';
        $home = function_exists('get_site_url') ? get_site_url(false) : '/';

        $html = '<a class="' . at_e($class) . '" href="' . at_e($home) . '">';
        $html .= '<span class="' . at_e($class) . '__name">' . at_e($name) . '</span>';
        if ($tagline !== '') {
            $html .= '<span class="' . at_e($class) . '__tag">' . at_e($tagline) . '</span>';
        }
        $html .= '</a>';
        return $html;
    }
}

/* -------------------------------------------------------------------------
 * ICONS
 * ---------------------------------------------------------------------- */

if (!function_exists('at_icon')) {
    /**
     * Inline SVG icon, 1em by default.
     */
    function at_icon($name, $class = '')
    {
        $paths = [
            'arrow'    => '<path d="M4 12h16M13 5l7 7-7 7"/>',
            'arrow-up' => '<path d="M12 19V5M5 12l7-7 7 7"/>',
            'arrow-left' => '<path d="M20 12H4M11 5l-7 7 7 7"/>',
            'chevron'  => '<path d="M6 9l6 6 6-6"/>',
            'close'    => '<path d="M6 6l12 12M18 6L6 18"/>',
            'menu'     => '<path d="M4 7h16M4 12h16M4 17h16"/>',
            'sun'      => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M19.1 4.9l-1.4 1.4M6.3 17.7l-1.4 1.4"/>',
            'moon'     => '<path d="M20 14.5A8.5 8.5 0 019.5 4 8.5 8.5 0 1020 14.5z"/>',
            'phone'    => '<path d="M6.6 3h3l1.4 4-2 1.2a12 12 0 005.8 5.8l1.2-2 4 1.4v3a2 2 0 01-2.2 2A16.8 16.8 0 014.6 5.2 2 2 0 016.6 3z"/>',
            'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
            'pin'      => '<path d="M12 21s7-6.2 7-11a7 7 0 10-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
            'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
            'check'    => '<path d="M4 12.5l5 5L20 6.5"/>',
            'expand'   => '<path d="M9 4H4v5M15 4h5v5M15 20h5v-5M9 20H4v-5"/>',
            'quote'    => '<path d="M9 6H5v6h4c0 3-1.5 4.5-4 5M19 6h-4v6h4c0 3-1.5 4.5-4 5"/>',
        ];
        $path = isset($paths[$name]) ? $paths[$name] : $paths['arrow'];
        $classAttr = $class !== '' ? ' class="' . at_e($class) . '"' : '';
        return '<svg' . $classAttr . ' viewBox="0 0 24 24" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $path . '</svg>';
    }
}

/* -------------------------------------------------------------------------
 * LAYOUT HELPERS
 * ---------------------------------------------------------------------- */

if (!function_exists('at_container_class')) {
    function at_container_class()
    {
        $width = (string) at_option('container', 'default');
        if (!in_array($width, ['default', 'wide', 'narrow'], true)) {
            $width = 'default';
        }
        return 'shell shell--' . $width;
    }
}

if (!function_exists('at_button')) {
    /**
     * Button link. Style: primary, ghost or text.
     */
    function at_button($label, $url, $style = 'primary', $attrs = '')
    {
        $label = trim((string) $label);
        if ($label === '') {
            return '';
        }
        $url = trim((string) $url);
        if ($url === '' || $url === '#') {
            $url = at_contact_url();
        } elseif (strpos($url, '#') !== 0 && !preg_match('#^(https?:|mailto:|tel:)#i', $url)) {
            $url = strpos($url, '?') === 0 ? $url : at_url_for_slug(ltrim($url, '/'));
        }
        $style = in_array($style, ['primary', 'ghost', 'text'], true) ? $style : 'primary';
        return '<a class="btn btn--' . $style . '" href="' . at_e($url) . '"' . ($attrs !== '' ? ' ' . $attrs : '') . '>' . at_e($label) . at_icon('arrow', 'btn__icon') . '</a>';
    }
}

if (!function_exists('at_buttons_html')) {
    function at_buttons_html(array $buttons)
    {
        $html = '';
        foreach ($buttons as $button) {
            if (!is_array($button) || empty($button['label'])) {
                continue;
            }
            $html .= at_button(
                $button['label'],
                isset($button['url']) ? $button['url'] : '',
                isset($button['style']) ? $button['style'] : 'primary'
            );
        }
        return $html !== '' ? '<div class="btn-row">' . $html . '</div>' : '';
    }
}

if (!function_exists('at_page_excerpt')) {
    /**
     * Short plain text teaser from the current page content.
     */
    function at_page_excerpt($limit = 180)
    {
        if (!function_exists('get_page_content')) {
            return '';
        }
        $text = strip_tags((string) get_page_content());
        $text = trim(preg_replace('/\s+/u', ' ', $text));
        if (function_exists('mb_strlen') && mb_strlen($text, 'UTF-8') > $limit) {
            $text = mb_substr($text, 0, $limit, 'UTF-8') . '…';
        }
        return $text;
    }
}

if (!function_exists('at_breadcrumbs')) {
    function at_breadcrumbs()
    {
        if (!function_exists('return_page_title') || at_is_home()) {
            return '';
        }
        $home = function_exists('get_site_url') ? get_site_url(false) : '/';
        $html = '<nav class="crumbs" aria-label="Breadcrumb"><a href="' . at_e($home) . '">Home</a><span aria-hidden="true">/</span>';
        $html .= '<span aria-current="page">' . at_e(return_page_title(false)) . '</span></nav>';
        return $html;
    }
}

if (!function_exists('at_sidebar_links')) {
    /**
     * First level pages for the sidebar, current page marked.
     */
    function at_sidebar_links()
    {
        $items = array_slice(at_menu_tree(), 0, 8);
        if (!$items) {
            return '';
        }
        $current = at_slug();
        $html = '<ul class="side-nav">';
        foreach ($items as $item) {
            $active = $item['slug'] === $current;
            $html .= '<li><a href="' . at_e($item['url']) . '"' . ($active ? ' class="is-active" aria-current="page"' : '') . '>' . at_e($item['label']) . at_icon('arrow', 'side-nav__icon') . '</a></li>';
        }
        $html .= '</ul>';
        return $html;
    }
}

if (!function_exists('at_page_cta')) {
    /**
     * Small closing call to action for subpages.
     */
    function at_page_cta()
    {
        $config = at_config();
        $label = isset($config['nav_cta']['label']) ? (string) $config['nav_cta']['label'] : '';
        $email = isset($config['contact']['email']) ? (string) $config['contact']['email'] : '';
        $html = '<section class="page-cta"><div class="shell"><div class="page-cta__inner">';
        $html .= '<p class="page-cta__text">' . at_e($email !== '' ? $email : $config['contact']['phone']) . '</p>';
        $html .= at_button($label !== '' ? $label : 'Contact', '', 'primary');
        $html .= '</div></div></section>';
        return $html;
    }
}

/* -------------------------------------------------------------------------
 * SECTIONS
 * ---------------------------------------------------------------------- */

if (!function_exists('at_sections')) {
    function at_sections()
    {
        $config = at_config();
        return isset($config['sections']) && is_array($config['sections']) ? $config['sections'] : [];
    }
}

if (!function_exists('at_section_anchor')) {
    function at_section_anchor($type)
    {
        $map = [
            'gallery'  => 'work',
            'projects' => 'work',
            'menu'     => 'menu',
            'packages' => 'packages',
            'process'  => 'process',
            'hours'    => 'reserve',
            'logos'    => 'press',
            'quotes'   => 'words',
            'cta'      => 'contact',
        ];
        return isset($map[$type]) ? $map[$type] : $type;
    }
}

if (!function_exists('at_part')) {
    /**
     * Includes a part with variables in scope.
     */
    function at_part($name, array $vars = [])
    {
        $file = __DIR__ . '/parts/' . basename((string) $name) . '.php';
        if (!is_file($file)) {
            return;
        }
        extract($vars, EXTR_SKIP);
        include $file;
    }
}

if (!function_exists('at_render_sections')) {
    function at_render_sections($sections = null)
    {
        if ($sections === null) {
            $sections = at_sections();
        }
        foreach ($sections as $section) {
            if (!is_array($section) || empty($section['type'])) {
                continue;
            }
            $type = preg_replace('/[^a-z0-9_-]/', '', (string) $section['type']);
            if (!is_file(__DIR__ . '/parts/' . $type . '.php')) {
                continue;
            }
            $vars = $section;
            unset($vars['type']);
            $vars['section'] = $section;
            $vars['anchor'] = at_section_anchor($type);
            at_part($type, $vars);
        }
    }
}

if (!function_exists('at_section_head')) {
    /**
     * Reusable heading block for sections.
     */
    function at_section_head(array $data, $class = '')
    {
        $title = isset($data['title']) ? trim((string) $data['title']) : '';
        $lead = isset($data['lead']) ? trim((string) $data['lead']) : '';
        if ($title === '' && $lead === '') {
            return '';
        }
        $html = '<header class="section-head' . ($class !== '' ? ' ' . $class : '') . '">';
        if (!empty($data['eyebrow'])) {
            $html .= '<p class="eyebrow">' . at_e($data['eyebrow']) . '</p>';
        }
        if ($title !== '') {
            $html .= '<h2 class="section-head__title">' . at_e($title) . '</h2>';
        }
        if ($lead !== '') {
            $html .= '<p class="section-head__lead">' . at_e($lead) . '</p>';
        }
        $html .= '</header>';
        return $html;
    }
}

/* -------------------------------------------------------------------------
 * SIMPLESPRESS
 * ---------------------------------------------------------------------- */

if (!function_exists('at_simplepress_sections')) {
    function at_simplepress_sections()
    {
        return [
            'at-appearance' => ['label' => 'Atelier: appearance', 'priority' => 20],
            'at-brand'      => ['label' => 'Atelier: brand and navigation', 'priority' => 21],
            'at-home'       => ['label' => 'Atelier: home page', 'priority' => 22],
            'at-sections'   => ['label' => 'Atelier: sections', 'priority' => 23],
            'at-contact'    => ['label' => 'Atelier: contact and footer', 'priority' => 73],
        ];
    }
}

if (!function_exists('at_simplepress_fields')) {
    function at_simplepress_fields()
    {
        static $fields = null;
        if ($fields !== null) {
            return $fields;
        }
        $defaults = at_defaults();
        $profiles = isset($defaults['profiles']) ? $defaults['profiles'] : [];
        $options = [];
        foreach ($profiles as $key => $profile) {
            $options[] = ['value' => $key, 'label' => isset($profile['label']) ? $profile['label'] : ucfirst($key)];
        }
        $activeProfile = at_profile_key();
        $profile = isset($profiles[$activeProfile]) ? $profiles[$activeProfile] : (isset($profiles['photographer']) ? $profiles['photographer'] : []);
        $contact = isset($profile['contact']) ? $profile['contact'] : [];

        $fields = [
            'profile' => [
                'label' => 'Profile',
                'type' => 'select',
                'section' => 'at-appearance',
                'priority' => 10,
                'default' => (string) ($defaults['profile'] ?? 'photographer'),
                'options' => $options,
                'description' => 'Switches the palette, the copy and the home page sections.',
            ],
            'color_mode' => [
                'label' => 'Starting colour mode',
                'type' => 'select',
                'section' => 'at-appearance',
                'priority' => 20,
                'default' => (string) ($defaults['color_mode'] ?? 'auto'),
                'options' => [
                    ['value' => 'auto', 'label' => 'Follow the profile'],
                    ['value' => 'light', 'label' => 'Light'],
                    ['value' => 'dark', 'label' => 'Dark'],
                ],
            ],
            'nav_style' => [
                'label' => 'Navigation style',
                'type' => 'select',
                'section' => 'at-appearance',
                'priority' => 30,
                'default' => (string) ($defaults['nav_style'] ?? 'overlay'),
                'options' => [
                    ['value' => 'overlay', 'label' => 'Overlay on the hero'],
                    ['value' => 'classic', 'label' => 'Classic bar'],
                    ['value' => 'centered', 'label' => 'Centred, stacked'],
                ],
            ],
            'container' => [
                'label' => 'Content width',
                'type' => 'select',
                'section' => 'at-appearance',
                'priority' => 40,
                'default' => (string) ($defaults['container'] ?? 'default'),
                'options' => [
                    ['value' => 'default', 'label' => 'Default'],
                    ['value' => 'wide', 'label' => 'Wide'],
                    ['value' => 'narrow', 'label' => 'Narrow'],
                ],
            ],
            'accent_light' => [
                'label' => 'Accent in light mode',
                'type' => 'color',
                'section' => 'at-appearance',
                'priority' => 50,
                'default' => (string) ($profile['palette']['light']['accent'] ?? '#a9812c'),
            ],
            'accent_dark' => [
                'label' => 'Accent in dark mode',
                'type' => 'color',
                'section' => 'at-appearance',
                'priority' => 60,
                'default' => (string) ($profile['palette']['dark']['accent'] ?? '#d4af5a'),
            ],
            'brand_name' => [
                'label' => 'Studio or restaurant name',
                'type' => 'text',
                'section' => 'at-brand',
                'priority' => 10,
                'default' => (string) ($profile['brand']['name'] ?? ''),
            ],
            'brand_tagline' => [
                'label' => 'Tagline',
                'type' => 'text',
                'section' => 'at-brand',
                'priority' => 20,
                'default' => (string) ($profile['brand']['tagline'] ?? ''),
            ],
            'nav_cta_label' => [
                'label' => 'Header button label',
                'type' => 'text',
                'section' => 'at-brand',
                'priority' => 30,
                'default' => (string) ($profile['nav_cta']['label'] ?? ''),
            ],
            'nav_cta_url' => [
                'label' => 'Header button URL',
                'type' => 'text',
                'section' => 'at-brand',
                'priority' => 40,
                'default' => '',
                'description' => 'Leave empty for the contact page.',
            ],
            'hero_title' => [
                'label' => 'Hero heading',
                'type' => 'text',
                'section' => 'at-home',
                'priority' => 10,
                'default' => '',
                'description' => 'Leave empty to use the profile copy from config.inc.php.',
            ],
            'hero_lead' => [
                'label' => 'Hero paragraph',
                'type' => 'textarea',
                'section' => 'at-home',
                'priority' => 20,
                'default' => '',
            ],
            'hero_image' => [
                'label' => 'Hero image',
                'type' => 'image',
                'section' => 'at-home',
                'priority' => 30,
                'default' => '',
                'description' => 'Media library file or a theme path such as images/photo-3.jpg.',
            ],
            'footer_note' => [
                'label' => 'Footer note',
                'type' => 'textarea',
                'section' => 'at-contact',
                'priority' => 10,
                'default' => (string) ($defaults['footer_note'] ?? ''),
            ],
            'contact_email' => [
                'label' => 'Email',
                'type' => 'text',
                'section' => 'at-contact',
                'priority' => 20,
                'default' => (string) ($contact['email'] ?? ''),
            ],
            'contact_phone' => [
                'label' => 'Phone',
                'type' => 'text',
                'section' => 'at-contact',
                'priority' => 30,
                'default' => (string) ($contact['phone'] ?? ''),
            ],
            'contact_address' => [
                'label' => 'Address',
                'type' => 'text',
                'section' => 'at-contact',
                'priority' => 40,
                'default' => (string) ($contact['address'] ?? ''),
            ],
            'contact_hours' => [
                'label' => 'Opening hours or availability',
                'type' => 'text',
                'section' => 'at-contact',
                'priority' => 50,
                'default' => (string) ($contact['hours'] ?? ''),
            ],
        ];

        $toggles = [
            'gallery'  => 'Gallery',
            'projects' => 'Projects',
            'packages' => 'Packages',
            'menu'     => 'Menu',
            'process'  => 'Process',
            'quotes'   => 'Testimonials',
            'hours'    => 'Hours and reservation',
            'logos'    => 'Press and recognition',
            'cta'      => 'Closing call to action',
        ];
        $priority = 10;
        foreach ($toggles as $type => $label) {
            $fields['hide_' . $type] = [
                'label' => 'Hide ' . strtolower($label),
                'type' => 'toggle',
                'section' => 'at-sections',
                'priority' => $priority,
                'default' => 0,
            ];
            $priority += 10;
        }

        return $fields;
    }
}

if (!function_exists('at_simplepress_register')) {
    function at_simplepress_register()
    {
        static $done = false;
        if ($done || !function_exists('sp_customizer_add_setting')) {
            return;
        }
        $done = true;

        foreach (at_simplepress_sections() as $id => $section) {
            if (function_exists('sp_customizer_add_section')) {
                sp_customizer_add_section($id, $section['label'], ['priority' => $section['priority']]);
            }
        }
        foreach (at_simplepress_fields() as $key => $field) {
            $args = [
                'label' => $field['label'],
                'type' => $field['type'],
                'default' => $field['default'],
                'section' => $field['section'],
                'priority' => isset($field['priority']) ? $field['priority'] : 10,
                'description' => isset($field['description']) ? $field['description'] : '',
            ];
            foreach (['options', 'min', 'max', 'step', 'accept', 'rows'] as $extra) {
                if (isset($field[$extra])) {
                    $args[$extra] = $field[$extra];
                }
            }
            sp_customizer_add_setting('at_' . $key, $args);
        }
    }
}

at_simplepress_register();
