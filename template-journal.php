<?php
/**
 * Template Name: Journal
 * Página /journal/ (BRIEF 3 y 5.10): lista de artículos (posts de WordPress).
 * TODO: el brief no define H1 ni meta para /journal/; se usa "Journal" (nombre del mapa del sitio).
 */
get_header();

$journal = new WP_Query(array(
  'post_type'      => 'post',
  'post_status'    => 'publish',
  'posts_per_page' => 12,
  'paged'          => max(1, get_query_var('paged')),
));
?>

<section class="confetti bg-foam pt-10 pb-10 md:pt-16 md:pb-14">
  <div class="wrap">
    <h1 class="display text-[48px] text-boba md:text-[80px]">Journal</h1>
  </div>
</section>

<section class="pb-16 md:pb-20">
  <div class="wrap">
    <?php if ($journal->have_posts()) : ?>
      <ul class="grid gap-6 md:grid-cols-2">
        <?php while ($journal->have_posts()) : $journal->the_post(); ?>
          <li>
            <a href="<?php the_permalink(); ?>" class="card card-hover group flex h-full flex-col overflow-hidden">
              <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('large', array('class' => 'aspect-[16/9] w-full object-cover')); ?>
              <?php else : ?>
                <?php bobalicious_photo_slot('Foto: ' . get_the_title(), 'aspect-[16/9] w-full', 'from-lavender to-sakura/70', bobalicious_stock_key_for_post()); ?>
              <?php endif; ?>
              <div class="flex flex-1 flex-col p-7">
                <h2 class="font-display text-[26px] leading-tight font-bold text-boba group-hover:underline group-hover:decoration-sakura group-hover:decoration-[3px] group-hover:underline-offset-4"><?php the_title(); ?></h2>
                <p class="mt-3 text-[16px] leading-relaxed text-ink-soft"><?php echo esc_html(get_the_excerpt()); ?></p>
                <p class="mt-auto pt-5 text-sm font-semibold text-ink-soft"><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('F j, Y')); ?></time></p>
              </div>
            </a>
          </li>
        <?php endwhile; wp_reset_postdata(); ?>
      </ul>
    <?php else : ?>
      <!-- TODO: no hay artículos publicados -->
      <?php
      // Aviso para administradores: dice dónde están los artículos (borradores / papelera) en vez de suponerlo.
      $counts = wp_count_posts('post');
      $where  = array();
      if (!empty($counts->draft)) {
        $where[] = sprintf('%d en Entradas › Borradores', $counts->draft);
      }
      if (!empty($counts->trash)) {
        $where[] = sprintf('%d en Entradas › Papelera', $counts->trash);
      }
      bobalicious_placeholder('No hay artículos publicados' . ($where ? ' (' . implode(', ', $where) . ')' : '') . '. Mientras la página Journal sea borrador, su link no sale en el menú ni en el footer.', 'py-10');
      ?>
    <?php endif; ?>
  </div>
</section>

<?php
// Preguntas de los mismos temas de los artículos (boba para principiantes, mochi donuts, Broadway, cafeína)
get_template_part('template-parts/page-faq', null, array('id' => 'journal', 'questions' => array(
  'What is boba?',
  'Is boba tea caffeinated?',
  'What are mochi donuts?',
  'Can I order ahead?',
  'Where are you located?',
)));
?>

<?php
get_footer();
