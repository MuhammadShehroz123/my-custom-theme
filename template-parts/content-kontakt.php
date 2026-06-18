<section class="contact-page">
  <div class="container">
    <div class="contact-breadcrumb wow fadeInUp">
      <span class="dot"></span> <?php the_field('contact_breadcrumb'); ?>
    </div>
    <h1 class="contact-page-title wow fadeInUp"><?php the_field('contact_title'); ?></h1>

    <div class="contact-card wow fadeInUp" data-wow-delay="0.1s">
      <div class="row">
        <div class="col-md-5">
          <div class="contact-visual">
            <?php $img = get_field('contact_form_image'); ?>
            <?php if ( $img ) : ?>
              <img src="<?php echo esc_url($img['url']); ?>" alt="Kontakt" class="img-responsive" />
            <?php endif; ?>
          </div>
        </div>
        <div class="col-md-7">
          <div class="contact-form-box">
            <h2><?php the_field('contact_form_title'); ?></h2>
            <p><?php the_field('contact_form_text'); ?></p>
            <!-- Form abhi static — baad mein Contact Form 7 add kar sakte ho -->
            <form>
              <div class="form-group">
                <label for="fullName">Full Name</label>
                <input type="text" id="fullName" class="form-control" placeholder="John Muller" />
              </div>
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" class="form-control" placeholder="example@mail.com" />
              </div>
              <div class="form-group">
                <label for="subject">Betreff</label>
                <input type="text" id="subject" class="form-control" placeholder="Betreff" />
              </div>
              <div class="form-group">
                <label for="message">Ihre Nachricht</label>
                <textarea id="message" class="form-control" rows="5" placeholder="Ihre Nachricht"></textarea>
              </div>
              <button type="submit" class="submit-btn hvr-sink">SENDEN</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <div class="contact-info-wrap wow fadeInUp" data-wow-delay="0.2s">
      <div class="row">
        <div class="col-sm-4">
          <div class="contact-info-box">
            <i class="fa fa-phone"></i>
            <div>
              <h4>Telefon</h4>
              <p><?php the_field('contact_phone'); ?></p>
            </div>
          </div>
        </div>
        <div class="col-sm-4">
          <div class="contact-info-box">
            <i class="fa fa-envelope-o"></i>
            <div>
              <h4>Mail</h4>
              <p><?php the_field('contact_email'); ?></p>
            </div>
          </div>
        </div>
        <div class="col-sm-4">
          <div class="contact-info-box">
            <i class="fa fa-map-marker"></i>
            <div>
              <h4>Standort</h4>
              <p><?php the_field('contact_address'); ?></p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php if ( get_field('contact_map') ) : ?>
      <div class="contact-map wow fadeInUp" data-wow-delay="0.3s">
        <iframe
          src="<?php the_field('contact_map'); ?>"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
    <?php endif; ?>

  </div>
</section>