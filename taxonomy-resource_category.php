<?php
/**
 * Taxonomy archive template for resource_category.
 *
 * @package FilzraDocs
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
$term = get_queried_object();
$term_name = ($term && !empty($term->name)) ? $term->name : __('Category', 'filzra-docs');
$term_desc = ($term && !empty($term->description)) ? $term->description : sprintf(__('Explore published %s resources and structured templates.', 'filzra-docs'), $term_name);
?>

<div class="archive-header">
  <div class="wrap">
    <h1><?php echo esc_html($term_name); ?></h1>
    <p class="archive-desc"><?php echo esc_html($term_desc); ?></p>
  </div>
</div>

<div class="archive-grid">
  <div class="wrap">
    <?php if (have_posts()) : ?>
      <div class="resource-grid">
        <?php while (have_posts()) : the_post();
            $pid     = get_the_ID();
            $country = filzra_get_country($pid);
            $type    = filzra_get_doc_type($pid);
            $img     = filzra_get_first_image($pid);
        ?>
          <article class="resource-card" id="resource-<?php echo esc_attr((string) $pid); ?>">
            <a href="<?php the_permalink(); ?>">
              <div class="resource-art">
                <?php if ($img) : ?>
                  <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" width="400" height="280" loading="lazy" decoding="async">
                <?php else : ?>
                  <?php echo esc_html(filzra_thumb_abbr(get_the_title())); ?>
                <?php endif; ?>
                <div class="art-overlay"></div>
              </div>
              <div class="resource-body">
                <span class="resource-cat"><?php echo esc_html($type); ?></span>
                <h3><?php the_title(); ?></h3>
                <div class="meta">
                  <span class="country-flag"><?php echo esc_html($country); ?></span>
                  <span><?php echo esc_html(get_the_date('Y-m-d')); ?></span>
                </div>
              </div>
            </a>
          </article>
        <?php endwhile; ?>
      </div>
      <div class="pagination-wrapper" style="text-align:center;margin-top:40px;padding-bottom:40px;">
        <?php the_posts_pagination(); ?>
      </div>
    <?php else : ?>
      <div class="empty-state">
        <h3><?php esc_html_e('No resources in this category yet', 'filzra-docs'); ?></h3>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php get_footer(); ?>
