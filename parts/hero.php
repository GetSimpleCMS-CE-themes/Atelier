<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Hero: split, stack or plate.
 */
$variant = isset($variant) ? (string) $variant : 'split';
$variant = in_array($variant, ['split', 'stack', 'plate'], true) ? $variant : 'split';
$title   = isset($title) ? (string) $title : '';
$lead    = isset($lead) ? (string) $lead : '';
$eyebrow = isset($eyebrow) ? (string) $eyebrow : '';
$image   = isset($image) ? (string) $image : '';
$meta    = isset($meta) && is_array($meta) ? $meta : [];
$buttons = isset($buttons) && is_array($buttons) ? $buttons : [];
$badge   = isset($badge) ? (string) $badge : '';
?>
<section class="hero hero--<?php echo at_e($variant); ?>" data-hero>
    <div class="<?php echo at_e(at_container_class()); ?>">
        <?php if ($variant === 'split'): ?>
        <div class="hero__split">
            <div class="hero__copy">
                <?php if ($eyebrow !== ''): ?><p class="eyebrow"><?php echo at_e($eyebrow); ?></p><?php endif; ?>
                <h1 class="hero__title"><?php echo at_e($title); ?></h1>
                <?php if ($lead !== ''): ?><p class="hero__lead"><?php echo at_e($lead); ?></p><?php endif; ?>
                <?php echo at_buttons_html($buttons); ?>
                <?php if ($meta): ?>
                <ul class="hero__meta">
                    <?php foreach ($meta as $item): ?><li><?php echo at_e($item); ?></li><?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
            <?php if ($image !== ''): ?>
            <figure class="hero__media">
                <img src="<?php echo at_e(at_media_url($image)); ?>" alt="" width="900" height="1200" fetchpriority="high">
            </figure>
            <?php endif; ?>
        </div>

        <?php elseif ($variant === 'stack'): ?>
        <div class="hero__stack">
            <div class="hero__stack-top">
                <?php if ($eyebrow !== ''): ?><p class="eyebrow"><?php echo at_e($eyebrow); ?></p><?php endif; ?>
                <h1 class="hero__title hero__title--wide"><?php echo at_e($title); ?></h1>
            </div>
            <div class="hero__stack-body">
                <div>
                    <?php if ($lead !== ''): ?><p class="hero__lead"><?php echo at_e($lead); ?></p><?php endif; ?>
                    <?php echo at_buttons_html($buttons); ?>
                </div>
                <?php if ($meta): ?>
                <ul class="hero__meta hero__meta--right">
                    <?php foreach ($meta as $item): ?><li><?php echo at_e($item); ?></li><?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
            <?php if ($image !== ''): ?>
            <figure class="hero__banner">
                <img src="<?php echo at_e(at_media_url($image)); ?>" alt="" width="1600" height="900" fetchpriority="high">
            </figure>
            <?php endif; ?>
        </div>

        <?php else: ?>
        <div class="hero__plate">
            <div class="hero__plate-copy">
                <?php if ($eyebrow !== ''): ?><p class="eyebrow"><?php echo at_e($eyebrow); ?></p><?php endif; ?>
                <h1 class="hero__title hero__title--center"><?php echo at_e($title); ?></h1>
                <?php if ($lead !== ''): ?><p class="hero__lead hero__lead--center"><?php echo at_e($lead); ?></p><?php endif; ?>
                <?php echo at_buttons_html($buttons); ?>
            </div>
            <?php if ($image !== ''): ?>
            <figure class="hero__plate-media">
                <img src="<?php echo at_e(at_media_url($image)); ?>" alt="" width="1600" height="1000" fetchpriority="high">
                <?php if ($badge !== ''): ?><figcaption class="hero__badge"><?php echo at_e($badge); ?></figcaption><?php endif; ?>
            </figure>
            <?php endif; ?>
            <?php if ($meta): ?>
            <ul class="hero__strip">
                <?php foreach ($meta as $item): ?><li><?php echo at_e($item); ?></li><?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
