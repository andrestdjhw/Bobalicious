    </main>

    <?php
    // Reseñas en todas las páginas salvo Contact, legales y 404 (y donde la plantilla ya las puso más arriba).
    if (
      empty($GLOBALS['bobalicious_reviews_shown'])
      && !is_404()
      && !is_page_template(array('template-contact.php', 'template-legal.php'))
    ) {
      $reviews_page = is_singular('post') ? 'journal_post' : str_replace('-', '_', (string) get_post_field('post_name', get_queried_object_id()));
      get_template_part('template-parts/home/reviews', null, array('location' => ($reviews_page ?: 'page') . '_reviews'));
    }

    // Banda de UGC antes del footer en todas las páginas, salvo el Home (trae su propia versión, sección 12) y las legales.
    if (!is_front_page() && !is_page_template('template-legal.php')) {
      get_template_part('template-parts/ugc-band', null, array('title' => 'Share your Bobalicious moment'));
    }
    ?>

    <!-- Footer (React). El HTML de adentro es respaldo sin JS (NAP para buscadores); React lo reemplaza. -->
    <div id="bobalicious-footer">
      <footer class="bg-tapioca py-16 text-[#e8e2f3]">
        <div class="wrap">
          <p class="font-display text-lg text-white"><?php echo esc_html(bobalicious_config('tagline')); ?></p>
          <address class="mt-3 not-italic"><?php echo esc_html(bobalicious_address_line()); ?> · <a href="<?php echo esc_attr(bobalicious_tel_url()); ?>"><?php echo esc_html(bobalicious_config('phone_display')); ?></a></address>
          <ul class="mt-4 flex flex-wrap gap-x-5">
            <?php foreach (bobalicious_js_data()['footerLinks'] as $link) : ?>
              <li><a href="<?php echo esc_url($link['url']); ?>"><?php echo esc_html($link['label']); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </footer>
    </div>

    <?php if (bobalicious_config('chatbot')) : ?>
      <!-- Chatbot (React: src/components/Chatbot.js; guion BRIEF 5.1). Se apaga con 'chatbot' => false en inc/config.php -->
      <div id="bobalicious-chatbot"></div>
    <?php endif; ?>

    <?php if (array_filter((array) bobalicious_config('delivery_links'))) : ?>
      <!-- Botones flotantes de delivery (React: src/components/DeliveryButtons.js; links en 'delivery_links' de inc/config.php) -->
      <div id="bobalicious-delivery"></div>
    <?php endif; ?>

    <?php $cookies = bobalicious_config('cookies'); if (!empty($cookies['banner'])) : ?>
      <!-- Aviso de cookies (React: src/components/CookieBanner.js; BRIEF 5.4) -->
      <div id="bobalicious-cookies"></div>
    <?php endif; ?>

    <?php wp_footer(); ?>
  </body>
</html>
