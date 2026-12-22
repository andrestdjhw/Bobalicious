<?php
/**
 * Helpers de plantilla: links de Toast (con UTM), menú, mapas y placeholders.
 */

/* ---------- Links de Toast (BRIEF 4.0) ---------- */

function bobalicious_add_utm($url, $campaign) {
  if (!$url) {
    return '';
  }
  return add_query_arg(array(
    'utm_source'   => 'website',
    'utm_medium'   => 'button',
    'utm_campaign' => $campaign,
  ), $url);
}

/**
 * URL de Toast por clave (order, gift_cards, loyalty, toast_app) con UTM.
 * Devuelve '' si el link está pendiente.
 */
function bobalicious_toast_url($key, $campaign) {
  $links = bobalicious_config('toast');
  return bobalicious_add_utm($links[$key] ?? '', $campaign);
}

/** Link al artículo en Toast; sin guid, el link general de pedido. Nunca un link roto. */
function bobalicious_item_url($item, $campaign = 'menu_item') {
  $links = bobalicious_config('toast');
  if (!empty($item['toast_guid']) && !empty($item['toast_slug'])) {
    $url = $links['order_item_base'] . 'item-' . $item['toast_slug'] . '_' . $item['toast_guid'];
    return bobalicious_add_utm($url, $campaign);
  }
  return bobalicious_toast_url('order', $campaign);
}

/** Atributos para un link que sale a Toast: pestaña nueva (JS la quita en móvil) + evento. */
function bobalicious_toast_attrs($location, $event = 'order_click', $item_name = '') {
  $attrs = sprintf(
    'target="_blank" rel="noopener" data-external="toast" data-track="%s" data-location="%s"',
    esc_attr($event),
    esc_attr($location)
  );
  if ($item_name) {
    $attrs .= sprintf(' data-item="%s"', esc_attr($item_name));
  }
  return $attrs;
}

/** Rewards / gift cards: link de Toast si existe; si no, la página interna /rewards/. */
function bobalicious_rewards_url($campaign) {
  return bobalicious_toast_url('loyalty', $campaign) ?: home_url('/rewards/');
}

function bobalicious_gift_card_url($campaign) {
  return bobalicious_toast_url('gift_cards', $campaign) ?: home_url('/rewards/#gift-cards');
}

/* ---------- Dirección, mapa, teléfono ---------- */

function bobalicious_address_line($full = true) {
  $a = bobalicious_config('address');
  if (!$full) {
    return $a['street'] . ', ' . $a['city'];
  }
  return sprintf('%s, %s, %s %s', $a['street'], $a['city'], $a['region'], $a['zip']);
}

function bobalicious_maps_url() {
  return 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode('Bobalicious, ' . bobalicious_address_line());
}

/** Mapa de Google embebido con lazy-load (Visit y Contact). $class va en el contenedor; el iframe lo llena. */
function bobalicious_map_embed($class = '') {
  $c   = bobalicious_config();
  $src = 'https://www.google.com/maps?q=' . rawurlencode($c['name'] . ', ' . bobalicious_address_line()) . '&hl=en&output=embed';
  printf(
    '<div class="relative overflow-hidden bg-lavender-light %s"><iframe src="%s" title="%s" class="absolute inset-0 size-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>',
    esc_attr($class),
    esc_url($src),
    esc_attr(sprintf('Map to %s at %s', $c['name'], bobalicious_address_line()))
  );
}

function bobalicious_tel_url() {
  return 'tel:' . bobalicious_config('phone_tel');
}

/* ---------- Menú (data/menu.json) ---------- */

function bobalicious_menu() {
  static $menu = null;
  if ($menu === null) {
    $file = get_theme_file_path('/data/menu.json');
    $menu = file_exists($file) ? json_decode(file_get_contents($file), true) : array('categories' => array(), 'items' => array());
  }
  return $menu;
}

/** Artículos disponibles, filtrados por categoría o por badge. */
function bobalicious_menu_items($args = array()) {
  $items = array_filter(bobalicious_menu()['items'], function ($item) use ($args) {
    if (empty($item['available'])) {
      return false;
    }
    if (!empty($args['category']) && $item['category'] !== $args['category']) {
      return false;
    }
    if (!empty($args['badge']) && !in_array($args['badge'], $item['badges'], true)) {
      return false;
    }
    return true;
  });
  return array_values($items);
}

