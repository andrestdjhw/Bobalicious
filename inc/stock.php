<?php
/**
 * Fotos stock PROVISIONALES (CC0) para maquetar mientras llegan las fotos reales.
 *
 * TODO: [PENDIENTE: fotos reales] El BRIEF prohíbe stock e IA (secciones 1, 7 y 11.4).
 * Antes del lanzamiento: poner 'stock_photos' => false en inc/config.php (o borrar assets/img/stock/).
 * Con el interruptor apagado cada espacio vuelve a la caja de "foto pendiente".
 * Fuentes y licencias: assets/img/stock/CREDITS.md
 */

function bobalicious_stock_enabled() {
  return (bool) bobalicious_config('stock_photos');
}

/** clave => array(archivo, alt) */
function bobalicious_stock_photos() {
  return array(
    'bubble-tea'   => array('bubble-tea-tapioca-cup.jpg', 'Milk tea with tapioca pearls in a clear cup'),
    'milk-tea'     => array('pearl-milk-tea-closeup.jpg', 'Tall glass of pearl milk tea'),
    'thai-tea'     => array('thai-tea-tapioca.jpg', 'Iced tea with tapioca pearls and a straw'),
    'fruit-drink'  => array('red-fruit-drink.jpg', 'Red fruit drink in a glass'),
    'mango'        => array('mango-smoothie.jpg', 'Mango smoothie with fresh mangoes'),
    'smoothies'    => array('pink-smoothies.jpg', 'Two pink fruit smoothies'),
    'slushies'     => array('smoothie-row.jpg', 'Row of colorful blended drinks'),
    'iced-coffee'  => array('iced-coffee-friends.jpg', 'Iced coffee on a table'),
    'latte'        => array('latte-art-in-hand.jpg', 'Latte with latte art'),
    'donuts'       => array('pink-ring-donuts.jpg', 'Pink glazed ring donuts with sprinkles'),
    'donut'        => array('ring-donut-pistachio.jpg', 'Ring donut with chocolate drizzle and pistachio'),
    'mochi-donuts' => array('pink-ring-donuts.jpg', 'Pink glazed ring donuts with sprinkles'), // hero de /mochi-donuts/, collage y categorías del Home
    'two-drinks'   => array('two-cold-drinks-table.jpg', 'Two cold drinks on a sunny table'),
    // Dic 2026: una por tipo de bebida para que cada producto del menú tenga foto (CREDITS.md)
    'iced-matcha'                 => array('iced-matcha.jpg', 'Iced matcha latte in a glass'),
    'matcha-glass'                => array('matcha-glass.jpg', 'Iced green tea latte with a straw'),
    'milk-tea-glass'              => array('milk-tea-glass.jpg', 'Pearl milk tea in a tall glass'),
    'green-drink'                 => array('green-drink.jpg', 'Bright green iced drink with a striped straw'),
    'red-iced-tea'                => array('red-iced-tea.jpg', 'Red berry iced tea with mint'),
    'purple-drink'                => array('purple-drink.jpg', 'Purple iced drink in a glass'),
    'iced-tea-mint'               => array('iced-tea-mint.jpg', 'Iced tea with mint and a straw'),
    'iced-tea-orange'             => array('iced-tea-orange.jpg', 'Orange iced tea with ice'),
    'iced-tea-mint-2'             => array('iced-tea-mint-2.jpg', 'Amber iced tea with mint'),
    'layered-iced-tea'            => array('layered-iced-tea.jpg', 'Layered iced tea in a glass'),
    'lemonade'                    => array('lemonade.jpg', 'Iced lemon drink with a lemon slice'),
    'cola-glass'                  => array('cola-glass.jpg', 'Dark soda over ice with lemon'),
    'tea-lemon-top'               => array('tea-lemon-top.jpg', 'Iced tea with a lemon slice, seen from above'),
    'sparkling-glass'             => array('sparkling-glass.jpg', 'Sparkling drink with lemon in a glass'),
    'red-iced-tea-lemon'          => array('red-iced-tea-lemon.jpg', 'Red iced drink with a lemon slice'),
    'glass-of-water'              => array('glass-of-water.jpg', 'Glass of water'),
    'latte-dusted'                => array('latte-dusted.jpg', 'Latte with latte art and cocoa dusting'),
    'latte-rosetta'               => array('latte-rosetta.jpg', 'Mocha with latte art'),
    'latte-black-cup'             => array('latte-black-cup.jpg', 'Latte with latte art in a black cup'),
    'coffee-frappe'               => array('coffee-frappe.jpg', 'Blended iced coffee in a tall glass'),
    'milkshake-jar'               => array('milkshake-jar.jpg', 'Cookies and cream milkshake with whipped cream'),
    'strawberry-shake'            => array('strawberry-shake.jpg', 'Strawberry milkshake with a fresh strawberry'),
    'orange-drink'                => array('orange-drink.jpg', 'Orange juice poured into a glass'),
    'orange-drink-cup'            => array('orange-drink-cup.jpg', 'Orange drink in a glass'),
    'pink-slush'                  => array('pink-slush.jpg', 'Pink frozen drink in a mason jar'),
    'yellow-drink'                => array('yellow-drink.jpg', 'Yellow fruit drink with a hibiscus flower'),
    'banana-smoothie'             => array('banana-smoothie.jpg', 'Banana smoothie in a glass'),
    'pink-smoothie-glass'         => array('pink-smoothie-glass.jpg', 'Pink smoothie in a tall glass'),
    'iced-americano'              => array('iced-americano.jpg', 'Iced black coffee with a straw'),
    'iced-black-coffee'           => array('iced-black-coffee.jpg', 'Iced black coffee over large ice cubes'),
    'cappuccino'                  => array('cappuccino.jpg', 'Cappuccino with cocoa dusting'),
    'latte-glass'                 => array('latte-glass.jpg', 'Latte in a glass mug'),
    'iced-cappuccino'             => array('iced-cappuccino.jpg', 'Iced coffee with foam and a straw'),
    'black-coffee'                => array('black-coffee.jpg', 'Black coffee in a white cup'),
    'coffee-beans-cup'            => array('coffee-beans-cup.jpg', 'Cup of coffee on coffee beans'),
    'hot-chocolate-cream'         => array('hot-chocolate-cream.jpg', 'Hot chocolate topped with whipped cream'),
    'chocolate-almond-croissant'  => array('chocolate-almond-croissant.jpg', 'Croissant with chocolate drizzle and almonds'),
    'chocolate-croissant'         => array('chocolate-croissant.jpg', 'Croissant dipped in chocolate'),
    'strawberry-tart'             => array('strawberry-tart.jpg', 'Strawberry tart'),
  );
}

