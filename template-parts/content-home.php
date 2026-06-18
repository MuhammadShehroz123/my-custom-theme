 <section class="hero">
      <div class="hero-content">
        <h1 class="wow fadeInDown"><?php the_field('home_hero_title'); ?></h1>
        <p class="wow fadeInUp" data-wow-delay="0.2s">
          <?php the_field('home_hero_text'); ?>
        </p>
        <a href="<?php the_field('home_hero_btn_link'); ?>" class="btn hvr-sink wow fadeInDown">
          <?php the_field('home_hero_btn_text'); ?>
        </a>
      </div>
    </section>

  <section class="stats-section">
    <div class="container">
      <div class="section-title text-center wow fadeInUp">
        <span class="dot"></span>
        <?php the_field('home_stats_title'); ?>
      </div>
      <div class="row stats-row wow fadeInUp" data-wow-delay="0.2s">

        <?php if ( have_rows('home_stats_items') ) : ?>
          <?php while ( have_rows('home_stats_items') ) : the_row(); ?>
            <div class="col-xs-6 col-sm-6 col-md-3 stat-box">
              <h2>
                <?php the_sub_field('stat_number'); ?>
                <?php if ( get_sub_field('stat_unit') ) : ?>
                  <span><?php the_sub_field('stat_unit'); ?></span>
                <?php endif; ?>
              </h2>
              <p><?php the_sub_field('stat_text'); ?></p>
            </div>
          <?php endwhile; ?>
        <?php endif; ?>

      </div>
    </div>
  </section>
    <!-- stats -->
    <!-- tabs-section -->

<section class="services-section">
  <div class="container">
    <div class="text-center section-label wow fadeInUp">
      <span class="dot"></span> <?php the_field('home_services_label'); ?>
    </div>
    <h2 class="text-center main-title wow fadeInDown">
      <?php the_field('home_services_title'); ?>
    </h2>
    <p class="text-center subtitle wow fadeInUp" data-wow-delay="0.2s">
      <?php the_field('home_services_subtitle'); ?>
    </p>

    <?php $tabs = get_field('home_service_tabs'); ?>

    <?php if ( $tabs ) : ?>

      <!-- TAB BUTTONS -->
      <div class="text-center">
        <ul class="nav nav-tabs custom-tabs text-center">
          <?php foreach ( $tabs as $i => $tab ) : ?>
            <li<?php echo $i === 0 ? ' class="active"' : ''; ?>>
              <a href="#tab<?php echo $i + 1; ?>">
                <?php echo esc_html( $tab['tab_title'] ); ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- TAB CONTENT -->
      <div class="tab-content">
        <?php foreach ( $tabs as $i => $tab ) : ?>
          <?php
            $col = ! empty( $tab['tab_columns'] ) ? $tab['tab_columns'] : ( 0 === $i ? '6' : '4' );
            $col_class = 'col-sm-' . $col;
            $pane_class = $i === 0 ? 'tab-pane active in' : 'tab-pane';
          ?>
          <div class="<?php echo esc_attr( $pane_class ); ?>" id="tab<?php echo $i + 1; ?>">
            <div class="row service-grid">
              <?php if ( ! empty( $tab['tab_services'] ) ) : ?>
                <?php foreach ( $tab['tab_services'] as $service ) : ?>
                  <div class="<?php echo esc_attr( $col_class ); ?>">
                    <div class="service-box">
                      <div class="icon">
                        <?php if ( ! empty( $service['service_icon']['url'] ) ) : ?>
                          <img src="<?php echo esc_url( $service['service_icon']['url'] ); ?>" alt="" />
                        <?php endif; ?>
                      </div>
                      <h4><?php echo esc_html( $service['service_title'] ); ?></h4>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

    <?php endif; ?>

  </div>
