<?php
/**
 * Template Name: Rewards & Gift Cards
 * Título "Boba Perks" (pedido de 828, dic 2026; BRIEF decía "Rewards & Gift Cards"). URL sigue en /rewards/.
 * Página /rewards/ (BRIEF 4.9). Lealtad y tarjetas de regalo viven en Toast; aquí solo se explican y se enlazan.
 * Los botones salen solo con el link real de Toast (sin respaldo: el respaldo de otras páginas es esta misma).
 */
get_header();

$loyalty    = bobalicious_toast_url('loyalty', 'rewards_page');
$gift_cards = bobalicious_toast_url('gift_cards', 'rewards_page');
?>

<section class="confetti bg-foam pt-10 pb-24 md:pt-16 md:pb-20">
  <div class="wrap grid items-center gap-12 lg:grid-cols-[1.1fr_1fr]">
    <h1 class="display text-[48px] text-boba md:text-[80px]">Boba Perks</h1>
    <div class="relative mx-auto w-[88%] max-w-[440px]" aria-hidden="true">
    <div data-tilt class="tilt-dark relative flex h-[180px] rotate-[-5deg] items-end overflow-hidden rounded-[28px] bg-boba p-[26px] shadow-[0_24px_40px_rgba(25,24,23,0.25)] md:h-[260px]">
      <div class="absolute -top-[30px] -right-[30px] size-[180px] rounded-full bg-sakura"></div>
      <div class="absolute -bottom-10 left-1/3 size-[90px] rounded-full bg-ube/60"></div>
      <img src="<?php echo esc_url(get_theme_file_uri('/assets/img/logo-wordmark.png')); ?>" alt="" width="754" height="120" class="absolute top-6 left-[26px] h-12 w-auto brightness-0 invert md:h-[70px]">
      <b class="relative font-display text-[26px] text-white">Gift Card · Rewards</b>
    </div>
    <?php bobalicious_bear('heart', 'boba-float absolute -right-3 -bottom-[84px] w-[76px] rotate-[6deg] md:-right-10 md:-bottom-16 md:w-[140px]', false); ?>
    </div>
  </div>
</section>

<section class="pb-14 md:pb-20">
  <div class="wrap grid gap-6 md:grid-cols-2">
    <div data-tilt class="card-shadow rounded-[36px] bg-lavender p-[30px] md:p-11" aria-labelledby="rewards-title">
      <h2 id="rewards-title" class="display mb-4 text-[36px] text-tapioca md:text-[48px]">Bobalicious Rewards</h2>
      <p class="text-lg leading-relaxed">Earn toward rewards every time you order, in the shop or online. Sign up once, then just give your phone number at the counter.</p>
      <!-- TODO: [CONFIRMAR mecánica: puntos por dólar y premio] agregar aquí cuando confirmed.rewards_mechanic = true -->
      <?php if ($loyalty) : ?>
        <a href="<?php echo esc_url($loyalty); ?>" class="btn btn-boba mt-7 w-full sm:w-auto" <?php echo bobalicious_toast_attrs('rewards_page', 'rewards_click'); ?>>Join Rewards</a>
      <?php else : ?>
        <!-- TODO: [PENDIENTE: link de alta en Toast Loyalty] botón "Join Rewards" -->
        <?php bobalicious_placeholder('[PENDIENTE: link de Toast Loyalty] botón "Join Rewards"', 'mt-7 py-4'); ?>
      <?php endif; ?>
    </div>

    <div id="gift-cards" data-tilt class="card-shadow scroll-mt-28 rounded-[36px] bg-boba p-[30px] text-white md:scroll-mt-32 md:p-11" aria-labelledby="gift-title">
      <h2 id="gift-title" class="display mb-4 text-[36px] md:text-[48px]">Gift Cards</h2>
      <p class="text-lg leading-relaxed text-lilac-text">
        The easiest gift for anyone who loves boba.
        <?php if (bobalicious_confirmed('egift')) : ?>
          Buy one online and send it by text or email.
        <?php else : ?>
          <!-- TODO: [CONFIRMAR eGift] "Buy one online and send it by text or email." -->
        <?php endif; ?>
      </p>
      <?php if ($gift_cards) : ?>
        <a href="<?php echo esc_url($gift_cards); ?>" class="btn btn-sakura mt-7 w-full sm:w-auto" <?php echo bobalicious_toast_attrs('rewards_page', 'giftcard_click'); ?>>Buy a Gift Card</a>
      <?php else : ?>
        <!-- TODO: [PENDIENTE: link del eGift Card Shop de Toast] botón "Buy a Gift Card" -->
        <?php bobalicious_placeholder('[PENDIENTE: link del eGift Card Shop] botón "Buy a Gift Card"', 'mt-7 py-4 text-tapioca'); ?>
      <?php endif; ?>
    </div>
  </div>
  <p class="wrap mt-6 text-center text-sm text-ink-soft">Rewards and gift cards are managed securely through Toast.</p>
</section>

<?php get_template_part('template-parts/page-faq', null, array('id' => 'rewards', 'questions' => array(
  'Do you have a rewards program?',
  'How do I earn rewards?',
  'Do you have gift cards?',
  'Can I send a gift card by text or email?',
  'Are rewards and gift cards secure?',
))); ?>

<?php get_template_part('template-parts/home/reviews', null, array('location' => 'rewards_reviews')); ?>

<?php
// El combo va en cada página (BRIEF 2); copy aprobado del Home (4.1, sección 6).
get_template_part('template-parts/combo-band', null, array(
  'eyebrow'  => 'The Broadway combo',
  'title'    => 'One boba. One donut. One sweet memory.',
  'text'     => 'Add a mochi donut to any drink. Crispy outside, soft and chewy inside, and every one has its own flavor and topping. Together, they\'re the photo of the day.',
  'button'   => 'Add a Donut to My Order',
  'location' => 'rewards_combo',
));
?>
<div class="pt-16 md:pt-20"></div>

<?php
get_footer();
