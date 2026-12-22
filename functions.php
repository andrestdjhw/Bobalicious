<?php

require_once get_theme_file_path('/inc/config.php');
require_once get_theme_file_path('/inc/hours.php');
require_once get_theme_file_path('/inc/helpers.php');
require_once get_theme_file_path('/inc/photos.php');
require_once get_theme_file_path('/inc/stock.php');
require_once get_theme_file_path('/inc/faq.php');
require_once get_theme_file_path('/inc/seo.php');
require_once get_theme_file_path('/inc/shortcodes.php');
require_once get_theme_file_path('/inc/redirects.php');
require_once get_theme_file_path('/inc/login.php');

function bobalicious_load_assets() {
  $js_asset = include get_theme_file_path('/build/index.asset.php');
  // Tailwind compila a dist/ (no a build/: wp-scripts vacía build/ al arrancar y borraría el CSS)
  $css_file = get_theme_file_path('/dist/index.css');
  $css_ver  = file_exists($css_file) ? filemtime($css_file) : null;

  wp_enqueue_script('bobalicious-main', get_theme_file_uri('/build/index.js'), $js_asset['dependencies'], $js_asset['version'], true);
  wp_add_inline_script('bobalicious-main', 'window.bobalicious = ' . wp_json_encode(bobalicious_js_data()) . ';', 'before');
  wp_enqueue_style('bobalicious-main', get_theme_file_uri('/dist/index.css'), array(), $css_ver);
}

add_action('wp_enqueue_scripts', 'bobalicious_load_assets');

function bobalicious_add_support() {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
}

add_action('after_setup_theme', 'bobalicious_add_support');

/* Precarga de fuentes autoalojadas (Fredoka y Plus Jakarta Sans, BRIEF 8). */
add_action('wp_head', function () {
  foreach (array('fredoka', 'plus-jakarta-sans') as $font) {
    printf(
      "<link rel=\"preload\" href=\"%s\" as=\"font\" type=\"font/woff2\" crossorigin>\n",
      esc_url(get_theme_file_uri("/assets/fonts/{$font}.woff2"))
    );
  }
}, 2);

/*
 * Pantallas grandes (dic 2026): a partir de 1720 px de ancho el sitio se escala en proporción (zoom en <html>) para
 * verse como en una laptop de 16" (~1720 px), en vez de quedar chico al centro con márgenes enormes. Tope 2×, y nunca más
 * que alto/900 (en pantallas ultra anchas y bajas el hero no cabría).
 * --site-zoom lo usan los cálculos con vh/svh/dvh (src/index.css, Chatbot.js) porque con zoom también se escalan.
 * Va antes de todo para que no haya salto al cargar; se recalcula al cambiar el tamaño de la ventana.
 */
add_action('wp_head', function () {
  echo "<script>(function(d){var R=1720,H=900,M=2;function f(){var z=Math.min(M,innerHeight/H,innerWidth/R);z=Math.max(1,z);z=Math.round(z*1000)/1000;d.style.zoom=z>1?z:'';d.style.setProperty('--site-zoom',z)}f();addEventListener('resize',f)})(document.documentElement);</script>\n";
}, 0);

/*
 * Animaciones (inc/config.php 'animations'): marca <html class="motion-ok"> antes del primer pintado,
 * salvo con prefers-reduced-motion. Si el bundle no carga en 3 s se quita la clase y todo queda visible.
 */
add_action('wp_head', function () {
  if (!bobalicious_config('animations')) {
    return;
  }
  echo "<script>(function(d){if(window.matchMedia&&!matchMedia('(prefers-reduced-motion: reduce)').matches){d.classList.add('motion-ok');setTimeout(function(){if(!window.bobaliciousReveal)d.classList.remove('motion-ok')},3000)}})(document.documentElement);</script>\n";
}, 1);

/*
 * Animación de entrada (template-parts/intro.php + src/lib/intro.js): <html class="intro-on"> antes del primer pintado
 * si el visitante no ha visto la bienvenida en 30 días (misma marca que src/components/WelcomeModal.js) y acepta animaciones.
 * Si el bundle no arranca en 5 s se quita la clase (la página nunca queda tapada ni sin scroll).
 */
add_action('wp_head', function () {
  if (!bobalicious_config('welcome_modal') || !bobalicious_config('animations')) {
    return;
  }
  echo "<script>(function(d){try{if(!window.matchMedia||matchMedia('(prefers-reduced-motion: reduce)').matches)return;var t=Number(localStorage.getItem('bobalicious_welcome'));if(!t||Date.now()-t>=2592e6){d.classList.add('intro-on');setTimeout(function(){if(!window.bobaliciousIntro)d.classList.remove('intro-on')},5000)}}catch(e){}})(document.documentElement);</script>\n";
}, 1);

/*
 * Consent Mode v2 (BRIEF 5.4 y 9). Va ANTES del GTM: todo empieza denegado y, si el visitante ya eligió
 * (localStorage "bobalicious_consent", vigente 12 meses), se aplica su elección antes de que cargue cualquier etiqueta.
 * En GTM, Carlos solo dispara GA4 / Meta Pixel con su consentimiento (analytics_storage / ad_storage) o con el
 * evento "cookie_consent_update". La lógica del aviso vive en src/lib/consent.js.
 */
add_action('wp_head', function () {
  $c = bobalicious_config('cookies');
  if (empty($c['banner'])) {
    return;
  }
  printf(
    "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}(function(){var c=null;try{c=JSON.parse(localStorage.getItem('bobalicious_consent'))}catch(e){}gtag('consent','default',{ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied',analytics_storage:'denied',functionality_storage:'granted',security_storage:'granted',wait_for_update:500});if(c&&c.v===%d&&Date.now()-c.t<31536e6){var m=c.m?'granted':'denied';gtag('consent','update',{analytics_storage:c.a?'granted':'denied',ad_storage:m,ad_user_data:m,ad_personalization:m});dataLayer.push({event:'cookie_consent_update',consent_analytics:!!c.a,consent_marketing:!!c.m})}})();</script>\n",
    (int) $c['version']
  );
}, 2);

/* GTM (BRIEF 9). Solo se imprime cuando Carlos entregue el ID. */
add_action('wp_head', function () {
  $gtm = bobalicious_config('gtm_id');
  if (!$gtm) {
    echo "<!-- TODO: [PENDIENTE: ID de GTM/GA4] -->\n";
    return;
  }
  printf(
    "<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','%s');</script>\n",
    esc_js($gtm)
  );
}, 3);

/*
 * UpdraftPlus: no respaldar carpetas de desarrollo del tema (node_modules pesa ~600 MB y se reinstala con npm install).
 * El filtro 'updraftplus_exclude_directory' se aplica a cada carpeta antes de entrar en ella; no hace nada si el plugin no está.
 */
add_filter('updraftplus_exclude_directory', function ($exclude, $fullpath) {
  if ($exclude) {
    return $exclude;
  }
  $theme = wp_normalize_path(get_stylesheet_directory());
  $path  = wp_normalize_path($fullpath);
  return 0 === strpos($path, $theme . '/') && 'node_modules' === basename($path);
}, 10, 2);
