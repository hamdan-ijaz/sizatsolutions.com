<?php
/* Template Name: About */
get_header();
$story_img = get_field( 'story_image' );
$cta_link = get_field( 'cta_link' );
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><i class="fa-solid fa-chevron-right"></i>About Us</div>
    <h1><?php echo esc_html( get_field( 'page_hero_heading' ) ); ?></h1>
    <p><?php echo esc_html( get_field( 'page_hero_text' ) ); ?></p>
  </div>
</section>

<section class="section">
  <div class="container story-grid">
    <div>
      <span class="eyebrow"><?php echo esc_html( get_field( 'story_eyebrow' ) ); ?></span>
      <h2 style="margin-bottom:16px;"><?php echo esc_html( get_field( 'story_heading' ) ); ?></h2>
      <p style="margin-bottom:16px;"><?php echo esc_html( get_field( 'story_para1' ) ); ?></p>
      <p style="margin-bottom:16px;"><?php echo esc_html( get_field( 'story_para2' ) ); ?></p>
      <p><?php echo esc_html( get_field( 'story_para3' ) ); ?></p>
    </div>
    <?php if ( $story_img ) : ?>
      <img class="story-img" src="<?php echo esc_url( $story_img['url'] ); ?>" alt="<?php echo esc_attr( $story_img['alt'] ?: 'SIZAT' ); ?>">
    <?php else : ?>
      <div class="ph story-img"></div>
    <?php endif; ?>
  </div>
</section>

<section class="section" style="background:var(--bg-light-blue);">
  <div class="container">
    <div class="section-header">
      <h2><?php echo get_field( 'mvv_heading' ); ?></h2>
    </div>
    <div class="offer-grid">
      <?php if ( have_rows( 'mvv_cards' ) ) : while ( have_rows( 'mvv_cards' ) ) : the_row();
        $color = get_sub_field( 'color' ); ?>
        <div class="offer-card<?php echo $color ? ' ' . esc_attr( $color ) : ''; ?>"><div class="icon"><i class="<?php echo esc_attr( get_sub_field( 'icon_class' ) ); ?>"></i></div><h3><?php echo esc_html( get_sub_field( 'title' ) ); ?></h3><p><?php echo esc_html( get_sub_field( 'text' ) ); ?></p></div>
      <?php endwhile; endif; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header">
      <h2><?php echo esc_html( get_field( 'approach_heading' ) ); ?></h2>
    </div>
    <div class="steps-grid">
      <?php if ( have_rows( 'approach_steps' ) ) : while ( have_rows( 'approach_steps' ) ) : the_row(); ?>
        <div class="step-card"><div class="num"><?php echo esc_html( get_sub_field( 'number' ) ); ?></div><div class="icon-dot"><i class="<?php echo esc_attr( get_sub_field( 'icon_class' ) ); ?>"></i></div><h3><?php echo esc_html( get_sub_field( 'title' ) ); ?></h3><p><?php echo esc_html( get_sub_field( 'text' ) ); ?></p></div>
      <?php endwhile; endif; ?>
    </div>
  </div>
</section>

<section class="section" style="background:var(--bg-light-blue);">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow"><?php echo esc_html( get_field( 'team_eyebrow' ) ); ?></span>
      <h2 style="margin-bottom:8px;"><?php echo esc_html( get_field( 'team_heading' ) ); ?></h2>
      <?php if ( get_field( 'team_note' ) ) : ?><p style="font-size:12px;font-style:italic;"><?php echo esc_html( get_field( 'team_note' ) ); ?></p><?php endif; ?>
    </div>
    <div class="team-grid">
      <?php if ( have_rows( 'team_members' ) ) : while ( have_rows( 'team_members' ) ) : the_row();
        $photo = get_sub_field( 'photo' ); ?>
        <div class="team-card">
          <?php if ( $photo ) : ?><img src="<?php echo esc_url( $photo['url'] ); ?>" alt="<?php echo esc_attr( get_sub_field( 'name' ) ); ?>"><?php else : ?><div class="ph" style="height:220px;"></div><?php endif; ?>
          <h3><?php echo esc_html( get_sub_field( 'name' ) ); ?></h3>
          <span class="role"><?php echo esc_html( get_sub_field( 'role' ) ); ?></span>
          <p><?php echo esc_html( get_sub_field( 'bio' ) ); ?></p>
        </div>
      <?php endwhile; endif; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="offer-grid">
      <?php if ( have_rows( 'trust_cards' ) ) : while ( have_rows( 'trust_cards' ) ) : the_row(); ?>
        <div class="specialty-card"><div class="icon"><i class="<?php echo esc_attr( get_sub_field( 'icon_class' ) ); ?>"></i></div><h3><?php echo esc_html( get_sub_field( 'title' ) ); ?></h3><p><?php echo esc_html( get_sub_field( 'text' ) ); ?></p></div>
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
