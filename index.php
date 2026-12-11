<?php
/**
 * Index / fallback archive template.
 *
 * @package FilzraResource
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<div class="archive-header">
  <div class="wrap">
    <h1>
      <?php
      if (is_search()) {
          printf('🔍 搜索结果：%s', esc_html(get_search_query()));
      } elseif (is_archive()) {
          the_archive_title();
      } else {
          echo '最新内容';
      }
      ?>
    </h1>
    <?php if (is_search()) : ?>
      <p class="archive-desc">
        点击卡片查看详情与高清样张预览
      </p>
    <?php endif; ?>
  </div>
</div>

<div class="archive-grid">
  <div class="wrap">
    <?php if (have_posts()) : ?>
      <div class="resource-grid" id="index-resource-grid">
        <?php while (have_posts()) : the_post();
            $pid = get_the_ID();
            $post_type = get_post_type();
        ?>
          <article class="resource-card" id="post-<?php echo esc_attr((string) $pid); ?>">
            <a href="<?php the_permalink(); ?>">
              <div class="resource-art">
                <?php if ($post_type === 'resource') :
                    $img = filzra_get_first_image($pid);
                    if ($img) : ?>
                      <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy">
                    <?php else : ?>
                      <?php echo esc_html(filzra_thumb_abbr(get_the_title())); ?>
                    <?php endif; ?>
                <?php else : ?>
                  <?php echo esc_html(filzra_thumb_abbr(get_the_title())); ?>
                <?php endif; ?>
                <div class="art-overlay"></div>
              </div>
              <div class="resource-body">
                <?php if ($post_type === 'resource') : ?>
                  <span class="resource-cat"><?php echo esc_html(filzra_get_doc_type($pid)); ?></span>
                <?php endif; ?>
                <h3><?php the_title(); ?></h3>
                <div class="meta">
                  <?php if ($post_type === 'resource') : ?>
                    <span><?php echo esc_html(filzra_get_country($pid)); ?></span>
                  <?php endif; ?>
                  <span><?php echo esc_html(get_the_date('Y-m-d')); ?></span>
                </div>
              </div>
            </a>
          </article>
        <?php endwhile; ?>
      </div>

      <div class="pagination" id="index-pagination">
        <?php
        echo paginate_links(array(
            'prev_text' => '‹',
            'next_text' => '›',
            'type'      => 'plain',
        ));
        ?>
      </div>

    <?php else : ?>
      <div class="empty-state">
        <div class="empty-icon">📭</div>
        <h3>暂无内容</h3>
        <?php if (is_search()) : ?>
          <p>没有找到匹配"<?php echo esc_html(get_search_query()); ?>"的结果，请尝试其他关键词。</p>
        <?php else : ?>
          <p>暂无内容可供浏览。</p>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php get_footer(); ?>
