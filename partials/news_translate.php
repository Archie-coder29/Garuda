<?php
$params = $_GET;
unset($params['lang'], $params['article']);
?>
<div class="fixed bottom-5 right-5 z-[70]" id="langSwitcher">
  <details class="rounded-2xl bg-surface-container-lowest border border-surface-container shadow-lg p-3">
    <summary class="cursor-pointer font-label-md font-semibold text-primary">Article language</summary>
    <div class="flex flex-col gap-2 pt-3">
      <?php foreach (['en' => 'English', 'id' => 'Bahasa Indonesia'] as $code => $label): ?>
      <a href="?<?= htmlspecialchars(http_build_query(array_merge($params, ['lang' => $code]))) ?>"<?= $articleLanguage === $code ? ' aria-current="true"' : '' ?> class="hover:underline"><?= $label ?></a>
      <?php endforeach; ?>
      <?php if (!empty($translationUnavailable)): ?>
      <p class="max-w-52 text-xs text-on-surface-variant">Translation is unavailable. Showing the available article text.</p>
      <?php endif; ?>
    </div>
  </details>
</div>
