<?php
/**
 * Template Name: Mochi Donuts
 * Página /mochi-donuts/ (BRIEF 4.4). SEO "mochi donuts / donut shop Wisconsin Dells"; vende el combo.
 * TODO: [PENDIENTE: volúmenes] mochi donuts wisconsin dells · donut shop wisconsin dells · specialty donuts wisconsin dells
 */
get_header();

get_template_part('template-parts/page-hero', null, array(
  'title'    => 'Mochi Donuts on Broadway',
  'intro'    => 'Crispy outside, soft and chewy inside. Our mochi donuts are Japanese-style donuts, and every one comes in its own flavor and topping. Grab one with your boba, or a box for the whole crew.',
  'location' => 'donuts_hero',
  'photo'    => 'Foto: vitrina llena de mochi donuts (1200×1200)',
  'stock'    => 'mochi-donuts', // stock provisional; TODO: [PENDIENTE: foto real de mochi donuts]
));

// Packs desde data/menu.json: "Mochi Donut (1 pack)" → "1 donut", "Mochi Donuts (3 pack)" → "3 pack"
$packs = array_map(function ($item) {
  preg_match('/\((\d+) pack\)/', $item['name'], $m);
  $count = isset($m[1]) ? (int) $m[1] : 0;
  return array(
    'item'  => $item,
    'count' => $count,
    'label' => $count === 1 ? '1 donut' : $count . ' pack',
  );
}, bobalicious_menu_items(array('category' => 'mochi-donuts')));

$flavors = bobalicious_config('donut_flavors');
?>

<?php if ($packs) : ?>
  <section class="py-14 md:py-20" aria-labelledby="packs-title">
    <div class="wrap grid items-center gap-10 lg:grid-cols-[1fr_1.1fr] lg:gap-16">
      <div>
        <h2 id="packs-title" class="display text-[40px] text-boba md:text-[56px]">Pick your pack</h2>
        <a href="<?php echo esc_url(bobalicious_toast_url('order', 'donuts_packs')); ?>" class="btn btn-boba mt-8 hidden lg:inline-flex" <?php echo bobalicious_toast_attrs('donuts_packs'); ?>>Order Donuts</a>
      </div>
      <div>
        <table class="card w-full overflow-hidden border-separate border-spacing-0 text-left">
          <thead class="text-white">
            <tr>
              <th scope="col" class="bg-boba px-6 py-4 font-display text-lg md:px-8">Pack</th>
              <th scope="col" class="bg-boba px-6 py-4 text-right font-display text-lg md:px-8">Price</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($packs as $i => $pack) : ?>
              <tr class="<?php echo $i % 2 ? 'bg-foam' : 'bg-white'; ?>">
                <th scope="row" class="px-6 py-4 font-display text-xl font-bold text-boba md:px-8">
                  <span class="flex items-center gap-3 whitespace-nowrap">
                    <span class="flex gap-0.5 md:gap-1" aria-hidden="true">
                      <?php for ($d = 0; $d < min($pack['count'], 8); $d++) : ?>
                        <span class="size-2.5 rounded-full border-[2.5px] border-sakura md:size-3 md:border-[3px]"></span>
                      <?php endfor; ?>
                    </span>
                    <?php echo esc_html($pack['label']); ?>
                  </span>
                </th>
                <td class="px-6 py-4 text-right text-lg font-bold md:px-8"><?php echo esc_html($pack['item']['price']); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <a href="<?php echo esc_url(bobalicious_toast_url('order', 'donuts_packs')); ?>" class="btn btn-boba mt-6 w-full lg:hidden" <?php echo bobalicious_toast_attrs('donuts_packs'); ?>>Order Donuts</a>
      </div>
    </div>
  </section>
<?php endif; ?>

