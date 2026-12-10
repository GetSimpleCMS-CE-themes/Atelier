<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Text logos row.
 */
$items = isset($items) && is_array($items) ? $items : [];
if (!$items) { return; }
?>
<section class="section section--logos" id="<?php echo at_e($anchor); ?>">
    <div class="<?php echo at_e(at_container_class()); ?>">
        <?php if (!empty($title)): ?><p class="logos__title"><?php echo at_e($title); ?></p><?php endif; ?>
        <ul class="logos">
            <?php foreach ($items as $item): ?><li><?php echo at_e($item); ?></li><?php endforeach; ?>
        </ul>
    </div>
</section>
