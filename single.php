<?php
/**
 * Single blog post template.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<style>
.single-post-page .post-content table { width: 100%; border-collapse: collapse; margin: 18px 0 24px; font-size: 14px; }
.single-post-page .post-content th, .single-post-page .post-content td { padding: 10px 12px; border: 1px solid #e2e8f0; text-align: left; }
.single-post-page .post-content thead th { background: #f8fafc; font-weight: 700; color: #0f172a; }
.single-post-page .post-content code { background: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-size: 13px; color: #0f172a; }
</style>
<div class="single-post-page" style="padding: 40px 0; background: #fafafa;">
  <div class="wrap" style="max-width: 820px; margin: 0 auto; background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
    <?php while (have_posts()) : the_post(); $is_en = function_exists('filzra_is_en') && filzra_is_en(); ?>
      
      <!-- Breadcrumb -->
      <div class="breadcrumb" style="margin-bottom: 20px; font-size: 14px; color: #64748b;">
        <a href="<?php echo esc_url(home_url('/')); ?>" style="color: #059669; text-decoration: none;"><?php echo $is_en ? 'Home' : '首页'; ?></a> &rsaquo; 
        <?php the_category(' &rsaquo; '); ?> &rsaquo; 
        <?php the_title(); ?>
      </div>

      <h1 class="post-title" style="font-size: 2.1rem; color: #1e293b; margin-bottom: 18px; line-height: 1.35;"><?php the_title(); ?></h1>
      
      <div class="post-meta" style="font-size: 14px; color: #64748b; margin-bottom: 28px; border-bottom: 1px solid #e2e8f0; padding-bottom: 18px;">
        <?php if ($is_en) : ?>
          <span>📅 Published: <?php echo esc_html(get_the_date('Y-m-d')); ?></span>
          <span style="margin-left: 15px;">👤 Author: <?php the_author(); ?></span>
        <?php else : ?>
          <span>📅 发布: <?php echo esc_html(get_the_date('Y-m-d')); ?></span>
          <span style="margin-left: 15px;">👤 作者: <?php the_author(); ?></span>
        <?php endif; ?>
      </div>

      <article class="post-content" style="font-size: 16px; line-height: 1.8; color: #334155;">
        <?php 
          // Custom styling for headers and paragraphs
          $content = get_the_content();
          $content = apply_filters('the_content', $content);
          $content = str_replace('<h2>', '<h2 style="font-size: 1.5rem; color: #0f172a; margin-top: 30px; margin-bottom: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">', $content);
          $content = str_replace('<p>', '<p style="margin-bottom: 20px;">', $content);
          $content = str_replace('<ul>', '<ul style="margin-bottom: 20px; padding-left: 20px;">', $content);
          $content = str_replace('<ol>', '<ol style="margin-bottom: 20px; padding-left: 20px;">', $content);
          $content = str_replace('<li>', '<li style="margin-bottom: 10px;">', $content);
          echo $content; 
        ?>
      </article>

    <?php endwhile; ?>
  </div>
</div>

<?php get_footer(); ?>
