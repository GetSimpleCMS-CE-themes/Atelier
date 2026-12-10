<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Atelier - footer
 */
$at_config  = at_config();
$at_contact = $at_config['contact'];
$at_brand   = $at_config['brand'];
$at_social  = at_option('social', []);
$at_social  = is_array($at_social) ? $at_social : [];
$at_year    = date('Y');
$at_items   = array_slice(at_menu_tree(), 0, 6);
?>
</main>

<footer class="site-foot">
    <div class="<?php echo at_e(at_container_class()); ?>">
        <div class="site-foot__grid">
            <div class="site-foot__brand">
                <?php echo at_brand_html('brand brand--foot'); ?>
                <?php if (!empty($at_config['footer_note'])): ?>
                <p class="site-foot__note"><?php echo at_e($at_config['footer_note']); ?></p>
                <?php endif; ?>
                <?php if ($at_social): ?>
                <ul class="socials">
                    <?php foreach ($at_social as $item): ?>
                    <li><a href="<?php echo at_e($item['url']); ?>" rel="noopener noreferrer" target="_blank"><?php echo at_e($item['label']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>

            <div class="site-foot__col">
                <p class="site-foot__label">Explore</p>
                <ul class="site-foot__list">
                    <?php foreach ($at_items as $item): ?>
                    <li><a href="<?php echo at_e($item['url']); ?>"><?php echo at_e($item['label']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="site-foot__col">
                <p class="site-foot__label">Contact</p>
                <ul class="site-foot__list">
                    <?php if (!empty($at_contact['email'])): ?>
                    <li><a href="mailto:<?php echo at_e($at_contact['email']); ?>"><?php echo at_e($at_contact['email']); ?></a></li>
                    <?php endif; ?>
                    <?php if (!empty($at_contact['phone'])): ?>
                    <li><a href="tel:<?php echo at_e(preg_replace('/[^0-9+]/', '', $at_contact['phone'])); ?>"><?php echo at_e($at_contact['phone']); ?></a></li>
                    <?php endif; ?>
                    <?php if (!empty($at_contact['address'])): ?>
                    <li><?php echo at_e($at_contact['address']); ?></li>
                    <?php endif; ?>
                    <?php if (!empty($at_contact['hours'])): ?>
                    <li><?php echo at_e($at_contact['hours']); ?></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="site-foot__bottom">
            <p>&copy; <?php echo at_e($at_year); ?> <?php echo at_e($at_brand['name']); ?></p>
            <p><?php echo at_e(at_str('theme_by', 'Atelier theme for GetSimple CMS CE')); ?> &middot; <?php echo at_e(at_str('photos_by', 'Demo photos from Pexels')); ?></p>
        </div>
    </div>
</footer>

<button class="to-top" type="button" data-to-top aria-label="<?php echo at_e(at_str('back_to_top', 'Back to top')); ?>"><?php echo at_icon('arrow-up'); ?></button>

<script src="<?php echo at_e(at_theme_file('js/theme.js')); ?>" defer></script>
<?php if (function_exists('exec_action')) { exec_action('theme-footer'); } ?>
</body>
</html>
