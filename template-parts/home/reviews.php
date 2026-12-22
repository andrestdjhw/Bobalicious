<?php
/**
 * Reseñas (estándar 828), widget de Trustindex, sin estrellas escritas a mano.
 * Va en todas las páginas salvo Contact, legales y 404 (footer.php). Home, Visit, Rewards, Mochi Donuts y Boba Tea
 * la colocan a mano en su plantilla; el footer no la repite (marca 'bobalicious_reviews_shown').
 * $args['location'] = data-location del botón Leave a Review (evento review_click).
 */
$GLOBALS['bobalicious_reviews_shown'] = true;
$location   = $args['location'] ?? 'home_reviews';
$top        = $args['top'] ?? 'pt-[30px]'; // padding superior (en el Home va pegada al hero)
$review_url = bobalicious_config('google_review_url');
$shortcode  = bobalicious_config('reviews_shortcode');
?>
<section class="<?php echo esc_attr($top); ?> pb-14 md:pb-20" aria-labelledby="reviews-title">
  <div class="wrap">
    <div class="mb-[34px] flex flex-col items-start gap-3.5 md:flex-row md:items-end md:justify-between md:gap-[30px]">
      <div>
        <h2 id="reviews-title" class="display text-[40px] text-boba md:text-[56px]">Everyone's talking 💜</h2>
        <p class="mt-2.5 text-lg text-ink-soft">Real reviews from Google.</p>
      </div>
      <?php if ($review_url) : ?>
        <a href="<?php echo esc_url($review_url); ?>" target="_blank" rel="noopener" class="btn btn-line" data-track="review_click" data-location="<?php echo esc_attr($location); ?>">Leave a Review</a>
      <?php else : ?>
        <!-- TODO: [PENDIENTE: link de reseña del GBP] botón "Leave a Review" -->
      <?php endif; ?>
    </div>
    <?php
    if ($shortcode) {
      // .reviews-widget: estilos de marca sobre el widget de Trustindex (src/index.css)
      echo '<div class="reviews-widget">' . do_shortcode($shortcode) . '</div>';
    } else {
      bobalicious_placeholder('[PENDIENTE] Widget de Trustindex conectado al Google Business Profile', 'py-12');
    }
    ?>
  </div>
</section>
