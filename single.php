<?php
/**
 * Artículo del Journal (BRIEF 5.10). URL: /journal/{slug}/ (Ajustes › Enlaces permanentes).
 * Autor y fecha visibles para E-E-A-T. TODO: los artículos los firman los dueños (crear su usuario de WordPress).
 */
get_header();

while (have_posts()) :
  the_post(); ?>

  <article>
    <header class="confetti bg-foam pt-10 pb-10 md:pt-16 md:pb-14">
      <div class="wrap max-w-[900px]">
        <a href="<?php echo esc_url(home_url('/journal/')); ?>" class="eyebrow text-boba hover:text-sakura">Journal</a>
        <h1 class="display mt-4 text-[40px] text-boba md:text-[64px]"><?php the_title(); ?></h1>
        <p class="mt-5 text-[15px] font-semibold text-ink-soft">
          <?php echo esc_html(get_the_author()); ?> · <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('F j, Y')); ?></time>
        </p>
      </div>
    </header>

    <div class="wrap max-w-[900px]">
      <?php if (has_post_thumbnail()) : ?>
        <?php the_post_thumbnail('large', array('class' => 'postal mb-10 aspect-[16/9] w-full rounded-[32px] object-cover')); ?>
      <?php else : ?>
        <?php bobalicious_photo_slot('Foto destacada del artículo (imagen destacada en WordPress)', 'postal mb-10 aspect-[16/9] w-full rounded-[32px]', 'from-[#b9a3dc] to-[#e7a6cb]', bobalicious_stock_key_for_post()); ?>
      <?php endif; ?>

      <div class="prose prose-lg max-w-none pb-16 prose-headings:font-display prose-headings:text-boba prose-h2:text-[32px] prose-h2:leading-tight prose-h3:text-2xl prose-p:text-tapioca prose-strong:text-boba prose-a:text-boba prose-a:decoration-sakura prose-a:decoration-2 prose-a:underline-offset-4 prose-li:text-tapioca prose-th:text-boba md:prose-h2:text-[40px] md:pb-20">
        <?php the_content(); ?>
      </div>
    </div>
  </article>

  <?php
  // FAQ al final del artículo: complementa lo que el artículo ya responde (inc/faq.php)
  get_template_part('template-parts/page-faq', null, array('id' => 'post', 'spacing' => 'pb-14 md:pb-20', 'questions' => bobalicious_post_faq_questions()));
  ?>

<?php endwhile;

get_template_part('template-parts/combo-band', null, array(
  'eyebrow'  => 'The Broadway combo',
  'title'    => 'One boba. One donut. One sweet memory.',
  'text'     => 'Add a mochi donut to any drink. Crispy outside, soft and chewy inside, and every one has its own flavor and topping. Together, they\'re the photo of the day.',
  'button'   => 'Add a Donut to My Order',
  'location' => 'journal_combo',
));
?>
<div class="pt-16 md:pt-20">
  <?php get_template_part('template-parts/explore-links'); ?>
</div>

<?php
get_footer();
