<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Gallery grid with category filters and a lightbox.
 */
$items   = isset($items) && is_array($items) ? $items : [];
$filters = isset($filters) && is_array($filters) ? $filters : [];
$title   = isset($title) ? (string) $title : '';
$lead    = isset($lead) ? (string) $lead : '';
if (!$items) { return; }
?>
<section class="section section--gallery" id="<?php echo at_e($anchor); ?>">
    <div class="<?php echo at_e(at_container_class()); ?>">
        <div class="section-top">
            <?php echo at_section_head(['title' => $title, 'lead' => $lead]); ?>
            <?php if ($filters): ?>
            <div class="filters" data-filters role="group" aria-label="Filter work">
                <button class="filter is-active" type="button" data-filter="*" aria-pressed="true"><?php echo at_e(at_str('all', 'All')); ?></button>
                <?php foreach ($filters as $filter): ?>
                <button class="filter" type="button" data-filter="<?php echo at_e($filter); ?>" aria-pressed="false"><?php echo at_e($filter); ?></button>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        <div class="gallery" data-gallery>
            <?php foreach ($items as $index => $item):
                $src = isset($item['image']) ? (string) $item['image'] : '';
                if ($src === '') { continue; }
                $category = isset($item['category']) ? (string) $item['category'] : '';
                $tall = !empty($item['tall']);
                $caption = isset($item['title']) ? (string) $item['title'] : '';
                $meta = isset($item['meta']) ? (string) $item['meta'] : '';
            ?>
            <figure class="tile<?php echo $tall ? ' tile--tall' : ''; ?>" data-category="<?php echo at_e($category); ?>" data-reveal style="--i:<?php echo (int) $index; ?>">
                <button class="tile__btn" type="button" data-lightbox="<?php echo at_e(at_media_url($src)); ?>" data-caption="<?php echo at_e($caption); ?>" aria-label="Open image: <?php echo at_e($caption); ?>">
                    <img src="<?php echo at_e(at_media_url($src)); ?>" alt="<?php echo at_e($caption); ?>" loading="lazy" width="800" height="1000">
                    <span class="tile__zoom" aria-hidden="true"><?php echo at_icon('expand'); ?></span>
                </button>
                <?php if ($caption !== '' || $meta !== ''): ?>
                <figcaption class="tile__cap">
                    <span class="tile__title"><?php echo at_e($caption); ?></span>
                    <?php if ($meta !== ''): ?><span class="tile__meta"><?php echo at_e($meta); ?></span><?php endif; ?>
                </figcaption>
                <?php endif; ?>
            </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
