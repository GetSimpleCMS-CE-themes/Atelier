<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Find us: address, hours table, phone, optional image.
 */
$rows  = isset($rows) && is_array($rows) ? $rows : [];
$image = isset($image) ? (string) $image : '';
$cta   = isset($cta) && is_array($cta) ? $cta : [];
$anchorId = isset($anchor) ? (string) $anchor : 'reserve';
?>
<section class="section section--hours" id="<?php echo at_e($anchorId); ?>">
    <div class="<?php echo at_e(at_container_class()); ?>">
        <div class="hours">
            <div class="hours__copy">
                <p class="eyebrow"><?php echo at_e(isset($en_label) ? $en_label : 'Visit'); ?></p>
                <h2 class="hours__title"><?php echo at_e(isset($title) ? $title : 'Find us'); ?></h2>
                <div class="hours__contact">
                    <?php if (!empty($address)): ?><p><?php echo at_icon('pin'); ?><?php echo at_e($address); ?></p><?php endif; ?>
                    <?php if (!empty($phone)): ?><p><?php echo at_icon('phone'); ?><a href="tel:<?php echo at_e(preg_replace('/[^0-9+]/', '', $phone)); ?>"><?php echo at_e($phone); ?></a></p><?php endif; ?>
                    <?php if (!empty($email)): ?><p><?php echo at_icon('mail'); ?><a href="mailto:<?php echo at_e($email); ?>"><?php echo at_e($email); ?></a></p><?php endif; ?>
                </div>
                <?php if ($rows): ?>
                <table class="hours-table">
                    <caption class="visually-hidden">Opening hours</caption>
                    <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr<?php echo stripos($row['value'], 'closed') !== false ? ' class="is-closed"' : ''; ?>>
                            <th scope="row"><?php echo at_e($row['label']); ?></th>
                            <td><?php echo at_e($row['value']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
                <?php if (!empty($note)): ?><p class="hours__note"><?php echo at_e($note); ?></p><?php endif; ?>
                <?php if (!empty($cta['label'])): ?><div class="btn-row"><?php echo at_button($cta['label'], isset($cta['url']) ? $cta['url'] : '', 'primary'); ?></div><?php endif; ?>
            </div>
            <?php if ($image !== ''): ?>
            <figure class="hours__media">
                <img src="<?php echo at_e(at_media_url($image)); ?>" alt="" loading="lazy" width="900" height="1100">
            </figure>
            <?php endif; ?>
        </div>
    </div>
</section>
