<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Price cards.
 */
$items = isset($items) && is_array($items) ? $items : [];
if (!$items) { return; }
?>
<section class="section section--packages" id="<?php echo at_e($anchor); ?>">
    <div class="<?php echo at_e(at_container_class()); ?>">
        <?php echo at_section_head(['title' => isset($title) ? $title : '', 'lead' => isset($lead) ? $lead : '']); ?>
        <div class="packs">
            <?php foreach ($items as $index => $item):
                $featured = !empty($item['featured']);
                $features = isset($item['features']) && is_array($item['features']) ? $item['features'] : [];
            ?>
            <article class="pack<?php echo $featured ? ' pack--featured' : ''; ?>" data-reveal style="--i:<?php echo (int) $index; ?>">
                <?php if ($featured): ?><p class="pack__flag">Most booked</p><?php endif; ?>
                <h3 class="pack__name"><?php echo at_e($item['name']); ?></h3>
                <p class="pack__price"><?php echo at_e($item['price']); ?><?php if (!empty($item['unit'])): ?><span class="pack__unit"><?php echo at_e($item['unit']); ?></span><?php endif; ?></p>
                <p class="pack__text"><?php echo at_e($item['text']); ?></p>
                <?php if ($features): ?>
                <ul class="pack__list">
                    <?php foreach ($features as $feature): ?>
                    <li><?php echo at_icon('check'); ?><?php echo at_e($feature); ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
                <?php echo at_button(!empty($item['label']) ? $item['label'] : at_str('book', 'Enquire'), !empty($item['url']) ? $item['url'] : '', $featured ? 'primary' : 'ghost'); ?>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
