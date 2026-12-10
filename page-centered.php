<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Atelier - narrow reading layout.
 */
include __DIR__ . '/header.inc.php';
at_part('page-head');
?>
<section class="section section--page section--reading">
    <div class="<?php echo at_e(at_container_class()); ?>">
        <div class="reading"><?php at_part('article'); ?></div>
    </div>
</section>
<?php echo at_page_cta(); ?>
<?php include __DIR__ . '/footer.inc.php';
