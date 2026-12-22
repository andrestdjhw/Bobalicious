<?php
/**
 * Template Name: Menu
 * Página /menu/ (BRIEF 4.2). Todo sale de data/menu.json; el menú va en HTML para buscadores e IA (BRIEF 11.5).
 */
get_header();

$menu = bobalicious_menu();

// Solo categorías con artículos disponibles (Desserts se esconde mientras esté "Out of stock" en Toast)
$sections = array();
foreach ($menu['categories'] as $category) {
  $items = bobalicious_menu_items(array('category' => $category['id']));
  if ($items) {
    $sections[] = array('category' => $category, 'items' => $items);
  } else {
    echo "\n<!-- TODO: categoría oculta sin artículos disponibles: " . esc_html($category['name']) . " -->";
  }
}
?>

<section class="confetti bg-foam pt-10 pb-8 md:pt-16 md:pb-12">
  <div class="wrap">
    <h1 class="display text-[48px] text-boba md:text-[80px]">The Bobalicious Menu</h1>
    <p class="mt-4 max-w-[560px] text-lg leading-relaxed md:text-xl">Every drink can be ordered ahead for pickup. Tap any item to add it to your order.</p>
  </div>
</section>

<!-- Navegación pegajosa por categorías (chips) -->
<nav aria-label="Menu categories" class="sticky top-[64px] z-20 border-y-2 border-lavender-light bg-foam/95 backdrop-blur md:top-[72px]" data-menu-chips>
  <ul class="wrap flex gap-2 overflow-x-auto py-3 [scrollbar-width:none] lg:justify-between lg:gap-1">
    <?php foreach ($sections as $section) : ?>
      <li class="shrink-0">
        <a href="#<?php echo esc_attr($section['category']['id']); ?>" class="block rounded-pill border-2 border-lavender bg-white px-4 py-2 text-sm lg:px-2.5 lg:text-[13px] font-bold whitespace-nowrap text-boba transition-colors hover:border-boba aria-[current=true]:border-boba aria-[current=true]:bg-boba aria-[current=true]:text-white">
          <?php echo esc_html($section['category']['name']); ?>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</nav>

<div class="wrap py-10 md:py-16">
  <?php foreach ($sections as $section) {
    get_template_part('template-parts/menu-section', null, array('section' => $section));
  } ?>

  <!-- Pie de página del menú -->
  <div data-tilt class="card-shadow mt-14 rounded-card bg-lavender-light p-8 text-center md:mt-20 md:p-12">
    <p class="mx-auto max-w-[640px] text-ink-soft">
      Prices shown as of <?php echo esc_html($menu['price_date']); ?>. Final price and availability are confirmed when you order on Toast.
      <?php if (bobalicious_confirmed('card_fee')) : ?>
        A 3% fee applies to credit card payments.
      <?php else : ?>
        <!-- TODO: [CONFIRMAR] "A 3% fee applies to credit card payments." -->
      <?php endif; ?>
    </p>
    <a href="<?php echo esc_url(bobalicious_toast_url('order', 'menu_footer')); ?>" class="btn btn-boba mt-6" <?php echo bobalicious_toast_attrs('menu_footer'); ?>>Order for Pickup</a>
    <?php if (bobalicious_config('menu_pdf')) : ?>
      <!-- TODO: [CONFIRMAR] texto del link al PDF (no está en el BRIEF) -->
      <p class="mt-4">
        <a href="<?php echo esc_url(bobalicious_config('menu_pdf')); ?>" class="font-bold text-boba underline underline-offset-4 hover:text-boba-dark" target="_blank" rel="noopener" data-track="menu_pdf_click">Download the menu (PDF)</a>
      </p>
    <?php else : ?>
      <!-- TODO: link "Download the menu (PDF)": se activa con 'menu_pdf' en inc/config.php -->
    <?php endif; ?>
  </div>
</div>

<?php get_template_part('template-parts/page-faq', null, array('id' => 'menu', 'questions' => array(
  'Can I order anything on the menu ahead?',
  'Are the prices on this page final?',
  'What else is on the menu besides boba?',
  'How big are the coffees?',
  'Is there a fee for credit cards?',
  'Do you have dairy-free options?',
))); ?>

<?php
// Schema Menu > MenuSection > MenuItem (BRIEF 10)
bobalicious_print_jsonld(array(
  '@context'       => 'https://schema.org',
  '@type'          => 'Menu',
  'name'           => 'The Bobalicious Menu',
  'url'            => get_permalink(),
  'inLanguage'     => 'en',
  'hasMenuSection' => array_map(function ($section) {
    return array(
      '@type'       => 'MenuSection',
      'name'        => $section['category']['name'],
      'hasMenuItem' => array_map(function ($item) {
        $menu_item = array(
          '@type'  => 'MenuItem',
          'name'   => $item['name'],
          'offers' => array(
            '@type'         => 'Offer',
            'price'         => ltrim($item['price'], '$'),
            'priceCurrency' => 'USD',
          ),
        );
        if (!empty($item['description'])) {
          $menu_item['description'] = $item['description'];
        }
        return $menu_item;
      }, $section['items']),
    );
  }, $sections),
));

get_footer();
