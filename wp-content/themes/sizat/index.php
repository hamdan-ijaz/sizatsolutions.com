<?php get_header();
$posts_page_id = (int) get_option( 'page_for_posts' );
?>

<section class="page-hero" style="text-align:center;">
  <div class="container">
    <h1 style="margin:0 auto 14px;"><?php echo esc_html( get_field( 'blog_hero_heading', $posts_page_id ) ?: 'Health Information &amp; Patient Guidance' ); ?></h1>
    <p style="margin:0 auto 28px;"><?php echo esc_html( get_field( 'blog_hero_text', $posts_page_id ) ); ?></p>
    <div class="blog-search">
      <i class="fa-solid fa-magnifying-glass"></i>
      <form action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
        <input type="text" name="s" placeholder="Search articles..." value="<?php echo esc_attr( get_search_query() ); ?>">
      </form>
    </div>
  </div>
</section>

<?php
$featured_query = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 1, 'meta_key' => 'is_featured', 'meta_value' => '1' ) );
if ( ! $featured_query->have_posts() ) {
	$featured_query = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 1 ) );
}
if ( $featured_query->have_posts() ) : $featured_query->the_post();
	$featured_id = get_the_ID();
	$cats = get_the_category();
?>
<section class="section" style="padding-bottom:40px;">
  <div class="container">
    <span class="eyebrow">Featured Article</span>
    <div class="featured-article">
      <?php if ( has_post_thumbnail() ) : ?>
        <?php the_post_thumbnail( 'large', array( 'alt' => get_the_title() ) ); ?>
      <?php else: ?>
        <div class="ph"></div>
      <?php endif; ?>
      <div class="body">
        <?php if ( ! empty( $cats ) ) : ?><span class="tag"><?php echo esc_html( $cats[0]->name ); ?></span><?php endif; ?>
        <h2><?php the_title(); ?></h2>
        <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?></p>
        <div class="byline">SIZAT Editorial Team &middot; <?php echo esc_html( get_the_date() ); ?><?php if ( sizat_read_time() ) echo ' &middot; ' . esc_html( sizat_read_time() ); ?></div>
        <a href="<?php the_permalink(); ?>" class="btn btn-primary">Read Full Article <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </div>
</section>
<?php wp_reset_postdata(); endif; ?>

<section class="section" style="padding-top:0;">
  <div class="container">
    <div class="specialty-filters">
      <button class="active" data-cat="0">All</button>
      <?php foreach ( get_categories( array( 'hide_empty' => false ) ) as $cat ) : ?>
        <button data-cat="<?php echo esc_attr( $cat->term_id ); ?>"><?php echo esc_html( $cat->name ); ?></button>
      <?php endforeach; ?>
    </div>
    <div class="insight-grid" style="grid-template-columns:repeat(3,1fr);">
      <?php
      $listing = new WP_Query( array(
        'post_type'      => 'post',
        'posts_per_page' => 9,
        'post__not_in'   => isset( $featured_id ) ? array( $featured_id ) : array(),
        'paged'          => get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1,
      ) );
      while ( $listing->have_posts() ) : $listing->the_post();
        $cats = get_the_category();
      ?>
      <div class="insight-card">
        <a href="<?php the_permalink(); ?>">
        <?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium', array( 'alt' => get_the_title() ) ); else : ?>
          <div class="ph"></div>
        <?php endif; ?>
        </a>
        <div class="body">
          <?php if ( ! empty( $cats ) ) : ?><span class="tag"><?php echo esc_html( $cats[0]->name ); ?></span><?php endif; ?>
          <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
          <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
          <div class="byline"><?php echo esc_html( get_the_date() ); ?><?php if ( sizat_read_time() ) echo ' &middot; ' . esc_html( sizat_read_time() ); ?></div>
        </div>
      </div>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0;">
  <div class="cta-banner">
    <h2><?php echo esc_html( get_field( 'cta_heading', $posts_page_id ) ); ?></h2>
    <p><?php echo esc_html( get_field( 'cta_text', $posts_page_id ) ); ?></p>
    <div class="btn-actions">
      <?php $cta_link = get_field( 'cta_link', $posts_page_id ); ?>
      <a href="<?php echo esc_url( $cta_link ? get_permalink( $cta_link ) : home_url( '/contact/' ) ); ?>" class="btn btn-white"><?php echo esc_html( get_field( 'cta_btn_text', $posts_page_id ) ); ?></a>
    </div>
  </div>
</section>

<?php get_footer(); ?>
