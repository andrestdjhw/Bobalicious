<?php
/**
 * Links internos de las páginas de categoría (BRIEF 11.1): menú, Mochi Donuts (combo) y Visit Us.
 * $args['exclude'] = ruta de la página actual para no enlazarse a sí misma.
 * Los textos salen de la microcopy aprobada (BRIEF 5.7) y de los nombres del mapa del sitio.
 */
$links = array(
  array('/menu/', 'See the Menu', 'btn-boba'),
  array('/mochi-donuts/', 'Mochi Donuts', 'btn-sakura'),
  array('/visit/', 'Plan Your Visit', 'btn-line'),
);
$exclude = $args['exclude'] ?? '';
?>
<nav aria-label="Explore Bobalicious" class="pb-16 md:pb-20">
  <ul class="wrap flex flex-col justify-center gap-3.5 sm:flex-row">
    <?php foreach ($links as [$path, $label, $style]) :
      if ($path === $exclude) continue; ?>
      <li><a href="<?php echo esc_url(home_url($path)); ?>" class="btn <?php echo esc_attr($style); ?> w-full sm:w-auto"><?php echo esc_html($label); ?></a></li>
    <?php endforeach; ?>
  </ul>
</nav>