/**
 * Badges de un artículo: los de data/menu.json + "Caffeine-free" (BRIEF 4.7) cuando confirmed.caffeine_free = true,
 * solo en smoothies, slushies y lemonades, y nunca si la descripción menciona café o espresso (ej. Cookie Monster Frappé).
 */
function bobalicious_item_badges($item) {
  $badges = $item['badges'];
  $caffeine_free_categories = array('smoothies', 'slushies', 'lemonades');
  if (
    bobalicious_confirmed('caffeine_free')
    && in_array($item['category'], $caffeine_free_categories, true)
    && !preg_match('/coffee|espresso|matcha|tea\b/i', ($item['name'] ?? '') . ' ' . ($item['description'] ?? ''))
  ) {
    $badges[] = 'Caffeine-free';
  }
  return array_unique($badges);
}

/** Artículo por id (data/menu.json), disponible o null. */
function bobalicious_menu_item($id) {
  foreach (bobalicious_menu_items() as $item) {
    if ($item['id'] === $id) {
      return $item;
    }
  }
  return null;
}

/** Categoría por id con sus artículos disponibles, o null si no hay ninguno. */
function bobalicious_menu_section($category_id) {
  foreach (bobalicious_menu()['categories'] as $category) {
    if ($category['id'] === $category_id) {
      $items = bobalicious_menu_items(array('category' => $category_id));
      return $items ? array('category' => $category, 'items' => $items) : null;
    }
  }
  return null;
}

/* ---------- Placeholders (pendientes del brief) ---------- */

/**
 * Deja un <!-- TODO --> para todos y, solo para administradores, una caja visible.
 * El público nunca ve el texto [PENDIENTE]/[CONFIRMAR].
 */
function bobalicious_placeholder($label, $class = '') {
  echo "\n<!-- TODO: " . esc_html($label) . " -->\n";
  if (current_user_can('edit_theme_options')) {
    printf(
      '<div class="rounded-3xl border-2 border-dashed border-sakura bg-white/70 p-4 text-center text-sm font-semibold text-boba %s">%s<br><span class="text-xs font-normal opacity-70">(solo lo ven administradores)</span></div>',
      esc_attr($class),
      esc_html($label)
    );
  }
}

/**
 * <source> que, con esa media query, cambia la imagen por un GIF vacío incrustado: el navegador no descarga nada.
 * Para imágenes que se esconden en móvil (collage del hero). Uso: <picture> + esto + <img>.
 */
function bobalicious_skip_source($media) {
  return sprintf('<source media="%s" srcset="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==">', esc_attr($media));
}

/**
 * Foto pendiente: caja de color (decorativa, sin texto para el público).
 * $skip_media: media query en la que la foto no se descarga (p. ej. '(max-width: 767px)' si está oculta en móvil).
 */
function bobalicious_photo_slot($label, $class = '', $gradient = 'from-lavender to-sakura/70', $stock = '', $loading = 'lazy', $skip_media = '') {
  $open  = $skip_media ? '<picture>' . bobalicious_skip_source($skip_media) : '';
  $close = $skip_media ? '</picture>' : '';
  // Foto real del cliente (inc/photos.php): va primero y no depende del interruptor de stock.
  $real = function_exists('bobalicious_real_photo') ? bobalicious_real_photo($stock) : null;
  if ($real) {
    printf('<!-- Foto real (inc/photos.php). Espacio: %s -->', esc_html($label));
    printf(
      '%s<img src="%s"%s alt="%s" loading="%s"%s decoding="async" class="bg-lavender-light object-cover %s" data-photo="%s">%s',
      $open,
      esc_url($real['src']),
      $real['srcset'] ? sprintf(' srcset="%s" sizes="(min-width: 768px) 480px, 60vw"', esc_attr($real['srcset'])) : '',
      esc_attr($real['alt']),
      $loading === 'eager' ? 'eager' : 'lazy',
      $loading === 'eager' ? ' fetchpriority="high"' : '',
      esc_attr($class),
      esc_attr($stock),
      $close
    );
    return;
  }
  printf('<!-- TODO: [PENDIENTE: foto real] %s -->', esc_html($label));
  // Foto stock provisional (inc/stock.php): ocupa el lugar de la caja mientras llega la foto real.
  $photo = function_exists('bobalicious_stock') ? bobalicious_stock($stock) : null;
  if ($photo) {
    printf(
      '%s<img src="%s" alt="%s" loading="%s"%s decoding="async" class="bg-lavender-light object-cover %s" data-stock="%s">%s',
      $open,
      esc_url($photo['url']),
      esc_attr($photo['alt']),
      $loading === 'eager' ? 'eager' : 'lazy',
      $loading === 'eager' ? ' fetchpriority="high"' : '',
      esc_attr($class),
      esc_attr($stock),
      $close
    );
    return;
  }
  printf(
    '<div class="photo-slot bg-gradient-to-br %s %s" role="presentation">%s</div>',
    esc_attr($gradient),
    esc_attr($class),
    current_user_can('edit_theme_options') ? '<span>' . esc_html($label) . '</span>' : ''
  );
}

