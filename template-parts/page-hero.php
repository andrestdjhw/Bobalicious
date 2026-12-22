<?php
/**
 * Encabezado de página interior: H1, intro, botones de los dos objetivos (pedir y visitar) y foto opcional.
 * $args: title, intro, location (UTM/evento del botón de pedido), photo (etiqueta de foto pendiente) o image/alt, stock (clave de inc/stock.php),
 *        buttons (false para ocultarlos), featured (artículo de menu.json para la columna derecha), featured_location.
 */
$location   = $args['location'] ?? 'page_hero';
$has_photo  = !empty($args['photo']) || !empty($args['image']) || !empty($args['featured']);
$show_btns  = $args['buttons'] ?? true;
?>
<section class="confetti bg-foam pt-10 pb-10 md:pt-16 md:pb-16">
  <div class="wrap grid items-center gap-10 <?php echo $has_photo ? 'lg:grid-cols-[1.15fr_1fr]' : ''; ?>">
    <div>
      <h1 class="display text-[44px] text-boba md:text-[72px]"><?php echo esc_html($args['title']); ?></h1>
      <?php if (!empty($args['intro'])) : ?>
        <p class="mt-5 max-w-[600px] text-lg leading-relaxed md:text-xl"><?php echo esc_html($args['intro']); ?></p>
      <?php endif; ?>
      <?php if ($show_btns) : ?>
        <div class="mt-8 flex flex-col gap-3.5 sm:flex-row">
          <a href="<?php echo esc_url(bobalicious_toast_url('order', $location)); ?>" class="btn btn-boba" <?php echo bobalicious_toast_attrs($location); ?>>Order Ahead for Pickup</a>
          <a href="<?php echo esc_url(home_url('/visit/')); ?>" class="btn btn-sakura">Plan Your Visit</a>
        </div>
      <?php endif; ?>
    </div>
    <?php if (!empty($args['featured'])) : ?>
      <div class="w-full max-w-[260px] rotate-2 justify-self-center md:max-w-[340px]">
        <?php get_template_part('template-parts/product-card', null, array('item' => $args['featured'], 'location' => $args['featured_location'] ?? $location . '_featured')); ?>
      </div>
    <?php elseif (!empty($args['image'])) : ?>
      <img src="<?php echo esc_url($args['image']); ?>" alt="<?php echo esc_attr($args['alt'] ?? ''); ?>" width="1200" height="1200" class="postal aspect-square w-full max-w-[480px] rotate-3 justify-self-center rounded-[40px] object-cover">
    <?php elseif (!empty($args['photo'])) : ?>
      <div class="justify-self-center" aria-hidden="true">
        <?php bobalicious_photo_slot($args['photo'], 'postal aspect-square w-[min(80vw,480px)] rotate-3 rounded-[40px]', 'from-[#b9a3dc] to-[#e7a6cb]', $args['stock'] ?? '', 'eager'); ?>
      </div>
    <?php endif; ?>
  </div>
</section>
