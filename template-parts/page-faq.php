<?php
/**
 * "Good to know" de una subpágina: preguntas alusivas a la página (inc/faq.php) + schema FAQPage.
 * $args['questions'] = preguntas exactas (las pendientes o sin confirmar no se muestran) · $args['id'] = prefijo del id del título.
 * $args['spacing'] = clases de padding de la sección (por defecto py-14 md:py-20).
 * El título "Good to know" es el aprobado para el bloque FAQ (BRIEF 4.1, sección 11).
 */
$questions = $args['questions'] ?? array();
$id        = ($args['id'] ?? 'page') . '-faq-title';
$spacing   = $args['spacing'] ?? 'py-14 md:py-20';
if (!$questions || !bobalicious_faqs(null, $questions)['items']) {
  return;
}
?>
<section class="<?php echo esc_attr($spacing); ?>" aria-labelledby="<?php echo esc_attr($id); ?>">
  <div class="wrap">
    <h2 id="<?php echo esc_attr($id); ?>" class="display mb-8 text-center text-[40px] text-boba md:text-[56px]">Good to know</h2>
    <?php get_template_part('template-parts/faq-list', null, array('questions' => $questions)); ?>
  </div>
</section>
