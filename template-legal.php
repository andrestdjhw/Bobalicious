<?php
/**
 * Template Name: Legal
 * Privacy Policy (/privacy-policy/) y Terms and Conditions (/terms/). BRIEF 5.8 y 5.9.
 * Cubren: EmailJS (formulario y "Something else" del chat), reCAPTCHA, cookies/GTM (GA4, Meta Pixel con consentimiento),
 * Toast (pedidos, pagos, gift cards, rewards), Uber Eats/DoorDash, Google Maps, reseñas (Trustindex). Si se agrega
 * otro servicio que reciba datos, agregarlo al texto de la página.
 * El texto vive en el editor de WordPress (lo puede ajustar quien revise lo legal);
 * "Last updated" sale de la fecha de última modificación de la página.
 * TODO: [CONFIRMAR] Publicadas el 22 dic 2026 a pedido de 828; falta la revisión de quien lleve lo legal y el correo del negocio.
 */
get_header();
?>

<?php while (have_posts()) : the_post(); ?>
  <section class="bg-foam pt-10 pb-8 md:pt-16 md:pb-10">
    <div class="wrap max-w-[820px]">
      <h1 class="display text-[44px] text-boba md:text-[64px]"><?php the_title(); ?></h1>
      <p class="mt-4 text-base font-semibold text-ink-soft">
        Last updated: <time datetime="<?php echo esc_attr(get_the_modified_date('c')); ?>"><?php echo esc_html(get_the_modified_date('F j, Y')); ?></time>
      </p>
      <?php if ('publish' !== get_post_status()) : ?>
        <?php bobalicious_placeholder('[CONFIRMAR] Borrador legal (BRIEF 5.8 / 5.9): revisión de 828 antes de publicar.', 'mt-6 py-4'); ?>
      <?php endif; ?>
    </div>
  </section>

  <section class="pb-16 md:pb-24">
    <div class="wrap max-w-[820px]">
      <div class="prose prose-lg max-w-none prose-headings:font-display prose-headings:text-boba prose-a:text-boba prose-a:decoration-sakura prose-a:decoration-2 prose-a:underline-offset-4 prose-strong:text-tapioca">
        <?php the_content(); ?>
      </div>
    </div>
  </section>
<?php endwhile; ?>

<?php
get_footer();
