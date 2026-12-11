<?php
/**
 * Front Page template for Filzra Docs Resource Directory.
 *
 * @package FilzraDocs
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$total_resources = wp_count_posts('resource');
$published_count = isset($total_resources->publish) ? (int) $total_resources->publish : 0;

$categories = get_terms(array(
    'taxonomy'   => 'resource_category',
    'hide_empty' => false,
    'orderby'    => 'count',
    'order'      => 'DESC',
    'number'     => 12,
));

$latest_query = new WP_Query(array(
    'post_type'      => 'resource',
    'post_status'    => 'publish',
    'posts_per_page' => 12,
    'orderby'        => 'date',
    'order'          => 'DESC',
));
?>

<section class="hero-section" style="background:linear-gradient(135deg,#0b1f1c 0%,#0f3d33 55%,#0a6e5c 100%);color:#fff;padding:72px 0 64px;text-align:center;">
  <div class="wrap">
    <span style="display:inline-flex;align-items:center;gap:8px;padding:6px 14px;border-radius:999px;background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.2);font-size:13px;font-weight:600;margin-bottom:18px;">
      <?php
      printf(
          /* translators: %d: number of published resources */
          esc_html__('Resource & Documentation Directory · %d+ Published Items', 'filzra-docs'),
          $published_count
      );
      ?>
    </span>
    <h1 style="font-size:clamp(2rem,4vw,3.1rem);font-weight:800;letter-spacing:-0.03em;line-height:1.15;margin:0 auto 16px;max-width:780px;color:#fff;">
      <?php echo esc_html(get_bloginfo('name') ?: 'Filzra Docs'); ?>
    </h1>
    <p style="font-size:1.05rem;color:rgba(255,255,255,0.85);max-width:640px;margin:0 auto 28px;line-height:1.65;">
      <?php echo esc_html(get_bloginfo('description') ?: __('Ultra-fast WordPress resource directory with structured taxonomies, SEO-ready templates, and client-side developer tools.', 'filzra-docs')); ?>
    </p>

    <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" style="max-width:620px;margin:0 auto;display:flex;gap:10px;background:#fff;padding:6px;border-radius:14px;box-shadow:0 16px 36px rgba(0,0,0,0.2);">
      <label class="screen-reader-text" for="hero-search-input"><?php esc_html_e('Search resources', 'filzra-docs'); ?></label>
      <input
        id="hero-search-input"
        type="search"
        name="s"
        placeholder="<?php esc_attr_e('Search by keyword, format, region, or category...', 'filzra-docs'); ?>"
        style="flex:1;border:none;outline:none;padding:12px 16px;font-size:15px;color:#0f172a;border-radius:10px;"
      />
      <input type="hidden" name="post_type" value="resource" />
      <button type="submit" style="background:var(--brand);color:#fff;border:none;padding:12px 24px;border-radius:10px;font-weight:700;font-size:15px;cursor:pointer;white-space:nowrap;">
        <?php esc_html_e('Search', 'filzra-docs'); ?>
      </button>
    </form>

    <?php if (!empty($categories) && !is_wp_error($categories)) : ?>
      <div style="margin-top:26px;display:flex;flex-wrap:wrap;justify-content:center;gap:8px;">
        <?php foreach (array_slice($categories, 0, 8) as $cat) : ?>
          <a href="<?php echo esc_url(get_term_link($cat)); ?>" style="padding:6px 14px;border-radius:999px;background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.18);color:#fff;font-size:13px;font-weight:500;">
            <?php echo esc_html($cat->name); ?> (<?php echo esc_html((string) $cat->count); ?>)
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head">
      <div>
        <h2><?php esc_html_e('Latest Resources', 'filzra-docs'); ?></h2>
        <p><?php esc_html_e('Browse recently published templates, guides, and structured documentation.', 'filzra-docs'); ?></p>
      </div>
      <a class="section-link" href="<?php echo esc_url(get_post_type_archive_link('resource')); ?>">
        <?php esc_html_e('View All Resources', 'filzra-docs'); ?>
      </a>
    </div>

    <?php if ($latest_query->have_posts()) : ?>
      <div class="resource-grid">
        <?php while ($latest_query->have_posts()) : $latest_query->the_post();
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
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    <?php else : ?>
      <div class="empty-state" style="text-align:center;padding:48px 20px;background:#fff;border:1px solid var(--line);border-radius:16px;">
        <h3><?php esc_html_e('No resources published yet', 'filzra-docs'); ?></h3>
        <p style="color:var(--muted);margin-top:8px;"><?php esc_html_e('Add your first item under Dashboard -> Resources -> Add New.', 'filzra-docs'); ?></p>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section" style="background:#fff;border-top:1px solid var(--line);border-bottom:1px solid var(--line);">
  <div class="wrap">
    <div class="section-head">
      <div>
        <h2><?php esc_html_e('Built-in Client-Side Developer Tools', 'filzra-docs'); ?></h2>
        <p><?php esc_html_e('100% browser-based utilities included as ready-to-use WordPress page templates.', 'filzra-docs'); ?></p>
      </div>
      <a class="section-link" href="<?php echo esc_url(home_url('/tools/')); ?>">
        <?php esc_html_e('Explore All Tools', 'filzra-docs'); ?>
      </a>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px;">
      <?php
      $tool_cards = array(
          array('title' => 'ICAO 9303 MRZ Calculator', 'desc' => 'Compute and verify TD1, TD2, and TD3 check digits locally.', 'slug' => '/mrz-tool/'),
          array('title' => 'IBAN & Mod-97 Validator', 'desc' => 'Validate international bank account numbers across 80+ countries.', 'slug' => '/iban-tool/'),
          array('title' => 'Print DPI & Pixel Calculator', 'desc' => 'Convert millimeter/inch physical dimensions to 300/600 DPI pixels.', 'slug' => '/dpi-tool/'),
          array('title' => 'Statement Balance Verifier', 'desc' => 'Check running ledger balances and opening/closing totals.', 'slug' => '/balance-tool/'),
      );
      foreach ($tool_cards as $tc) :
      ?>
        <a href="<?php echo esc_url(home_url($tc['slug'])); ?>" style="display:block;padding:22px;border:1px solid var(--line);border-radius:14px;background:var(--bg);transition:transform .2s,border-color .2s;">
          <h3 style="font-size:17px;font-weight:700;color:var(--ink);margin-bottom:8px;"><?php echo esc_html($tc['title']); ?></h3>
          <p style="font-size:14px;color:var(--muted);margin:0;line-height:1.6;"><?php echo esc_html($tc['desc']); ?></p>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php get_footer(); ?>
