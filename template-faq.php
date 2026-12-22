<?php
/**
 * Template Name: FAQ
 * Página /faq/ (BRIEF 4.10): preguntas reales con respuestas de 1–2 frases y schema FAQPage.
 * Las preguntas viven en inc/faq.php; las que tienen [PENDIENTE]/[CONFIRMAR] no se muestran hasta que se confirmen.
 * TODO: el brief no define H1 para /faq/; se usa "Good to know" (título aprobado del bloque FAQ del Home).
 */
get_header();
?>

<section class="confetti confetti-center bg-foam pt-10 pb-10 md:pt-16 md:pb-14">
  <div class="wrap text-center">
    <h1 class="display text-[48px] text-boba md:text-[80px]">Good to know</h1>
  </div>
</section>

<section class="pb-14 md:pb-20" aria-label="Frequently asked questions">
  <div class="wrap">
    <?php get_template_part('template-parts/faq-list'); ?>
  </div>
</section>

<!-- Los dos objetivos del sitio (BRIEF 2): pedir y visitar -->
<section class="pb-16 md:pb-20">
  <div class="wrap">
    <div data-tilt class="card-shadow relative mx-auto mt-16 flex max-w-[900px] flex-col items-center gap-6 rounded-[36px] bg-boba p-[30px] text-center text-white md:p-11">
      <?php bobalicious_bear('peek-ledge', 'pointer-events-none absolute right-10 bottom-full w-[110px] translate-y-[16%] md:w-[140px]'); ?>
      <a href="<?php echo esc_attr(bobalicious_tel_url()); ?>" class="font-display text-2xl font-bold hover:text-sakura" data-location="faq">📞 <?php echo esc_html(bobalicious_config('phone_display')); ?></a>
      <div class="flex w-full flex-col justify-center gap-3.5 sm:w-auto sm:flex-row">
        <a href="<?php echo esc_url(bobalicious_toast_url('order', 'faq')); ?>" class="btn btn-sakura" <?php echo bobalicious_toast_attrs('faq'); ?>>Order Ahead for Pickup</a>
        <a href="<?php echo esc_url(home_url('/visit/')); ?>" class="btn btn-white">Plan Your Visit</a>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
