<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Atelier - full width content: galleries, tables, maps.
 */
include __DIR__ . '/header.inc.php';
at_part('page-head');
?>
<section class="section section--page">
    <div class="<?php echo at_e(at_container_class()); ?>">
        <article class="prose prose--wide"><?php get_page_content(); ?></article>
    </div>
</section>
<?php echo at_page_cta(); ?>
<?php include __DIR__ . '/footer.inc.php';
