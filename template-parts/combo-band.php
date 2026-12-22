<?php
/**
 * Banda del combo boba + dona (BRIEF 2: el combo va en cada página). Fondo Sakura con estampado.
 * $args: title, text, button, location, eyebrow (opcional; solo si el brief la pide en esa página).
 */
$location = $args['location'] ?? 'combo';
?>
<section class="confetti-soft bg-sakura py-14 md:py-20">
  <div class="wrap flex flex-col items-start gap-6 md:flex-row md:items-center md:justify-between md:gap-12">
    <div class="max-w-[640px]">
      <?php if (!empty($args['eyebrow'])) : ?>
        <small class="eyebrow mb-3"><?php echo esc_html($args['eyebrow']); ?></small>
      <?php endif; ?>
      <h2 class="display text-[40px] text-tapioca md:text-[56px]"><?php echo esc_html($args['title']); ?></h2>
      <?php if (!empty($args['text'])) : ?>
        <p class="mt-4 text-[19px] leading-relaxed"><?php echo esc_html($args['text']); ?></p>
      <?php endif; ?>
    </div>
    <a href="<?php echo esc_url(bobalicious_toast_url('order', $location)); ?>" class="btn btn-boba w-full shrink-0 md:w-auto" <?php echo bobalicious_toast_attrs($location); ?>><?php echo esc_html($args['button']); ?></a>
  </div>
</section>
