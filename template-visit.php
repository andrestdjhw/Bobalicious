<?php
/**
 * Template Name: Plan Your Visit
 * Página /visit/ (BRIEF 4.8): página clave del segundo objetivo (visitas al local).
 * El schema CafeOrCoffeeShop se imprime aquí también (inc/seo.php).
 */
get_header();

$c         = bobalicious_config();
$handle    = $c['instagram_handle'];
$is_admin  = current_user_can('edit_theme_options');
?>

<section class="bg-foam pt-10 pb-14 md:pt-16 md:pb-20">
  <div class="wrap">
    <h1 class="display max-w-[900px] text-[44px] text-boba md:text-[72px]">Plan Your Visit to 221 Broadway</h1>
    <p class="mt-5 max-w-[600px] text-lg leading-relaxed md:text-xl">Every trip deserves a sweet stop. Here's everything you need to make Bobalicious yours.</p>

    <!-- Bloque de datos con mapa; el oso (pose 02) se asoma sobre el borde de la tarjeta (BRIEF 8: uno por pantalla) -->
    <div class="relative mt-24 md:mt-28">
    <?php bobalicious_bear('peek-ledge', 'pointer-events-none absolute right-8 bottom-full z-10 w-[110px] translate-y-[16%] md:right-14 md:w-[150px]', false); ?>
    <div class="relative grid overflow-hidden rounded-[36px] border-[3px] border-lavender bg-white lg:grid-cols-[1fr_1.2fr]">
      <div class="p-[30px] md:p-11">
        <address class="space-y-4 text-lg not-italic">
          <a href="<?php echo esc_url(bobalicious_maps_url()); ?>" target="_blank" rel="noopener" class="flex items-start gap-3 font-semibold hover:text-boba" data-track="directions_click" data-location="visit_address">
            <span aria-hidden="true">📍</span><span><?php echo esc_html($c['address']['street']); ?><br><?php echo esc_html($c['address']['city'] . ', ' . $c['address']['region'] . ' ' . $c['address']['zip']); ?></span>
          </a>
          <a href="<?php echo esc_attr(bobalicious_tel_url()); ?>" class="flex items-center gap-3 font-semibold hover:text-boba" data-location="visit_info">
            <span aria-hidden="true">📞</span><?php echo esc_html($c['phone_display']); ?>
          </a>
          <?php if (bobalicious_confirmed('spanish')) : ?>
            <p class="flex items-center gap-3 font-semibold"><span aria-hidden="true">💬</span>Se habla español</p>
          <?php else : ?>
            <!-- TODO: [Se habla español — CONFIRMAR] -->
          <?php endif; ?>
        </address>

        <a href="<?php echo esc_url(bobalicious_maps_url()); ?>" target="_blank" rel="noopener" class="btn btn-boba mt-8 w-full text-lg sm:w-auto sm:px-10" data-track="directions_click" data-location="visit_info">Get Directions</a>

        <?php if (bobalicious_has_hours()) : ?>
          <div class="mt-10">
            <?php foreach ($c['hours'] as $season) : ?>
              <table class="mb-6 w-full max-w-[420px] text-left text-[15px]">
                <caption class="mb-2 text-left font-display text-xl font-bold text-boba"><?php echo esc_html($season['season']); ?></caption>
                <tbody>
                  <?php foreach (BOBALICIOUS_DAYS as $key => $day) : ?>
                    <tr class="border-b border-lavender-light">
                      <th scope="row" class="py-1.5 font-semibold"><?php echo esc_html($day); ?></th>
                      <td class="py-1.5 text-right"><?php echo esc_html(bobalicious_format_range($season['days'][$key] ?? null)); ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            <?php endforeach; ?>
            <p class="text-sm text-ink-soft">Hours change with the season. Check this page or our Google listing before you visit.</p>
          </div>
        <?php else : ?>
          <!-- TODO: [HOURS por temporada; tabla] + "Hours change with the season. Check this page or our Google listing before you visit." -->
          <?php bobalicious_placeholder('[PENDIENTE: horario por temporada] Tabla de horario — llenar "hours" en inc/config.php', 'mt-10 py-6'); ?>
        <?php endif; ?>
      </div>

      <!-- Mapa de Google embebido con lazy-load (BRIEF 4.8): el navegador lo carga al acercarse a la vista. -->
      <?php bobalicious_map_embed('min-h-[320px] lg:min-h-[400px]'); ?>
    </div>
    </div>
  </div>
</section>

<?php if (bobalicious_has_hours()) : ?>
  <!-- "Open now / Opens at …" se calcula en el navegador con el horario del tema (src/lib/openStatus.js) -->
  <section class="pb-14 md:pb-20" data-open-status hidden aria-labelledby="open-title">
    <div class="wrap">
      <div class="card flex flex-col items-start gap-4 p-8 md:flex-row md:items-center md:justify-between md:p-10">
        <h2 id="open-title" class="display text-[36px] text-boba md:text-[48px]">Open right now?</h2>
        <p class="flex items-center gap-3 font-display text-2xl font-bold" role="status">
          <span class="size-4 rounded-full" data-open-dot aria-hidden="true"></span>
          <span data-open-text></span>
        </p>
      </div>
    </div>
  </section>