<?php if ($flavors) : ?>
  <section class="pb-14 md:pb-20" aria-labelledby="flavors-title">
    <div class="wrap">
      <h2 id="flavors-title" class="display mb-8 text-[40px] text-boba md:text-[56px]">Today's flavors</h2>
      <?php if (bobalicious_confirmed('donut_of_the_day')) : ?>
        <p class="-mt-4 mb-8 text-lg font-semibold text-ink-soft">Donut of the Day — only until they're gone.</p>
      <?php endif; ?>
      <ul class="grid grid-cols-2 gap-4 md:grid-cols-4 md:gap-6">
        <?php foreach ($flavors as $flavor) : ?>
          <li class="card card-hover overflow-hidden text-center">
            <?php if (!empty($flavor['image'])) : ?>
              <img src="<?php echo esc_url($flavor['image']); ?>" alt="<?php echo esc_attr($flavor['alt'] ?? ''); ?>" width="1200" height="1200" loading="lazy" class="aspect-square w-full object-cover">
            <?php else : ?>
              <?php bobalicious_photo_slot('Foto: ' . $flavor['name'], 'aspect-square w-full', 'from-sakura to-[#ffc3de]'); ?>
            <?php endif; ?>
            <h3 class="px-4 py-4 font-display text-xl font-bold text-boba"><?php echo esc_html($flavor['name']); ?></h3>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>
<?php elseif (current_user_can('edit_theme_options')) : ?>
  <section class="pb-14">
    <div class="wrap"><?php bobalicious_placeholder('[PENDIENTE: sabores reales; tarjeta por sabor con foto] H2 "Today\'s flavors" — llenar donut_flavors en inc/config.php', 'py-8'); ?></div>
  </section>
<?php else : ?>
  <!-- TODO: [PENDIENTE: sabores reales; tarjeta por sabor con foto] H2 "Today's flavors" -->
<?php endif; ?>

<?php if (bobalicious_confirmed('donut_recipe')) : ?>
  <section class="pb-14 md:pb-20" aria-labelledby="what-title">
    <div class="wrap">
      <div class="card grid overflow-hidden md:grid-cols-[1fr_1.15fr]">
        <!-- TODO: [PENDIENTE: foto real de una mochi donut de Bobalicious] stock provisional -->
        <?php bobalicious_photo_slot('Foto: mochi donut de cerca (forma de anillo de bolitas)', 'aspect-[4/3] w-full md:aspect-auto md:h-full md:min-h-[320px]', 'from-sakura to-[#ffc3de]', 'donut'); ?>
        <div class="flex flex-col justify-center p-8 md:p-12">
          <h2 id="what-title" class="display text-[36px] text-boba md:text-[48px]">What is a mochi donut?</h2>
          <p class="mt-4 text-lg leading-relaxed text-ink-soft">A mochi donut is made with rice flour, which gives it a light, crisp outside and a soft, springy chew inside. They're often shaped as a ring of little connected balls, so they're easy to pull apart and share.</p>
        </div>
      </div>
    </div>
  </section>
<?php elseif (current_user_can('edit_theme_options')) : ?>
  <section class="pb-14">
    <div class="wrap"><?php bobalicious_placeholder('[CONFIRMAR forma y receta] H2 "What is a mochi donut?" — se muestra con confirmed.donut_recipe = true', 'py-8'); ?></div>
  </section>
<?php else : ?>
<?php endif; ?>

<?php get_template_part('template-parts/page-faq', null, array('id' => 'donuts', 'questions' => array(
  'What are mochi donuts?',
  'Why are mochi donuts so chewy?',
  'How much are the mochi donuts?',
  'Can I get a box for a group?',
  'Can I add a mochi donut to my drink?',
))); ?>

<?php get_template_part('template-parts/home/reviews', null, array('location' => 'donuts_reviews')); ?>

<?php
get_template_part('template-parts/combo-band', null, array(
  'title'    => 'The Broadway combo',
  'text'     => 'One boba. One donut. The photo of the day.',
  'button'   => 'Order a Combo',
  'location' => 'donuts_combo',
));
?>

<div class="pt-16 md:pt-20">
  <?php get_template_part('template-parts/explore-links', null, array('exclude' => '/mochi-donuts/')); ?>
</div>

<?php
get_footer();
