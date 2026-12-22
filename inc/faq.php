<?php
/**
 * FAQ (BRIEF 4.10). Fuente única para /faq/, el bloque del Home y el schema FAQPage.
 * 'requires' = bandera de bobalicious_config('confirmed') que debe estar en true.
 * 'pending'  = no hay respuesta real todavía: no se muestra.
 * 'extra'    = frase que se agrega solo si su bandera está confirmada.
 * 'a' puede ser una función: la respuesta se arma con data/menu.json o inc/config.php (si devuelve '', no se muestra).
 *
 * TODO: [CONFIRMAR] Las preguntas marcadas "Nueva (dic 2026)" no están en el BRIEF: se agregaron a pedido de 828.
 * Usan solo datos de menu.json/config y frases ya aprobadas en otras secciones. Que 828 las apruebe.
 */

function bobalicious_faqs_all() {
  return array(
    array(
      'q' => 'Can I order ahead?',
      'a' => 'Yes. Order online for pickup and skip the line at 221 Broadway. Tap "Order Ahead" anywhere on this site.',
    ),
    array(
      'q' => 'What is boba?',
      'a' => 'Boba are chewy tapioca pearls served in tea, usually through a wide straw. We also have popping boba, which are little juice-filled spheres that burst when you bite them.',
    ),
    array(
      'q'     => 'Is boba tea caffeinated?',
      'a'     => 'Most teas have some caffeine, and so do our coffees and matcha drinks.',
      'extra' => array('flag' => 'caffeine_free', 'text' => 'Our smoothies, slushies and lemonades are caffeine-free.'),
    ),
    array(
      'q' => 'What are mochi donuts?',
      'a' => 'Japanese-style donuts made with rice flour. They\'re crispy outside and soft and chewy inside.',
    ),
    // Nueva (dic 2026): mismas frases de "What is boba?". También va en /boba-tea/ (BRIEF 4.3).
    array(
      'q' => 'What\'s the difference between boba and popping boba?',
      'a' => 'Boba are chewy tapioca pearls. Popping boba are little juice-filled spheres that burst when you bite them.',
    ),
    // Nueva (dic 2026): intro aprobada de /flavors-of-the-month/ (BRIEF 4.5).
    array(
      'q' => 'What are the Flavors of the Month?',
      'a' => 'New drinks, for a short time only. When they\'re gone, they\'re gone, so if you see one you like, don\'t wait for your next trip.',
    ),
    // Nueva (dic 2026): categorías con artículos disponibles en data/menu.json.
    array(
      'q' => 'What else is on the menu besides boba?',
      'a' => 'bobalicious_faq_menu_answer',
    ),
    // Nueva (dic 2026): tamaños de data/menu.json (Iced Coffee 24 oz, Hot Coffee 16 oz).
    array(
      'q' => 'How big are the coffees?',
      'a' => 'bobalicious_faq_coffee_answer',
    ),
    // Nueva (dic 2026): precios de data/menu.json (misma frase que el chatbot).
    array(
      'q' => 'How much are the mochi donuts?',
      'a' => 'bobalicious_donut_price_line',
    ),
    // Nueva (dic 2026): copy aprobado de la banda del combo en /boba-tea/ (BRIEF 4.3).
    array(
      'q' => 'Can I add a mochi donut to my drink?',
      'a' => 'Yes. Every boba goes better with a mochi donut. Add one at checkout.',
    ),
    array(
      'q'        => 'Can I change the sweetness or ice?',
      'a'        => 'Yes. Pick your sweetness and ice level when you order, in the shop or online.',
      'requires' => 'customization',
    ),
    array('q' => 'Do you have dairy-free options?', 'pending' => 'PENDIENTE: respuesta real'),
    // TODO: [CONFIRMAR] respuesta redactada por nosotros (BRIEF no la trae): aprobación de 828
    array('q' => 'Do you deliver?', 'a' => 'bobalicious_faq_delivery_answer'),
    // Nueva (dic 2026): dirección de inc/config.php + "Right in downtown Wisconsin Dells." (BRIEF, Home).
    array(
      'q' => 'Where are you located?',
      'a' => 'bobalicious_faq_location_answer',
    ),
    // Nueva (dic 2026): copy aprobado del bloque Rewards del Home (BRIEF 4.1).
    array(
      'q' => 'Do you have a rewards program?',
      'a' => 'Yes. Join Bobalicious Rewards and earn toward free drinks every time you order.',
    ),
    array(
      'q' => 'Do you have gift cards?',
      'a' => 'Yes. Buy them online and use them in the shop or for online orders.',
    ),
    array(
      'q'        => 'Is there a fee for credit cards?',
      'a'        => 'A 3% fee applies to credit card payments to help cover processing costs.',
      'requires' => 'card_fee',
    ),
    array('q' => 'Are you open in winter?', 'pending' => 'PENDIENTE: horario de invierno'),
    array(
      'q'        => 'Do you take large group orders?',
      'a'        => 'Yes. Call us at (608) 404-3880 or order ahead online.',
      'requires' => 'large_groups',
    ),

    /* ---------- Por página (dic 2026): solo en su subpágina, no en /faq/ ('faq_page' => false) ----------
     * Respuestas con copy ya aprobado de esa misma página o con datos de menu.json/config. */

    // /menu/ — intro y pie del menú (BRIEF 4.2)
    array('q' => 'Can I order anything on the menu ahead?', 'a' => 'Yes. Every drink can be ordered ahead for pickup. Tap any item to add it to your order.', 'faq_page' => false),
    array('q' => 'Are the prices on this page final?', 'a' => 'bobalicious_faq_prices_answer', 'faq_page' => false),

    // /boba-tea/ — bloque "Fruit tea or milk tea?" (BRIEF 4.3)
    array('q' => 'What\'s the difference between fruit tea and milk tea?', 'a' => 'Fruit teas are light, bright and refreshing. Milk teas are creamy and rich.', 'faq_page' => false),
    array('q' => 'What should I order for my first boba?', 'a' => 'Start with a fruit tea if it\'s hot out or if it\'s your first boba. Try Lychee Rose or Passion Fruit.', 'faq_page' => false),

    // /mochi-donuts/ — bloque "What is a mochi donut?" (BRIEF 4.4, pendiente de confirmar la receta)
    array('q' => 'Why are mochi donuts so chewy?', 'a' => 'A mochi donut is made with rice flour, which gives it a light, crisp outside and a soft, springy chew inside.', 'requires' => 'donut_recipe', 'faq_page' => false),
    array('q' => 'Can I get a box for a group?', 'a' => 'bobalicious_faq_donut_packs_answer', 'faq_page' => false),

    // /coffee/ (BRIEF 4.6)
    array('q' => 'What coffee drinks do you have?', 'a' => 'bobalicious_faq_coffee_list_answer', 'faq_page' => false),
    array('q' => 'Is there a seasonal coffee?', 'a' => 'bobalicious_faq_seasonal_coffee_answer', 'faq_page' => false),
    array('q' => 'Can I add boba to my coffee?', 'a' => 'Yes. Add boba to any coffee for a little extra fun.', 'requires' => 'coffee_boba', 'faq_page' => false),

    // /smoothies-slushies/ (BRIEF 4.7) — descripciones de menu.json
    array('q' => 'What\'s the difference between a smoothie and a slushie?', 'a' => 'Smoothies are creamy and frosty. Slushies are icy, fruity and made for hot days on Broadway.', 'faq_page' => false),
    array('q' => 'What flavors do the smoothies and slushies come in?', 'a' => 'bobalicious_faq_frozen_flavors_answer', 'faq_page' => false),
    array('q' => 'Is the Mangonada Slushie spicy?', 'a' => 'Only as spicy as you like. It\'s mango slush swirled with tangy chamoy, with Tajín on the side.', 'faq_page' => false),
    array('q' => 'Are smoothies and slushies caffeine-free?', 'a' => 'Yes, except the Cookie Monster Frappé, which is swirled with coffee.', 'requires' => 'caffeine_free', 'faq_page' => false),

    // /flavors-of-the-month/ (BRIEF 4.5) — sabores de menu.json
    array('q' => 'What are this month\'s flavors?', 'a' => 'bobalicious_faq_current_flavors_answer', 'faq_page' => false),
    array('q' => 'Can I order a Flavor of the Month ahead?', 'a' => 'Yes. Every drink can be ordered ahead for pickup.', 'faq_page' => false),

    // /visit/ (BRIEF 4.8)
    array('q' => 'What are your hours?', 'a' => 'Hours change with the season. Check this page or our Google listing before you visit.', 'faq_page' => false),
    array('q' => 'Can I skip the line?', 'a' => 'Yes. Busy summer afternoon? Order ahead and pick up at the counter.', 'faq_page' => false),
    array('q' => 'How can I reach you?', 'a' => 'bobalicious_faq_phone_answer', 'faq_page' => false),
    array('q' => 'Is there a photo wall?', 'a' => 'Yes. Our photo wall is made for sharing.', 'requires' => 'photo_wall', 'faq_page' => false),

    // /rewards/ (BRIEF 4.9)
    array('q' => 'How do I earn rewards?', 'a' => 'Earn toward rewards every time you order, in the shop or online. Sign up once, then just give your phone number at the counter.', 'faq_page' => false),
    array('q' => 'Can I send a gift card by text or email?', 'a' => 'Yes. Buy one online and send it by text or email.', 'requires' => 'egift', 'faq_page' => false),
    array('q' => 'Are rewards and gift cards secure?', 'a' => 'Yes. Rewards and gift cards are managed securely through Toast.', 'faq_page' => false),

    // /contact/ (BRIEF 4.12) — intro aprobada de la página
    array('q' => 'What\'s the fastest way to order?', 'a' => 'For orders, the fastest way is online. Order ahead for pickup and skip the line at 221 Broadway.', 'faq_page' => false),
    array('q' => 'What can I contact you about?', 'a' => 'Questions, group orders or press. Send us a note and we\'ll get back to you.', 'faq_page' => false),
    array('q' => 'Do you have an email address?', 'a' => 'bobalicious_faq_email_answer', 'faq_page' => false),

    // /our-story/ (BRIEF 4.11) — H1 y frase de cierre aprobados
    array('q' => 'Is Bobalicious a chain?', 'a' => 'No. Not a chain. Just us, on Broadway.', 'faq_page' => false),
    array('q' => 'Who owns Bobalicious?', 'pending' => 'PENDIENTE: historia de los dueños (BRIEF, Our Story)', 'faq_page' => false),
    array('q' => 'When did you open on Broadway?', 'pending' => 'PENDIENTE: año de apertura (no inventar años)', 'faq_page' => false),
  );
}

