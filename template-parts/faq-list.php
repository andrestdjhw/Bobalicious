<?php
/**
 * Acordeón de FAQ + schema FAQPage (BRIEF 4.10).
 * $args['limit'] = cuántas (Home: 4) · $args['questions'] = preguntas exactas para la FAQ de una página.
 */
$faqs = bobalicious_faqs($args['limit'] ?? null, $args['questions'] ?? null);

foreach ($faqs['todos'] as $todo) {
  echo "\n<!-- TODO: FAQ omitida: " . esc_html($todo) . " -->";
}
?>
<div class="mx-auto max-w-[900px] space-y-3">
  <?php foreach ($faqs['items'] as $faq) : ?>
    <details class="faq-item card px-7 py-[22px]">
      <summary class="text-[19px] font-bold">
        <span><?php echo esc_html($faq['q']); ?></span>
        <span class="faq-icon" aria-hidden="true">+</span>
      </summary>
      <p class="mt-3 text-[17px] leading-relaxed text-ink-soft"><?php echo esc_html($faq['a']); ?></p>
    </details>
  <?php endforeach; ?>
</div>
<?php bobalicious_print_jsonld(bobalicious_faq_schema($faqs['items'])); ?>
