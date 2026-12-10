<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Sidebar: page links and a contact card.
 */
$at_contact = at_config()['contact'];
$at_links = at_sidebar_links();
?>
<aside class="side">
    <?php if ($at_links !== ''): ?>
    <div class="widget">
        <p class="widget__title">Explore</p>
        <?php echo $at_links; ?>
    </div>
    <?php endif; ?>
    <div class="widget widget--contact">
        <p class="widget__title">Studio</p>
        <ul class="widget__list">
            <?php if (!empty($at_contact['email'])): ?><li><a href="mailto:<?php echo at_e($at_contact['email']); ?>"><?php echo at_e($at_contact['email']); ?></a></li><?php endif; ?>
            <?php if (!empty($at_contact['phone'])): ?><li><?php echo at_e($at_contact['phone']); ?></li><?php endif; ?>
            <?php if (!empty($at_contact['address'])): ?><li><?php echo at_e($at_contact['address']); ?></li><?php endif; ?>
            <?php if (!empty($at_contact['hours'])): ?><li><?php echo at_e($at_contact['hours']); ?></li><?php endif; ?>
        </ul>
        <?php echo at_button(at_str('book', 'Get in touch'), '', 'ghost'); ?>
    </div>
</aside>
