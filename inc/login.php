<?php
/**
 * Pantalla de login de WordPress (/wp-login.php) con la marca: fondo crema con estampado, logo, oso y botones del sitio.
 * Solo CSS; no cambia cómo funciona el login.
 */

add_filter('login_headerurl', function () {
  return home_url('/');
}, 99);
add_filter('login_headertext', function () {
  return get_bloginfo('name');
}, 99);

// En login_head (prioridad alta) para quedar DESPUÉS del CSS de WordPress y ganarle sin !important.
add_action('login_head', function () {
  $img   = get_theme_file_uri('/assets/img/');
  $fonts = get_theme_file_uri('/assets/fonts/');
  ?>
  <style id="bobalicious-login">
    @font-face { font-family: "Fredoka"; src: url("<?php echo esc_url($fonts . 'fredoka.woff2'); ?>") format("woff2"); font-weight: 300 700; font-display: swap; }
    @font-face { font-family: "Plus Jakarta Sans"; src: url("<?php echo esc_url($fonts . 'plus-jakarta-sans.woff2'); ?>") format("woff2"); font-weight: 200 800; font-display: swap; }
    body.login {
      --wp-admin-theme-color: #423397; --wp-admin-theme-color-darker-10: #2a1f66; --wp-admin-theme-color-darker-20: #191817;
      background: #fcf4f1;
      font-family: "Plus Jakarta Sans", system-ui, sans-serif;
      color: #191817;
      position: relative;
      min-height: 100vh;
    }
    body.login::before {
      content: ""; position: fixed; right: -140px; top: -140px; width: 560px; height: 560px; border-radius: 50%; pointer-events: none;
      background: url("<?php echo esc_url($img . 'print-sm.png'); ?>") center / cover;
    }
    body.login::after {
      content: ""; position: fixed; left: 24px; bottom: 0; width: 190px; height: 207px; pointer-events: none;
      background: url("<?php echo esc_url($img . 'bear/wave.png'); ?>") bottom / contain no-repeat;
    }
    #login { width: 360px; padding-top: 6vh; position: relative; z-index: 1; }
    .login h1 a {
      background: url("<?php echo esc_url($img . 'logo-stack.png'); ?>") center / contain no-repeat;
      width: 240px; height: 152px; margin-bottom: 18px;
    }
    .login form {
      border: 2px solid #efe6fb; border-radius: 32px; padding: 30px 28px 34px;
      box-shadow: 0 2px 4px rgb(66 51 151 / .06), 0 18px 40px -8px rgb(66 51 151 / .25);
    }
    .login label { font-family: "Fredoka", sans-serif; font-weight: 600; color: #423397; font-size: 15px; }
    .login input[type=text], .login input[type=password], .login input[type=email] {
      border: 2px solid #efe6fb; border-radius: 16px; padding: 6px 14px; font-size: 18px; box-shadow: none; background: #fff;
    }
    .login input[type=text]:focus, .login input[type=password]:focus, .login input[type=email]:focus,
    .login input[type=checkbox]:focus { border-color: #ae92d0; box-shadow: 0 0 0 3px rgb(244 106 173 / .35); outline: none; }
    .login .button.wp-hide-pw { color: #423397; border-radius: 12px; }
    .login .button.wp-hide-pw:focus { box-shadow: 0 0 0 3px rgb(244 106 173 / .35); border-color: transparent; }
    .login input[type=checkbox]:checked::before { filter: hue-rotate(40deg); }
    .wp-core-ui .button-primary {
      background: #423397; border: 0; border-radius: 999px; padding: 4px 26px !important; min-height: 44px; line-height: 1;
      font-family: "Fredoka", sans-serif; font-weight: 700; font-size: 16px; text-shadow: none;
      box-shadow: 0 5px 0 #2a1f66; transition: transform .1s, box-shadow .1s;
    }
    .wp-core-ui .button-primary:hover, .wp-core-ui .button-primary:focus { background: #2a1f66; box-shadow: 0 5px 0 #191817; }
    .wp-core-ui .button-primary:focus { outline: 3px solid #f46aad; outline-offset: 3px; }
    .wp-core-ui .button-primary:active { transform: translateY(3px); box-shadow: 0 2px 0 #2a1f66; }
    .login #nav, .login #backtoblog { text-align: center; padding: 0; }
    .login #nav a, .login #backtoblog a, .login .privacy-policy-link { color: #423397; font-weight: 600; }
    .login #nav a:hover, .login #backtoblog a:hover, .login .privacy-policy-link:hover { color: #c94a8a; }
    .login .message, .login .notice, .login .success { border-radius: 16px; border-left-color: #f46aad; box-shadow: 0 6px 16px rgb(66 51 151 / .08); }
    .login #login_error { border-left-color: #c94a8a; }
    .language-switcher { position: relative; z-index: 1; }
    @media (max-width: 600px) {
      body.login::before { display: none; }
      body.login::after { width: 110px; height: 120px; left: 8px; opacity: .9; }
      #login { width: auto; max-width: 360px; padding: 4vh 16px 140px; }
    }
  </style>
  <?php
}, 99);
