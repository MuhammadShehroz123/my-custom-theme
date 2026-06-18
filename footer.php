<?php
$footer_logo = get_field('footer_logo', 'option');
$footer_logo_url = $footer_logo ? $footer_logo['url'] : get_template_directory_uri() . '/images/logo.png';
$columns = get_field('footer_link_columns', 'option');
?>

<footer class="footer">
  <div class="container">
    <!-- TOP -->
    <div class="footer-top wow fadeInUp">
      <div class="row">
        <div class="col-xs-6 col-md-6 col-sm-6">
          <div class="logo">
            <img src="<?php echo esc_url($footer_logo_url); ?>" alt="" />
          </div>
        </div>
        <div class="col-xs-6 col-md-6 col-sm-6 text-right social-icons">
          <?php if ( have_rows('social_links', 'option') ) : ?>
            <?php while ( have_rows('social_links', 'option') ) : the_row(); ?>
              <a href="<?php the_sub_field('social_url'); ?>">
                <i class="fa <?php the_sub_field('social_icon'); ?>"></i>
              </a>
            <?php endwhile; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <hr />

    <!-- ROW 1 — pehle 3 columns -->
    <?php if ( $columns ) : ?>
      <div class="row footer-links">
        <?php foreach ( array_slice($columns, 0, 3) as $col ) : ?>
          <div class="col-md-3 col-sm-4 wow fadeInUp">
            <h4><?php echo esc_html($col['column_title']); ?></h4>
            <?php if ( ! empty($col['column_links']) ) : ?>
              <ul>
                <?php foreach ( $col['column_links'] as $link ) : ?>
                  <li><a href="<?php echo esc_url($link['link_url']); ?>"><?php echo esc_html($link['link_text']); ?></a></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
      <hr />

      <!-- ROW 2 — baaki 2 columns + contact -->
      <div class="row footer-links wow fadeInUp">
        <?php foreach ( array_slice($columns, 3, 2) as $col ) : ?>
          <div class="col-md-3 col-sm-3">
            <h4><?php echo esc_html($col['column_title']); ?></h4>
            <?php if ( ! empty($col['column_links']) ) : ?>
              <ul>
                <?php foreach ( $col['column_links'] as $link ) : ?>
                  <li><a href="<?php echo esc_url($link['link_url']); ?>"><?php echo esc_html($link['link_text']); ?></a></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>

        <div class="col-md-6 col-sm-6">
          <div class="row">
            <div class="col-md-6">
              <div class="contact-item">
                <i class="fa fa-phone"></i>
                <div>
                  <strong><?php the_field('footer_phone_label', 'option'); ?></strong>
                  <p><a href="tel:<?php the_field('footer_phone', 'option'); ?>"><?php the_field('footer_phone', 'option'); ?></a></p>
                </div>
              </div>
              <div class="contact-item">
                <i class="fa fa-envelope"></i>
                <div>
                  <strong><?php the_field('footer_email_label', 'option'); ?></strong>
                  <p><a href="mailto:<?php the_field('footer_email', 'option'); ?>"><?php the_field('footer_email', 'option'); ?></a></p>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="contact-item">
                <i class="fa fa-map-marker"></i>
                <div>
                  <strong><?php the_field('footer_company', 'option'); ?></strong>
                  <p><?php the_field('footer_address', 'option'); ?></p>
                </div>
              </div>
              <div class="contact-item">
                <i class="fa fa-user"></i>
                <div>
                  <strong><?php the_field('footer_rep_label', 'option'); ?></strong>
                  <p><?php the_field('footer_rep_name', 'option'); ?></p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>

  </div>

  <!-- BOTTOM BAR -->
  <div class="footer-bottom">
    <div class="container">
      <div class="row">
        <div class="col-sm-6">
          <a href="<?php the_field('footer_impressum_link', 'option'); ?>">Impressum</a>
          <a href="<?php the_field('footer_privacy_link', 'option'); ?>">Datenschutzerklärung</a>
        </div>
        <div class="col-sm-6 text-right">
          <?php the_field('footer_copyright', 'option'); ?>
        </div>
      </div>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>