/* ---------- Datos para React (window.bobalicious) ---------- */

function bobalicious_js_data() {
  $c = bobalicious_config();
  return array(
    'name'         => $c['name'],
    'legalName'    => $c['legal_name'],
    'tagline'      => $c['tagline'],
    'homeUrl'      => home_url('/'),
    'visitUrl'     => home_url('/visit/'),
    'logo'         => get_theme_file_uri('/assets/img/logo-h.png'),
    'logoWordmark' => get_theme_file_uri('/assets/img/logo-wordmark.png'),
    'bear'         => get_theme_file_uri('/assets/img/bear-only.png'),
    'bears'        => array(
      'walk'  => bobalicious_bear_url('walk'),
      'head'  => bobalicious_bear_url('head'),
      'dance' => bobalicious_bear_url('dance'),
      'wave'  => bobalicious_bear_url('wave'),
      'boba'  => bobalicious_bear_url('boba'),
    ),
    'address'      => bobalicious_address_line(),
    'addressShort' => bobalicious_address_line(false),
    'phone'        => $c['phone_display'],
    'tel'          => bobalicious_tel_url(),
    'mapsUrl'      => bobalicious_maps_url(),
    'hours'        => bobalicious_today_hours_label(),
    'hoursSeasons' => $c['hours'],
    'timezone'     => $c['timezone'],
    'social'       => array_filter($c['social']),
    'spanish'      => bobalicious_confirmed('spanish'),
    'agencyUrl'    => $c['agency_url'],
    'year'         => (int) wp_date('Y'),
    'contact'      => bobalicious_contact_settings(),
    'chatbot'      => bobalicious_chatbot_data(),
    'welcome'      => (bool) bobalicious_config('welcome_modal'),
    'delivery'     => array_filter((array) bobalicious_config('delivery_links')),
    // privacyUrl: solo si la política de privacidad de WordPress está publicada (Ajustes › Privacidad)
    'cookies'      => array_merge(bobalicious_config('cookies'), array('privacyUrl' => get_privacy_policy_url())),
    'links'        => array(
      'orderHeader'  => bobalicious_toast_url('order', 'header'),
      'orderModal'   => bobalicious_toast_url('order', 'order_modal'),
      'orderSticky'  => bobalicious_toast_url('order', 'sticky_mobile'),
      'orderFooter'  => bobalicious_toast_url('order', 'footer'),
      'orderWelcome' => bobalicious_toast_url('order', 'welcome_modal'),
      // Botón "Order Delivery" del modal: despliega las plataformas de 'delivery_links'
      'delivery'     => bobalicious_confirmed('delivery') ? array_filter((array) bobalicious_config('delivery_links')) : array(),
      'giftCards'    => bobalicious_gift_card_url('order_modal'),
      'loyalty'      => bobalicious_rewards_url('order_modal'),
    ),
    // Navbar. Un item con 'children' es dropdown (escritorio: hover/clic; móvil: subitems con sangría).
    // Navbar y footer pasan por bobalicious_published_links(): un link a una página en borrador no se muestra (evita 404).
    'nav' => bobalicious_published_links(array(
      array('label' => 'Menu', 'url' => home_url('/menu/'), 'children' => array(
        // Páginas de producto
        array('label' => 'Boba Tea', 'url' => home_url('/boba-tea/')),
        array('label' => 'Mochi Donuts', 'url' => home_url('/mochi-donuts/')),
        array('label' => 'Coffee', 'url' => home_url('/coffee/')),
        array('label' => 'Smoothies & Slushies', 'url' => home_url('/smoothies-slushies/')),
        array('label' => 'Flavors of the Month', 'url' => home_url('/flavors-of-the-month/')),
      )),
      // Mochi Donuts salió del primer nivel (pedido de 828, dic 2026; BRIEF 4.0 lo ponía aquí): vive en el dropdown de Menu.
      array('label' => 'Visit', 'url' => home_url('/visit/')),
      // La página /rewards/ se llama "Boba Perks" (pedido de 828, dic 2026): navbar, footer, H1 y título. El programa sigue siendo "Bobalicious Rewards".
      array('label' => 'Boba Perks', 'url' => home_url('/rewards/')),
      // Gift Cards salió del navbar y Contact pasó al primer nivel (pedido de 828, dic 2026). Gift Cards sigue en el footer y en Boba Perks.
      array('label' => 'More', 'url' => '', 'children' => array(
        // Páginas de la empresa
        array('label' => 'Our Story', 'url' => home_url('/our-story/')),
        array('label' => 'FAQ', 'url' => home_url('/faq/')),
        array('label' => 'Journal', 'url' => home_url('/journal/')),
      )),
      array('label' => 'Contact', 'url' => home_url('/contact/')), // al final, después de More (pedido de 828)
    )),
    'footerLinks' => bobalicious_published_links(array(
      array('label' => 'Menu', 'url' => home_url('/menu/')),
      array('label' => 'Boba Tea', 'url' => home_url('/boba-tea/')),
      array('label' => 'Mochi Donuts', 'url' => home_url('/mochi-donuts/')),
      array('label' => 'Flavors of the Month', 'url' => home_url('/flavors-of-the-month/')),
      array('label' => 'Plan Your Visit', 'url' => home_url('/visit/')),
      array('label' => 'Boba Perks', 'url' => home_url('/rewards/')),
      array('label' => 'Gift Cards', 'url' => home_url('/rewards/#gift-cards')),
      array('label' => 'Our Story', 'url' => home_url('/our-story/')),
      array('label' => 'FAQ', 'url' => home_url('/faq/')),
      array('label' => 'Journal', 'url' => home_url('/journal/')),
      array('label' => 'Contact', 'url' => home_url('/contact/')),
    )),
    // Solo páginas publicadas: mientras Privacy/Terms sean borrador no se enlazan (evita links a 404).
    'legalLinks' => bobalicious_legal_links(),
  );
}

