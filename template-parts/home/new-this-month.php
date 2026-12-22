<?php
/** Home 5 — New this month: artículos con badge "Flavor of the Month" de data/menu.json. */
$items = array_slice(bobalicious_menu_items(array('badge' => 'Flavor of the Month')), 0, 4);
if (!$items) {
  return;
}
?>
<section class="pt-5 pb-14 md:pb-20" aria-labelledby="new-title">
  <div class="wrap">
    <div class="mb-6 flex md:mb-[34px] flex-col items-start gap-3.5 md:flex-row md:items-end md:justify-between md:gap-[30px]">
      <div>
        <h2 id="new-title" class="display text-[40px] text-boba md:text-[56px]">New this month</h2>
        <p class="mt-2.5 text-lg text-ink-soft">Limited-run drinks. When they're gone, they're gone.</p>
      </div>
      <div class="flex items-center gap-5">
        <a href="<?php echo esc_url(home_url('/menu/')); ?>" class="btn btn-line hidden md:inline-flex">See the Full Menu</a>
        <?php bobalicious_carousel_arrows('new-items', 'drinks'); ?>
      </div>
    </div>
    <!-- 3 a la vista en escritorio, 2 en tablet; si hay más, carrusel con flechas (src/lib/carousel.js). Móvil: deslizar. -->
    <div id="new-items" class="carousel-track -mx-[6px] flex snap-x snap-mandatory gap-[22px] overflow-x-auto px-[6px] pb-4 md:-m-2 md:-my-6 md:scroll-px-2 md:p-2 md:py-6">
      <?php foreach ($items as $item) : ?>
        <div class="w-[80%] shrink-0 snap-start md:w-[calc((100%-22px)/2)] lg:w-[calc((100%-44px)/3)]">
          <?php get_template_part('template-parts/product-card', null, array('item' => $item, 'location' => 'home_new_this_month')); ?>
        </div>
      <?php endforeach; ?>
    </div>
    <!-- Móvil: el botón va después del carrusel -->
    <div class="mt-5 flex justify-center md:hidden">
      <a href="<?php echo esc_url(home_url('/menu/')); ?>" class="btn btn-line">See the Full Menu</a>
    </div>
  </div>
</section>