/**
 * Preguntas publicables. $limit para el Home (las 4 primeras del brief);
 * $questions para escoger preguntas exactas (FAQ de cada página).
 * Devuelve también los TODO de las que se omitieron.
 */
function bobalicious_faqs($limit = null, $questions = null) {
  $all = bobalicious_faqs_all();
  if ($questions) {
    $by_q   = array_column($all, null, 'q');
    $source = array_values(array_filter(array_map(fn($q) => $by_q[$q] ?? null, $questions)));
  } else {
    $source = array_filter($all, fn($faq) => ($faq['faq_page'] ?? true));
    $source = $limit ? array_slice($source, 0, $limit) : $source;
  }
  $out = array('items' => array(), 'todos' => array());

  foreach ($source as $faq) {
    if (!empty($faq['pending'])) {
      $out['todos'][] = $faq['q'] . ' [' . $faq['pending'] . ']';
      continue;
    }
    if (!empty($faq['requires']) && !bobalicious_confirmed($faq['requires'])) {
      $out['todos'][] = $faq['q'] . ' [CONFIRMAR: ' . $faq['requires'] . ']';
      continue;
    }
    $answer = (is_string($faq['a']) && function_exists($faq['a'])) ? (string) call_user_func($faq['a']) : $faq['a'];
    if ('' === $answer) {
      $out['todos'][] = $faq['q'] . ' [sin datos en menu.json/config]';
      continue;
    }
    if (!empty($faq['extra'])) {
      if (bobalicious_confirmed($faq['extra']['flag'])) {
        $answer .= ' ' . $faq['extra']['text'];
      } else {
        $out['todos'][] = $faq['q'] . ' — falta frase [CONFIRMAR: ' . $faq['extra']['flag'] . ']';
      }
    }
    $out['items'][] = array('q' => $faq['q'], 'a' => $answer);
  }
  return $out;
}

