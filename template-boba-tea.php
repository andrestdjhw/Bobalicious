<?php
/**
 * Template Name: Boba Tea
 * Página /boba-tea/ (BRIEF 4.3). SEO "boba tea / bubble tea Wisconsin Dells".
 * TODO: [PENDIENTE: volúmenes de búsqueda] boba tea wisconsin dells · bubble tea wisconsin dells · boba near me · milk tea wisconsin dells
 */
get_header();

get_template_part('template-parts/page-hero', null, array(
  'title'    => 'Boba Tea in Wisconsin Dells, Made Your Way',
  'intro'    => 'Bubble tea, boba, pearl tea: whatever you call it back home, you\'ll find it at 221 Broadway. We make every drink to order, so you choose the tea, the sweetness, the ice and the toppings.',
  'location' => 'boba_hero',
  'photo'    => 'Foto: boba hecha al momento (BRIEF 7 "Proceso"; ideal video vertical de 10–15 s)',
  'stock'    => 'milk-tea-cream-top', // foto real (inc/photos.php)
));

$styles = array(
  array('Fruit teas', 'are light, bright and refreshing. Start here if it\'s hot out or if it\'s your first boba. Try Lychee Rose or Passion Fruit.', '/menu/#fruit-teas', 'bg-sakura'),
  array('Milk teas', 'are creamy and rich. Try Okinawa Brown Sugar, Ube Taro or Thai Tea.', '/menu/#milk-teas', 'bg-lavender'),
  array('Specialty teas', 'are our signatures, including matcha lattes and Tiger Milk Tea with brown sugar stripes.', '/menu/#specialty-teas', 'bg-ube'),
);

// "First time? Order one of these" (BRIEF 4.3)
$first_time = array();
foreach (array('twilight-bloom-fruit-tea', 'okinawa-brown-sugar-milk-tea', 'ube-taro-milk-tea') as $id) {
  foreach (bobalicious_menu_items() as $item) {
    if ($item['id'] === $id) {
      $first_time[] = $item;
    }
  }
}
?>

<section class="py-14 md:py-20" aria-labelledby="styles-title">
  <div class="wrap">
    <h2 id="styles-title" class="display mb-8 text-[40px] text-boba md:text-[56px]">Fruit tea or milk tea?</h2>
    <ul class="grid gap-6 md:grid-cols-3">
      <?php foreach ($styles as [$name, $text, $url, $dot]) : ?>
        <li>
          <a href="<?php echo esc_url(home_url($url)); ?>" class="card card-hover block h-full p-8">
            <span class="mb-5 block size-14 rounded-full <?php echo esc_attr($dot); ?>" aria-hidden="true"></span>
            <p class="text-[17px] leading-relaxed text-ink-soft"><strong class="font-display text-2xl text-boba"><?php echo esc_html($name); ?></strong> <?php echo esc_html($text); ?></p>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<?php if (bobalicious_confirmed('customization')) : ?>
  <!-- TODO: "Build your boba" — llenar con las opciones reales cuando el cliente las confirme (BRIEF 4.3) -->
<?php elseif (current_user_can('edit_theme_options')) : ?>
  <section class="pb-6">
    <div class="wrap">
      <?php bobalicious_placeholder('[CONFIRMAR cada opción] H2 "Build your boba": Sweetness · Ice · Toppings · Milk (BRIEF 4.3)', 'py-8'); ?>
    </div>
  </section>
<?php else : ?>
  <!-- TODO: [CONFIRMAR cada opción] H2 "Build your boba": Sweetness · Ice · Toppings · Milk (BRIEF 4.3) -->
<?php endif; ?>

<?php if ($first_time) : ?>
  <section class="py-14 md:py-20" aria-labelledby="first-title">
    <div class="wrap">
      <h2 id="first-title" class="display mb-8 text-[40px] text-boba md:text-[56px]">First time? Order one of these</h2>
      <div class="grid gap-[22px] md:grid-cols-3">
        <?php foreach ($first_time as $item) {
          get_template_part('template-parts/product-card', null, array('item' => $item, 'location' => 'boba_first_time'));
        } ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<?php get_template_part('template-parts/home/reviews', null, array('location' => 'boba_reviews')); ?>

<?php
get_template_part('template-parts/combo-band', null, array(
  'title'    => 'Make it a combo',
  'text'     => 'Every boba goes better with a mochi donut. Add one at checkout.',
  'button'   => 'Add a Donut',
  'location' => 'boba_combo',
));
?>

<?php get_template_part('template-parts/page-faq', null, array('id' => 'boba', 'questions' => array(
  'What is boba?',
  'What\'s the difference between boba and popping boba?',
  'What\'s the difference between fruit tea and milk tea?',
  'What should I order for my first boba?',
  'Is boba tea caffeinated?',
  'Can I change the sweetness or ice?',
))); ?>

<!-- TODO: [PENDIENTE] video corto de proceso embebido (BRIEF 11.6) -->

<?php
get_template_part('template-parts/explore-links');

get_footer();
