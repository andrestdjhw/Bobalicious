<?php
/**
 * Template Name: Coffee
 * Página corta /coffee/ (BRIEF 4.6): SEO "coffee Wisconsin Dells"; la base local de invierno.
 */
get_header();

$intro = 'Big iced coffees for long summer days, and hot lattes for Wisconsin winters.';
if (bobalicious_confirmed('coffee_boba')) {
  $intro .= ' Add boba to any coffee for a little extra fun.';
}

get_template_part('template-parts/page-hero', null, array(
  'title'    => 'Coffee on Broadway',
  'intro'    => $intro,
  'location' => 'coffee_hero',
  // Destacado de temporada (BRIEF 4.6); si sale del menú, se muestra la foto pendiente
  'featured' => bobalicious_menu_item('cloud-9-mocha'),
  'photo'    => 'Foto: café helado de 24 oz en mano',
  'stock'    => 'iced-coffee',
));
if (!bobalicious_confirmed('coffee_boba')) {
  echo "<!-- TODO: [CONFIRMAR que se puede agregar boba] \"Add boba to any coffee for a little extra fun.\" -->\n";
}
?>

<div class="wrap pt-14 md:pt-20">
  <?php foreach (array('iced-coffee', 'hot-coffee') as $category_id) {
    $section = bobalicious_menu_section($category_id);
    if ($section) {
      get_template_part('template-parts/menu-section', null, array('section' => $section, 'location' => 'coffee_item'));
    }
  } ?>

  <div class="mb-16 text-center md:mb-20">
    <p class="mb-6 text-sm text-ink-soft">Prices shown as of <?php echo esc_html(bobalicious_menu()['price_date']); ?>. Final price and availability are confirmed when you order on Toast.</p>
    <a href="<?php echo esc_url(bobalicious_toast_url('order', 'coffee_page')); ?>" class="btn btn-boba" <?php echo bobalicious_toast_attrs('coffee_page'); ?>>Order Coffee</a>
  </div>
</div>

<?php get_template_part('template-parts/page-faq', null, array('id' => 'coffee', 'questions' => array(
  'What coffee drinks do you have?',
  'How big are the coffees?',
  'Is there a seasonal coffee?',
  'Can I add boba to my coffee?',
  'Can I add a mochi donut to my drink?',
))); ?>

<?php
get_template_part('template-parts/combo-band', null, array(
  'eyebrow'  => 'The Broadway combo',
  'title'    => 'One boba. One donut. One sweet memory.',
  'text'     => 'Add a mochi donut to any drink. Crispy outside, soft and chewy inside, and every one has its own flavor and topping. Together, they\'re the photo of the day.',
  'button'   => 'Add a Donut to My Order',
  'location' => 'coffee_combo',
));
?>
<div class="pt-16 md:pt-20">
  <?php get_template_part('template-parts/explore-links'); ?>
</div>

<?php
get_footer();
