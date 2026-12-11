<?php
/**
 * Category archive template for blog posts (Tutorials).
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<div class="archive-header" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); padding: 60px 0; color: #fff; text-align: center;">
  <div class="wrap">
    <h1 style="font-size: 2.5rem; margin-bottom: 15px; font-weight: 700;"><?php single_cat_title(); ?></h1>
    <p style="font-size: 1.1rem; color: #94a3b8; max-width: 600px; margin: 0 auto;">
      <?php echo category_description() ?: '探索最新的资源使用技巧、KYC 认证指南以及平台风控解决策略。'; ?>
    </p>
  </div>
</div>

<div class="category-archive-content" style="padding: 60px 0; background: #fafafa;">
  <div class="wrap" style="max-width: 900px; margin: 0 auto;">
    <?php if (have_posts()) : ?>
      <div class="post-list" style="display: flex; flex-direction: column; gap: 30px;">
        <?php while (have_posts()) : the_post(); ?>
          <article class="post-card" style="background: #fff; border-radius: 12px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: transform 0.2s ease, box-shadow 0.2s ease;">
            <a href="<?php the_permalink(); ?>" style="text-decoration: none; color: inherit; display: block;">
              <h2 style="font-size: 1.6rem; color: #1e293b; margin-bottom: 12px; line-height: 1.4;"><?php the_title(); ?></h2>
              <div class="post-meta" style="font-size: 13px; color: #64748b; margin-bottom: 15px;">
                <span>📅 <?php the_date(); ?></span>
              </div>
              <div class="post-excerpt" style="font-size: 15px; color: #475569; line-height: 1.6;">
                <?php 
                  $excerpt = wp_trim_words(get_the_content(), 40, '...');
                  echo esc_html($excerpt);
                ?>
              </div>
              <div class="read-more" style="margin-top: 20px; color: #3b82f6; font-weight: 600; font-size: 14px;">
                阅读全文 &rarr;
              </div>
            </a>
          </article>
        <?php endwhile; ?>
      </div>
      
      <!-- Pagination -->
      <div class="pagination" style="margin-top: 40px; display: flex; justify-content: center; gap: 10px;">
        <?php 
        echo paginate_links(array(
            'prev_text' => '&laquo; 上一页',
            'next_text' => '下一页 &raquo;',
        )); 
        ?>
      </div>
    <?php else : ?>
      <div class="no-posts" style="text-align: center; padding: 60px 0; color: #64748b;">
        <h2>暂无相关文章</h2>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php get_footer(); ?>
