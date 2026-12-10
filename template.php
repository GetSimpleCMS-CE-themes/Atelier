<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Atelier - default page: article with a sidebar on the right.
 */
include __DIR__ . '/header.inc.php';
at_part('page-head');
?>
<section class="section section--page">
    <div class="<?php echo at_e(at_container_class()); ?>">
        <div class="with-side">
            <div class="with-side__main"><?php at_part('article'); ?></div>
            <div class="with-side__side"><?php at_part('sidebar'); ?></div>
        </div>
    </div>
</section>
<?php echo at_page_cta(); ?>
<?php include __DIR__ . '/footer.inc.php';
