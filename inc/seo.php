<?php
/**
 * SEO del tema: meta title/description por página (BRIEF 4.x), Open Graph y JSON-LD (BRIEF 10).
 * Si después se instala un plugin de SEO, quitar este archivo para no duplicar etiquetas.
 */

function bobalicious_seo_map() {
  return array(
    'home' => array(
      'title'       => 'Bobalicious | Boba Tea & Mochi Donuts in Wisconsin Dells',
      'description' => 'Boba, mochi donuts and lattes on Broadway in Wisconsin Dells. Order ahead for pickup or plan your visit to 221 Broadway. Sip, smile, repeat.',
      'og_description' => 'Boba made your way, right on Broadway in Wisconsin Dells.',
    ),
    'menu' => array(
      'title'       => 'Menu | Boba Tea, Smoothies, Coffee & Mochi Donuts | Bobalicious',
      'description' => 'See the full Bobalicious menu: fruit teas, milk teas, lemonades, smoothies, slushies, coffee and mochi donuts. Order any drink for pickup on Broadway in Wisconsin Dells.',
    ),
    'boba-tea' => array(
      'title'       => 'Boba Tea in Wisconsin Dells | Bubble Tea on Broadway | Bobalicious',
      'description' => 'Looking for boba tea in Wisconsin Dells? Bobalicious makes fruit teas, milk teas and specialty teas your way on Broadway. Order ahead for pickup.',
    ),
    'mochi-donuts' => array(
      'title'       => 'Mochi Donuts in Wisconsin Dells | Bobalicious on Broadway',
      'description' => 'Japanese-style mochi donuts, crispy outside and chewy inside, on Broadway in Wisconsin Dells. Grab one with your boba or a box for the crew.',
    ),
    'flavors-of-the-month' => array(
      'title'       => 'Seasonal Boba & Drinks of the Month | Bobalicious Wisconsin Dells',
      'description' => 'Limited-run drinks at Bobalicious, made for this season only. See what\'s new this month on Broadway in Wisconsin Dells.',
    ),
    'coffee' => array(
      'title'       => 'Coffee in Wisconsin Dells | Iced & Hot Lattes on Broadway | Bobalicious',
      'description' => 'Iced lattes, mochas, Americanos and hot coffee on Broadway in Wisconsin Dells. Order ahead for pickup at Bobalicious.',
    ),
    'smoothies-slushies' => array(
      'title'       => 'Smoothies & Slushies in Wisconsin Dells | Bobalicious',
      'description' => 'Fruit smoothies, slushies and the Mangonada Slushie with chamoy and Tajín. A cool stop for the whole family on Broadway in Wisconsin Dells.',
    ),
    'visit' => array(
      'title'       => 'Visit Bobalicious | 221 Broadway, Wisconsin Dells, WI',
      'description' => 'Plan your stop at Bobalicious, 221 Broadway in downtown Wisconsin Dells. Hours, directions, parking tips and the best time to skip the line.',
    ),
    'rewards' => array(
      'title'       => 'Rewards & Gift Cards | Bobalicious Wisconsin Dells',
      'description' => 'Join Bobalicious Rewards to earn toward free drinks, and send a gift card that works in the shop and online.',
    ),
    // TODO: el brief no define meta de /faq/; este es provisional (solo hechos confirmados). Que 828 lo apruebe.
    'faq' => array(
      'title'       => 'FAQ | Bobalicious Boba & Mochi Donuts in Wisconsin Dells',
      'description' => 'Answers about ordering ahead, boba, mochi donuts and gift cards at Bobalicious, 221 Broadway in Wisconsin Dells.',
    ),
    // TODO: el brief no define meta de /journal/; provisional. Que 828 lo apruebe.
    'journal' => array(
      'title'       => 'Journal | Bobalicious Wisconsin Dells',
      'description' => 'Guides from Bobalicious on Broadway: boba for first-timers, mochi donuts and planning a sweet stop in downtown Wisconsin Dells.',
    ),
    'our-story' => array(
      'title' => 'Our Story | Bobalicious, Family-Owned on Broadway in Wisconsin Dells',
    ),
    // TODO: el brief no define meta de /contact/ ni /thank-you/; provisional. Que 828 lo apruebe.
    'contact' => array(
      'title'       => 'Contact | Bobalicious Wisconsin Dells',
      'description' => 'Questions, group orders or press? Send us a note and we\'ll get back to you. For orders, the fastest way is online.',
    ),
    'thank-you' => array(
      'title' => 'Thank You | Bobalicious Wisconsin Dells',
    ),
  );
}

