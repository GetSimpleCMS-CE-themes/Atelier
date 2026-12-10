<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Atelier - contact page: details, hours and optional map.
 */
include __DIR__ . '/header.inc.php';
at_part('page-head');
$at_contact = at_config()['contact'];
$at_map = !empty($at_contact['map']) ? (string) $at_contact['map'] : '';
$at_has_details = $at_contact['email'] || $at_contact['phone'] || $at_contact['address'] || $at_contact['hours'];
?>
<section class="section section--page">
    <div class="<?php echo at_e(at_container_class()); ?>">
        <div class="contact<?php echo $at_has_details ? '' : ' contact--single'; ?>">
            <div class="contact__main">
                <?php at_part('article'); ?>
                <?php if ($at_map !== ''): ?>
                <div class="contact__map"><iframe src="<?php echo at_e($at_map); ?>" title="Map" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
                <?php endif; ?>
            </div>
            <?php if ($at_has_details): ?>
            <aside class="contact__side">
                <div class="widget widget--contact">
                    <p class="widget__title">Direct</p>
                    <ul class="widget__list widget__list--big">
                        <?php if ($at_contact['email']): ?><li><span>Email</span><a href="mailto:<?php echo at_e($at_contact['email']); ?>"><?php echo at_e($at_contact['email']); ?></a></li><?php endif; ?>
                        <?php if ($at_contact['phone']): ?><li><span>Phone</span><a href="tel:<?php echo at_e(preg_replace('/[^0-9+]/', '', $at_contact['phone'])); ?>"><?php echo at_e($at_contact['phone']); ?></a></li><?php endif; ?>
                        <?php if ($at_contact['address']): ?><li><span>Address</span><?php echo at_e($at_contact['address']); ?></li><?php endif; ?>
                        <?php if ($at_contact['hours']): ?><li><span>Hours</span><?php echo at_e($at_contact['hours']); ?></li><?php endif; ?>
                    </ul>
                </div>
                <div class="widget">
                    <p class="widget__title">Elsewhere</p>
                    <?php echo at_sidebar_links(); ?>
                </div>
            </aside>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php include __DIR__ . '/footer.inc.php';
