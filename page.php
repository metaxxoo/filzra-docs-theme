<?php
/**
 * General page template (FAQ, User Guide, Contact, Privacy Policy).
 *
 * @package FilzraDocs
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<style>
.filzra-doc-hero {
  background: radial-gradient(circle at 50% 0%, rgba(16, 185, 129, 0.16) 0%, transparent 64%),
              linear-gradient(135deg, #0b1120 0%, #162032 100%);
  color: #f8fafc;
  padding: 52px 20px 44px;
  text-align: center;
}
.filzra-doc-hero h1 {
  margin: 0 0 10px;
  font-size: clamp(1.8rem, 3.4vw, 2.5rem);
  font-weight: 800;
  color: #ffffff;
}
.filzra-doc-hero .doc-meta {
  font-size: 0.9rem;
  color: #94a3b8;
}
.filzra-doc-body {
  background: #f8fafc;
  padding: 44px 20px 72px;
}
.filzra-doc-card {
  max-width: 920px;
  margin: 0 auto;
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 18px;
  padding: clamp(24px, 4vw, 44px);
  box-shadow: 0 14px 36px rgba(15, 23, 42, 0.05);
  color: #334155;
  line-height: 1.75;
  font-size: 0.98rem;
}
.filzra-doc-card h2 {
  margin: 28px 0 12px;
  font-size: 1.28rem;
  font-weight: 700;
  color: #0f172a;
  padding-bottom: 8px;
  border-bottom: 1px solid #f1f5f9;
}
.filzra-doc-card h2:first-child { margin-top: 0; }
.filzra-doc-card p { margin: 0 0 14px; }
.filzra-doc-card ul, .filzra-doc-card ol {
  margin: 0 0 16px;
  padding-left: 22px;
}
.filzra-doc-card li { margin-bottom: 8px; }
</style>

<?php while (have_posts()) : the_post(); ?>
<section class="filzra-doc-hero">
  <h1><?php the_title(); ?></h1>
  <div class="doc-meta">
    <?php printf(esc_html__('Last updated: %s', 'filzra-docs'), esc_html(get_the_modified_date('Y-m-d'))); ?>
  </div>
</section>

<section class="filzra-doc-body">
  <article class="filzra-doc-card">
    <?php the_content(); ?>
  </article>
</section>
<?php endwhile; ?>

<?php get_footer(); ?>
