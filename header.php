<?php
/**
 * Theme header with clean responsive navigation.
 *
 * @package FilzraDocs
 */

if (!defined('ABSPATH')) {
    exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=optional" media="print" onload="this.media='all'">
<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=optional"></noscript>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" id="site-header">
  <div class="wrap">
    <nav class="nav" id="main-nav" aria-label="<?php esc_attr_e('Primary Navigation', 'filzra-docs'); ?>">
      <?php
      $site_name = get_bloginfo('name') ?: 'Filzra Docs';
      $site_desc = get_bloginfo('description') ?: 'RESOURCE & DOCS HUB';
      $brand_initial = strtoupper(mb_substr($site_name, 0, 1, 'UTF-8')) ?: 'F';
      ?>
      <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">
        <?php if (has_custom_logo()) : ?>
          <?php the_custom_logo(); ?>
        <?php else : ?>
          <span class="brand-mark" aria-hidden="true" style="width:34px;height:34px;border-radius:8px;background:var(--brand);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-weight:800;font-size:17px;flex-shrink:0;"><?php echo esc_html($brand_initial); ?></span>
          <span style="display:flex;flex-direction:column;justify-content:center;line-height:1;">
            <span style="font-size:19px;font-weight:800;letter-spacing:-0.03em;color:#0b1f1c;line-height:1.05;"><?php echo esc_html($site_name); ?></span>
            <span style="font-size:8.5px;font-weight:700;letter-spacing:0.14em;color:#4b6b63;margin-top:2px;line-height:1;white-space:nowrap;text-transform:uppercase;"><?php echo esc_html(mb_strimwidth($site_desc, 0, 24, '')); ?></span>
          </span>
        <?php endif; ?>
      </a>

      <button
        class="menu-toggle"
        id="menu-toggle"
        type="button"
        aria-expanded="false"
        aria-controls="main-menu"
        aria-label="<?php esc_attr_e('Toggle menu', 'filzra-docs'); ?>"
      >
        <span class="menu-toggle-icon" aria-hidden="true">
          <span></span>
          <span></span>
          <span></span>
        </span>
        <span class="menu-toggle-text"><?php esc_html_e('Menu', 'filzra-docs'); ?></span>
      </button>

      <div class="menu" id="main-menu">
        <?php if (has_nav_menu('primary')) : ?>
          <?php
          wp_nav_menu(array(
              'theme_location' => 'primary',
              'container'      => false,
              'items_wrap'     => '%3$s',
              'depth'          => 2,
          ));
          ?>
        <?php else : ?>
          <a href="<?php echo esc_url(home_url('/')); ?>" class="<?php echo is_front_page() ? 'active' : ''; ?>"><?php esc_html_e('Home', 'filzra-docs'); ?></a>
          <a href="<?php echo esc_url(get_post_type_archive_link('resource')); ?>" class="<?php echo is_post_type_archive('resource') ? 'active' : ''; ?>"><?php esc_html_e('Resources', 'filzra-docs'); ?></a>
          <?php
          $nav_cats = get_terms(array(
              'taxonomy'   => 'resource_category',
              'hide_empty' => true,
              'number'     => 8,
              'orderby'    => 'count',
              'order'      => 'DESC',
          ));
          if (!empty($nav_cats) && !is_wp_error($nav_cats)) :
          ?>
          <div class="menu-dropdown">
            <button class="menu-dropdown-toggle" type="button" aria-expanded="false">
              <span><?php esc_html_e('Categories', 'filzra-docs'); ?></span>
              <span class="menu-dropdown-chevron" aria-hidden="true">▾</span>
            </button>
            <div class="dropdown-content">
              <?php foreach ($nav_cats as $ncat) : ?>
                <a href="<?php echo esc_url(get_term_link($ncat)); ?>"><?php echo esc_html($ncat->name); ?></a>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endif; ?>
          <a href="<?php echo esc_url(home_url('/tools/')); ?>"><?php esc_html_e('Free Tools', 'filzra-docs'); ?></a>
          <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: home_url('/blog/')); ?>"><?php esc_html_e('Blog', 'filzra-docs'); ?></a>
        <?php endif; ?>
      </div>

      <div class="nav-actions">
        <form role="search" method="get" class="header-search-form" action="<?php echo esc_url(home_url('/')); ?>" style="display:flex;align-items:center;gap:6px;">
          <label class="screen-reader-text" for="header-search-input"><?php esc_html_e('Search resources', 'filzra-docs'); ?></label>
          <input
            id="header-search-input"
            type="search"
            name="s"
            value="<?php echo esc_attr(get_search_query()); ?>"
            placeholder="<?php esc_attr_e('Search docs...', 'filzra-docs'); ?>"
            style="padding:7px 12px;border:1px solid var(--line);border-radius:var(--radius-full);font-size:13px;width:165px;outline:none;background:#fff;color:var(--ink);"
          />
        </form>
      </div>
    </nav>
  </div>
</header>

<script>
(function(){
  var btn = document.getElementById('menu-toggle');
  var menu = document.getElementById('main-menu');
  if (btn && menu) {
    btn.addEventListener('click', function(){
      var open = menu.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }
  document.querySelectorAll('.menu-dropdown-toggle').forEach(function(t){
    t.addEventListener('click', function(){
      var wrap = t.closest('.menu-dropdown');
      if (!wrap) return;
      var open = wrap.classList.toggle('is-open');
      t.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });
})();
</script>

<main class="site-main" id="main-content">
