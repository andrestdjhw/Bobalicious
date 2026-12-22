<?php
/** Home 10 — Rewards (fondo Lavender Milk). */
$loyalty    = bobalicious_rewards_url('home_rewards');
$gift_cards = bobalicious_gift_card_url('home_rewards');
?>
<section class="bg-lavender py-14 md:py-20" aria-labelledby="rewards-title">
  <div class="wrap grid items-center gap-10 md:grid-cols-[1.2fr_1fr]">
    <div>
      <h2 id="rewards-title" class="display mb-3.5 text-[40px] text-tapioca md:text-[58px]">Drinks on us, eventually.</h2>
      <p class="mb-[26px] text-[19px] leading-[1.55]">Join Bobalicious Rewards and earn toward free drinks every time you order. Gift cards work in the shop and online.</p>
      <!-- TODO: [PENDIENTE: links de Toast Loyalty y eGift Card Shop] mientras falten, los botones van a /rewards/ -->
      <div class="flex flex-col gap-3.5 sm:flex-row">
        <a href="<?php echo esc_url($loyalty); ?>" class="btn btn-boba" data-track="rewards_click" data-location="home_rewards" <?php echo str_contains($loyalty, 'toasttab') ? 'target="_blank" rel="noopener" data-external="toast"' : ''; ?>>Join Rewards</a>
        <a href="<?php echo esc_url($gift_cards); ?>" class="btn btn-white" data-track="giftcard_click" data-location="home_rewards" <?php echo str_contains($gift_cards, 'toasttab') ? 'target="_blank" rel="noopener" data-external="toast"' : ''; ?>>Buy a Gift Card</a>
      </div>
    </div>
    <div data-tilt class="tilt-dark relative mx-auto flex h-[190px] w-full max-w-[420px] -rotate-[5deg] items-end overflow-hidden rounded-[28px] bg-boba p-[26px] shadow-[0_24px_40px_rgba(25,24,23,0.25)] md:h-[260px]" aria-hidden="true">
      <div class="absolute -top-[30px] -right-[30px] size-[180px] rounded-full bg-sakura"></div>
      <img src="<?php echo esc_url(get_theme_file_uri('/assets/img/logo-wordmark.png')); ?>" alt="" width="754" height="120" loading="lazy" class="absolute top-6 left-[26px] h-12 w-auto brightness-0 invert md:h-[70px]">
      <b class="relative font-display text-[26px] text-white">Gift Card · Rewards</b>
    </div>
  </div>
</section>