/** Clave SEO de la vista actual: 'home' o el slug de la página. */
function bobalicious_seo_key() {
  if (is_front_page()) {
    return 'home';
  }
  if (is_page()) {
    return get_post_field('post_name', get_queried_object_id());
  }
  return null;
}

function bobalicious_seo_current() {
  // Artículos del Journal: título del post y extracto como meta description (BRIEF 5.10 da ambos)
  if (is_singular('post')) {
    return array(
      'title'       => get_the_title(get_queried_object_id()),
      'description' => get_the_excerpt(get_queried_object_id()),
      'type'        => 'article',
    );
  }

  $key = bobalicious_seo_key();
  $map = bobalicious_seo_map();
  $seo = ($key && isset($map[$key])) ? $map[$key] : array();

  // Flavors of the Month: "Updated [Month Year]" en el meta, desde data/menu.json (BRIEF 4.5)
  if ($key === 'flavors-of-the-month' && !empty(bobalicious_menu()['flavors_updated'])) {
    $seo['description'] .= ' Updated ' . bobalicious_menu()['flavors_updated'] . '.';
  }
  return $seo;
}

add_filter('pre_get_document_title', function ($title) {
  $seo = bobalicious_seo_current();
  return $seo['title'] ?? $title;
});

add_action('wp_head', function () {
  $seo = bobalicious_seo_current();
  if (!$seo) {
    return;
  }
  $title = $seo['title'];
  $desc  = $seo['description'] ?? '';
  $url   = is_front_page() ? home_url('/') : get_permalink(get_queried_object_id());

  if ($desc) {
    printf("<meta name=\"description\" content=\"%s\">\n", esc_attr($desc));
  }
  printf("<meta property=\"og:type\" content=\"%s\">\n", esc_attr($seo['type'] ?? 'website'));
  printf("<meta property=\"og:site_name\" content=\"Bobalicious\">\n");
  printf("<meta property=\"og:title\" content=\"%s\">\n", esc_attr($title));
  printf("<meta property=\"og:url\" content=\"%s\">\n", esc_url($url));
  if (!empty($seo['og_description']) || $desc) {
    printf("<meta property=\"og:description\" content=\"%s\">\n", esc_attr($seo['og_description'] ?? $desc));
  }
  // TODO: [PENDIENTE: og:image 1200×630, foto del combo con logo (BRIEF 5.6)]
  echo "<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
}, 1);

/* ---------- JSON-LD ---------- */

function bobalicious_print_jsonld($data) {
  printf(
    "<script type=\"application/ld+json\">%s</script>\n",
    wp_json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
  );
}

