<?php
/**
 * Template Name: Thank You
 * Página /thank-you/ (BRIEF 4.13): destino del formulario de Contact. noindex y fuera del sitemap (inc/seo.php).
 */
get_header();
?>

<section class="confetti confetti-center bg-foam py-16 md:py-28">
  <div class="wrap max-w-[760px] text-center">
    <?php bobalicious_bear('dance', 'boba-float mx-auto mb-6 w-[120px] md:w-[150px]', false); ?>
    <h1 class="display text-[44px] text-boba md:text-[72px]">Thanks! We got your message.</h1>
    <p class="mx-auto mt-5 max-w-[560px] text-lg leading-relaxed md:text-xl">We'll reply within one business day. While you wait, why not grab a drink?</p>
    <a href="<?php echo esc_url(bobalicious_toast_url('order', 'thank_you')); ?>" class="btn btn-boba mt-8" <?php echo bobalicious_toast_attrs('thank_you'); ?>>Order Ahead</a>
  </div>
</section>

<?php
get_footer();
