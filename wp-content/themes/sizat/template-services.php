<?php
/* Template Name: Services */
get_header();
$featured_img = get_field( 'featured_image' );
$featured_link = get_field( 'featured_btn_link' );
$cta_link = get_field( 'cta_link' );
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><i class="fa-solid fa-chevron-right"></i>Services</div>
    <h1><?php echo get_field( 'page_hero_heading' ); ?></h1>
    <p><?php echo esc_html( get_field( 'page_hero_text' ) ); ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header">
      <h2><?php echo esc_html( get_field( 'services_heading' ) ); ?></h2>
    </div>
    <div class="service-grid">
      <?php
      $services_q = new WP_Query( array( 'post_type' => 'service', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
      while ( $services_q->have_posts() ) : $services_q->the_post();
      ?>
        <div class="service-item"><span class="icon"><i class="<?php echo esc_attr( get_field( 'icon_class' ) ); ?>"></i></span><div><h3><?php the_title(); ?></h3><p><?php echo esc_html( get_field( 'short_text' ) ); ?></p></div></div>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>
  </div>
</section>

<section class="section featured-service">
  <div class="container">
    <div>
      <span class="eyebrow"><?php echo esc_html( get_field( 'featured_eyebrow' ) ); ?></span>
      <h2 style="margin-bottom:16px;"><?php echo esc_html( get_field( 'featured_heading' ) ); ?></h2>
      <p><?php echo esc_html( get_field( 'featured_text' ) ); ?></p>
      <ul class="checklist">
        <?php if ( have_rows( 'featured_checklist' ) ) : while ( have_rows( 'featured_checklist' ) ) : the_row(); ?>
          <li><span class="check"><i class="fa-solid fa-check"></i></span> <?php echo esc_html( get_sub_field( 'text' ) ); ?></li>
        <?php endwhile; endif; ?>
      </ul>
      <a href="<?php echo esc_url( $featured_link ? get_permalink( $featured_link ) : home_url( '/contact/' ) ); ?>" class="btn btn-primary"><?php echo esc_html( get_field( 'featured_btn_text' ) ); ?> <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <?php if ( $featured_img ) : ?>
      <img src="<?php echo esc_url( $featured_img['url'] ); ?>" alt="<?php echo esc_attr( $featured_img['alt'] ?: 'SIZAT' ); ?>">
    <?php else : ?>
      <div class="ph" style="height:380px;"></div>
    <?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header">
      <h2><?php echo esc_html( get_field( 'journey_heading' ) ); ?></h2>
    </div>
    <div class="journey-steps">
      <?php if ( have_rows( 'journey_steps' ) ) : while ( have_rows( 'journey_steps' ) ) : the_row(); ?>
        <div class="journey-step"><span class="num"><?php echo esc_html( get_sub_field( 'number' ) ); ?></span><span><?php echo esc_html( get_sub_field( 'label' ) ); ?></span></div>
      <?php endwhile; endif; ?>
    </div>
  </div>
</section>

<section class="journey-icons">
  <div class="container">
    <?php if ( have_rows( 'journey_icons' ) ) : while ( have_rows( 'journey_icons' ) ) : the_row(); ?>
      <div class="journey-icon-card"><span class="icon"><i class="<?php echo esc_attr( get_sub_field( 'icon_class' ) ); ?>"></i></span><span><?php echo esc_html( get_sub_field( 'label' ) ); ?></span></div>
    <?php endwhile; endif; ?>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header">
      <h2><?php echo esc_html( get_field( 'faq_heading' ) ); ?></h2>
    </div>
    <div class="faq-list">
      <?php $i = 0; if ( have_rows( 'faqs' ) ) : while ( have_rows( 'faqs' ) ) : the_row(); $i++; ?>
        <div class="faq-item<?php echo $i === 1 ? ' open' : ''; ?>">
          <div class="faq-q"><?php echo esc_html( get_sub_field( 'question' ) ); ?> <i class="fa-solid fa-plus"></i></div>
          <div class="faq-a"><p><?php echo esc_html( get_sub_field( 'answer' ) ); ?></p></div>
        </div>
      <?php endwhile; endif; ?>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0;">
  <div class="cta-banner">
    <h2><?php echo esc_html( get_field( 'cta_heading' ) ); ?></h2>
    <p><?php echo esc_html( get_field( 'cta_text' ) ); ?></p>
    <div class="btn-actions">
      <a href="<?php echo esc_url( $cta_link ? get_permalink( $cta_link ) : home_url( '/contact/' ) ); ?>" class="btn btn-white"><?php echo esc_html( get_field( 'cta_btn_text' ) ); ?></a>
    </div>
  </div>
</section>

<?php get_footer(); ?>
