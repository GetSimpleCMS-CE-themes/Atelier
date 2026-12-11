# Atelier

A quiet, editorial theme for **GetSimple CMS CE** with three ready profiles: **photographer**, **architect** and **restaurant**.
One theme folder, three complete home pages, light and dark mode, gallery lightbox and optional SimplePress settings.

No CSS framework, no CDN, no build step. The stylesheet is plain hand written CSS that ships with the theme.

## Highlights

- **Three profiles**: switch `profile` in `config.inc.php` or pick one in SimplePress. The palette, the copy, the navigation labels and the home page sections change together.
- **Three home page templates**: `home-photographer.php`, `home-architect.php`, `home-restaurant.php`. Each forces its profile, so you can preview all three on one installation.
- **Editable home sections**: hero, gallery with filters, projects, price packages, process steps, testimonials, press logos, stats, restaurant menu, opening hours, closing call to action.
- **Three navigation styles**: overlay on the hero, a classic bar, or a centred stacked header.
- **Light and dark mode** with a remembered choice and no flash while loading.
- **Gallery lightbox** with arrows, swipe-friendly buttons, Escape and arrow keys.
- **Five page templates**: sidebar right, sidebar left, narrow reading, full width and contact.
- **Accessible**: skip link, visible focus, ARIA labels, keyboard support, reduced motion support, real headings.
- **Optional SimplePress integration**: 25 theme settings in the plugin screen and its live customizer. The theme works the same without the plugin.

## Installation

1. Copy the `Atelier` folder into `theme/`.
2. In the admin open **Themes** and activate **Atelier**.
3. Open `config.inc.php` and set `profile` to `photographer`, `architect` or `restaurant`.
4. Adjust the brand name, contact details and copy in the same file.
5. Create pages and choose a template in the **Template** field of each page.

Requirements: GetSimple CMS CE 3.3+, PHP 7.4 or newer. Tested on PHP 8.5.

## Profiles

| Profile | Look | Home page |
| --- | --- | --- |
| `photographer` | charcoal and gold, serif display, dark by default | split hero, filtered portfolio, about, price packages, process, quotes, press, call to action |
| `architect` | warm paper and terracotta, light by default | wide statement hero, numbers, project grid, approach, process, quotes, recognition, call to action |
| `restaurant` | cream and burgundy, warm and calm | centred hero with photo, menu with prices, kitchen story, room gallery, hours and reservation, guests, call to action |

Each profile lives in the `profiles` array of `config.inc.php`. Copy a block to make a fourth one, then point `profile` at it.

### Home page presets

`home.php` renders the sections of the active profile. The three preset templates force a profile for that page

```php
$GLOBALS['at_profile_override'] = 'architect';
include __DIR__ . '/home.php';
```

so a photographer site can still show the architect home page as a demo, or a restaurant can keep a photographer style landing page.

## Page templates

| Template | Use it for |
| --- | --- |
| `template.php` | default: content plus sidebar on the right |
| `page-sidebar-left.php` | content with the sidebar on the left |
| `page-centered.php` | narrow column for reading |
| `page-fullwidth.php` | galleries, tables, maps |
| `contact.php` | contact details, opening hours, optional map |
| `home.php` | home page from the active profile |
| `home-photographer.php` | photographer preset |
| `home-architect.php` | architect preset |
| `home-restaurant.php` | restaurant preset |

## Sections

Each section is an array with a `type` and its own fields. Order in the list is the order on the page.

| Type | Main fields |
| --- | --- |
| `hero` | `variant` (`split`, `stack`, `plate`), `eyebrow`, `title`, `lead`, `image`, `meta`, `buttons`, `badge` |
| `gallery` | `title`, `lead`, `filters`, `items` (`image`, `title`, `meta`, `category`, `tall`) |
| `projects` | `title`, `lead`, `items` (`title`, `meta`, `image`, `url`) |
| `split` | `eyebrow`, `title`, `text`, `image`, `rows`, `link`, `reverse` |
| `packages` | `title`, `lead`, `items` (`name`, `price`, `unit`, `text`, `features`, `featured`) |
| `process` | `title`, `lead`, `items` (`title`, `text`) |
| `quotes` | `title`, `items` (`quote`, `name`, `role`) |
| `logos` | `title`, `items` (text names) |
| `stats` | `items` (`value`, `label`) |
| `menu` | `title`, `lead`, `note`, `groups` (`name`, `items` with `name`, `price`, `text`, `tag`) |
| `hours` | `title`, `address`, `phone`, `email`, `rows`, `note`, `image`, `cta` |
| `cta` | `title`, `text`, `label`, `url`, `image` |

