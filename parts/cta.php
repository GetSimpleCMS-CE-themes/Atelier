<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Closing call to action, optionally over a photo.
 */
$image = isset($image) ? (string) $image : '';
$label = isset($label) ? (string) $label : '';
$url   = isset($url) ? (string) $url : '';
?>
<section class="section section--cta<?php echo $image !== '' ? ' section--cta-image' : ''; ?>" id="<?php echo at_e($anchor); ?>">
    <?php if ($image !== ''): ?>
    <div class="cta__bg" aria-hidden="true"><img src="<?php echo at_e(at_media_url($image)); ?>" alt="" loading="lazy" width="1600" height="900"></div>
    <?php endif; ?>
    <div class="<?php echo at_e(at_container_class()); ?>">
        <div class="cta">
            <p class="eyebrow"><?php echo at_e(isset($eyebrow) ? $eyebrow : 'Next step'); ?></p>
            <h2 class="cta__title"><?php echo at_e(isset($title) ? $title : ''); ?></h2>
            <?php if (!empty($text)): ?><p class="cta__text"><?php echo at_e($text); ?></p><?php endif; ?>
            <?php echo at_button($label !== '' ? $label : at_str('book', 'Get in touch'), $url, 'primary'); ?>
        </div>
    </div>
</section>
