<?php
/**
 * Tarjeta de producto (Home "New this month", Flavors of the Month, Boba Tea).
 * Móvil: foto 4:3 y texto más compacto (las tarjetas se deslizan en carrusel).
 * $args['item'] = artículo de data/menu.json · $args['location'] = button_location para UTM y evento.
 */
$item     = $args['item'];
$location = $args['location'] ?? 'menu_item';
?>
<article class="card card-hover relative flex h-full flex-col overflow-hidden">
  <?php if (!bobalicious_item_img($item, 'aspect-[4/3] w-full bg-lavender-light object-cover md:aspect-auto md:h-[290px]', 960, 1280, '(min-width: 768px) 360px, 90vw')) : ?>
    <?php bobalicious_photo_slot('Foto: ' . $item['name'], 'aspect-[4/3] w-full md:aspect-auto md:h-[290px]', 'from-lavender to-sakura/70', bobalicious_stock_key_for_item($item)); ?>
  <?php endif; ?>
  <div class="flex flex-1 flex-col px-[18px] pt-4 pb-[18px] md:px-[22px] md:pt-5 md:pb-[22px]">
    <?php foreach (bobalicious_item_badges($item) as $badge) : ?>
      <span class="mb-2.5 self-start rounded-pill bg-sakura px-[11px] py-[5px] text-xs font-bold text-tapioca"><?php echo esc_html($badge); ?></span>
    <?php endforeach; ?>
    <h3 class="mb-2 font-display text-[21px] leading-[1.1] md:text-2xl font-bold text-boba"><?php echo esc_html($item['name']); ?></h3>
    <?php if (!empty($item['description'])) : ?>
      <p class="text-[14px] leading-[1.45] text-ink-soft md:text-[15px]"><?php echo esc_html($item['description']); ?></p>
    <?php endif; ?>
    <div class="mt-auto flex items-center justify-between pt-3.5 text-lg font-bold md:pt-4">
      <span><?php echo esc_html($item['price']); ?></span>
      <a href="<?php echo esc_url(bobalicious_item_url($item, $location)); ?>" class="rounded-pill bg-boba px-[18px] py-2.5 font-display text-sm text-white hover:bg-boba-dark" <?php echo bobalicious_toast_attrs($location, 'order_click', $item['name']); ?>>
        Order<span class="sr-only"> <?php echo esc_html($item['name']); ?></span>
      </a>
    </div>
  </div>
</article>