/* ---------- Respuestas armadas con datos (data/menu.json, inc/config.php) ---------- */

/** "Besides boba tea, we have lemonades, smoothies, … and bottled drinks." Solo categorías con algo disponible. */
function bobalicious_faq_menu_answer() {
  $skip  = array('flavors-of-the-month', 'specialty-teas', 'milk-teas', 'fruit-teas');
  $names = array();
  foreach (bobalicious_menu()['categories'] as $category) {
    if (!in_array($category['id'], $skip, true) && bobalicious_menu_items(array('category' => $category['id']))) {
      $names[] = strtolower($category['name']);
    }
  }
  if (count($names) < 2) {
    return '';
  }
  $last = array_pop($names);
  return sprintf('Besides boba tea, we have %s and %s. See the full menu for everything.', implode(', ', $names), $last);
}

/** "Iced coffees are 24 oz and hot coffees are 16 oz." desde el campo size de cada categoría. */
function bobalicious_faq_coffee_answer() {
  $sizes = array_column(bobalicious_menu()['categories'], 'size', 'id');
  if (empty($sizes['iced-coffee']) || empty($sizes['hot-coffee'])) {
    return '';
  }
  return sprintf('Iced coffees are %s and hot coffees are %s.', $sizes['iced-coffee'], $sizes['hot-coffee']);
}

