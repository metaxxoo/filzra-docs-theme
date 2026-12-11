<?php
/**
 * Proper not-found response for users and search engines.
 */

status_header(404);
nocache_headers();
get_header();
?>
<section class="wrap" style="padding:80px 20px 120px;max-width:760px;text-align:center;">
  <p style="font-size:64px;line-height:1;margin:0 0 20px;font-weight:900;color:var(--brand);">404</p>
  <h1 style="margin:0 0 16px;">页面未找到</h1>
  <p style="margin:0 auto 28px;color:var(--muted);max-width:560px;">
    该页面可能已移动或链接有误。您可以返回首页，或重新检索资源。
  </p>
  <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
    <a class="btn primary" href="<?php echo esc_url(home_url('/')); ?>">返回首页</a>
    <a class="btn" href="<?php echo esc_url(home_url('/resources/')); ?>">浏览资源</a>
  </div>
</section>
<?php
get_footer();