/** Devuelve array('url' => ..., 'alt' => ...) o null si el stock está apagado o la clave no existe. */
function bobalicious_stock($key) {
  if (!$key || !bobalicious_stock_enabled()) {
    return null;
  }
  $photos = bobalicious_stock_photos();
  if (empty($photos[$key]) || !file_exists(get_theme_file_path('/assets/img/stock/' . $photos[$key][0]))) {
    return null;
  }
  return array(
    'url' => get_theme_file_uri('/assets/img/stock/' . $photos[$key][0]),
    'alt' => $photos[$key][1],
  );
}

/** Foto stock para un artículo de data/menu.json: primero por id, luego por categoría. */
function bobalicious_stock_key_for_item($item) {
  // Una foto por artículo, parecida a la bebida (color/tipo). Se reemplazan al llegar las fotos del cliente.
  $by_id = array(
    'cloud-9-mocha'                 => 'iced-cappuccino',
    'twilight-bloom-fruit-tea'      => 'red-iced-tea',
    'ube-taro-milk-tea'             => 'purple-drink',
    'tiger-milk-tea'                => 'bubble-tea',
    'thai-tea'                      => 'thai-tea',
    'strawberry-iced-matcha-latte'  => 'matcha-glass',
    'iced-matcha-latte'             => 'iced-matcha',
    'classic-milk-tea'              => 'milk-tea',
    'okinawa-brown-sugar-milk-tea'  => 'milk-tea-glass',
    'strawberry-milk-tea'           => 'strawberry-shake',
    'honeydew-milk-tea'             => 'green-drink',
    'jasmine-green-tea'             => 'layered-iced-tea',
    'strawberry-fruit-tea'          => 'fruit-drink',
    'passion-fruit-tea'             => 'iced-tea-mint',
    'mango-fruit-tea'               => 'iced-tea-orange',
    'peach-fruit-tea'               => 'tea-lemon-top',
    'lychee-rose-fruit-tea'         => 'iced-tea-mint-2',
    'red-guava-fruit-tea'           => 'red-iced-tea',
    'banana-fruit-tea'              => 'yellow-drink',
    'original-lemonade'             => 'lemonade',
    'strawberry-lemonade'           => 'red-iced-tea-lemon',
    'passion-fruit-lemonade'        => 'sparkling-glass',
    'mango-lemonade'                => 'orange-drink',
    'peach-lemonade'                => 'orange-drink-cup',
    'lychee-rose-lemonade'          => 'two-drinks',
    'red-guava-lemonade'            => 'pink-slush',
    'ube-taro-smoothie'             => 'slushies',
    'cookies-cream-smoothie'        => 'milkshake-jar',
    'cookie-monster-frappe'         => 'coffee-frappe',
    'strawberry-smoothie'           => 'smoothies',
    'banana-smoothie'               => 'banana-smoothie',
    'passion-fruit-smoothie'        => 'yellow-drink',
    'mango-smoothie'                => 'mango',
    'peach-smoothie'                => 'orange-drink',
    'lychee-rose-smoothie'          => 'pink-smoothie-glass',
    'red-guava-smoothie'            => 'strawberry-shake',
    'mangonada-slushie'             => 'mango',
    'strawberry-slushie'            => 'pink-slush',
    'passion-fruit-slushie'         => 'yellow-drink',
    'mango-slushie'                 => 'orange-drink',
    'peach-slushie'                 => 'orange-drink-cup',
    'lychee-rose-slushie'           => 'slushies',
    'red-guava-slushie'             => 'red-iced-tea-lemon',
    'banana-slushie'                => 'banana-smoothie',
    'iced-mocha'                    => 'iced-cappuccino',
    'iced-latte'                    => 'iced-coffee',
    'iced-vanilla-latte'            => 'coffee-frappe',
    'iced-caramel-macchiato'        => 'iced-black-coffee',
    'iced-americano'                => 'iced-americano',
    'iced-vanilla-americano'        => 'iced-black-coffee',
    'iced-cappuccino'               => 'iced-coffee',
    'iced-vanilla-cappuccino'       => 'iced-cappuccino',
    'hot-mocha'                     => 'latte-rosetta',
    'hot-chocolate'                 => 'hot-chocolate-cream',
    'hot-latte'                     => 'latte-black-cup',
    'hot-vanilla-latte'             => 'latte-glass',
    'hot-caramel-macchiato'         => 'latte',
    'hot-americano'                 => 'black-coffee',
    'hot-vanilla-americano'         => 'coffee-beans-cup',
    'hot-cappuccino'                => 'cappuccino',
    'hot-vanilla-cappuccino'        => 'latte-dusted',
    'mochi-donut-1-pack'            => 'donut',
    'mochi-donuts-3-pack'           => 'donuts',
    'mochi-donuts-4-pack'           => 'donut',
    'mochi-donuts-6-pack'           => 'donuts',
    'mochi-donuts-8-pack'           => 'donut',
    'dubai-chocolate-pastry'        => 'chocolate-croissant',
    'oreo-pastry'                   => 'chocolate-almond-croissant',
    'strawberry-heart-pastry'       => 'strawberry-tart',
    'coca-cola'                     => 'cola-glass',
    'mandarin-jarrito'              => 'orange-drink-cup',
    'lime-jarrito'                  => 'sparkling-glass',
    'fruit-punch-jarrito'           => 'red-iced-tea-lemon',
    'bottled-water'                 => 'glass-of-water',
  );
  $by_category = array(
    'flavors-of-the-month' => 'two-drinks',
    'specialty-teas'       => 'thai-tea',
    'milk-teas'            => 'bubble-tea',
    'fruit-teas'           => 'fruit-drink',
    'lemonades'            => 'slushies',
    'smoothies'            => 'smoothies',
    'slushies'             => 'slushies',
    'iced-coffee'          => 'iced-coffee',
    'hot-coffee'           => 'latte',
    'mochi-donuts'         => 'donuts',
    'desserts'             => 'chocolate-croissant',
    'bottled-drinks'       => 'two-drinks',
  );
  return $by_id[$item['id'] ?? ''] ?? $by_category[$item['category'] ?? ''] ?? '';
}

/**
 * Foto stock de un artículo para <img> de producto: array('src', 'srcset', 'alt') o null (stock apagado o sin clave).
 * El alt describe la foto stock, no el producto, para no hacerla pasar por la bebida real.
 */
function bobalicious_stock_item_image($item) {
  $key    = bobalicious_stock_key_for_item($item);
  $photos = bobalicious_stock_photos();
  if (!$key || !bobalicious_stock_enabled() || empty($photos[$key])) {
    return null;
  }
  $image = bobalicious_theme_image('assets/img/stock/' . $photos[$key][0]);
  return $image ? $image + array('alt' => $photos[$key][1]) : null;
}

/** Foto stock para un artículo del Journal sin imagen destacada. */
function bobalicious_stock_key_for_post($post = null) {
  $map = array(
    'boba-in-wisconsin-dells-first-timers-guide' => 'thai-tea',
    'what-is-a-mochi-donut'                      => 'donuts',
    'sweet-stop-on-broadway-wisconsin-dells'     => 'two-drinks',
    'is-boba-tea-caffeinated'                    => 'milk-tea',
  );
  return $map[get_post_field('post_name', $post)] ?? 'bubble-tea';
}
