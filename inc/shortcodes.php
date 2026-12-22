<?php
/**
 * Shortcodes para el contenido de WordPress (artículos del Journal, Our Story).
 * Los precios y links de Toast salen de data/menu.json e inc/config.php: nunca se escriben a mano en un artículo.
 *
 * [bobalicious_item id="okinawa-brown-sugar-milk-tea" location="journal_first_timers"]  tarjeta de un artículo del menú
 * [bobalicious_packs location="journal_mochi"]                                         packs de mochi donuts con precio
 * [bobalicious_order label="Order Donuts" location="journal_mochi"]                     botón de pedido (Toast)
 * [bobalicious_cta location="journal_first_timers"]                                    Order Ahead for Pickup + Get Directions
 */

add_shortcode('bobalicious_item', function ($atts) {
  $atts = shortcode_atts(array('id' => '', 'location' => 'journal_item'), $atts);
  $item = bobalicious_menu_item($atts['id']);

  // Artículo fuera del menú (ej. un sabor del mes que ya salió): link al menú, nunca un link roto
  if (!$item) {
    return sprintf('<p class="not-prose"><a href="%s" class="btn btn-line btn-sm">See the Menu</a></p>', esc_url(home_url('/menu/')));
  }

  ob_start(); ?>
  <div data-tilt class="card-shadow not-prose my-6 flex items-center justify-between gap-4 rounded-3xl border-2 border-lavender-light bg-white p-5">
    <div>
      <p class="font-display text-xl font-bold text-boba"><?php echo esc_html($item['name']); ?></p>
      <?php foreach (bobalicious_item_badges($item) as $badge) : ?>
        <span class="mt-1 inline-block rounded-pill bg-sakura px-2.5 py-0.5 text-xs font-bold text-tapioca"><?php echo esc_html($badge); ?></span>
      <?php endforeach; ?>
    </div>
    <div class="flex shrink-0 items-center gap-3">
      <span class="text-lg font-bold"><?php echo esc_html($item['price']); ?></span>
      <a href="<?php echo esc_url(bobalicious_item_url($item, $atts['location'])); ?>" class="inline-flex min-h-11 items-center rounded-pill bg-boba px-5 font-display text-[15px] font-bold text-white hover:bg-boba-dark" <?php echo bobalicious_toast_attrs($atts['location'], 'order_click', $item['name']); ?>>Order<span class="sr-only"> <?php echo esc_html($item['name']); ?></span></a>
    </div>
  </div>
  <?php
  return ob_get_clean();
});

add_shortcode('bobalicious_packs', function ($atts) {
  $atts  = shortcode_atts(array('location' => 'journal_packs'), $atts);
  $items = bobalicious_menu_items(array('category' => 'mochi-donuts'));
  if (!$items) {
    return '';
  }
  ob_start(); ?>
  <div data-tilt class="card-shadow not-prose my-6 overflow-hidden rounded-3xl border-2 border-lavender-light bg-white">
    <ul>
      <?php foreach ($items as $i => $item) :
        preg_match('/\((\d+) pack\)/', $item['name'], $m);
        $label = (isset($m[1]) && (int) $m[1] === 1) ? '1 donut' : ($m[1] ?? '') . ' pack'; ?>
        <li class="flex justify-between px-6 py-3 <?php echo $i % 2 ? 'bg-foam' : ''; ?>">
          <span class="font-display text-lg font-bold text-boba"><?php echo esc_html($label); ?></span>
          <span class="text-lg font-bold"><?php echo esc_html($item['price']); ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
    <p class="border-t-2 border-lavender-light px-6 py-3 text-xs text-ink-soft">Prices shown as of <?php echo esc_html(bobalicious_menu()['price_date']); ?>. Final price and availability are confirmed when you order on Toast.</p>
  </div>
  <?php
  return ob_get_clean();
});

add_shortcode('bobalicious_order', function ($atts) {
  $atts = shortcode_atts(array('label' => 'Order Ahead for Pickup', 'location' => 'journal'), $atts);
  return sprintf(
    '<p class="not-prose my-8"><a href="%s" class="btn btn-boba" %s>%s</a></p>',
    esc_url(bobalicious_toast_url('order', $atts['location'])),
    bobalicious_toast_attrs($atts['location']),
    esc_html($atts['label'])
  );
});

add_shortcode('bobalicious_cta', function ($atts) {
  $atts = shortcode_atts(array('location' => 'journal'), $atts);
  return sprintf(
    '<div class="not-prose my-8 flex flex-col gap-3.5 sm:flex-row"><a href="%s" class="btn btn-boba" %s>Order Ahead for Pickup</a><a href="%s" target="_blank" rel="noopener" class="btn btn-sakura" data-track="directions_click" data-location="%s">Get Directions</a></div>',
    esc_url(bobalicious_toast_url('order', $atts['location'])),
    bobalicious_toast_attrs($atts['location']),
    esc_url(bobalicious_maps_url()),
    esc_attr($atts['location'])
  );
});

/**
 * [bobalicious_contact_info] Datos de contacto para Privacy/Terms desde inc/config.php (fuente única).
 * El correo solo aparece cuando se llene 'email' en config.
 */
add_shortcode('bobalicious_contact_info', function () {
  $c     = bobalicious_config();
  $lines = array(
    esc_html($c['name'] . ' · ' . $c['legal_name']),
    esc_html(bobalicious_address_line()),
    sprintf('<a href="%s">%s</a>', esc_attr(bobalicious_tel_url()), esc_html($c['phone_display'])),
  );
  $todo = '';
  if (!empty($c['email'])) {
    $lines[] = sprintf('<a href="mailto:%1$s">%1$s</a>', esc_html($c['email']));
  } else {
    $todo = '<!-- TODO: [PENDIENTE: correo del negocio] llenar "email" en inc/config.php -->';
  }
  $lines[] = sprintf('<a href="%s">%s</a>', esc_url(home_url('/contact/')), 'Contact form');
  return $todo . '<p class="not-italic">' . implode('<br>', $lines) . '</p>';
});

/** [bobalicious_cookie_settings] Botón que abre el panel de cookies (src/lib/consent.js). */
add_shortcode('bobalicious_cookie_settings', function ($atts) {
  if (!bobalicious_config('cookies')['banner']) {
    return '';
  }
  $atts = shortcode_atts(array('label' => 'Cookie Settings'), $atts);
  return sprintf('<span class="not-prose"><button type="button" class="btn btn-sm btn-line" data-cookie-settings>%s</button></span>', esc_html($atts['label']));
});
