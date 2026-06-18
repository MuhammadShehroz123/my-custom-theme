<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<?php
$logo         = get_field('site_logo', 'option');
$logo_url     = $logo ? $logo['url'] : get_template_directory_uri() . '/images/logo.png';
$contact_text = get_field('header_contact_text', 'option') ?: 'Kontakt';
$contact_link = get_field('header_contact_link', 'option') ?: home_url('/kontakt/');
?>

<!-- HEADER -->
<div class="header">
  <div class="container">
    <div class="header-flex">
      <div class="logo">
        <a href="<?php echo esc_url(home_url('/')); ?>">
          <img src="<?php echo esc_url($logo_url); ?>" alt="<?php bloginfo('name'); ?>" />
        </a>
      </div>
      <div>
        <a href="<?php echo esc_url($contact_link); ?>" class="contact-btn hvr-sink">
          <?php echo esc_html($contact_text); ?>
        </a>
        <div class="menu-toggle" id="menuToggle">
          <span></span><span></span><span></span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- MOBILE MENU -->
<div class="full-menu" id="menu">
  <?php if ( have_rows('mobile_menu_sections', 'option') ) : ?>
    <?php while ( have_rows('mobile_menu_sections', 'option') ) : the_row(); ?>
      <?php
        $section_title = get_sub_field('section_title');
        if ( strtoupper( trim( $section_title ) ) !== 'PERSONENSCHUTZ' ) {
          continue;
        }
      ?>
      <div class="menu-title"><?php echo esc_html( $section_title ); ?></div>
      <?php if ( have_rows('section_items') ) : ?>
        <?php while ( have_rows('section_items') ) : the_row(); ?>
          <?php $icon = get_sub_field('item_icon'); ?>
          <a class="menu-item" href="<?php the_sub_field('item_link'); ?>">
            <?php if ( $icon ) : ?>
              <img src="<?php echo esc_url($icon['url']); ?>" alt="" />
            <?php endif; ?>
            <?php the_sub_field('item_text'); ?>
          </a>
        <?php endwhile; ?>
      <?php endif; ?>
    <?php endwhile; ?>
  <?php endif; ?>
</div>