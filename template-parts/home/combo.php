<?php /** Home 6 — El combo (fondo Sakura Pink con estampado). */ ?>
<section class="print-bg print-left overflow-hidden bg-sakura py-14 md:py-20" aria-labelledby="combo-title">
  <div class="wrap grid items-center gap-10 md:grid-cols-2 md:gap-[60px]">
    <?php bobalicious_photo_slot('Foto combo: boba + mochi donut en la misma mano (1600×1200)', 'postal h-[320px] rounded-[40px] md:h-[520px]', 'from-boba to-ube', 'milk-tea-foam'); ?>
    <div>
      <small class="eyebrow">The Broadway combo</small>
      <h2 id="combo-title" class="display mt-3.5 mb-5 text-[46px] text-tapioca md:text-[70px]">One boba. One donut. One sweet memory.</h2>
      <p class="mb-7 max-w-[500px] text-[19px] leading-relaxed">Add a mochi donut to any drink. Crispy outside, soft and chewy inside, and every one has its own flavor and topping. Together, they're the photo of the day.</p>
      <a href="<?php echo esc_url(bobalicious_toast_url('order', 'home_combo')); ?>" class="btn btn-boba w-full md:w-auto" <?php echo bobalicious_toast_attrs('home_combo'); ?>>Add a Donut to My Order</a>
      <span class="mt-[18px] block font-semibold">Mochi donuts from $4.50 · 3, 4, 6 and 8 packs for the whole crew.</span>
    </div>
  </div>
</section>
