<?php
/**
 * Template Name: Contact
 * Página /contact/ (BRIEF 4.12): formulario corto (React: src/components/ContactForm.js) + datos del local.
 * TODO: [PENDIENTE: correo del negocio] Se configura en la plantilla de EmailJS; las claves van en inc/config.php › contact.
 */
$contact = bobalicious_contact_settings();
get_header();
?>

<section class="confetti confetti-center bg-foam pt-10 pb-8 md:pt-16 md:pb-12">
  <div class="wrap max-w-[860px] text-center">
    <h1 class="display text-[48px] text-boba md:text-[80px]">Say Hi</h1>
    <p class="mx-auto mt-5 max-w-[620px] text-lg leading-relaxed md:text-xl">Questions, group orders or press? Send us a note and we'll get back to you. For orders, the fastest way is online.</p>
  </div>
</section>

<section class="pb-16 md:pb-24" aria-label="Contact form">
  <div class="wrap grid items-start gap-8 lg:grid-cols-[1.6fr_1fr]">
    <div class="card p-6 md:p-10">
      <?php if (!$contact['ready']) : ?>
        <!-- TODO: [PENDIENTE: claves de EmailJS] Hasta llenarlas, el envío muestra el mensaje de error con el teléfono. -->
        <?php bobalicious_placeholder('[PENDIENTE] EmailJS: public key, service y template en inc/config.php › contact. reCAPTCHA v3 opcional.', 'mb-6 py-4'); ?>
      <?php endif; ?>
      <div id="bobalicious-contact-form">
        <noscript>
          <p class="text-lg">
            <a href="<?php echo esc_attr(bobalicious_tel_url()); ?>" class="font-bold text-boba underline"><?php echo esc_html(bobalicious_config('phone_display')); ?></a>
          </p>
        </noscript>
      </div>
    </div>

    <aside class="relative mt-24 rounded-[36px] bg-boba p-8 lg:mt-0 text-white md:p-10" aria-label="<?php echo esc_attr(bobalicious_config('name')); ?>">
      <?php bobalicious_bear('wave', 'boba-float pointer-events-none absolute -top-[78px] right-5 w-[96px] md:w-[110px]'); ?>
      <h2 class="display text-[32px] md:text-[40px]">Come say hi</h2>
      <ul class="mt-6 space-y-4 text-lg">
        <li>
          <a href="<?php echo esc_url(bobalicious_maps_url()); ?>" target="_blank" rel="noopener" class="hover:text-sakura" data-track="directions_click" data-location="contact_address">📍 <?php echo esc_html(bobalicious_address_line()); ?></a>
        </li>
        <li>
          <a href="<?php echo esc_attr(bobalicious_tel_url()); ?>" class="hover:text-sakura" data-location="contact">📞 <?php echo esc_html(bobalicious_config('phone_display')); ?></a>
        </li>
      </ul>
      <?php bobalicious_social_links('mt-6', 'contact_social'); ?>
      <div class="mt-8 flex flex-col gap-3.5">
        <a href="<?php echo esc_url(bobalicious_toast_url('order', 'contact')); ?>" class="btn btn-sakura" <?php echo bobalicious_toast_attrs('contact'); ?>>Order Ahead for Pickup</a>
        <a href="<?php echo esc_url(bobalicious_maps_url()); ?>" target="_blank" rel="noopener" class="btn btn-white" data-track="directions_click" data-location="contact">Get Directions</a>
      </div>
      <!-- Mapa de Google embebido con lazy-load (mismo que Visit) -->
      <?php bobalicious_map_embed('mt-8 aspect-[4/3] rounded-3xl border-4 border-white/90'); ?>
    </aside>
  </div>
</section>

<?php get_template_part('template-parts/page-faq', null, array('id' => 'contact', 'questions' => array(
  'What\'s the fastest way to order?',
  'What can I contact you about?',
  'How can I reach you?',
  'Do you have an email address?',
  'Where are you located?',
  'Do you take large group orders?',
))); ?>

<?php
get_footer();
