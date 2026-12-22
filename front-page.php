<?php
/**
 * Home (BRIEF 4.1). Sigue mockup-home-v2.png y mockup-home-v2-mobile-first-screen.png.
 * Regla: pedir y visitar siempre tienen un botón a la vista.
 */
get_header();

// Reseñas y New this month justo después del hero (pedido del cliente, dic 2026).
foreach (array('hero', 'reviews', 'new-this-month', 'doors', 'combo', 'souvenirs', 'steps', 'categories', 'rewards', 'faq') as $section) {
  get_template_part('template-parts/home/' . $section, null, $section === 'reviews' ? array('top' => 'pt-12 md:pt-20') : array());
}

// Home 12 — Share the sweetness (UGC)
get_template_part('template-parts/ugc-band', null, array('title' => 'Share the sweetness'));

get_footer();
