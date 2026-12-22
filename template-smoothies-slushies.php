<?php
/**
 * Template Name: Smoothies & Slushies
 * Página corta /smoothies-slushies/ (BRIEF 4.7): familias, días de calor, sin cafeína.
 * Con confirmed.caffeine_free = true aparecen el badge "Caffeine-free" (bobalicious_item_badges) y la línea para niños.
 */
get_header();

get_template_part('template-parts/page-hero', null, array(
  'title'    => 'Smoothies & Slushies',
  'intro'    => 'Frosty, fruity and kid-approved. Our slushies and smoothies come in tropical flavors like mango, passion fruit, lychee rose and red guava, plus the Mangonada Slushie with chamoy and Tajín on the side.',
  'location' => 'smoothies_hero',
  'photo'    => 'Foto: slushie y smoothie de colores en mano',
  'stock'    => 'pink-slushie', // foto real (inc/photos.php)
));
?>

<div class="wrap pt-14 md:pt-20">
  <?php if (bobalicious_confirmed('caffeine_free')) : ?>
    <p class="mb-12 inline-flex items-center gap-3 rounded-pill bg-lavender-light px-6 py-3 text-lg font-bold text-boba">👨‍👩‍👧 Caffeine-free picks for the kids: every smoothie, slushie and lemonade.</p>
  <?php else : ?>
    <!-- TODO: [CONFIRMAR] badge "Caffeine-free" + "Caffeine-free picks for the kids: every smoothie, slushie and lemonade." (ojo: Cookie Monster Frappé lleva café y queda excluido) -->
  <?php endif; ?>

  <?php foreach (array('slushies', 'smoothies') as $category_id) {
    $section = bobalicious_menu_section($category_id);
    if ($section) {
      get_template_part('template-parts/menu-section', null, array('section' => $section, 'location' => 'smoothies_item'));
    }
  } ?>

  <div class="mb-16 text-center md:mb-20">
    <p class="mb-6 text-sm text-ink-soft">Prices shown as of <?php echo esc_html(bobalicious_menu()['price_date']); ?>. Final price and availability are confirmed when you order on Toast.</p>
    <a href="<?php echo esc_url(bobalicious_toast_url('order', 'smoothies_page')); ?>" class="btn btn-boba" <?php echo bobalicious_toast_attrs('smoothies_page'); ?>>Order Ahead for Pickup</a>
  </div>
</div>

<?php get_template_part('template-parts/page-faq', null, array('id' => 'frozen', 'questions' => array(
  'What\'s the difference between a smoothie and a slushie?',
  'What flavors do the smoothies and slushies come in?',
  'Is the Mangonada Slushie spicy?',
  'Are smoothies and slushies caffeine-free?',
  'Can I add a mochi donut to my drink?',
))); ?>

<?php
get_template_part('template-parts/combo-band', null, array(
  'eyebrow'  => 'The Broadway combo',
  'title'    => 'One boba. One donut. One sweet memory.',
  'text'     => 'Add a mochi donut to any drink. Crispy outside, soft and chewy inside, and every one has its own flavor and topping. Together, they\'re the photo of the day.',
  'button'   => 'Add a Donut to My Order',
  'location' => 'smoothies_combo',
));
?>
<div class="pt-16 md:pt-20">
  <?php get_template_part('template-parts/explore-links'); ?>
</div>

<?php
get_footer();
