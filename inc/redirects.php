<?php
/**
 * Redirecciones 301 de las URLs viejas de Toast Websites (BRIEF 3, "Redirecciones 301").
 * Solo actúan cuando WordPress iba a dar 404, así que nunca pisan una página real.
 * `/menu` → `/menu/` ya lo resuelve WordPress (la página existe).
 *
 * TODO: antes de cambiar el DNS, revisar en Search Console qué otras URLs están indexadas y sumarlas aquí.
 * TODO: [CONFIRMAR] ruta exacta de tarjetas de regalo en Toast Websites ("/giftcards o la ruta que use Toast").
 */

function bobalicious_legacy_redirects() {
  return array(
    // patrón (regex sobre la ruta, sin barra final) => destino
    '#^/order(/.*)?$#'          => bobalicious_toast_url('order', 'legacy_redirect'),
    '#^/loyalty-sign-up$#'      => home_url('/rewards/'),
    '#^/gift-?cards?$#'         => home_url('/rewards/#gift-cards'),
  );
}

add_action('template_redirect', function () {
  if (!is_404()) {
    return;
  }
  $path = untrailingslashit(wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '');
  $home = untrailingslashit(wp_parse_url(home_url(), PHP_URL_PATH) ?: '');
  if ($home && str_starts_with($path, $home)) {
    $path = substr($path, strlen($home));
  }
  foreach (bobalicious_legacy_redirects() as $pattern => $target) {
    if (preg_match($pattern, strtolower($path))) {
      // Toast es externo: wp_redirect (wp_safe_redirect lo bloquearía).
      wp_redirect($target, 301, 'Bobalicious');
      exit;
    }
  }
}, 1);
