<?php
/** Home 9 — Something for everyone: 6 categorías en círculos. */
$categories = array(
  array('Fruit Teas', 'From $7.99', '/menu/#fruit-teas', 'fruit-tea-orange'),
  array('Milk Teas', 'From $8.50', '/menu/#milk-teas', 'milk-tea-stripes'),
  array('Slushies', 'From $8.50', '/smoothies-slushies/', 'pink-slushie'),
  array('Smoothies', '$9.99', '/smoothies-slushies/', 'cream-smoothie'),
  array('Coffee', 'From $4.99', '/coffee/', 'latte'),
  array('Mochi Donuts', 'From $4.50', '/mochi-donuts/', 'mochi-donuts'),
);
?>
<section class="pt-2.5 pb-14 md:pb-20" aria-labelledby="cats-title">
  <div class="wrap">
    <h2 id="cats-title" class="display mb-[34px] text-center text-[40px] text-boba md:text-[56px]">Something for everyone</h2>
    <ul class="grid grid-cols-3 gap-4 md:grid-cols-6">
      <?php foreach ($categories as [$name, $price, $url, $stock]) : ?>
        <li class="text-center">
          <a href="<?php echo esc_url(home_url($url)); ?>" class="group block">
            <?php bobalicious_photo_slot('Foto categoría: ' . $name . ' (1200×1200)', 'mx-auto mb-3 aspect-square w-24 rounded-full border-[6px] border-white shadow-[0_8px_20px_rgba(66,51,151,0.12)] transition-transform group-hover:-translate-y-1 md:w-[170px]', 'from-lavender to-sakura/70', $stock); ?>
            <b class="block font-display text-base text-boba md:text-xl"><?php echo esc_html($name); ?></b>
            <span class="hidden text-sm text-ink-soft md:inline"><?php echo esc_html($price); ?></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
