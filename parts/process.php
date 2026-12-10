<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Numbered process steps.
 */
$items = isset($items) && is_array($items) ? $items : [];
if (!$items) { return; }
?>
<section class="section section--process" id="<?php echo at_e($anchor); ?>">
    <div class="<?php echo at_e(at_container_class()); ?>">
        <div class="process-wrap">
            <?php echo at_section_head(['title' => isset($title) ? $title : '', 'lead' => isset($lead) ? $lead : ''], 'section-head--sticky'); ?>
            <ol class="steps">
                <?php foreach ($items as $index => $item): ?>
                <li class="step" data-reveal style="--i:<?php echo (int) $index; ?>">
                    <span class="step__num"><?php echo str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?></span>
                    <div>
                        <h3 class="step__title"><?php echo at_e($item['title']); ?></h3>
                        <p class="step__text"><?php echo at_e($item['text']); ?></p>
                    </div>
                </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </div>
</section>
