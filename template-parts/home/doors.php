<?php /** Home 3 — Las dos puertas: pedir y visitar (BRIEF 4.1). */ ?>
<section class="pt-0 pb-5 md:pb-[50px]">
  <div class="wrap grid gap-[26px] md:grid-cols-2">
    <div data-tilt class="card-shadow relative overflow-hidden rounded-[36px] bg-boba p-[30px] text-white md:min-h-[330px] md:p-11">
      <small class="eyebrow text-sakura">Order ahead</small>
      <h2 class="display mt-2.5 mb-3.5 text-[40px] md:text-[52px]">Skip the line.</h2>
      <p class="mb-[26px] max-w-[400px] text-lg leading-[1.55] text-lilac-text">Order on your phone, walk Broadway, and pick it up when it's ready. Earn rewards on every order.</p>
      <ul class="mb-6 space-y-2 font-semibold">
        <li>✓ Pickup at 221 Broadway</li>
        <li>✓ Every drink made your way</li>
        <li>✓ Points toward free drinks</li>
      </ul>
      <a href="<?php echo esc_url(bobalicious_toast_url('order', 'home_door_order')); ?>" class="btn btn-sakura relative z-10 w-full md:w-auto" <?php echo bobalicious_toast_attrs('home_door_order'); ?>>Start My Order</a>
      <div class="absolute -top-10 -right-[50px] size-[120px] rounded-full bg-sakura opacity-90 md:top-auto md:-right-10 md:-bottom-10 md:size-[200px]" aria-hidden="true"></div>
      <?php bobalicious_bear('walk', 'pointer-events-none absolute right-6 bottom-4 hidden w-[110px] lg:block xl:w-[130px]'); ?>
    </div>

    <div data-tilt class="card-shadow relative overflow-hidden rounded-[36px] border-[3px] border-lavender bg-white p-[30px] md:min-h-[330px] md:p-11">
      <?php if ($interior = bobalicious_real_photo('interior')) : ?>
        <img src="<?php echo esc_url($interior['src']); ?>"<?php if (!empty($interior['srcset'])) : ?> srcset="<?php echo esc_attr($interior['srcset']); ?>" sizes="(min-width: 768px) 50vw, 100vw"<?php endif; ?> alt="<?php echo esc_attr($interior['alt']); ?>" width="960" height="1280" loading="lazy" decoding="async" class="relative z-[1] -mx-[30px] -mt-[30px] mb-7 h-[200px] w-[calc(100%+60px)] max-w-none object-cover object-[50%_60%] md:-mx-11 md:-mt-11 md:mb-8 md:h-[230px] md:w-[calc(100%+88px)]">
      <?php endif; ?>
      <small class="eyebrow text-[#8a4c96]">Come say hi</small>
      <h2 class="display mt-2.5 mb-3.5 text-[40px] text-boba md:text-[52px]">Make it your stop.</h2>
      <?php if (bobalicious_confirmed('photo_wall')) : ?>
        <p class="mb-[26px] max-w-[400px] text-lg leading-[1.55]">Right in downtown Wisconsin Dells. Bring the crew, pick your flavors, and snap a photo with the bear.</p>
      <?php else : ?>
        <!-- TODO: [CONFIRMAR que hay oso/mural en el local] Si se confirma, el texto termina con: ", and snap a photo with the bear." -->
        <p class="mb-[26px] max-w-[400px] text-lg leading-[1.55]">Right in downtown Wisconsin Dells. Bring the crew, pick your flavors.</p>
      <?php endif; ?>
      <ul class="mb-6 space-y-2 font-semibold">
        <li><a href="<?php echo esc_url(bobalicious_maps_url()); ?>" target="_blank" rel="noopener" class="hover:text-boba" data-track="directions_click" data-location="home_door_visit">📍 <?php echo esc_html(bobalicious_address_line()); ?></a></li>
        <?php if (bobalicious_has_hours()) : ?>
          <li>🕑 Today: <?php echo esc_html(bobalicious_today_hours_label()); ?></li>
        <?php else : ?>
          <!-- TODO: [PENDIENTE: horario] 🕑 Today: [HOURS] -->
        <?php endif; ?>
        <li><a href="<?php echo esc_attr(bobalicious_tel_url()); ?>" class="hover:text-boba" data-location="home_door_visit">📞 <?php echo esc_html(bobalicious_config('phone_display')); ?></a></li>
      </ul>
      <a href="<?php echo esc_url(bobalicious_maps_url()); ?>" target="_blank" rel="noopener" class="btn btn-boba relative z-10 w-full md:w-auto" data-track="directions_click" data-location="home_door_visit">Get Directions</a>
      <div class="absolute -top-10 -right-[50px] size-[120px] rounded-full bg-lavender opacity-90 md:top-auto md:-right-10 md:-bottom-10 md:size-[200px]" aria-hidden="true"></div>
    </div>
  </div>
</section>
