<?php /** Home 11 — Good to know: 8 preguntas generales de la FAQ (inc/faq.php); la lista completa está en /faq/. */ ?>
<section class="py-14 md:py-20" aria-labelledby="faq-title">
  <div class="wrap">
    <h2 id="faq-title" class="display mb-[34px] text-center text-[40px] text-boba md:text-[56px]">Good to know</h2>
    <?php get_template_part('template-parts/faq-list', null, array('questions' => array(
      'Can I order ahead?',
      'What is boba?',
      'Is boba tea caffeinated?',
      'What are mochi donuts?',
      'What else is on the menu besides boba?',
      'Can I add a mochi donut to my drink?',
      'Where are you located?',
      'Do you have a rewards program?',
    ))); ?>
  </div>
</section>
