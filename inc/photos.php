<?php
/**
 * Fotos REALES de producto (subidas por el cliente a la biblioteca de medios, dic 2026).
 * Copias optimizadas en assets/img/photos/ (nombre.jpg 960 px + nombre-sm.jpg 480 px). Originales: uploads/2026/12/IMG_*.
 *
 * A diferencia del stock (inc/stock.php), estas se muestran siempre: no dependen de 'stock_photos'.
 * bobalicious_photo_slot() busca primero aquí y luego en el stock.
 *
 * Los archivos no traían nombre de producto. Solo se asignan a un artículo del menú las que coinciden sin duda con su
 * descripción (data/menu.json → "image"). El resto se usa como foto de CATEGORÍA, con un alt que describe lo que se ve
 * y no inventa el sabor. TODO: [CONFIRMAR] con el cliente qué bebida es cada foto para pasarlas a su artículo.
 */

/** clave => array(archivo en assets/img/photos/, alt, original) */
function bobalicious_real_photos() {
  return array(
    // Artículos (también en data/menu.json)
    'dew-you-love-me'    => array('dew-you-love-me.jpg', 'Dew You Love Me Milk Tea: honeydew milk tea with torched crème brûlée foam and boba', 'IMG_5541'),
    'peachy-mangonada'   => array('peachy-mangonada.jpg', 'Peachy Mangonada Slushie with chamoy and Tajín', 'IMG_6063'), // TODO: [CONFIRMAR] ¿Peachy Mangonada o Mangonada?
    // Categorías (sabor sin confirmar)
    'milk-tea-stripes'   => array('milk-tea-stripes.jpg', 'Milk tea with brown sugar stripes, foam and boba in a Bobalicious cup', 'IMG_6791'),
    'milk-tea-foam'      => array('milk-tea-foam.jpg', 'Brown sugar milk tea with foam and boba in a Bobalicious cup', 'IMG_5199'),
    'milk-tea-cream-top' => array('milk-tea-cream-top.jpg', 'Layered milk tea with a cream top and boba in a Bobalicious cup', 'IMG_6084'),
    'caramel-foam-drink' => array('caramel-foam-drink.jpg', 'Iced milk drink with foam, syrup drizzle and boba in a Bobalicious cup', 'IMG_5207'),
    'fruit-tea-orange'   => array('fruit-tea-orange.jpg', 'Orange fruit tea over ice with popping boba in a Bobalicious cup', 'IMG_5527'),
    'fruit-tea-golden'   => array('fruit-tea-golden.jpg', 'Golden fruit tea over ice with popping boba in a Bobalicious cup', 'IMG_5195'),
    'fruit-tea-red'      => array('fruit-tea-red.jpg', 'Red-orange fruit tea over ice with popping boba in a Bobalicious cup', 'IMG_6101'),
    'fruit-tea-berry'    => array('fruit-tea-berry.jpg', 'Red fruit tea over ice with popping boba in a Bobalicious cup', 'IMG_6793'),
    'cream-smoothie'     => array('cream-smoothie.jpg', 'Creamy blended drink with popping boba in a Bobalicious cup', 'IMG_5529'),
    'pink-slushie'       => array('pink-slushie.jpg', 'Pink slushie with boba in a Bobalicious cup', 'IMG_7114'),
    // Lugar
    'interior'           => array('interior.jpg', 'Inside Bobalicious: tables and chairs in a bright dining room with lavender walls', 'BobaliciousInterior'), // Ampliada x2.35 (Lanczos + nitidez) desde 408×544. TODO: [PENDIENTE: original en mayor resolución del cliente]
    // IMG_0945 (mochi donuts) NO se usa: trae marca de agua de SimplyHomeCooked.com, es de un blog de recetas, no del cliente.
    // TODO: [PENDIENTE: foto real de mochi donuts de Bobalicious]. Mientras, 'mochi-donuts' cae a stock (inc/stock.php).
  );
}

/** Ruta relativa al tema (assets/img/photos/x.jpg) → array('src', 'srcset'). Usa x-sm.jpg si existe. */
function bobalicious_theme_image($relative) {
  $relative = ltrim($relative, '/');
  if (!$relative || !file_exists(get_theme_file_path('/' . $relative))) {
    return null;
  }
  $src   = get_theme_file_uri('/' . $relative);
  $small = preg_replace('/\.(jpe?g|png|webp)$/i', '-sm.$1', $relative);
  $srcset = '';
  if ($small !== $relative && file_exists(get_theme_file_path('/' . $small))) {
    $size   = wp_getimagesize(get_theme_file_path('/' . $relative));
    $small_size = wp_getimagesize(get_theme_file_path('/' . $small));
    if ($size && $small_size) {
      $srcset = sprintf('%s %dw, %s %dw', get_theme_file_uri('/' . $small), $small_size[0], $src, $size[0]);
    }
  }
  return array('src' => $src, 'srcset' => $srcset);
}

/** Foto real por clave: array('src', 'srcset', 'alt') o null. */
function bobalicious_real_photo($key) {
  $photos = bobalicious_real_photos();
  if (!$key || empty($photos[$key])) {
    return null;
  }
  $image = bobalicious_theme_image('assets/img/photos/' . $photos[$key][0]);
  return $image ? $image + array('alt' => $photos[$key][1]) : null;
}

/**
 * Imagen de un artículo de data/menu.json: "image" puede ser una URL completa o una ruta del tema
 * (assets/img/photos/...). Devuelve array('src', 'srcset', 'alt') o null.
 */
function bobalicious_item_image($item) {
  $image = $item['image'] ?? '';
  if (!$image) {
    // Sin foto real: foto stock PROVISIONAL (inc/stock.php) mientras llegan las del cliente; se apaga con 'stock_photos'
    return bobalicious_stock_item_image($item);
  }
  $alt = $item['alt'] ?? $item['name'];
  if (preg_match('#^https?://#', $image)) {
    return array('src' => $image, 'srcset' => '', 'alt' => $alt);
  }
  $local = bobalicious_theme_image($image);
  return $local ? $local + array('alt' => $alt) : null;
}

/** Imprime el <img> de un artículo. $sizes = atributo sizes para el srcset. */
function bobalicious_item_img($item, $class, $width, $height, $sizes) {
  $image = bobalicious_item_image($item);
  if (!$image) {
    return false;
  }
  printf(
    '<img src="%s"%s alt="%s" width="%d" height="%d" loading="lazy" decoding="async" class="%s">',
    esc_url($image['src']),
    $image['srcset'] ? sprintf(' srcset="%s" sizes="%s"', esc_attr($image['srcset']), esc_attr($sizes)) : '',
    esc_attr($image['alt']),
    (int) $width,
    (int) $height,
    esc_attr($class)
  );
  return true;
}
