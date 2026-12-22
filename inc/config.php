<?php
/**
 * Fuente única de datos del negocio (BRIEF.md secciones 1, 4.0 y 12).
 * Un valor vacío ('' / null / false) oculta en el sitio todo lo que depende de él.
 */

function bobalicious_config($key = null) {
  static $config = null;

  if ($config === null) {
    $config = array(
      'name'       => 'Bobalicious',
      'legal_name' => 'DELLSIOSO LLC',
      'tagline'    => 'Boba, sweets & lattes on Broadway.',

      'address' => array(
        'street'  => '221 Broadway',
        'city'    => 'Wisconsin Dells',
        'region'  => 'WI',
        'zip'     => '53965',
        'country' => 'US',
      ),
      'phone_display' => '(608) 404-3880',
      'email'         => '', // TODO: [PENDIENTE: correo del negocio] se muestra en Privacy/Terms cuando exista
      'phone_tel'     => '+16084043880',

      'timezone' => 'America/Chicago',

      // TODO: [PENDIENTE: horario real por temporada] Mientras esté vacío no se muestra ningún horario,
      // ni "Open today", ni "Open now", ni openingHoursSpecification. Formato (horas en 24 h; null = cerrado):
      // array(
      //   array('season' => 'Summer', 'months' => array(6, 7, 8),
      //         'days' => array('mon' => array('11:00', '21:00'), 'tue' => array('11:00', '21:00'), ..., 'sun' => null)),
      //   array('season' => 'Spring & Fall', 'months' => array(3, 4, 5, 9, 10, 11), 'days' => array(...)),
      //   array('season' => 'Winter', 'months' => array(12, 1, 2), 'days' => array(...)),
      // )
      // Debe ser IDÉNTICO al de Toast y al del Google Business Profile.
      'hours' => array(),

      // TODO: [PENDIENTE: lat/long] para el schema.
      'geo' => null,

      'social' => array(
        'facebook'  => 'https://www.facebook.com/profile.php?id=61572224491038',
        'google'    => 'https://www.google.com/maps/place/?q=place_id:ChIJOS3GyYRHB4gRwtRfEgl4kFI', // Google Business Profile (mismo Place ID que google_review_url)
        'instagram' => '', // TODO: [CONFIRMAR: usuario de Instagram]
        'tiktok'    => '', // TODO: [CONFIRMAR: usuario de TikTok]
      ),
      'instagram_handle' => '', // TODO: [CONFIRMAR] sin "@", ej. bobaliciouswisconsindells
      'hashtag'          => '#BobaliciousDells',

      // Links de Toast (sección 4.0). Vacío = pendiente: el botón se oculta o usa el respaldo interno.
      'toast' => array(
        'order'           => 'https://www.toasttab.com/local/order/bobalicious-221-broadway',
        'order_item_base' => 'https://www.toasttab.com/local/order/bobalicious-221-broadway/',
        'gift_cards'      => 'https://order.toasttab.com/egiftcards/bobalicious-221-broadway', // eGift Card Shop: toasttab.com/bobalicious-221-broadway/giftcards redirige aquí (dic 2026)
        'loyalty'         => '', // TODO: [PENDIENTE: link de alta en Toast Loyalty]
        'toast_app'       => 'https://join.toast.app',
      ),

      // Menú en PDF para descargar/imprimir: link secundario al pie de /menu/. Vacío = oculto.
      // El menú principal sigue en HTML (BRIEF 11.5: "no PDF ni imagen"). Candidatos en medios: uploads/2026/12/Boba-Menu.pdf
      // (bebidas) y Boba-Menu-2.pdf (café, postres, panadería). TODO: [CONFIRMAR] antes de activarlo:
      // precios del PDF ≠ Toast (data/menu.json), arte y logo fuera de la marca nueva, y mejor un solo PDF.
      'menu_pdf' => '',

      // Botones flotantes de delivery (src/components/DeliveryButtons.js). Links limpios, sin rwg_token ni UTM de Google.
      // Vacío = ese botón no aparece; los dos vacíos = no hay botones.
      'delivery_links' => array(
        'ubereats' => 'https://www.ubereats.com/store/bobalicious-221-broadway-wisconsin-dells/FHqSbUWwTbexeurcbZsUEg',
        'doordash' => 'https://www.doordash.com/store/bobalicious-wisconsin-dells-33648441/64258746/',
      ),

      'google_review_url' => 'https://search.google.com/local/writereview?placeid=ChIJOS3GyYRHB4gRwtRfEgl4kFI', // Place ID del GBP conectado en Trustindex (221 Broadway)
      'reviews_shortcode' => '[trustindex no-registration=google]', // Plugin "Widgets for Google Reviews" (Trustindex)
      'gtm_id'            => '', // TODO: [PENDIENTE: ID de GTM de Carlos]
      'agency_url'        => 'https://828marketingsolutions.com/',

      // Formulario de contacto (BRIEF 4.12 y 5.3): se envía con EmailJS desde el navegador.
      // Sin public_key/service/template el formulario se ve, pero al enviar muestra el mensaje de error con el teléfono.
      // TODO: [PENDIENTE: correo del negocio] se configura en la plantilla de EmailJS (no aquí).
      'contact' => array(
        'emailjs_public_key'    => '', // TODO: [PENDIENTE] EmailJS › Account › Public Key
        'emailjs_service'       => '', // TODO: [PENDIENTE] Service ID
        'emailjs_template'      => '', // TODO: [PENDIENTE] plantilla "al negocio": New website message: {{topic}} from {{name}}
        'emailjs_autoreply'     => '', // Opcional: plantilla de respuesta al cliente. Vacío si se usa el Auto-Reply de EmailJS.
        'recaptcha_site_key'    => '', // TODO: [PENDIENTE] reCAPTCHA v3 site key (el secret va en EmailJS)
      ),

      // TODO: [PENDIENTE: sabores reales de mochi donuts] Lista de nombres; cada uno se muestra como tarjeta en /mochi-donuts/.
      'donut_flavors' => array(),

      // Opcional (BRIEF 4.5): nombres de los sabores que vienen, solo si el cliente avisa. Vacío = no se muestra "Coming next".
      'coming_next' => array(),

      // Producto destacado del sticker del hero (cambia con el sabor del mes).
      // TODO: [PENDIENTE: fotos reales] Fotos stock CC0 provisionales (inc/stock.php). El BRIEF prohíbe stock: false antes del lanzamiento.
      'stock_photos' => true,
      // Aviso de cookies + Google Consent Mode v2 (BRIEF 5.4, src/components/CookieBanner.js).
      // Sube 'version' para volver a pedir el consentimiento a todos (p. ej. si se agrega otra herramienta).
      'cookies' => array(
        'banner'  => true,
        'version' => 1,
      ),
      // Chatbot de botones rápidos (BRIEF 5.1, src/components/Chatbot.js). false lo quita de todo el sitio.
      'chatbot' => true,

      // Modal de bienvenida (src/components/WelcomeModal.js): 1 vez por visitante cada 30 días, a los 5 s o al bajar media página. false = apagado.
      'welcome_modal' => true,
      // Animaciones de entrada al hacer scroll (src/lib/reveal.js). Siempre apagadas con prefers-reduced-motion.
      'animations' => true,
      'hero_sticker' => array('top' => 'NEW', 'text' => 'Dew You Love Me milk tea'),

      // Banderas [CONFIRMAR] del brief. false = la frase completa no se muestra.
      'confirmed' => array(
        'photo_wall'       => false, // mural / oso de neón
        'caffeine_free'    => false, // smoothies, slushies y lemonades sin cafeína
        'delivery'         => true, // Uber Eats y DoorDash ('delivery_links'); Toast solo pickup
        'card_fee'         => false, // recargo de 3%
        'spanish'          => false, // "Se habla español"
        'customization'    => false, // azúcar, hielo, toppings
        'large_groups'     => false,
        'donut_recipe'     => true, // confirmado por 828 (21 dic 2026): harina de arroz, forma de anillo de bolitas. // forma y receta de la mochi donut (BRIEF 4.4 "What is a mochi donut?")
        'donut_of_the_day' => false, // si el cliente hace "Donut of the Day"
        'egift'            => false, // tarjetas de regalo digitales que se mandan por texto o correo
        'rewards_mechanic' => false, // mecánica de lealtad: puntos por dólar y premio (BRIEF 4.9)
        'coffee_boba'      => false, // se puede agregar boba a cualquier café (BRIEF 4.6)
      ),
    );
  }

  if ($key === null) {
    return $config;
  }
  return $config[$key] ?? null;
}

function bobalicious_confirmed($flag) {
  $flags = bobalicious_config('confirmed');
  return !empty($flags[$flag]);
}
