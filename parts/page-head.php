<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Subpage header: breadcrumbs, title and optional lead.
 */
$at_head_lead = isset($at_head_lead) ? (string) $at_head_lead : '';
?>
<section class="page-head">
    <div class="<?php echo at_e(at_container_class()); ?>">
        <?php echo at_breadcrumbs(); ?>
        <h1 class="page-head__title"><?php get_page_clean_title(); ?></h1>
        <?php if ($at_head_lead !== ''): ?><p class="page-head__lead"><?php echo at_e($at_head_lead); ?></p><?php endif; ?>
    </div>
</section>
