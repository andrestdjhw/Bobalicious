<?php
/**
 * Página 404 (BRIEF 5.5): "This page spilled." con el oso mascota (pose 01, asomado) y los botones See the Menu · Order Now.
 * El vaso (isotipo) aparece tirado con perlas regadas como ilustración del "spilled"; es decorativo.
 * Las URLs viejas de Toast Websites redirigen antes de llegar aquí (inc/redirects.php).
 */
get_header();
?>

<section class="confetti confetti-center overflow-hidden bg-foam py-14 md:py-24">
  <div class="wrap max-w-[820px] text-center">
    <div class="relative mx-auto mb-8 h-[190px] w-[300px] md:h-[240px] md:w-[400px]" aria-hidden="true">
      <?php bobalicious_bear('peek-side', 'absolute bottom-0 left-0 w-[120px] md:w-[150px]', false); ?>
      <img src="<?php echo esc_url(get_theme_file_uri('/assets/img/icon.png')); ?>" alt="" width="512" height="512" class="spill-cup absolute right-6 -bottom-7 w-[110px] md:-bottom-9 rotate-[100deg] md:w-[140px]">
      <?php
      // Perlas regadas: [derecha, abajo, tamaño]
      foreach (array(array(0, 4, 14), array(-14, 18, 10), array(18, 0, 12), array(-6, 34, 8), array(30, 12, 9)) as $i => [$r, $bt, $s]) :
        ?>
        <span class="spill-pearl absolute rounded-full bg-tapioca" style="right: <?php echo (int) $r; ?>px; bottom: <?php echo (int) $bt; ?>px; width: <?php echo (int) $s; ?>px; height: <?php echo (int) $s; ?>px; --pearl: <?php echo (int) $i; ?>;"></span>
      <?php endforeach; ?>
    </div>

    <h1 class="display text-[48px] text-boba md:text-[80px]">This page spilled.</h1>
    <p class="mx-auto mt-5 max-w-[520px] text-lg leading-relaxed md:text-xl">We couldn't find what you were looking for, but the menu is right here.</p>
    <div class="mt-8 flex flex-col justify-center gap-3.5 sm:flex-row">
      <a href="<?php echo esc_url(home_url('/menu/')); ?>" class="btn btn-sakura">See the Menu</a>
      <a href="<?php echo esc_url(bobalicious_toast_url('order', '404')); ?>" class="btn btn-boba" <?php echo bobalicious_toast_attrs('404'); ?>>Order Now</a>
    </div>
  </div>
</section>

<?php
get_footer();
