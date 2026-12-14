<footer class="site-footer">
  <div class="container">
    <div class="footer-top">
      <div class="footer-brand">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
          <span class="logo-mark"><?php echo esc_html( get_field( 'logo_mark', 'option' ) ); ?></span>
          <span class="logo-text"><?php echo esc_html( get_field( 'logo_text', 'option' ) ); ?><small><?php echo esc_html( get_field( 'logo_subtext', 'option' ) ); ?></small></span>
        </a>
        <p><?php echo esc_html( get_field( 'footer_about_text', 'option' ) ); ?></p>
        <div class="footer-social">
          <?php if ( have_rows( 'footer_social', 'option' ) ) : while ( have_rows( 'footer_social', 'option' ) ) : the_row(); ?>
            <a href="<?php echo esc_url( get_sub_field( 'url' ) ); ?>"><i class="<?php echo esc_attr( get_sub_field( 'icon_class' ) ); ?>"></i></a>
          <?php endwhile; endif; ?>
        </div>
      </div>
      <div class="footer-col">
        <h4>Quick Links</h4>
        <ul>
          <?php
          wp_nav_menu( array(
            'theme_location' => 'primary',
            'container'      => false,
            'items_wrap'     => '%3$s',
          ) );
          ?>
        </ul>
      </div>
      <div class="footer-col">
        <h4><?php echo esc_html( get_field( 'footer_services_title', 'option' ) ); ?></h4>
        <ul>
          <?php if ( have_rows( 'footer_services_links', 'option' ) ) : while ( have_rows( 'footer_services_links', 'option' ) ) : the_row();
            $link = get_sub_field( 'link' ); ?>
            <li><a href="<?php echo esc_url( $link ? get_permalink( $link ) : '#' ); ?>"><?php echo esc_html( get_sub_field( 'label' ) ); ?></a></li>
          <?php endwhile; endif; ?>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Contact Us</h4>
        <div class="contact-item"><i class="fa-solid fa-phone"></i><div><strong>Phone</strong><span><?php echo esc_html( get_field( 'contact_phone', 'option' ) ); ?></span></div></div>
        <div class="contact-item"><i class="fa-solid fa-envelope"></i><div><strong>Email</strong><span><?php echo esc_html( get_field( 'contact_email', 'option' ) ); ?></span></div></div>
        <div class="contact-item"><i class="fa-solid fa-location-dot"></i><div><strong>Office</strong><span><?php echo esc_html( get_field( 'contact_office', 'option' ) ); ?></span></div></div>
        <div class="contact-item"><i class="fa-regular fa-clock"></i><div><strong>24/7 Availability</strong><span><?php echo esc_html( get_field( 'contact_hours_value', 'option' ) ); ?></span></div></div>
      </div>
    </div>
    <div class="newsletter-card">
      <div>
        <h4><?php echo esc_html( get_field( 'newsletter_heading', 'option' ) ); ?></h4>
        <p><?php echo esc_html( get_field( 'newsletter_text', 'option' ) ); ?></p>
      </div>
      <form class="newsletter">
        <input type="email" placeholder="Your email address">
        <button type="submit">Subscribe</button>
      </form>
    </div>
    <div class="footer-bottom">
      <span><?php echo esc_html( get_field( 'footer_copyright', 'option' ) ); ?></span>
      <div class="legal-links">
        <?php if ( have_rows( 'footer_legal_links', 'option' ) ) : while ( have_rows( 'footer_legal_links', 'option' ) ) : the_row(); ?>
          <a href="<?php echo esc_url( get_sub_field( 'url' ) ?: '#' ); ?>"><?php echo esc_html( get_sub_field( 'label' ) ); ?></a>
        <?php endwhile; endif; ?>
      </div>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
