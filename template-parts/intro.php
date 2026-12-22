<?php
/**
 * Animación de entrada (src/lib/intro.js), inspirada en el preloader de lauraelenamartinez.com con el estilo del sitio:
 * "Sip, smile, repeat." sube palabra por palabra (copy del hero, BRIEF 4.1), los osos 03, 04, 06 y 08 se turnan
 * (uno a la vez, BRIEF 8), se llena la barra y la pantalla se levanta como cortina. Al terminar abre el modal de bienvenida.
 * Solo se muestra con <html class="intro-on"> (script en <head>, functions.php): primera visita en 30 días y sin
 * prefers-reduced-motion. Si el JS no carga, el CSS la quita sola a los 7 s.
 */
$poses = array('walk', 'heart', 'dance', 'boba');
?>
<div class="intro" aria-hidden="true" data-intro>
  <div class="intro-inner">
    <div class="intro-bears">
      <?php foreach ($poses as $pose) : ?>
        <?php bobalicious_bear($pose, 'intro-bear'); // lazy: con la intro oculta (display:none) no se descargan ?>
      <?php endforeach; ?>
    </div>
    <p class="intro-words display">
      <span class="intro-word"><span>Sip,</span></span>
      <span class="intro-word"><span>smile,</span></span>
      <span class="intro-word intro-word--pink"><span>repeat.</span></span>
    </p>
    <div class="intro-bar"><i></i></div>
  </div>
</div>
