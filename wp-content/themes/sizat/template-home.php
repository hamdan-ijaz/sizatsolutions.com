<?php
/* Template Name: Home */
get_header();
$hero_img = get_field( 'hero_image' );
$about_img = get_field( 'about_image' );
$priority_img = get_field( 'priority_image' );
$btn1_link = get_field( 'hero_btn1_link' );
$btn2_link = get_field( 'hero_btn2_link' );
$about_link = get_field( 'about_btn_link' );
$cta_link = get_field( 'cta_link' );
?>

<section class="hero">
  <div class="container">
    <div class="hero-content">
      <span class="eyebrow"><i class="fa-solid fa-diamond"></i> <?php echo esc_html( get_field( 'hero_eyebrow' ) ); ?></span>
      <h1><?php echo esc_html( get_field( 'hero_heading_line1' ) ); ?><br><span class="accent"><?php echo esc_html( get_field( 'hero_heading_accent' ) ); ?></span><br><?php echo esc_html( get_field( 'hero_heading_line3' ) ); ?></h1>
      <p><?php echo esc_html( get_field( 'hero_text' ) ); ?></p>
      <div class="hero-actions">
        <a href="<?php echo esc_url( $btn1_link ? get_permalink( $btn1_link ) : home_url( '/contact/' ) ); ?>" class="btn btn-primary"><i class="fa-regular fa-calendar-check"></i> <?php echo esc_html( get_field( 'hero_btn1_text' ) ); ?></a>
        <a href="<?php echo esc_url( $btn2_link ? get_permalink( $btn2_link ) : home_url( '/services/' ) ); ?>" class="btn btn-outline"><?php echo esc_html( get_field( 'hero_btn2_text' ) ); ?> <i class="fa-solid fa-arrow-right"></i></a>
      </div>
      <div class="hero-trust-line"><i class="fa-solid fa-lock"></i> <?php echo esc_html( get_field( 'hero_trust_line' ) ); ?></div>
    </div>
    <div class="hero-media">
      <?php if ( $hero_img ) : ?>
        <img src="<?php echo esc_url( $hero_img['url'] ); ?>" alt="<?php echo esc_attr( $hero_img['alt'] ?: 'SIZAT' ); ?>">
      <?php else : ?>
        <div class="ph"></div>
      <?php endif; ?>
      <span class="deco-circle blue"></span>
      <span class="deco-circle pink"></span>
      <div class="float-card top-right"><span class="icon"><i class="fa-solid fa-earth-americas"></i></span> <span><?php echo esc_html( get_field( 'hero_float1_title' ) ); ?> <span class="float-sub"><?php echo esc_html( get_field( 'hero_float1_sub' ) ); ?></span></span></div>
      <div class="float-card bottom-left"><span class="icon"><i class="fa-regular fa-calendar"></i></span> <span><?php echo esc_html( get_field( 'hero_float2_title' ) ); ?> <span class="float-sub"><?php echo esc_html( get_field( 'hero_float2_sub' ) ); ?></span> <i class="dot-live"></i></span></div>
    </div>
  </div>
  <div class="trust-strip" style="background: #fff;">
    <div class="container">
      <?php if ( have_rows( 'trust_strip' ) ) : while ( have_rows( 'trust_strip' ) ) : the_row(); ?>
        <div class="trust-item" style="border: 1px solid #DDE6F0; padding: 15px 12px; border-radius: 20px;"><span class="icon"><i class="<?php echo esc_attr( get_sub_field( 'icon_class' ) ); ?>"></i></span><div><strong><?php echo esc_html( get_sub_field( 'stat' ) ); ?></strong><span><?php echo esc_html( get_sub_field( 'label' ) ); ?></span></div></div>
      <?php endwhile; endif; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="about-split">
      <?php if ( $about_img ) : ?>
        <img class="about-img" src="<?php echo esc_url( $about_img['url'] ); ?>" alt="<?php echo esc_attr( $about_img['alt'] ?: 'SIZAT' ); ?>">
      <?php else : ?>
        <div class="ph about-img"></div>
      <?php endif; ?>
      <div>
        <span class="eyebrow"><?php echo esc_html( get_field( 'about_eyebrow' ) ); ?></span>
        <h2 style="margin-bottom:16px;"><?php echo esc_html( get_field( 'about_heading' ) ); ?></h2>
        <p style="margin-bottom:24px;"><?php echo esc_html( get_field( 'about_text' ) ); ?></p>
        <ul class="priority-list" style="grid-template-columns:1fr;">
          <?php if ( have_rows( 'about_priority_list' ) ) : while ( have_rows( 'about_priority_list' ) ) : the_row(); ?>
            <li><span class="check"><i class="<?php echo esc_attr( get_sub_field( 'icon_class' ) ); ?>"></i></span> <?php echo esc_html( get_sub_field( 'text' ) ); ?></li>
          <?php endwhile; endif; ?>
        </ul>
        <a href="<?php echo esc_url( $about_link ? get_permalink( $about_link ) : home_url( '/about/' ) ); ?>" class="btn btn-primary" style="margin-top:28px;"><?php echo esc_html( get_field( 'about_btn_text' ) ); ?></a>
      </div>
    </div>
  </div>
