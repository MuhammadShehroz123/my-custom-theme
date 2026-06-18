<?php $banner = get_field('service_banner'); ?>

<!-- SECTION 1 — Top -->
<section class="personenschutz-section">
  <div class="container">
    <div class="breadcrumb-custom wow fadeInUp">
      <span class="dot"></span> <?php the_field('service_breadcrumb'); ?>
    </div>

    <?php if ( $banner ) : ?>
      <div class="image-wrapper visible-xs">
        <img src="<?php echo esc_url($banner['url']); ?>" alt="" class="img-responsive" />
      </div>
    <?php endif; ?>

    <div class="row">
      <div class="col-md-6 col-sm-5">
        <h1 class="main-title wow fadeInUp"><?php the_field('service_title'); ?></h1>
      </div>
      <div class="col-md-6 col-sm-7">
        <div class="wow fadeInUp"><?php the_field('service_intro'); ?></div>
        <a href="<?php the_field('service_btn_link'); ?>" class="btn btn-contact hvr-sink wow fadeInUp">
          <?php the_field('service_btn_text'); ?>
        </a>
      </div>
    </div>

    <?php if ( $banner ) : ?>
      <div class="image-wrapper hidden-xs wow fadeInUp" data-wow-delay="0.2s">
        <img src="<?php echo esc_url($banner['url']); ?>" alt="" class="img-responsive" />
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- SECTION 2 — Service Boxes -->
<section class="familien-section protection-equal-grid">
  <div class="container">
    <div class="row section-header">
      <div class="col-sm-8">
        <div class="breadcrumb-custom wow fadeInUp">
          <span class="dot"></span> <?php the_field('service_grid_label'); ?>
        </div>
        <h2 class="section-title wow fadeInDown"><?php the_field('service_grid_title'); ?></h2>
      </div>
      <div class="col-sm-4 text-right wow fadeInDown">
        <a href="<?php the_field('service_btn_link'); ?>" class="btn btn-contact hvr-sink">KONTAKT</a>
      </div>
    </div>

    <div class="service-box-wrapper wow fadeInUp" data-wow-delay="0.3s">
      <?php if ( have_rows('service_boxes') ) : ?>
        <div class="row">
          <?php while ( have_rows('service_boxes') ) : the_row(); ?>
            <?php
              $col  = get_sub_field('box_column') ?: '4';
              $icon = get_sub_field('box_icon');
            ?>
            <div class="col-sm-<?php echo esc_attr($col); ?>">
              <div class="service-box">
                <div class="icon">
                  <?php if ( $icon ) : ?>
                    <img src="<?php echo esc_url($icon['url']); ?>" alt="" />
                  <?php endif; ?>
                </div>
                <p><?php the_sub_field('box_text'); ?></p>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- SECTION 3 — Bottom (abhi static, baad mein dynamic) -->
<div class="contact-cta">
  <div class="container">
    <div class="breadcrumb-custom wow fadeInUp">
      <span class="dot"></span> HOME Wussten Sie schon, wir sind ein IHK Ausbildungsbetrieb
    </div>
    <div class="cta-flex wow fadeInUp" data-wow-delay="0.2s">
      <h3>Kontaktieren Sie uns bei Interesse gerne</h3>
      <a href="<?php echo esc_url(home_url('/kontakt/')); ?>" class="btn hvr-sink">Kontakt</a>
    </div>
  </div>
</div>