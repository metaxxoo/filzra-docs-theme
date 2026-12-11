<?php
/**
 * Archive template for the resource custom post type.
 *
 * @package FilzraDocs
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<div class="archive-header">
  <div class="wrap">
    <?php if (is_search()) : ?>
      <h1><?php printf(esc_html__('Search results for "%s"', 'filzra-docs'), esc_html(get_search_query())); ?></h1>
      <p class="archive-desc"><?php esc_html_e('Browse matching templates, guides, and structured resources.', 'filzra-docs'); ?></p>
    <?php else : ?>
      <h1><?php esc_html_e('All Resources', 'filzra-docs'); ?></h1>
      <p class="archive-desc"><?php esc_html_e('Browse the complete resource directory by category or region.', 'filzra-docs'); ?></p>
    <?php endif; ?>
  </div>
</div>

<div class="archive-grid">
  <div class="wrap">
    <div class="category-strip" id="category-filter">
      <a class="category-chip active" href="<?php echo esc_url(get_post_type_archive_link('resource')); ?>"><?php esc_html_e('All', 'filzra-docs'); ?></a>
      <?php
      $cats = get_terms(array(
          'taxonomy'   => 'resource_category',
          'hide_empty' => true,
          'orderby'    => 'count',
          'order'      => 'DESC',
          'number'     => 15,
      ));
      if (!empty($cats) && !is_wp_error($cats)) :
          foreach ($cats as $cat) :
      ?>
        <a class="category-chip" href="<?php echo esc_url(get_term_link($cat)); ?>">
          <?php echo esc_html($cat->name); ?>
        </a>
      <?php
          endforeach;
      endif;
      ?>
    </div>

    <?php if (have_posts()) : ?>
      <div class="resource-grid" id="archive-resource-grid">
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
        <?php
        the_posts_pagination(array(
            'mid_size'  => 2,
            'prev_text' => esc_html__('Previous', 'filzra-docs'),
            'next_text' => esc_html__('Next', 'filzra-docs'),
        ));
        ?>
      </div>
    <?php else : ?>
      <div class="empty-state">
        <h3><?php esc_html_e('No matching resources found', 'filzra-docs'); ?></h3>
        <p><?php esc_html_e('Try a different search keyword or browse another category.', 'filzra-docs'); ?></p>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php get_footer(); ?>
