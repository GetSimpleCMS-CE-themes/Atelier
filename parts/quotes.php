<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Testimonials.
 */
$items = isset($items) && is_array($items) ? $items : [];
if (!$items) { return; }
?>
<section class="section section--quotes" id="<?php echo at_e($anchor); ?>">
    <div class="<?php echo at_e(at_container_class()); ?>">
        <?php echo at_section_head(['title' => isset($title) ? $title : '', 'lead' => isset($lead) ? $lead : '']); ?>
        <div class="quotes quotes--<?php echo count($items) === 2 ? 'two' : 'three'; ?>">
            <?php foreach ($items as $index => $item): ?>
            <figure class="quote" data-reveal style="--i:<?php echo (int) $index; ?>">
                <span class="quote__mark" aria-hidden="true"><?php echo at_icon('quote'); ?></span>
                <blockquote class="quote__text"><?php echo at_e($item['quote']); ?></blockquote>
                <figcaption class="quote__by">
                    <span class="quote__name"><?php echo at_e($item['name']); ?></span>
                    <?php if (!empty($item['role'])): ?><span class="quote__role"><?php echo at_e($item['role']); ?></span><?php endif; ?>
                </figcaption>
            </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
