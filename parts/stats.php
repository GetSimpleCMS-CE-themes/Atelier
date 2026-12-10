<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Number row.
 */
$items = isset($items) && is_array($items) ? $items : [];
if (!$items) { return; }
?>
<section class="section section--stats">
    <div class="<?php echo at_e(at_container_class()); ?>">
        <dl class="stats">
            <?php foreach ($items as $item): ?>
            <div class="stat">
                <dt class="stat__label"><?php echo at_e($item['label']); ?></dt>
                <dd class="stat__value"><?php echo at_e($item['value']); ?></dd>
            </div>
            <?php endforeach; ?>
        </dl>
    </div>
</section>
