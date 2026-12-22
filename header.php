<!DOCTYPE html>
<html <?php language_attributes(); ?>>
  <head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
  </head>
  <body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <?php if (bobalicious_config('welcome_modal') && bobalicious_config('animations')) get_template_part('template-parts/intro'); ?>
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:rounded-pill focus:bg-white focus:px-5 focus:py-3 focus:font-bold focus:text-boba">Skip to content</a>

    <!-- Navbar (React). "contents" para que la barra fija funcione contra el <body>. El HTML de adentro es respaldo sin JS; React lo reemplaza. -->
    <div id="bobalicious-navbar" class="contents">
      <header class="bg-foam">
        <div class="wrap flex h-[92px] items-center justify-between gap-6">
          <a href="<?php echo esc_url(home_url('/')); ?>"><picture><source media="(min-width: 768px)" srcset="<?php echo esc_url(get_theme_file_uri('/assets/img/logo-h.png')); ?>" width="593" height="140"><img src="<?php echo esc_url(get_theme_file_uri('/assets/img/logo-wordmark.png')); ?>" alt="Bobalicious" width="754" height="120" class="h-7 w-auto sm:h-9 md:h-16"></picture></a>
          <nav aria-label="Main" class="hidden lg:block">
            <ul class="flex gap-8 font-semibold">
              <?php foreach (bobalicious_js_data()['nav'] as $link) : ?>
                <li><a href="<?php echo esc_url($link['url']); ?>"><?php echo esc_html($link['label']); ?></a></li>
              <?php endforeach; ?>
            </ul>
          </nav>
          <a href="<?php echo esc_url(bobalicious_toast_url('order', 'header')); ?>" class="btn btn-boba btn-sm">Order Ahead</a>
        </div>
      </header>
    </div>

    <main id="main">
