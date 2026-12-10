<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Project list: image rows with number, title and meta.
 */
$items = isset($items) && is_array($items) ? $items : [];
if (!$items) { return; }
?>
<section class="section section--projects" id="<?php echo at_e($anchor); ?>">
    <div class="<?php echo at_e(at_container_class()); ?>">
        <?php echo at_section_head(['title' => isset($title) ? $title : '', 'lead' => isset($lead) ? $lead : ''], 'section-head--split'); ?>
        <div class="projects">
            <?php foreach ($items as $index => $item):
                $image = isset($item['image']) ? (string) $item['image'] : '';
                $url = isset($item['url']) ? (string) $item['url'] : '';
                $title = isset($item['title']) ? (string) $item['title'] : '';
                $meta = isset($item['meta']) ? (string) $item['meta'] : '';
            ?>
            <article class="project" data-reveal style="--i:<?php echo (int) $index; ?>">
                <a class="project__link" href="<?php echo at_e($url !== '' ? $url : at_contact_url()); ?>">
                    <figure class="project__media">
                        <img src="<?php echo at_e(at_media_url($image)); ?>" alt="<?php echo at_e($title); ?>" loading="lazy" width="1000" height="700">
                    </figure>
                    <div class="project__body">
                        <p class="project__index"><?php echo str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?></p>
                        <h3 class="project__title"><?php echo at_e($title); ?></h3>
                        <p class="project__meta"><?php echo at_e($meta); ?></p>
                        <span class="project__more"><?php echo at_e(at_str('project', 'View project')); ?> <?php echo at_icon('arrow'); ?></span>
                    </div>
                </a>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