/** "We're at 221 Broadway, right in downtown Wisconsin Dells." */
function bobalicious_faq_location_answer() {
  $a = bobalicious_config('address');
  if (empty($a['street']) || empty($a['city'])) {
    return '';
  }
  return sprintf('We\'re at %s, right in downtown %s.', $a['street'], $a['city']);
}

/** "Prices shown as of December 9, 2026. Final price and availability are confirmed when you order on Toast." (pie de /menu/) */
function bobalicious_faq_prices_answer() {
  $date = bobalicious_menu()['price_date'] ?? '';
  return $date ? sprintf('Prices shown as of %s. Final price and availability are confirmed when you order on Toast.', $date) : '';
}

/** "Yes. Mochi donuts come in 3, 4, 6 and 8 packs for the whole crew." (línea aprobada del Home, BRIEF 4.1) */
function bobalicious_faq_donut_packs_answer() {
  $packs = array();
  foreach (bobalicious_menu_items(array('category' => 'mochi-donuts')) as $item) {
    if (preg_match('/\((\d+) pack\)/', $item['name'], $m) && '1' !== $m[1]) {
      $packs[] = $m[1];
    }
  }
  if (!$packs) {
    return '';
  }
  $last = array_pop($packs);
  return sprintf('Yes. Mochi donuts come in %s packs for the whole crew.', $packs ? implode(', ', $packs) . ' and ' . $last : $last);
}

/** Lista de cafés de menu.json: los que hay fríos y calientes ("Iced or hot: mochas, lattes…"), más los que solo hay calientes. */
function bobalicious_faq_coffee_list_answer() {
  $names = function ($category) {
    $out = array();
    foreach (bobalicious_menu_items(array('category' => $category)) as $item) {
      $out[trim(preg_replace('/^(Iced|Hot)\s+/i', '', $item['name']))] = $item['name'];
    }
    return $out;
  };
  $iced = $names('iced-coffee');
  $hot  = $names('hot-coffee');
  $both = array_keys(array_intersect_key($iced, $hot));
  if (count($both) < 2) {
    return '';
  }
  // "Vanilla Latte" → "vanilla lattes"; "Americano" conserva mayúscula
  $words = array_map(fn($n) => str_replace('americano', 'Americano', strtolower($n)) . 's', $both);
  $last  = array_pop($words);
  $answer = sprintf('Iced or hot: %s and %s.', implode(', ', $words), $last);
  $hot_only = array_map('strtolower', array_values(array_diff_key($hot, $iced)));
  if ($hot_only) {
    $answer .= sprintf(' We also have %s.', implode(' and ', $hot_only));
  }
  return $answer;
}

/** Café de temporada: sabor del mes que menciona espresso o café (hoy Cloud 9 Mocha), con su descripción de menu.json. */
function bobalicious_faq_seasonal_coffee_answer() {
  foreach (bobalicious_menu_items(array('category' => 'flavors-of-the-month')) as $item) {
    if (preg_match('/espresso|coffee|mocha|latte/i', $item['name'] . ' ' . ($item['description'] ?? ''))) {
      return sprintf('Yes. Right now it\'s the %s. %s', $item['name'], $item['description']);
    }
  }
  return '';
}