/* ---------- Formulario de contacto (React: src/components/ContactForm.js) ---------- */

/** Ajustes del formulario para window.bobalicious.contact. Las claves de EmailJS y reCAPTCHA son públicas por diseño. */
function bobalicious_contact_settings() {
  $c        = bobalicious_config('contact');
  $thanks   = get_page_by_path('thank-you');
  return array(
    'publicKey'    => $c['emailjs_public_key'],
    'serviceId'    => $c['emailjs_service'],
    'templateId'   => $c['emailjs_template'],
    'autoReplyId'  => $c['emailjs_autoreply'],
    'recaptchaKey' => $c['recaptcha_site_key'],
    'ready'        => $c['emailjs_public_key'] && $c['emailjs_service'] && $c['emailjs_template'],
    'thankYouUrl'  => ($thanks && 'publish' === $thanks->post_status) ? get_permalink($thanks) : '',
    'orderUrl'     => bobalicious_toast_url('order', 'contact_autoreply'),
  );
}

/* ---------- Chatbot (React: src/components/Chatbot.js; guion en BRIEF 5.1) ---------- */

/** "One is $4.50, or get a 3, 4, 6 or 8 pack." armado desde menu.json (chatbot y FAQ) para que no se desfase del menú. */
function bobalicious_donut_price_line() {
  $single = null;
  $packs  = array();
  foreach (bobalicious_menu_items(array('category' => 'mochi-donuts')) as $item) {
    if (preg_match('/\((\d+) pack\)/', $item['name'], $m)) {
      if ('1' === $m[1]) {
        $single = $item['price'];
      } else {
        $packs[] = $m[1];
      }
    }
  }
  $donut_line = '';
  if ($single && $packs) {
    $last       = array_pop($packs);
    $list       = $packs ? implode(', ', $packs) . ' or ' . $last : $last;
    $donut_line = sprintf('One is %s, or get a %s pack.', $single, $list);
  }

  return $donut_line;
}