function bobalicious_local_business_schema() {
  $c = bobalicious_config();
  $a = $c['address'];

  $schema = array(
    '@context'   => 'https://schema.org',
    '@type'      => 'CafeOrCoffeeShop',
    'name'       => $c['name'],
    'legalName'  => $c['legal_name'],
    'url'        => home_url('/'),
    'telephone'  => '+1-608-404-3880',
    'logo'       => get_theme_file_uri('/assets/img/logo-stack.png'),
    'servesCuisine' => array('Bubble Tea', 'Coffee', 'Mochi Donuts', 'Smoothies'),
    'priceRange' => '$',
    'address'    => array(
      '@type'           => 'PostalAddress',
      'streetAddress'   => $a['street'],
      'addressLocality' => $a['city'],
      'addressRegion'   => $a['region'],
      'postalCode'      => $a['zip'],
      'addressCountry'  => $a['country'],
    ),
    'hasMenu'             => home_url('/menu/'),
    'acceptsReservations' => 'False',
    'potentialAction'     => array(
      '@type'          => 'OrderAction',
      'target'         => $c['toast']['order'],
      'deliveryMethod' => array('http://purl.org/goodrelations/v1#DeliveryModePickUp'),
    ),
    'sameAs' => array_values(array_filter($c['social'])),
  );

  // TODO: [PENDIENTE: foto de fachada] para "image"; [PENDIENTE] geo.
  if (bobalicious_has_hours()) {
    $schema['openingHoursSpecification'] = bobalicious_opening_hours_schema();
  }
  if (!empty($c['geo'])) {
    $schema['geo'] = array('@type' => 'GeoCoordinates', 'latitude' => $c['geo']['lat'], 'longitude' => $c['geo']['lng']);
  }
  return $schema;
}

/** FAQPage a partir de pares pregunta/respuesta ya filtrados (sin pendientes). */
function bobalicious_faq_schema($faqs) {
  return array(
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(function ($faq) {
      return array(
        '@type'          => 'Question',
        'name'           => $faq['q'],
        'acceptedAnswer' => array('@type' => 'Answer', 'text' => $faq['a']),
      );
    }, $faqs),
  );
}

add_action('wp_head', function () {
  if (in_array(bobalicious_seo_key(), array('home', 'visit'), true)) {
    bobalicious_print_jsonld(bobalicious_local_business_schema());
  }
});


/* Favicon del oso (assets/img/icon-bear.png, cabeza del oso en cuadro 192 px) en el sitio, el admin y el login, si no hay "Site Icon" en el Personalizador. */
function bobalicious_favicon() {
  if (!has_site_icon()) {
    printf("<link rel=\"icon\" type=\"image/png\" href=\"%s\">\n", esc_url(get_theme_file_uri('/assets/img/icon-bear.png')));
  }
}
add_action('wp_head', 'bobalicious_favicon');
add_action('admin_head', 'bobalicious_favicon');
add_action('login_head', 'bobalicious_favicon');

/* BlogPosting para los artículos del Journal (E-E-A-T: autor y fechas) */
add_action('wp_head', function () {
  if (!is_singular('post')) {
    return;
  }
  $id     = get_queried_object_id();
  $schema = array(
    '@context'      => 'https://schema.org',
    '@type'         => 'BlogPosting',
    'headline'      => get_the_title($id),
    'description'   => get_the_excerpt($id),
    'url'           => get_permalink($id),
    'datePublished' => get_the_date('c', $id),
    'dateModified'  => get_the_modified_date('c', $id),
    'author'        => array('@type' => 'Person', 'name' => get_the_author_meta('display_name', get_post_field('post_author', $id))),
    'publisher'     => array(
      '@type' => 'Organization',
      'name'  => 'Bobalicious',
      'logo'  => array('@type' => 'ImageObject', 'url' => get_theme_file_uri('/assets/img/logo-stack.png')),
    ),
  );
  if (has_post_thumbnail($id)) {
    $schema['image'] = get_the_post_thumbnail_url($id, 'large');
  }
  bobalicious_print_jsonld($schema);
});

/* Thank You: noindex y fuera del sitemap (BRIEF 3 y 11). */
add_filter('wp_robots', function ($robots) {
  if (is_page('thank-you')) {
    $robots['noindex']  = true;
    $robots['follow']   = true;
    unset($robots['max-image-preview']);
  }
  return $robots;
});

add_filter('wp_sitemaps_posts_query_args', function ($args, $post_type) {
  if ('page' === $post_type) {
    $thanks = get_page_by_path('thank-you');
    if ($thanks) {
      $args['post__not_in'] = array_merge($args['post__not_in'] ?? array(), array($thanks->ID));
    }
  }
  return $args;
}, 10, 2);
