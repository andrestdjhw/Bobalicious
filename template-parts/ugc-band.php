<?php
/**
 * Banda de UGC (BRIEF 4.0 y Home 12). $args['title'].
 * TODO: [PENDIENTE] feed de Instagram (6 fotos) o 6 fotos propias.
 */
$handle  = bobalicious_config('instagram_handle');
$hashtag = bobalicious_config('hashtag');
?>
<section class="pb-20" aria-labelledby="ugc-title">
  <div class="wrap">
    <div class="mb-8">
      <h2 id="ugc-title" class="display text-[40px] text-boba md:text-[56px]"><?php echo esc_html($args['title'] ?? 'Share the sweetness'); ?></h2>
      <?php if ($handle) : ?>
        <p class="mt-2.5 text-lg text-ink-soft">Tag @<?php echo esc_html($handle); ?> and <?php echo esc_html($hashtag); ?>. We repost our favorites every week.</p>
      <?php else : ?>
        <!-- TODO: [CONFIRMAR: usuario de Instagram] Texto: "Tag @usuario and #BobaliciousDells. We repost our favorites every week." -->
      <?php endif; ?>
    </div>
  </div>
  <?php
  // Cinta en movimiento de izquierda a derecha (src/index.css → .ugc-marquee). 4 copias (anima -50% = 2 copias, ~3100 px) para que no quede hueco ni en pantallas anchas; solo la 1.ª es visible para lectores de pantalla.
  $ugc_stock = array('', 'bubble-tea', 'donuts', 'iced-coffee', 'smoothies', 'thai-tea', 'donut');
  ?>
  <div class="ugc-marquee overflow-hidden">
    <div class="ugc-marquee-track flex w-max">
      <?php for ($copy = 0; $copy < 4; $copy++) : ?>
        <div class="ugc-marquee-set flex shrink-0 gap-3 pr-3 md:gap-5 md:pr-5"<?php echo $copy ? ' aria-hidden="true"' : ''; ?>>
          <?php for ($i = 1; $i <= 6; $i++) : ?>
            <div class="w-[150px] shrink-0 md:w-[240px]">
              <?php bobalicious_photo_slot("UGC $i", 'aspect-square w-full rounded-2xl md:rounded-3xl', $i % 2 ? 'from-lavender to-sakura/70' : 'from-ube to-lavender', $ugc_stock[$i]); ?>
            </div>
          <?php endfor; ?>
        </div>
      <?php endfor; ?>
    </div>
  </div>
</section>