/**
 * Datos que el guion necesita y que viven en otra fuente: precios de donas (data/menu.json) y links con UTM.
 * Devuelve null si el chatbot está apagado en inc/config.php.
 */
function bobalicious_chatbot_data() {
  if (!bobalicious_config('chatbot')) {
    return null;
  }
  $donut_line = bobalicious_donut_price_line();

  return array(
    'order'       => bobalicious_toast_url('order', 'chatbot'),
    'orderDonuts' => bobalicious_toast_url('order', 'chatbot_donuts'),
    'menuUrl'     => home_url('/menu/'),
    'donutPrices' => $donut_line,
    'icon'        => get_theme_file_uri('/assets/img/icon.png'),
  );
}

/* ---------- Links de navegación: solo a páginas publicadas ---------- */

/**
 * Quita de una lista de links (navbar, footer) los que apuntan a una página de WordPress que no está publicada
 * (borrador, privada, papelera): así Journal u Our Story aparecen solos cuando se publican, y nadie llega a un 404.
 * Revisa también los 'children' de los dropdowns; un dropdown sin url y sin hijos se quita.
 */
function bobalicious_published_links($links) {
  $out = array();
  foreach ($links as $link) {
    if (!empty($link['children'])) {
      $link['children'] = bobalicious_published_links($link['children']);
      if (!$link['children'] && empty($link['url'])) {
        continue;
      }
    }
    if (!empty($link['url'])) {
      $home = untrailingslashit(home_url());
      $path = trim((string) parse_url($link['url'], PHP_URL_PATH), '/');
      if (0 === strpos($link['url'], $home) && '' !== $path) {
        $page = get_page_by_path($path);
        if ($page && 'publish' !== $page->post_status) {
          continue;
        }
      }
    }
    $out[] = $link;
  }
  return $out;
}

/* ---------- Páginas legales (BRIEF 5.8 y 5.9) ---------- */

function bobalicious_legal_links() {
  $links = array();
  foreach (array('privacy-policy' => 'Privacy Policy', 'terms' => 'Terms and Conditions') as $slug => $label) {
    $page = get_page_by_path($slug);
    if ($page && 'publish' === $page->post_status) {
      $links[] = array('label' => $label, 'url' => get_permalink($page));
    }
  }
  return $links;
}

/* ---------- Oso mascota: poses de apoyo (assets/img/bear/, originales en Medios › Personaje-01…08) ---------- */

/**
 * pose => array(archivo, ancho, alto). BRIEF 8: nunca más de un oso por pantalla.
 * 'brand' es el oso del imagotipo (hero del Home).
 */
function bobalicious_bear_poses() {
  return array(
    'brand'      => array('bear-only.png', 543, 560),
    'peek-side'  => array('bear/peek-side.png', 520, 681),  // 01 asomado por un lado (404)
    'peek-ledge' => array('bear/peek-ledge.png', 560, 480), // 02 asomado sobre un borde (Visit, FAQ)
    'walk'       => array('bear/walk.png', 520, 727),       // 03 caminando con boba (pedir)
    'heart'      => array('bear/heart.png', 560, 726),      // 04 corazón (Rewards & Gift Cards)
    'wave'       => array('bear/wave.png', 520, 566),       // 05 saludando (Contact)
    'dance'      => array('bear/dance.png', 520, 695),      // 06 bailando (Thank You, éxito)
    'head'       => array('bear/head.png', 240, 181),       // 07 cabeza (avatar del chatbot)
    'boba'       => array('bear/boba.png', 520, 530),       // 08 con boba (Sweet Souvenirs)
  );
}

function bobalicious_bear_url($pose) {
  $poses = bobalicious_bear_poses();
  return get_theme_file_uri('/assets/img/' . ($poses[$pose] ?? $poses['brand'])[0]);
}

