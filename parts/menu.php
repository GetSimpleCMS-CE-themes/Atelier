<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Restaurant menu: groups of dishes with dotted price leaders.
 */
$groups = isset($groups) && is_array($groups) ? $groups : [];
$note   = isset($note) ? (string) $note : '';
if (!$groups) { return; }
?>
<section class="section section--menu" id="<?php echo at_e($anchor); ?>">
    <div class="<?php echo at_e(at_container_class()); ?>">
        <div class="menu-head">
            <?php echo at_section_head(['title' => isset($title) ? $title : '', 'lead' => isset($lead) ? $lead : '']); ?>
            <?php if ($note !== ''): ?><p class="menu-note"><?php echo at_e($note); ?></p><?php endif; ?>
        </div>
        <div class="menu">
            <?php foreach ($groups as $group): ?>
            <div class="menu__group">
                <h3 class="menu__group-title"><?php echo at_e($group['name']); ?></h3>
                <ul class="dishes">
                    <?php foreach ($group['items'] as $dish): ?>
                    <li class="dish">
                        <div class="dish__line">
                            <span class="dish__name"><?php echo at_e($dish['name']); ?><?php if (!empty($dish['tag'])): ?><span class="dish__tag"><?php echo at_e($dish['tag']); ?></span><?php endif; ?></span>
                            <span class="dish__dots" aria-hidden="true"></span>
                            <span class="dish__price"><?php echo at_e($dish['price']); ?></span>
                        </div>
                        <?php if (!empty($dish['text'])): ?><p class="dish__text"><?php echo at_e($dish['text']); ?></p><?php endif; ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
