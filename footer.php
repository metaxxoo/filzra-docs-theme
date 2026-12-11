<?php
/**
 * Theme footer with clean four-column layout.
 *
 * @package FilzraDocs
 */

if (!defined('ABSPATH')) {
    exit;
}

$site_name = get_bloginfo('name') ?: 'Filzra Docs';
$site_desc = get_bloginfo('description') ?: __('Ultra-fast WordPress resource directory and documentation hub.', 'filzra-docs');
$brand_initial = strtoupper(mb_substr($site_name, 0, 1, 'UTF-8')) ?: 'F';
$footer_cats = get_terms(array(
    'taxonomy'   => 'resource_category',
    'hide_empty' => false,
    'number'     => 6,
    'orderby'    => 'count',
    'order'      => 'DESC',
));
?>
</main>

<footer class="site-footer" id="site-footer">
  <div class="wrap">
    <div class="footer-grid">
      <div class="footer-col-brand">
        <div class="footer-brand" style="display:flex;align-items:center;gap:10px;">
          <span class="brand-mark" aria-hidden="true" style="width:36px;height:36px;border-radius:9px;background:var(--brand);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-weight:800;font-size:18px;flex-shrink:0;"><?php echo esc_html($brand_initial); ?></span>
          <span style="font-size:21px;font-weight:800;letter-spacing:-0.03em;color:#0b1f1c;"><?php echo esc_html($site_name); ?></span>
        </div>
        <p class="footer-desc" style="margin-top:14px;margin-bottom:16px;line-height:1.75;">
          <?php echo esc_html($site_desc); ?>
        </p>
      </div>

      <div class="footer-col-links">
        <strong><?php esc_html_e('Categories', 'filzra-docs'); ?></strong>
        <?php if (!empty($footer_cats) && !is_wp_error($footer_cats)) : ?>
          <?php foreach ($footer_cats as $fcat) : ?>
            <a href="<?php echo esc_url(get_term_link($fcat)); ?>">
              <span><?php echo esc_html($fcat->name); ?></span>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </a>
          <?php endforeach; ?>
        <?php else : ?>
          <a href="<?php echo esc_url(get_post_type_archive_link('resource')); ?>">
            <span><?php esc_html_e('All Resources', 'filzra-docs'); ?></span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
          </a>
        <?php endif; ?>
      </div>

      <div class="footer-col-links">
        <strong><?php esc_html_e('Developer Tools', 'filzra-docs'); ?></strong>
        <a href="<?php echo esc_url(home_url('/tools/')); ?>"><span><?php esc_html_e('All Free Tools', 'filzra-docs'); ?></span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
        <a href="<?php echo esc_url(home_url('/mrz-tool/')); ?>"><span><?php esc_html_e('ICAO 9303 MRZ Calculator', 'filzra-docs'); ?></span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
        <a href="<?php echo esc_url(home_url('/iban-tool/')); ?>"><span><?php esc_html_e('IBAN Validator', 'filzra-docs'); ?></span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
        <a href="<?php echo esc_url(home_url('/dpi-tool/')); ?>"><span><?php esc_html_e('Print DPI Calculator', 'filzra-docs'); ?></span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
      </div>

      <div class="footer-col-links">
        <strong><?php esc_html_e('Navigation', 'filzra-docs'); ?></strong>
        <a href="<?php echo esc_url(home_url('/')); ?>"><span><?php esc_html_e('Home', 'filzra-docs'); ?></span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
        <a href="<?php echo esc_url(get_post_type_archive_link('resource')); ?>"><span><?php esc_html_e('Resource Directory', 'filzra-docs'); ?></span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
        <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>"><span><?php esc_html_e('Privacy Policy', 'filzra-docs'); ?></span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
        <a href="<?php echo esc_url(home_url('/sitemap_index.xml')); ?>"><span><?php esc_html_e('Sitemap', 'filzra-docs'); ?></span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="footer-bottom-left">
        <span>&copy; <?php echo esc_html(date('Y')); ?> <?php echo esc_html($site_name); ?>.</span>
        <span style="margin-left:10px;color:var(--muted);font-size:13px;">
          <?php esc_html_e('Powered by', 'filzra-docs'); ?>
          <a href="https://www.filzra.com/en/" rel="noopener" style="color:var(--brand);font-weight:600;">Filzra Docs Theme</a>
        </span>
      </div>
      <div class="footer-bottom-right">
        <button type="button" class="back-to-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
          <?php esc_html_e('Back to Top', 'filzra-docs'); ?>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 19L12 5M5 12l7-7 7 7" /></svg>
        </button>
      </div>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