Empty image fields simply drop the picture. Image values accept a theme path (`images/photo-1.jpg`), a full URL or a media library path.

## Navigation

```php
'nav_style' => 'overlay', // overlay | classic | centered
'container' => 'default', // default | wide | narrow
```

Menu entries come from pages with **Add to menu** checked. Order follows **Page order**, nesting follows the **Parent** field. Private pages stay hidden from visitors. Submenus open on hover on desktop and with a caret button in the mobile drawer.

## SimplePress integration

With [SimplePress](https://github.com/GetSimpleCMS-CE-plugins/plugin-SimplePress) active, the theme registers 25 settings:

- **Appearance**: profile, starting colour mode, navigation style, content width, accent colour for light and dark mode.
- **Brand**: studio or restaurant name, tagline, header button label and URL.
- **Home page**: hero heading, hero paragraph, hero image.
- **Sections**: hide gallery, projects, packages, menu, process, testimonials, hours, press or the closing call to action.
- **Contact and footer**: footer note, email, phone, address, hours.

How it behaves:

- Only values you actually save override `config.inc.php`. Untouched fields follow the active profile, so changing the profile updates everything else.
- The live customizer previews changes before publishing.
- The theme calls `theme-header` and `theme-footer`, so plugin custom CSS and the front-end toolbar work.
- Without SimplePress the theme reads `config.inc.php` and behaves the same.

## Colours and fonts

| Option | Default | Meaning |
| --- | --- | --- |
| `color_mode` | `auto` | `auto` follows the profile, or force `light` / `dark` |
| `container` | `default` | `default` (1220 px), `wide` (1440 px), `narrow` (1020 px) |

Palettes live per profile and per mode in `config.inc.php` (`bg`, `surface`, `ink`, `muted`, `accent`, `accent_ink`, `line`).
The header prints them as CSS variables, so a colour change needs no CSS edit.

Fonts use what the visitor already has: an editorial serif stack for headings and the system sans stack for text. No web font requests, no layout shift, no cookie banner.

## File structure

```
Atelier/
├── config.inc.php      profiles, sections, strings and contact defaults
├── functions.php       helpers (at_ prefix), navigation, SimplePress
├── header.inc.php      head, colour mode, navigation, drawer
├── footer.inc.php      footer, back to top, scripts
├── home.php            active profile home page
├── home-*.php          three home page presets
├── template.php        default page
├── page-*.php          page templates
├── contact.php         contact page
├── parts/              hero, gallery, projects, menu, hours and more
├── css/style.css       the whole stylesheet
├── js/theme.js         drawer, mode, filters, lightbox, reveal
├── images/             Pexels placeholders, screenshot and thumbnail
└── README.md
```

## Photos

The demo photos come from [Pexels](https://www.pexels.com/) and are free to use under the [Pexels license](https://www.pexels.com/license/).
They are placeholders: replace the files in `images/` with your own, keeping the same names, or point the config at new files.

Demo text, names, prices and award names are fictional sample content.

## Security and quality

- Every configuration string is escaped on output.
- No external requests: local CSS, local images, system fonts, no jQuery, no tracking.
- Theme files are self-contained; GetSimple core is not modified.
- Tested in Chromium at 360, 390, 768, 1100 and 1440 px, light and dark, with and without SimplePress.

## Preview images

`images/screenshot.png` is a 1280×840 capture of the demo home page.
`images/thumb.png` is the 704×576 catalogue thumbnail (11:9): the whole
screenshot scaled to 704 px wide, with the remaining height filled with the page
background, so nothing is cropped or stretched. It stays sharp on high-density
screens when a theme directory shows it around 350 px wide.

## Changelog

**1.0.1**

- The closing call to action now meets the footer directly: the extra body-coloured strip and the doubled padding between them are gone.
- Pages that end with the small page CTA get the same flush footer.

**1.0.0**

- First public release.
- Three profiles with their own palettes, copy and home pages.
- Ten section types, three navigation styles, five page templates.
- Gallery filters and lightbox, colour mode switch, optional SimplePress integration.

## License

Theme code: MIT. Photos: Pexels license.
