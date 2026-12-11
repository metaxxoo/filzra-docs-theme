<?php
/**
 * Single Resource template for Filzra Docs Theme.
 *
 * @package FilzraDocs
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();
    $pid          = get_the_ID();
    $type         = filzra_get_doc_type($pid);
    $country      = filzra_get_country($pid);
    $img          = filzra_get_first_image($pid);
    $download_url = get_post_meta($pid, '_filzra_download_url', true);
    $demo_url     = get_post_meta($pid, '_filzra_demo_url', true);
    $file_format  = get_post_meta($pid, '_filzra_file_format', true) ?: 'PDF / PSD';
    $file_size    = get_post_meta($pid, '_filzra_file_size', true);
    $cats         = get_the_terms($pid, 'resource_category');
    $cat_term     = (!empty($cats) && !is_wp_error($cats)) ? $cats[0] : null;
?>

<div class="wrap" style="padding:28px 0 64px;">
  <nav aria-label="Breadcrumb" style="font-size:13px;color:var(--muted);margin-bottom:20px;display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
    <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'filzra-docs'); ?></a>
    <span>/</span>
    <a href="<?php echo esc_url(get_post_type_archive_link('resource')); ?>"><?php esc_html_e('Resources', 'filzra-docs'); ?></a>
    <?php if ($cat_term) : ?>
      <span>/</span>
      <a href="<?php echo esc_url(get_term_link($cat_term)); ?>"><?php echo esc_html($cat_term->name); ?></a>
    <?php endif; ?>
    <span>/</span>
    <span style="color:var(--ink);font-weight:600;"><?php the_title(); ?></span>
  </nav>

  <div style="display:grid;grid-template-columns:minmax(0,2fr) minmax(280px,1fr);gap:28px;align-items:start;">
    <article style="background:#fff;border:1px solid var(--line);border-radius:16px;padding:28px;box-shadow:var(--shadow-sm);">
      <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;">
        <span class="resource-cat"><?php echo esc_html($type); ?></span>
        <span style="padding:4px 10px;border-radius:999px;background:var(--bg);color:var(--muted);font-size:12px;font-weight:600;"><?php echo esc_html($country); ?></span>
        <span style="padding:4px 10px;border-radius:999px;background:var(--brand-light);color:var(--brand);font-size:12px;font-weight:600;"><?php echo esc_html($file_format); ?></span>
      </div>

      <h1 style="font-size:clamp(1.6rem,2.6vw,2.2rem);font-weight:800;line-height:1.25;margin-bottom:20px;color:var(--ink);">
        <?php the_title(); ?>
      </h1>

      <?php if ($img) : ?>
        <figure style="margin:0 0 24px;border:1px solid var(--line);border-radius:12px;overflow:hidden;background:var(--bg);">
          <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" style="width:100%;height:auto;display:block;" decoding="async" />
          <figcaption style="padding:10px 14px;font-size:12.5px;color:var(--muted);background:#fff;border-top:1px solid var(--line-light);">
            <?php echo esc_html(get_the_title()); ?>
          </figcaption>
        </figure>
      <?php endif; ?>

      <div class="entry-content" style="color:var(--ink-secondary);line-height:1.8;font-size:15.5px;">
        <?php the_content(); ?>
      </div>
    </article>

    <aside style="background:#fff;border:1px solid var(--line);border-radius:16px;padding:24px;box-shadow:var(--shadow-sm);position:sticky;top:88px;">
      <h2 style="font-size:17px;font-weight:800;margin-bottom:16px;color:var(--ink);">
        <?php esc_html_e('Resource Specifications', 'filzra-docs'); ?>
      </h2>
      <dl style="display:grid;grid-template-columns:1fr 1fr;gap:10px 12px;font-size:13.5px;margin:0 0 22px;padding-bottom:18px;border-bottom:1px solid var(--line-light);">
        <dt style="color:var(--muted);"><?php esc_html_e('Category', 'filzra-docs'); ?></dt>
        <dd style="margin:0;font-weight:600;text-align:right;"><?php echo esc_html($type); ?></dd>
        <dt style="color:var(--muted);"><?php esc_html_e('Region', 'filzra-docs'); ?></dt>
        <dd style="margin:0;font-weight:600;text-align:right;"><?php echo esc_html($country); ?></dd>
        <dt style="color:var(--muted);"><?php esc_html_e('Format', 'filzra-docs'); ?></dt>
        <dd style="margin:0;font-weight:600;text-align:right;"><?php echo esc_html($file_format); ?></dd>
        <?php if ($file_size) : ?>
          <dt style="color:var(--muted);"><?php esc_html_e('File Size', 'filzra-docs'); ?></dt>
          <dd style="margin:0;font-weight:600;text-align:right;"><?php echo esc_html($file_size); ?></dd>
        <?php endif; ?>
        <dt style="color:var(--muted);"><?php esc_html_e('Updated', 'filzra-docs'); ?></dt>
        <dd style="margin:0;font-weight:600;text-align:right;"><?php echo esc_html(get_the_modified_date('Y-m-d')); ?></dd>
      </dl>

      <div style="display:flex;flex-direction:column;gap:10px;">
        <?php if ($download_url) : ?>
          <a href="<?php echo esc_url($download_url); ?>" target="_blank" rel="noopener noreferrer" style="display:inline-flex;justify-content:center;align-items:center;padding:12px 18px;border-radius:10px;background:var(--brand);color:#fff;font-weight:700;font-size:15px;">
            <?php esc_html_e('Download Resource', 'filzra-docs'); ?>
          </a>
        <?php endif; ?>

        <?php if ($demo_url) : ?>
          <a href="<?php echo esc_url($demo_url); ?>" target="_blank" rel="noopener noreferrer" style="display:inline-flex;justify-content:center;align-items:center;padding:11px 18px;border-radius:10px;background:var(--brand-light);color:var(--brand);font-weight:700;font-size:14px;">
            <?php esc_html_e('Open Live Preview', 'filzra-docs'); ?>
          </a>
        <?php endif; ?>

        <?php if (!$download_url && !$demo_url) : ?>
          <p style="font-size:13px;color:var(--muted);margin:0;">
            <?php esc_html_e('Set a Download URL or Demo URL in the Resource Details meta box to enable action buttons.', 'filzra-docs'); ?>
          </p>
        <?php endif; ?>
      </div>
    </aside>
  </div>

  <?php
  $related_args = array(
      'post_type'      => 'resource',
      'post_status'    => 'publish',
      'posts_per_page' => 4,
      'post__not_in'   => array($pid),
  );
  if ($cat_term) {
      $related_args['tax_query'] = array(
          array(
              'taxonomy' => 'resource_category',
              'field'    => 'term_id',
              'terms'    => $cat_term->term_id,
          ),
      );
  }
  $related = new WP_Query($related_args);
  if ($related->have_posts()) :
  ?>
    <section style="margin-top:48px;">
      <h2 style="font-size:22px;font-weight:800;margin-bottom:20px;"><?php esc_html_e('Related Resources', 'filzra-docs'); ?></h2>
      <div class="resource-grid">
        <?php while ($related->have_posts()) : $related->the_post();
            $rpid = get_the_ID();
            $rimg = filzra_get_first_image($rpid);
        ?>
          <article class="resource-card">
            <a href="<?php the_permalink(); ?>">
              <div class="resource-art">
                <?php if ($rimg) : ?>
                  <img src="<?php echo esc_url($rimg); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" width="400" height="280" loading="lazy" decoding="async">
                <?php else : ?>
                  <?php echo esc_html(filzra_thumb_abbr(get_the_title())); ?>
                <?php endif; ?>
                <div class="art-overlay"></div>
              </div>
              <div class="resource-body">
                <span class="resource-cat"><?php echo esc_html(filzra_get_doc_type($rpid)); ?></span>
                <h3><?php the_title(); ?></h3>
                <div class="meta">
                  <span class="country-flag"><?php echo esc_html(filzra_get_country($rpid)); ?></span>
                  <span><?php echo esc_html(get_the_date('Y-m-d')); ?></span>
                </div>
              </div>
            </a>
          </article>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    </section>
  <?php endif; ?>
</div>

<?php
endwhile;
get_footer();
