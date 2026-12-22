<?php
/**
 * Template Name: Our Story
 * Página /our-story/ (BRIEF 4.11): E-E-A-T y "no somos cadena".
 * La historia vive en el contenido de la página (wp-admin), para cambiarla sin tocar el tema.
 * TODO: [PENDIENTE: historia real, 150–250 palabras] El texto actual es PROVISIONAL (solo hechos confirmados + concepto de marca).
 *       Preguntas para el cliente: quiénes son, de dónde vienen, por qué boba, cuándo abrieron en Broadway,
 *       qué bebida crearon primero, qué les gusta que la gente pida.
 * TODO: [PENDIENTE: foto de los dueños en el mostrador, 1600×2000] Publicada el 22 dic 2026 a pedido de 828 con la foto del interior
 *       y la historia provisional; al llegar la foto, ponerla como imagen destacada.
 */
get_header();
?>

<section class="confetti bg-foam pt-10 pb-10 md:pt-16 md:pb-14">
  <div class="wrap">
    <h1 class="display max-w-[900px] text-[48px] text-boba md:text-[80px]">Not a Chain. Just Us, on Broadway.</h1>
  </div>
</section>

<section class="pb-14 md:pb-20">
  <div class="wrap grid items-start gap-12 lg:grid-cols-[1.25fr_1fr] lg:gap-16">
    <article class="prose prose-lg max-w-none prose-p:leading-relaxed prose-p:text-tapioca prose-strong:text-boba prose-a:text-boba prose-a:decoration-sakura prose-a:decoration-2 prose-a:underline-offset-4">
      <?php
      while (have_posts()) {
        the_post();
        the_content();
      }
      ?>
    </article>

    <figure class="lg:sticky lg:top-28">
      <?php if (has_post_thumbnail()) : ?>
        <?php the_post_thumbnail('large', array('class' => 'postal aspect-[4/5] w-full rotate-2 rounded-[40px] object-cover')); ?>
      <?php else : ?>
        <?php // Mientras llega la foto de los dueños (imagen destacada), va la foto real del interior (inc/photos.php). Nunca stock aquí. ?>
        <?php bobalicious_photo_slot('Foto: los dueños en el mostrador, sonriendo (1600×2000) — usar como imagen destacada', 'postal aspect-[4/5] w-full rotate-2 rounded-[40px]', 'from-[#b9a3dc] to-[#e7a6cb]', 'interior'); ?>
      <?php endif; ?>
    </figure>
  </div>
</section>

<?php get_template_part('template-parts/page-faq', null, array('id' => 'story', 'questions' => array(
  'Is Bobalicious a chain?',
  'Who owns Bobalicious?',
  'When did you open on Broadway?',
  'Where are you located?',
  'What else is on the menu besides boba?',
))); ?>

<!-- Frase de cierre (BRIEF 4.11) -->
<section class="bg-boba py-14 text-white md:py-20">
  <div class="wrap text-center">
    <p class="display mx-auto max-w-[900px] text-[36px] md:text-[56px]">Every drink is made to order, right here at <span class="text-sakura">221 Broadway.</span></p>
    <div class="mt-10 flex flex-col justify-center gap-3.5 sm:flex-row">
      <a href="<?php echo esc_url(bobalicious_toast_url('order', 'our_story')); ?>" class="btn btn-sakura" <?php echo bobalicious_toast_attrs('our_story'); ?>>Order Ahead for Pickup</a>
      <a href="<?php echo esc_url(home_url('/visit/')); ?>" class="btn btn-white">Plan Your Visit</a>
    </div>
  </div>
</section>
<div class="pt-16 md:pt-20"></div>

<?php
get_footer();