</section>

<section class="section" style="background:var(--bg-offwhite);">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow"><?php echo esc_html( get_field( 'offer_eyebrow' ) ); ?></span>
      <h2><?php echo esc_html( get_field( 'offer_heading' ) ); ?></h2>
    </div>
    <div class="offer-grid">
      <?php
      $offer_q = new WP_Query( array(
        'post_type'      => 'service',
        'posts_per_page' => 6,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
        'meta_key'       => 'is_featured',
        'meta_value'     => '1',
      ) );
      $offer_i = 0;
      while ( $offer_q->have_posts() ) : $offer_q->the_post(); $offer_i++;
      ?>
        <div class="offer-card<?php echo ( $offer_i % 2 === 0 ) ? ' mint' : ''; ?>"><div class="icon"><i class="<?php echo esc_attr( get_field( 'icon_class' ) ); ?>"></i></div><h3><?php the_title(); ?></h3><p><?php echo esc_html( get_field( 'short_text' ) ); ?></p><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Learn More <i class="fa-solid fa-arrow-right"></i></a></div>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>
  </div>
</section>

<section class="section" style="background:var(--bg-light-blue);">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow"><?php echo esc_html( get_field( 'specialty_eyebrow' ) ); ?></span>
      <h2><?php echo esc_html( get_field( 'specialty_heading' ) ); ?></h2>
    </div>
    <div class="specialty-filters">
      <?php $i = 0; if ( have_rows( 'specialty_filters' ) ) : while ( have_rows( 'specialty_filters' ) ) : the_row(); $i++; ?>
        <button class="<?php echo $i === 1 ? 'active' : ''; ?>"><?php echo esc_html( get_sub_field( 'label' ) ); ?></button>
      <?php endwhile; endif; ?>
    </div>
    <div class="specialty-grid">
      <?php if ( have_rows( 'specialty_cards' ) ) : while ( have_rows( 'specialty_cards' ) ) : the_row();
        $color = get_sub_field( 'color' ); ?>
        <div class="specialty-card<?php echo $color ? ' ' . esc_attr( $color ) : ''; ?>"><div class="icon"><i class="<?php echo esc_attr( get_sub_field( 'icon_class' ) ); ?>"></i></div><h3><?php echo esc_html( get_sub_field( 'title' ) ); ?></h3><p><?php echo esc_html( get_sub_field( 'text' ) ); ?></p></div>
      <?php endwhile; endif; ?>
    </div>
  </div>
</section>

<section class="section" style="background:var(--bg-offwhite);">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow"><?php echo esc_html( get_field( 'process_eyebrow' ) ); ?></span>
      <h2><?php echo esc_html( get_field( 'process_heading' ) ); ?></h2>
    </div>
    <div class="steps-grid">
      <?php if ( have_rows( 'process_steps' ) ) : while ( have_rows( 'process_steps' ) ) : the_row(); ?>
        <div class="step-card"><div class="num"><?php echo esc_html( get_sub_field( 'number' ) ); ?></div><div class="icon-dot"><i class="<?php echo esc_attr( get_sub_field( 'icon_class' ) ); ?>"></i></div><h3><?php echo esc_html( get_sub_field( 'title' ) ); ?></h3><p><?php echo esc_html( get_sub_field( 'text' ) ); ?></p></div>
      <?php endwhile; endif; ?>
    </div>
  </div>