<?php else : ?>
  <!-- TODO: H2 "Open right now?" se muestra solo con horario confirmado (BRIEF 4.8) -->
<?php endif; ?>

<?php
// Tarjetas visibles: "Skip the line" siempre; las demás según lo confirmado. Una sola tarjeta ocupa todo el ancho.
$interior = bobalicious_real_photo('interior');
$cards = 1 + (int) bobalicious_confirmed('large_groups') + (int) (bobalicious_confirmed('photo_wall') && $handle) + (int) ($is_admin || $interior);
?>
<?php get_template_part('template-parts/home/reviews', null, array('location' => 'visit_reviews')); ?>

<section class="pb-14 md:pb-20">
  <div class="wrap grid gap-6 <?php echo $cards > 1 ? 'md:grid-cols-2' : ''; ?>">
    <div data-tilt class="card-shadow rounded-[36px] bg-boba p-[30px] text-white md:p-11">
      <h2 class="display mb-4 text-[36px] md:text-[48px]">Skip the line</h2>
      <p class="mb-7 text-lg leading-relaxed text-lilac-text">Busy summer afternoon? Order ahead and pick up at the counter.</p>
      <a href="<?php echo esc_url(bobalicious_toast_url('order', 'visit_skip_line')); ?>" class="btn btn-sakura w-full sm:w-auto" <?php echo bobalicious_toast_attrs('visit_skip_line'); ?>>Order Ahead for Pickup</a>
    </div>

    <?php if (bobalicious_confirmed('large_groups')) : ?>
      <div class="card p-[30px] md:p-11">
        <h2 class="display mb-4 text-[36px] text-boba md:text-[48px]">Bringing the crew?</h2>
        <p class="text-lg leading-relaxed text-ink-soft">Big group? Order ahead so everything's ready when you walk in.</p>
        <!-- TODO: [CONFIRMAR: bebidas sin cafeína para niños] -->
      </div>
    <?php else : ?>
      <!-- TODO: [CONFIRMAR: bebidas sin cafeína para niños, pedidos grandes] H2 "Bringing the crew?" — Big group? Order ahead so everything's ready when you walk in. -->
    <?php endif; ?>

    <?php if (bobalicious_confirmed('photo_wall') && $handle) : ?>
      <div data-tilt class="card-shadow confetti-soft rounded-[36px] bg-sakura p-[30px] md:p-11">
        <h2 class="display mb-4 text-[36px] text-tapioca md:text-[48px]">Snap a sweet souvenir</h2>
        <p class="text-lg leading-relaxed">Our photo wall is made for sharing. Tag @<?php echo esc_html($handle); ?> and <?php echo esc_html($c['hashtag']); ?>, and we might repost you.</p>
      </div>
    <?php else : ?>
      <!-- TODO: [CONFIRMAR: mural, oso de neón o rincón de fotos] + [usuario de Instagram] H2 "Snap a sweet souvenir" -->
    <?php endif; ?>

    <!-- TODO: [PENDIENTE: estacionamiento, cuadra, referencias que el cliente confirme] H2 "Getting here" -->
    <?php if ($interior) : ?>
      <div data-tilt class="card-shadow relative aspect-[4/3] overflow-hidden rounded-[36px] bg-lavender-light md:aspect-auto md:min-h-[320px]">
        <img src="<?php echo esc_url($interior['src']); ?>"<?php if (!empty($interior['srcset'])) : ?> srcset="<?php echo esc_attr($interior['srcset']); ?>" sizes="(min-width: 768px) 50vw, 100vw"<?php endif; ?> alt="<?php echo esc_attr($interior['alt']); ?>" width="960" height="1280" loading="lazy" decoding="async" class="absolute inset-0 size-full object-cover">
      </div>
    <?php elseif ($is_admin) :
      bobalicious_placeholder('[PENDIENTE] H2 "Getting here": estacionamiento, cuadra, referencias', 'flex items-center justify-center py-10');
    endif; ?>
  </div>
</section>

<?php get_template_part('template-parts/page-faq', null, array('id' => 'visit', 'questions' => array(
  'Where are you located?',
  'What are your hours?',
  'Can I skip the line?',
  'How can I reach you?',
  'Do you take large group orders?',
  'Is there a photo wall?',
  'Are you open in winter?',
))); ?>

<?php
// El combo va en cada página (BRIEF 2); copy aprobado del Home (4.1, sección 6).
get_template_part('template-parts/combo-band', null, array(
  'eyebrow'  => 'The Broadway combo',
  'title'    => 'One boba. One donut. One sweet memory.',
  'text'     => 'Add a mochi donut to any drink. Crispy outside, soft and chewy inside, and every one has its own flavor and topping. Together, they\'re the photo of the day.',
  'button'   => 'Add a Donut to My Order',
  'location' => 'visit_combo',
));
?>
<div class="pt-16 md:pt-20"></div>

<?php
get_footer();
