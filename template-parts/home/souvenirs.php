<?php /** Home 7 — Sweet Souvenirs (fondo Boba Purple; empuja la visita). */ ?>
<section class="relative overflow-hidden bg-boba py-14 text-white md:py-20" aria-labelledby="souvenirs-title">
  <?php bobalicious_bear('boba', 'absolute -top-1.5 right-5 w-[100px] rotate-[8deg] md:w-[150px]'); ?>
  <div class="wrap grid items-center gap-10 md:grid-cols-[1fr_1.1fr] md:gap-[60px]">
    <div>
      <small class="eyebrow text-sakura">Sweet Souvenirs</small>
      <h2 id="souvenirs-title" class="display mt-3 mb-[18px] text-[46px] md:text-[66px]">Take home <span class="text-sakura">the moment.</span></h2>
      <p class="mb-[26px] text-[19px] leading-relaxed text-lilac-text">The best part of a trip isn't always the biggest ride. Sometimes it's a little stop on Broadway, a drink in your favorite color, and a photo you'll keep. Come make yours.</p>

      <div class="mb-[30px] grid gap-3.5 sm:grid-cols-2">
        <div data-tilt class="tilt-dark rounded-[20px] bg-white/10 px-[18px] py-4 text-[15px] leading-[1.4] font-semibold"><b class="block font-display text-xl">📍 221 Broadway</b>Downtown Wisconsin Dells</div>
        <?php if (bobalicious_confirmed('photo_wall')) : ?>
          <!-- TODO: texto corto del muro de fotos cuando el cliente confirme cómo es (mural / oso de neón) -->
          <div data-tilt class="tilt-dark rounded-[20px] bg-white/10 px-[18px] py-4 text-[15px] leading-[1.4] font-semibold"><b class="block font-display text-xl">📸 Photo wall</b></div>
        <?php else : ?>
          <!-- TODO: [CONFIRMAR: mural / oso de neón] dato "📸 Photo wall" -->
        <?php endif; ?>
        <?php if (bobalicious_confirmed('caffeine_free')) : ?>
          <div data-tilt class="tilt-dark rounded-[20px] bg-white/10 px-[18px] py-4 text-[15px] leading-[1.4] font-semibold"><b class="block font-display text-xl">👨‍👩‍👧 Bring the crew</b>Caffeine-free picks for kids</div>
        <?php else : ?>
          <!-- TODO: [CONFIRMAR: bebidas sin cafeína] dato "👨‍👩‍👧 Bring the crew — Caffeine-free picks for kids" -->
        <?php endif; ?>
        <div data-tilt class="tilt-dark rounded-[20px] bg-white/10 px-[18px] py-4 text-[15px] leading-[1.4] font-semibold"><b class="block font-display text-xl">⏱ In a hurry?</b>Order ahead, grab and go</div>
      </div>

      <div class="flex flex-col gap-3.5 sm:flex-row">
        <a href="<?php echo esc_url(home_url('/visit/')); ?>" class="btn btn-sakura">Plan Your Visit</a>
        <a href="<?php echo esc_url(bobalicious_maps_url()); ?>" target="_blank" rel="noopener" class="btn btn-white" data-track="directions_click" data-location="home_souvenirs">Get Directions</a>
      </div>
    </div>

    <!-- TODO: [PENDIENTE] dos polaroids de clientes (UGC con permiso) -->
    <div class="relative h-[380px] md:h-[540px]" aria-hidden="true">
      <div data-tilt class="tilt-dark absolute top-[30px] left-0 -rotate-[7deg] rounded-[10px] bg-white p-3.5 pb-[50px] shadow-[0_20px_40px_rgba(0,0,0,0.25)]">
        <?php bobalicious_photo_slot('Foto: cliente con su boba frente al mural', 'h-[210px] w-[190px] md:h-[300px] md:w-[280px]', 'from-lavender to-sakura/70', 'iced-coffee'); ?>
        <span class="absolute inset-x-0 bottom-3.5 text-center font-display text-[15px] font-semibold text-boba"><?php echo esc_html(bobalicious_config('hashtag')); ?></span>
      </div>
      <div data-tilt class="tilt-dark absolute top-[110px] left-[130px] rotate-[5deg] rounded-[10px] bg-white p-3.5 pb-[50px] shadow-[0_20px_40px_rgba(0,0,0,0.25)] md:top-[150px] md:left-[230px]">
        <?php bobalicious_photo_slot('Foto: familia con donas en Broadway', 'h-[210px] w-[190px] md:h-[300px] md:w-[280px]', 'from-sakura to-lavender', 'two-drinks'); ?>
        <span class="absolute inset-x-0 bottom-3.5 text-center font-display text-[15px] font-semibold text-boba">Sweet memories together</span>
      </div>
    </div>
  </div>
</section>