</section>
<style>
.services-section .tab-content > .tab-pane {
  display: none !important;
}
.services-section .tab-content > .tab-pane.active {
  display: block !important;
}
</style>
<script>
(function () {
  function initServiceTabs() {
    var tabNav = document.querySelector('.services-section .custom-tabs');
    if (!tabNav) return;

    var content = tabNav.closest('.services-section').querySelector('.tab-content');
    if (!content) return;

    tabNav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function (e) {
        e.preventDefault();

        var pane = content.querySelector(link.getAttribute('href'));
        if (!pane) return;

        tabNav.querySelectorAll('li').forEach(function (li) {
          li.classList.remove('active');
        });
        if (link.parentElement) {
          link.parentElement.classList.add('active');
        }

        content.querySelectorAll('.tab-pane').forEach(function (p) {
          p.classList.remove('active', 'in');
        });
        pane.classList.add('active', 'in');
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initServiceTabs);
  } else {
    initServiceTabs();
  }
})();
</script>
    <!-- tabs-section -->
    <!-- quality-section -->

    <section class="quality-section">
      <div class="container">
      <div class="row">
        <!-- LEFT SIDE -->
        <div class="col-md-6 col-sm-7 wow fadeInRight">
          <div class="row top-boxes">
            <div class="col-xs-6">
              <div class="quote-box">
                <p class="quote-text"><?php the_field('home_quality_quote'); ?></p>
                <div class="quote-author">
                  <strong><?php the_field('home_quality_author'); ?></strong><br />
                  <span><?php the_field('home_quality_role'); ?></span>
                </div>
              </div>
            </div>
            <div class="col-xs-6">
              <div class="image-box">
                <?php $author = get_field('home_quality_author_img'); ?>
                <?php if ( $author ) : ?>
                  <img src="<?php echo esc_url($author['url']); ?>" class="img-responsive" alt="" />
                <?php endif; ?>
              </div>
            </div>
          </div>
          <div class="logo-box">
            <?php $logos = get_field('home_quality_logos'); ?>
            <?php if ( $logos ) : ?>
              <img src="<?php echo esc_url($logos['url']); ?>" alt="" />
            <?php endif; ?>
          </div>
        </div>
        <!-- RIGHT SIDE -->
        <div class="col-md-6 col-sm-5 content-side wow fadeInLeft">
          <div class="section-label">
            <span class="dot"></span> <?php the_field('home_quality_label'); ?>
          </div>
          <h2 class="title"><?php the_field('home_quality_title'); ?></h2>
          <p class="desc"><?php the_field('home_quality_text'); ?></p>
          <a href="<?php the_field('home_quality_btn_link'); ?>" class="btn btn-custom hvr-sink">
            <?php the_field('home_quality_btn_text'); ?>
          </a>
        </div>
      </div>
      </div>
    </section>
    <!-- quality-section -->
    <!-- company-section -->
     
    <section class="company-section">
      <div class="container">
        <div class="row">
          <!-- LEFT IMAGE -->
          <div class="col-md-6 col-sm-6 wow fadeInRight">
            <div class="image-grid">
              <?php $img = get_field('home_company_image'); ?>
              <?php if ( $img ) : ?>
                <img src="<?php echo esc_url($img['url']); ?>" class="img-responsive img-top" alt="" />
              <?php endif; ?>
            </div>
          </div>
          <!-- RIGHT CONTENT -->
          <div class="col-md-6 col-sm-6 wow fadeInLeft">
            <div class="content-box">
              <div class="section-label">
                <span class="dot"></span> <?php the_field('home_company_label'); ?>
              </div>
              <h2><?php the_field('home_company_title'); ?></h2>

              <?php if ( have_rows('home_company_items') ) : ?>
                <?php while ( have_rows('home_company_items') ) : the_row(); ?>
                  <div class="info-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/checks.svg" alt="" />
                    <?php the_sub_field('info_text'); ?>
                  </div>
                <?php endwhile; ?>
              <?php endif; ?>

            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- company-section -->
    <!-- team-section -->

    <section class="team-section">
      <div class="container">
        <div class="row">
          <!-- LEFT CONTENT -->
          <div class="col-md-6 col-sm-6 wow fadeInRight">
            <div class="team-content">
              <div class="section-label">
                <span class="dot"></span> <?php the_field('home_team_label'); ?>
              </div>
              <h2><?php the_field('home_team_title'); ?></h2>

              <?php if ( have_rows('home_team_items') ) : ?>
                <?php while ( have_rows('home_team_items') ) : the_row(); ?>
                  <div class="info-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/checks.svg" alt="" />
                    <?php the_sub_field('info_text'); ?>
                  </div>
                <?php endwhile; ?>
              <?php endif; ?>

            </div>
          </div>
          <!-- RIGHT IMAGE -->
          <div class="col-md-6 col-sm-6 wow fadeInLeft">
            <div class="image-wrapper">
              <div class="img-main">
                <?php $img = get_field('home_team_image'); ?>
                  <?php if ( $img ) : ?>
                  <img src="<?php echo esc_url($img['url']); ?>" class="img-responsive" alt="" />
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- team-section -->

  <section class="cta-section">
    <div class="container">
      <div class="row cta-wrapper wow fadeInDown">
        <div class="col-md-5 col-sm-6 cta-left">
          <div class="cta-content">
            <h2><?php the_field('home_cta_title'); ?></h2>
            <p><?php the_field('home_cta_text'); ?></p>
            <a href="<?php the_field('home_cta_btn_link'); ?>" class="btn cta-btn hvr-sink">
              <?php the_field('home_cta_btn_text'); ?>
            </a>
          </div>
        </div>
        <div class="col-md-7 col-sm-6 cta-right">
          <?php $img = get_field('home_cta_image'); ?>
          <?php if ( $img ) : ?>
            <img src="<?php echo esc_url($img['url']); ?>" class="img-responsive" alt="" />
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
    <!-- CTA Section -->