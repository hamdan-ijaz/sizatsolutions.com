<?php
/* Template Name: Contact */
get_header();

$color_map = array(
	'blue'   => array( 'bg' => 'var(--bg-light-blue)', 'icon' => '' ),
	'purple' => array( 'bg' => 'var(--bg-light-purple)', 'icon' => 'color:#7B5CE0;' ),
	'mint'   => array( 'bg' => 'var(--bg-light-mint)', 'icon' => 'color:#1a9e5c;' ),
);
$value_color_map = array( 'blue' => '', 'purple' => 'color:#7B5CE0;', 'mint' => 'color:#1a9e5c;' );
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><i class="fa-solid fa-chevron-right"></i>Contact Us</div>
    <h1><?php echo esc_html( get_field( 'page_hero_heading' ) ); ?></h1>
    <p><?php echo esc_html( get_field( 'page_hero_text' ) ); ?></p>
  </div>
</section>

<section class="section" style="padding-bottom:0;">
  <div class="container">
    <div class="contact-cards">
      <?php if ( have_rows( 'contact_cards' ) ) : while ( have_rows( 'contact_cards' ) ) : the_row();
        $color = get_sub_field( 'color' ) ?: 'blue';
        $bg = $color_map[ $color ]['bg'];
        $icon_style = $color_map[ $color ]['icon'];
        $value_style = $value_color_map[ $color ];
      ?>
        <div class="contact-card" style="background:<?php echo esc_attr( $bg ); ?>;">
          <span class="icon" style="<?php echo esc_attr( $icon_style ); ?>"><i class="<?php echo esc_attr( get_sub_field( 'icon_class' ) ); ?>"></i></span>
          <h3><?php echo esc_html( get_sub_field( 'title' ) ); ?></h3>
          <span class="value" style="<?php echo esc_attr( $value_style ); ?>"><?php echo esc_html( get_sub_field( 'value' ) ); ?></span>
          <span class="sub"><?php echo esc_html( get_sub_field( 'sub' ) ); ?></span>
        </div>
      <?php endwhile; endif; ?>
    </div>
  </div>
</section>

<section class="section consultation-form-wrap">
  <div class="container">
    <div class="consultation-card">
      <h2><?php echo esc_html( get_field( 'form_heading' ) ); ?></h2>
      <p><?php echo esc_html( get_field( 'form_text' ) ); ?></p>
      <?php if ( isset( $_GET['inquiry'] ) && 'success' === $_GET['inquiry'] ) : ?>
        <div class="form-notice form-notice-success"><i class="fa-solid fa-circle-check"></i> Thank you — your request has been received. Our team will contact you shortly.</div>
      <?php elseif ( isset( $_GET['inquiry'] ) && 'error' === $_GET['inquiry'] ) : ?>
        <div class="form-notice form-notice-error"><i class="fa-solid fa-circle-exclamation"></i> Please fill in your name, a valid email, and your message, then try again.</div>
      <?php endif; ?>
      <form method="post" action="" enctype="multipart/form-data">
        <input type="hidden" name="sizat_contact_submit" value="1">
        <?php wp_nonce_field( 'sizat_contact_form', 'sizat_contact_nonce' ); ?>
        <div class="form-grid">
          <div class="form-group"><label>Full Name</label><input type="text" name="full_name" placeholder="Your full name" required></div>
          <div class="form-group"><label>Email Address</label><input type="email" name="email" placeholder="your@email.com" required></div>
        </div>
        <div class="form-grid">
          <div class="form-group"><label>Phone Number</label><input type="tel" name="phone" placeholder="+1 234 567 8900"></div>
          <div class="form-group"><label>Country</label><input type="text" name="country" placeholder="Your country of residence"></div>
        </div>
        <div class="form-grid">
          <div class="form-group"><label>Treatment or Service Needed</label>
            <select name="service"><option value="">Select a service</option><option>Medical Consultation</option><option>Treatment Coordination</option><option>Hospital Appointment Assistance</option><option>Medical Visa &amp; Travel Support</option><option>Other</option></select>
          </div>
          <div class="form-group"><label>Preferred Contact Method</label>
            <select name="contact_method"><option value="">Select an option</option><option>Phone</option><option>Email</option><option>WhatsApp</option></select>
          </div>
        </div>
        <div class="form-group" style="margin-bottom:20px;">
          <label>Your Message</label>
          <textarea name="message" placeholder="Please describe your medical situation or what you need help with..." required></textarea>
        </div>
        <div class="form-group">
          <label>Upload Medical Report (Optional)</label>
          <label class="upload-box" for="medical_report">
            <i class="fa-solid fa-arrow-up-from-bracket"></i>
            <div><strong id="upload-box-text">Click to upload or drag and drop</strong></div>
            <div>PDF, JPG, PNG — max 5MB</div>
          </label>
          <input type="file" name="medical_report" id="medical_report" accept=".pdf,.jpg,.jpeg,.png" style="display:none;">
        </div>
        <div class="consent-row">
          <input type="checkbox" id="consent" name="consent">
          <label for="consent">I consent to SIZAT collecting and processing my information to respond to this inquiry. My medical data will be handled with full confidentiality per our <a href="#">Privacy Policy</a>.</label>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;"><i class="fa-solid fa-paper-plane"></i> Request Consultation</button>
      </form>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="office-location">
      <i class="fa-solid fa-location-dot"></i>
      <h3><?php echo esc_html( get_field( 'office_heading' ) ); ?></h3>
      <?php if ( get_field( 'office_map_embed' ) ) : ?>
        <?php echo get_field( 'office_map_embed' ); ?>
      <?php else : ?>
        <p><?php echo esc_html( get_field( 'office_text' ) ?: get_field( 'contact_office', 'option' ) ); ?></p>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section" style="background:var(--bg-light-blue);">
  <div class="container">
    <div class="section-header">
      <h2><?php echo esc_html( get_field( 'faq_heading' ) ); ?></h2>
    </div>
    <div class="faq-list">
      <?php if ( have_rows( 'faqs' ) ) : while ( have_rows( 'faqs' ) ) : the_row(); ?>
        <div class="faq-item">
          <div class="faq-q"><?php echo esc_html( get_sub_field( 'question' ) ); ?> <i class="fa-solid fa-plus"></i></div>
          <div class="faq-a"><p><?php echo esc_html( get_sub_field( 'answer' ) ); ?></p></div>
        </div>
      <?php endwhile; endif; ?>
    </div>
    <div style="text-align:center;margin-top:28px;">
      <?php $faq_link = get_field( 'faq_btn_link' ); ?>
      <a href="<?php echo esc_url( $faq_link ? get_permalink( $faq_link ) : home_url( '/services/' ) ); ?>" class="btn btn-outline"><?php echo esc_html( get_field( 'faq_btn_text' ) ); ?> <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<section class="emergency-banner">
  <div class="container">
    <span class="icon"><i class="fa-solid fa-bolt"></i></span>
    <div>
      <strong><?php echo esc_html( get_field( 'emergency_label' ) ); ?></strong>
      <span><?php echo esc_html( get_field( 'emergency_text' ) ); ?>: <?php echo esc_html( get_field( 'emergency_phone', 'option' ) ); ?></span>
    </div>
  </div>
</section>

<?php get_footer(); ?>