</section>

<section class="section priority-section">
  <div class="container">
    <div class="priority-content">
      <span class="eyebrow"><?php echo esc_html( get_field( 'priority_eyebrow' ) ); ?></span>
      <h2><?php echo esc_html( get_field( 'priority_heading' ) ); ?></h2>
      <p><?php echo esc_html( get_field( 'priority_text' ) ); ?></p>
      <ul class="priority-list">
        <?php if ( have_rows( 'priority_list' ) ) : while ( have_rows( 'priority_list' ) ) : the_row(); ?>
          <li><span class="check"><i class="<?php echo esc_attr( get_sub_field( 'icon_class' ) ); ?>"></i></span> <?php echo esc_html( get_sub_field( 'text' ) ); ?></li>
        <?php endwhile; endif; ?>
      </ul>
    </div>
    <div class="priority-media">
      <?php if ( $priority_img ) : ?>
        <img src="<?php echo esc_url( $priority_img['url'] ); ?>" alt="<?php echo esc_attr( $priority_img['alt'] ?: 'SIZAT' ); ?>">
      <?php else : ?>
        <div class="ph" style="height:340px;"></div>
      <?php endif; ?>
     
    </div>
  </div>
</section>

<section class="section" style="background:var(--bg-offwhite);">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow"><?php echo esc_html( get_field( 'testimonial_eyebrow' ) ); ?></span>
      <h2><?php echo esc_html( get_field( 'testimonial_heading' ) ); ?></h2>
    </div>
    <div class="testimonial-grid">
      <?php if ( have_rows( 'testimonials' ) ) : while ( have_rows( 'testimonials' ) ) : the_row(); ?>
        <div class="testimonial-card">
          <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
          <p>"<?php echo esc_html( get_sub_field( 'text' ) ); ?>"</p>
          <div class="testimonial-author"><span class="avatar"><?php echo esc_html( get_sub_field( 'initials' ) ); ?></span><div><strong><?php echo esc_html( get_sub_field( 'name' ) ); ?></strong><span><?php echo esc_html( get_sub_field( 'role' ) ); ?></span></div></div>
        </div>
      <?php endwhile; endif; ?>
    </div>
  </div>
</section>

<section class="section" style="background:var(--bg-light-blue);">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow"><?php echo esc_html( get_field( 'insight_eyebrow' ) ); ?></span>
      <h2><?php echo esc_html( get_field( 'insight_heading' ) ); ?></h2>
    </div>
    <div class="insight-grid">
      <?php
      $home_insights = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 3 ) );
      while ( $home_insights->have_posts() ) : $home_insights->the_post();
        $cats = get_the_category();
      ?>
        <div class="insight-card">
          <a href="<?php the_permalink(); ?>">
          <?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium', array( 'alt' => get_the_title() ) ); else : ?><div class="ph"></div><?php endif; ?>
          </a>
          <div class="body">
            <div class="insight-meta">
              <?php if ( ! empty( $cats ) ) : $cat_class = ( stripos( $cats[0]->name, 'treatment' ) !== false ) ? ' tag-red' : ''; ?>
                <span class="tag<?php echo esc_attr( $cat_class ); ?>"><?php echo esc_html( $cats[0]->name ); ?></span>
              <?php endif; ?>
              <span class="meta-date"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></span>
            </div>
            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
            <p><?php echo esc_html( get_the_excerpt() ); ?></p>
            <a href="<?php the_permalink(); ?>" class="read-link">Read Article <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0;">
  <div class="cta-banner">
    <h2><?php echo esc_html( get_field( 'cta_heading' ) ); ?></h2>
    <p><?php echo esc_html( get_field( 'cta_text' ) ); ?></p>
    <div class="btn-actions">
      <a href="<?php echo esc_url( $cta_link ? get_permalink( $cta_link ) : home_url( '/contact/' ) ); ?>" class="btn btn-white"><?php echo esc_html( get_field( 'cta_btn1_text' ) ); ?></a>
      <a href="<?php echo esc_url( $cta_link ? get_permalink( $cta_link ) : home_url( '/contact/' ) ); ?>" class="btn btn-green"><?php echo esc_html( get_field( 'cta_btn2_text' ) ); ?></a>
    </div>
  </div>
</section>

<?php get_footer(); ?>
