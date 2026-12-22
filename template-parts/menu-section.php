<?php
/**
 * Una categoría del menú: H2, tamaño, descripción de categoría y rejilla de artículos (template-parts/menu-item).
 * $args['section'] = resultado de bobalicious_menu_section() · $args['location'] = button_location del botón Order.
 */
$category = $args['section']['category'];
$items    = $args['section']['items'];
// Si algún artículo de la sección tiene foto, los demás reservan el mismo espacio en escritorio (rejilla pareja).
$has_photos = (bool) array_filter($items, 'bobalicious_item_image');
// Tablet/escritorio: carrusel con 2/3 tarjetas a la vista si hay más (src/lib/carousel.js). Móvil: lista.
$track_id = $category['id'] . '-items';
$carousel = count($items) > 2;
?>
<section id="<?php echo esc_attr($category['id']); ?>" class="mb-14 scroll-mt-40 md:mb-20 md:scroll-mt-44" aria-labelledby="<?php echo esc_attr($category['id']); ?>-title">
  <div class="mb-6 flex flex-wrap items-end gap-x-4 gap-y-2">
    <h2 id="<?php echo esc_attr($category['id']); ?>-title" class="display text-[34px] text-boba md:text-[44px]"><?php echo esc_html($category['name']); ?></h2>
    <?php if (!empty($category['size'])) : ?>
      <span class="mb-1 rounded-pill bg-lavender-light px-3 py-1 text-sm font-bold text-boba"><?php echo esc_html($category['size']); ?></span>
    <?php endif; ?>
    <?php if ($carousel) {
      bobalicious_carousel_arrows($track_id, $category['name'], 'ml-auto mb-1');
    } ?>
  </div>
  <?php if (!empty($category['description'])) : ?>
    <p class="-mt-3 mb-6 max-w-[640px] text-lg text-ink-soft"><?php echo esc_html($category['description']); ?></p>
  <?php endif; ?>
  <ul id="<?php echo esc_attr($track_id); ?>" class="<?php echo $carousel ? 'carousel-track grid gap-4 md:-m-2 md:-my-6 md:flex md:snap-x md:snap-mandatory md:scroll-px-2 md:gap-6 md:overflow-x-auto md:p-2 md:py-6' : 'grid gap-4 md:grid-cols-2 md:gap-6 lg:grid-cols-3'; ?>">
    <?php foreach ($items as $item) {
      get_template_part('template-parts/menu-item', null, array(
        'item'        => $item,
        'location'    => $args['location'] ?? 'menu_item',
        'photo_space' => $has_photos,
        'slide_class' => $carousel ? 'md:w-[calc((100%-24px)/2)] md:shrink-0 md:snap-start lg:w-[calc((100%-48px)/3)]' : '',
      ));
    } ?>
  </ul>
</section>
