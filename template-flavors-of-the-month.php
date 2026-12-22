<?php
/**
 * Template Name: Flavors of the Month
 * Página /flavors-of-the-month/ (BRIEF 4.5). Se arma sola con los artículos de data/menu.json
 * que tienen el badge "Flavor of the Month": el cliente solo marca y desmarca, y cambia "flavors_updated".
 */
get_header();

get_template_part('template-parts/page-hero', null, array(
  'title'    => 'Flavors of the Month',
  'intro'    => 'New drinks, for a short time only. When they\'re gone, they\'re gone, so if you see one you like, don\'t wait for your next trip.',
  'location' => 'flavors_hero',
  'photo'    => 'Foto: las 4 bebidas de temporada, fondo liso crema (1200×1500 c/u)',
  'stock'    => 'two-drinks',
));

$flavors     = bobalicious_menu_items(array('badge' => 'Flavor of the Month'));
$coming_next = bobalicious_config('coming_next');
?>

<section class="py-14 md:py-20" aria-label="Flavors of the Month">
  <div class="wrap">
    <?php if ($flavors) : ?>
      <?php if (count($flavors) > 2) : ?>
        <div class="mb-6 hidden justify-end md:flex"><?php bobalicious_carousel_arrows('flavors-items', 'flavors'); ?></div>
      <?php endif; ?>
      <!-- 3 a la vista en escritorio, 2 en tablet; si hay más, carrusel con flechas (src/lib/carousel.js). Móvil: deslizar. -->
      <div id="flavors-items" class="carousel-track -mx-[6px] flex snap-x snap-mandatory gap-[22px] overflow-x-auto px-[6px] pb-4 md:-m-2 md:-my-6 md:scroll-px-2 md:p-2 md:py-6">
        <?php foreach ($flavors as $item) : ?>
          <div class="w-[78%] shrink-0 snap-start md:w-[calc((100%-22px)/2)] lg:w-[calc((100%-44px)/3)]">
            <?php get_template_part('template-parts/product-card', null, array('item' => $item, 'location' => 'flavors_item')); ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <!-- TODO: no hay artículos con badge "Flavor of the Month" en data/menu.json -->
      <?php bobalicious_placeholder('No hay artículos con el badge "Flavor of the Month" en data/menu.json', 'py-8'); ?>
    <?php endif; ?>
  </div>
</section>

<?php if ($coming_next) : ?>
  <section class="pb-14 md:pb-20" aria-labelledby="next-title">
    <div class="wrap">
      <h2 id="next-title" class="display mb-6 text-[40px] text-boba md:text-[56px]">Coming next</h2>
      <ul class="flex flex-wrap gap-3">
        <?php foreach ($coming_next as $name) : ?>
          <li class="rounded-pill border-2 border-lavender bg-white px-5 py-2.5 font-display text-lg font-bold text-boba"><?php echo esc_html($name); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>
<?php else : ?>
  <!-- TODO: [opcional; solo si el cliente avisa] H2 "Coming next" — llenar coming_next en inc/config.php -->
<?php endif; ?>

<?php get_template_part('template-parts/page-faq', null, array('id' => 'fotm', 'questions' => array(
  'What are the Flavors of the Month?',
  'What are this month\'s flavors?',
  'Can I order a Flavor of the Month ahead?',
  'Is there a seasonal coffee?',
  'Can I add a mochi donut to my drink?',
))); ?>

<?php
// El combo va en cada página (BRIEF 2); copy aprobado del Home (4.1, sección 6).
get_template_part('template-parts/combo-band', null, array(
  'eyebrow'  => 'The Broadway combo',
  'title'    => 'One boba. One donut. One sweet memory.',
  'text'     => 'Add a mochi donut to any drink. Crispy outside, soft and chewy inside, and every one has its own flavor and topping. Together, they\'re the photo of the day.',
  'button'   => 'Add a Donut to My Order',
  'location' => 'flavors_combo',
));
?>

<div class="pt-16 md:pt-20">
  <?php get_template_part('template-parts/explore-links'); ?>
</div>

<?php
get_footer();
