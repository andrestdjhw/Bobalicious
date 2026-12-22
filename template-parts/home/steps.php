<?php /** Home 8 — Your drink, your rules (3 pasos). */ ?>
<section class="py-14 md:py-20" aria-labelledby="steps-title">
  <div class="wrap">
    <div class="mb-[34px] flex flex-col items-start gap-3.5 md:flex-row md:items-end md:justify-between">
      <h2 id="steps-title" class="display text-[40px] text-boba md:text-[56px]">Your drink, your rules</h2>
      <a href="<?php echo esc_url(bobalicious_toast_url('order', 'home_steps')); ?>" class="btn btn-boba" <?php echo bobalicious_toast_attrs('home_steps'); ?>>Start Your Order</a>
    </div>
    <div class="grid gap-6 md:grid-cols-3">
      <div class="card p-8">
        <div class="mb-4 flex size-16 items-center justify-center rounded-full bg-lavender font-display text-[30px] font-bold">1</div>
        <h3 class="mb-2 font-display text-[28px] font-bold text-boba">Pick a base</h3>
        <p class="text-[17px] leading-normal text-ink-soft">Fruit tea, milk tea, lemonade, smoothie, slushie or coffee.</p>
      </div>
      <div class="card p-8">
        <div class="mb-4 flex size-16 items-center justify-center rounded-full bg-sakura font-display text-[30px] font-bold">2</div>
        <h3 class="mb-2 font-display text-[28px] font-bold text-boba">Make it yours</h3>
        <?php if (bobalicious_confirmed('customization')) : ?>
          <p class="text-[17px] leading-normal text-ink-soft">Choose your sweetness and ice, then add boba or popping boba.</p>
        <?php else : ?>
          <!-- TODO: [CONFIRMAR toppings y personalización] "Choose your sweetness and ice, then add boba or popping boba." -->
        <?php endif; ?>
      </div>
      <div class="card p-8">
        <div class="mb-4 flex size-16 items-center justify-center rounded-full bg-ube font-display text-[30px] font-bold">3</div>
        <h3 class="mb-2 font-display text-[28px] font-bold text-boba">Snap it, sip it</h3>
        <p class="text-[17px] leading-normal text-ink-soft">Tag us and we might repost you.</p>
      </div>
    </div>
  </div>
</section>
