<?php get_header(); ?>

<?php while ( have_posts() ) : the_post(); $cats = get_the_category(); ?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><i class="fa-solid fa-chevron-right"></i><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">Blog</a><i class="fa-solid fa-chevron-right"></i><?php the_title(); ?></div>
    <h1><?php the_title(); ?></h1>
    <p>
      <?php if ( ! empty( $cats ) ) echo esc_html( $cats[0]->name ) . ' &middot; '; ?>
      <?php echo esc_html( get_the_date() ); ?>
      <?php if ( sizat_read_time() ) echo ' &middot; ' . esc_html( sizat_read_time() ); ?>
    </p>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:800px;">
    <?php if ( has_post_thumbnail() ) : ?>
      <?php the_post_thumbnail( 'large', array( 'style' => 'width:100%;height:380px;object-fit:cover;border-radius:var(--radius);margin-bottom:32px;', 'alt' => get_the_title() ) ); ?>
    <?php endif; ?>
    <div class="article-content">
      <?php the_content(); ?>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0;">
  <div class="cta-banner">
    <h2>Have a Question About Your Treatment?</h2>
    <p>Our patient-care coordinators are ready to help you every step of the way.</p>
    <div class="btn-actions">
      <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-white">Get a Free Consultation</a>
    </div>
  </div>
</section>
<?php endwhile; ?>

<?php get_footer(); ?>