/** <img> decorativo del oso con su ancho/alto reales (evita saltos de layout). */
function bobalicious_bear($pose, $class = '', $lazy = true) {
  $poses = bobalicious_bear_poses();
  [$file, $w, $h] = $poses[$pose] ?? $poses['brand'];
  printf(
    '<img src="%s" alt="" width="%d" height="%d"%s class="%s">',
    esc_url(get_theme_file_uri('/assets/img/' . $file)),
    $w,
    $h,
    $lazy ? ' loading="lazy"' : '',
    esc_attr($class)
  );
}

/**
 * Flechas de un carrusel de tarjetas (src/lib/carousel.js). $id = id del contenedor que se desplaza.
 * Solo en tablet/escritorio; el JS las esconde si todo cabe y desactiva la que llegó al final.
 */
/** Íconos de redes en PHP (mismos trazos que src/components/Icons.js). */
function bobalicious_social_icon($key, $size = 20) {
  $paths = array(
    'facebook' => 'M14 8.5V6.8c0-.8.2-1.3 1.4-1.3H17V2.3c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.4-4 4.1v2.2H8v3.2h2.6V22H14v-10.3h2.6l.4-3.2H14Z',
    'google'   => 'M12.48 10.92v3.28h7.84c-.24 1.84-.853 3.187-1.787 4.133-1.147 1.147-2.933 2.4-6.053 2.4-4.827 0-8.6-3.893-8.6-8.72s3.773-8.72 8.6-8.72c2.6 0 4.507 1.027 5.907 2.347l2.307-2.307C18.747 1.44 16.133 0 12.48 0 5.867 0 .307 5.387.307 12s5.56 12 12.173 12c3.573 0 6.267-1.173 8.373-3.36 2.16-2.16 2.84-5.213 2.84-7.667 0-.76-.053-1.467-.173-2.053H12.48z',
    'tiktok'   => 'M16.6 2h-3.3v13.3a2.9 2.9 0 1 1-2-2.8V9.1a6.2 6.2 0 1 0 5.3 6.2V8.6a7.6 7.6 0 0 0 4.4 1.4V6.7a4.4 4.4 0 0 1-4.4-4.7Z',
  );
  if ($key === 'instagram') {
    return sprintf('<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6" fill="currentColor"/></svg>', $size);
  }
  return empty($paths[$key]) ? '' : sprintf('<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="%2$s"/></svg>', $size, $paths[$key]);
}

/** Lista de redes configuradas (inc/config.php → social) como botones redondos. */
function bobalicious_social_links($class = '', $location = '') {
  $labels = array('facebook' => 'Facebook', 'google' => 'Google', 'instagram' => 'Instagram', 'tiktok' => 'TikTok');
  $social = array_filter((array) bobalicious_config('social'));
  if (!$social) {
    return;
  }
  echo '<ul class="flex gap-3 ' . esc_attr($class) . '">';
  foreach ($social as $key => $url) {
    printf(
      '<li><a href="%s" target="_blank" rel="noopener" aria-label="%s" data-location="%s" class="flex size-11 items-center justify-center rounded-full bg-white/15 text-white transition-colors hover:bg-sakura hover:text-tapioca">%s</a></li>',
      esc_url($url),
      esc_attr('Bobalicious on ' . ($labels[$key] ?? ucfirst($key))),
      esc_attr($location . '_' . $key),
      bobalicious_social_icon($key)
    );
  }
  echo '</ul>';
}

function bobalicious_carousel_arrows($id, $label, $class = '') {
  $chevron = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="%s"/></svg>';
  $btn     = '<button type="button" class="carousel-btn" data-carousel-%1$s aria-controls="%2$s" aria-label="%3$s">%4$s</button>';
  printf(
    '<div class="carousel-arrows hidden gap-2.5 md:flex %s" data-carousel-arrows="%s" hidden>%s%s</div>',
    esc_attr($class),
    esc_attr($id),
    sprintf($btn, 'prev', esc_attr($id), esc_attr('Previous ' . $label), sprintf($chevron, 'M15 5l-7 7 7 7')),
    sprintf($btn, 'next', esc_attr($id), esc_attr('Next ' . $label), sprintf($chevron, 'M9 5l7 7-7 7'))
  );
}
