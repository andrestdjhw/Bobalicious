<?php
/** Home 1 — Hero (BRIEF 4.1). Fondo Milk Foam con el estampado de la marca (.print-bg en src/index.css). */
$sticker = bobalicious_config('hero_sticker');
?>
<!-- Hero + cinta: en escritorio llenan la primera pantalla (.hero-screen en src/index.css; el collage se escala con src/lib/heroFit.js) -->
<div class="hero-screen">
<section class="hero-main print-bg print-right overflow-hidden bg-foam">
  <div class="wrap grid items-center gap-2.5 pt-2.5 pb-8 lg:grid-cols-[1.05fr_1fr] lg:gap-10 lg:py-6">
    <div>
      <span class="inline-block rounded-pill border-2 border-lavender bg-white px-4 py-[7px] text-sm font-bold text-boba">✦ The sweetest stop on Broadway</span>
      <h1 class="mt-[22px] mb-2.5 text-[15px] font-bold tracking-[0.14em] text-boba uppercase">Boba, mochi donuts &amp; lattes in Wisconsin Dells</h1>
      <p class="hero-title display text-[64px] text-boba md:text-[104px]">Sip, smile, <span class="text-sakura">repeat.</span></p>
      <p class="hero-intro mt-4 mb-[22px] max-w-[520px] text-[17px] leading-[1.55] md:mt-[22px] md:mb-[30px] md:text-xl">Make your drink your way, grab a mochi donut, and take home the moment. Order ahead to skip the line, or come say hi at 221 Broadway.</p>
      <?php /* Móvil (< 768): sin estos CTAs, la barra fija de abajo ya tiene Order Ahead + Directions (pedido de 828) */ ?>
      <div class="hidden gap-3.5 md:flex md:flex-row md:flex-wrap">
        <a href="<?php echo esc_url(bobalicious_toast_url('order', 'home_hero')); ?>" class="btn btn-boba w-full sm:w-auto" <?php echo bobalicious_toast_attrs('home_hero'); ?>>Order Ahead for Pickup</a>
        <a href="<?php echo esc_url(home_url('/visit/')); ?>" class="btn btn-sakura w-full sm:w-auto">Plan Your Visit</a>
      </div>
      <div class="mt-[18px] flex flex-col gap-1.5 text-[15px] font-semibold text-ink-soft md:mt-7 md:flex-row md:gap-[22px]">
        <span>📍 221 Broadway, downtown Dells</span>
        <span>⏱ Ready when you get here</span>
      </div>
    </div>

    <!-- En móvil (< 768 px) el collage se esconde para que el texto y la cinta quepan en la primera pantalla -->
    <div class="hero-art relative hidden md:block md:h-[600px]" aria-hidden="true" data-hero-art>
      <div class="hero-art-inner absolute inset-0">
      <!-- TODO: [PENDIENTE: foto real] Hero 2400×1400 + 1080×1350 móvil: bebida morada en mano frente a Broadway -->
      <?php bobalicious_photo_slot('Foto hero: bebida morada en mano frente a Broadway', 'postal absolute top-2.5 left-[30px] h-[270px] w-[210px] -rotate-3 rounded-[40px] md:left-10 md:h-[520px] md:w-[380px]', 'from-[#b9a3dc] to-[#e7a6cb]', 'dew-you-love-me', 'eager', '(max-width: 767px)'); ?>
      <?php bobalicious_photo_slot('Foto: mochi donut rosa', 'postal absolute top-[130px] right-0 h-[170px] w-[130px] rotate-6 rounded-[40px] md:top-[250px] md:h-[290px] md:w-[230px]', 'from-sakura to-[#ffc3de]', 'mochi-donuts', 'lazy', '(max-width: 767px)'); ?>
      <picture><?php echo bobalicious_skip_source('(max-width: 767px)'); ?><img src="<?php echo esc_url(get_theme_file_uri('/assets/img/bear-only.png')); ?>" alt="" width="543" height="560" class="boba-float absolute bottom-5 -left-2.5 w-[120px] -rotate-6 drop-shadow-[0_10px_18px_rgba(66,51,151,0.25)] md:-bottom-2.5 md:-left-[30px] md:w-[200px]"></picture>
      <?php if ($sticker) : ?>
        <div class="boba-wobble absolute top-5 right-1.5 flex size-[104px] rotate-12 flex-col items-center justify-center rounded-full border-[5px] border-white bg-sakura text-center font-display text-xs leading-[1.1] font-bold text-tapioca md:right-[30px] md:size-[150px] md:text-[15px]">
          <b class="text-[19px] md:text-[26px]"><?php echo esc_html($sticker['top']); ?></b>
          <span class="max-w-[80%]"><?php echo esc_html($sticker['text']); ?></span>
        </div>
      <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- Home 2 — Marquee (fondo Tapioca). Se detiene con prefers-reduced-motion. -->
<div class="overflow-hidden bg-tapioca py-3 font-display text-[22px] font-bold whitespace-nowrap text-white md:py-4 md:text-[30px]" aria-label="Sip, Smile, Repeat. Boba, Sweets, Lattes. Sweet memories together.">
  <div class="animate-marquee flex w-max" aria-hidden="true">
    <?php for ($copy = 0; $copy < 2; $copy++) : ?>
      <span class="flex shrink-0 items-center">
        <span class="mx-[18px]">Sip</span><i class="text-sakura not-italic">✦</i>
        <span class="mx-[18px]">Smile</span><i class="text-sakura not-italic">✦</i>
        <span class="mx-[18px]">Repeat</span><i class="text-sakura not-italic">✦</i>
        <span class="mx-[18px]">Boba</span><i class="text-sakura not-italic">●</i>
        <span class="mx-[18px]">Sweets</span><i class="text-sakura not-italic">●</i>
        <span class="mx-[18px]">Lattes</span><i class="text-sakura not-italic">✦</i>
        <span class="mx-[18px]">Sweet memories together</span><i class="text-sakura not-italic">✦</i>
      </span>
    <?php endfor; ?>
  </div>
</div>
</div><!-- /.hero-screen -->
