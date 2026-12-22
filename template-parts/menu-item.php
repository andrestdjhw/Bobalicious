<?php
/**
 * Artículo del menú (BRIEF 4.2): foto (si hay), nombre, descripción, precio y botón Order al artículo en Toast.
 * Escritorio: tarjeta en rejilla de 3 columnas. Móvil: fila de lista con foto chica a la izquierda; precio y Order a la derecha.
 */
$item     = $args['item'];
$location = $args['location'] ?? 'menu_item';
?>
<li class="card relative flex gap-4 p-4 md:flex-col md:gap-0 md:p-0 <?php echo esc_attr($args['slide_class'] ?? ''); ?>">
  <?php if (!bobalicious_item_img($item, 'size-20 shrink-0 rounded-2xl bg-lavender-light object-cover md:aspect-[4/5] md:size-auto md:w-full md:rounded-none md:rounded-t-[calc(var(--radius-card)-2px)]', 960, 1280, '(min-width: 768px) 400px, 80px') && !empty($args['photo_space'])) : ?>
    <div class="hidden md:block" aria-hidden="true">
      <?php bobalicious_photo_slot('Foto: ' . $item['name'] . ' (1000×1250)', 'aspect-[4/5] w-full rounded-t-[calc(var(--radius-card)-2px)]', 'from-lavender to-sakura/70', bobalicious_stock_key_for_item($item)); ?>
    </div>
  <?php endif; ?>
  <div class="flex flex-1 gap-4 md:flex-col md:gap-0 md:p-6">
    <div class="flex-1">
      <h3 class="font-display text-xl leading-tight font-bold text-boba md:text-[22px]"><?php echo esc_html($item['name']); ?></h3>
      <?php foreach (bobalicious_item_badges($item) as $badge) : ?>
        <span class="mt-2 inline-block rounded-pill bg-sakura px-[11px] py-[5px] text-xs font-bold text-tapioca"><?php echo esc_html($badge); ?></span>
      <?php endforeach; ?>
      <?php if (!empty($item['description'])) : ?>
        <p class="mt-2 text-[15px] leading-[1.5] text-ink-soft"><?php echo esc_html($item['description']); ?></p>
      <?php endif; ?>
    </div>
    <div class="flex shrink-0 flex-col items-end gap-2 md:mt-auto md:flex-row md:items-center md:justify-between md:pt-5">
      <span class="text-lg font-bold"><?php echo esc_html($item['price']); ?></span>
      <a href="<?php echo esc_url(bobalicious_item_url($item, $location)); ?>" class="inline-flex min-h-11 items-center rounded-pill bg-boba px-5 font-display text-[15px] font-bold text-white hover:bg-boba-dark" <?php echo bobalicious_toast_attrs($location, 'order_click', $item['name']); ?>>
        Order<span class="sr-only"> <?php echo esc_html($item['name']); ?></span>
      </a>
    </div>
  </div>
</li>
