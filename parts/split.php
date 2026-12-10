<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Two column block: text, rows and an image.
 */
$title = isset($title) ? (string) $title : '';
$text  = isset($text) ? (string) $text : '';
$image = isset($image) ? (string) $image : '';
$rows  = isset($rows) && is_array($rows) ? $rows : [];
$link  = isset($link) && is_array($link) ? $link : [];
$eyebrow = isset($eyebrow) ? (string) $eyebrow : '';
$reverse = !empty($reverse);
?>
<section class="section section--split">
    <div class="<?php echo at_e(at_container_class()); ?>">
        <div class="split<?php echo $reverse ? ' split--reverse' : ''; ?>">
            <div class="split__copy">
                <?php if ($eyebrow !== ''): ?><p class="eyebrow"><?php echo at_e($eyebrow); ?></p><?php endif; ?>
                <?php if ($title !== ''): ?><h2 class="split__title"><?php echo at_e($title); ?></h2><?php endif; ?>
                <?php foreach (preg_split('/\n\s*\n/', $text) as $paragraph): ?>
                <p class="split__text"><?php echo nl2br(at_e(trim($paragraph))); ?></p>
                <?php endforeach; ?>
                <?php if ($rows): ?>
                <dl class="facts">
                    <?php foreach ($rows as $row): ?>
                    <div class="facts__row">
                        <dt><?php echo at_e($row['label']); ?></dt>
                        <dd><?php echo at_e($row['value']); ?></dd>
                    </div>
                    <?php endforeach; ?>
                </dl>
                <?php endif; ?>
                <?php if (!empty($link['label'])): ?>
                <a class="text-link" href="<?php echo at_e(strpos($link['url'], '?') === 0 ? $link['url'] : at_url_for_slug($link['url'])); ?>"><?php echo at_e($link['label']); ?> <?php echo at_icon('arrow'); ?></a>
                <?php endif; ?>
            </div>
            <?php if ($image !== ''): ?>
            <figure class="split__media">
                <img src="<?php echo at_e(at_media_url($image)); ?>" alt="" loading="lazy" width="900" height="1100">
            </figure>
            <?php endif; ?>
        </div>
    </div>
</section>