/** Sabores de smoothies y slushies (menu.json), sin repetir. */
function bobalicious_faq_frozen_flavors_answer() {
  $flavors = array();
  foreach (array('smoothies', 'slushies') as $category) {
    foreach (bobalicious_menu_items(array('category' => $category)) as $item) {
      $flavor = trim(preg_replace('/\s+(Smoothie|Slushie)$/i', '', $item['name']));
      if (!preg_match('/frapp|mangonada/i', $flavor)) {
        $flavors[strtolower($flavor)] = true;
      }
    }
  }
  if (count($flavors) < 2) {
    return '';
  }
  $list = array_keys($flavors);
  $last = array_pop($list);
  return sprintf('%s and %s, plus the Mangonada Slushie with chamoy and Tajín on the side.', ucfirst(implode(', ', $list)), $last);
}

/** "For December 2026: Dew You Love Me Milk Tea, Cloud 9 Mocha, … and Peachy Mangonada Slushie." */
function bobalicious_faq_current_flavors_answer() {
  $names = array_column(bobalicious_menu_items(array('category' => 'flavors-of-the-month')), 'name');
  if (!$names) {
    return '';
  }
  $last  = array_pop($names);
  $list  = $names ? implode(', ', $names) . ' and ' . $last : $last;
  $month = bobalicious_menu()['flavors_updated'] ?? '';
  return $month ? sprintf('For %s: %s.', $month, $list) : $list . '.';
}

/** "Call us at (608) 404-3880." */
function bobalicious_faq_phone_answer() {
  $phone = bobalicious_config('phone_display');
  return $phone ? sprintf('Call us at %s.', $phone) : '';
}

/** "Email us at …" solo si 'email' está lleno en inc/config.php. */
function bobalicious_faq_email_answer() {
  $email = bobalicious_config('email');
  return $email ? sprintf('Yes. Email us at %s, or send us a note with the form on this page.', $email) : '';
}

/**
 * FAQ al final de cada artículo del Journal (single.php): preguntas que complementan el artículo
 * sin repetir lo que ya responde en sus propios subtítulos. Por slug; los artículos nuevos usan las generales.
 */
function bobalicious_post_faq_questions($post = null) {
  $by_slug = array(
    // Cubre: what is boba, fruit vs milk tea, add a donut, where to find us
    'boba-in-wisconsin-dells-first-timers-guide' => array(
      'What\'s the difference between boba and popping boba?',
      'Is boba tea caffeinated?',
      'Can I change the sweetness or ice?',
      'Can I order ahead?',
      'What else is on the menu besides boba?',
    ),
    // Cubre: qué es, por qué es chewy, vs. dona normal, maridaje, packs y precios
    'what-is-a-mochi-donut' => array(
      'Can I add a mochi donut to my drink?',
      'Can I order ahead?',
      'What are this month\'s flavors?',
      'Where are you located?',
      'Do you have a rewards program?',
    ),
    // Cubre: cuándo pasar, pickup, combo, foto, planear la parada
    'sweet-stop-on-broadway-wisconsin-dells' => array(
      'Where are you located?',
      'What are your hours?',
      'How can I reach you?',
      'What else is on the menu besides boba?',
      'Do you take large group orders?',
      'Is there a photo wall?',
    ),
    // Cubre: cafeína por tipo de bebida, opciones para niños, pedir por adelantado
    'is-boba-tea-caffeinated' => array(
      'What is boba?',
      'What\'s the difference between fruit tea and milk tea?',
      'What\'s the difference between a smoothie and a slushie?',
      'What coffee drinks do you have?',
      'Where are you located?',
    ),
  );
  $slug = get_post_field('post_name', $post);
  return $by_slug[$slug] ?? array(
    'Can I order ahead?',
    'What is boba?',
    'What are mochi donuts?',
    'Where are you located?',
  );
}

/** "Yes. Order delivery through …" con las plataformas de 'delivery_links'; nada si delivery no está confirmado. */
function bobalicious_faq_delivery_answer() {
  if (!bobalicious_confirmed('delivery')) return '';
  $names = array('ubereats' => 'Uber Eats', 'doordash' => 'DoorDash');
  $on = array_values(array_intersect_key($names, array_filter((array) bobalicious_config('delivery_links'))));
  if (!$on) return '';
  return sprintf('Yes. Order delivery through %s.', implode(' or ', $on));
}
