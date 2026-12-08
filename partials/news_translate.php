<?php
$params = $_GET;
unset($params['lang'], $params['article']);
?>
<details class="relative shrink-0" id="langSwitcher">
  <summary class="flex h-11 w-11 list-none cursor-pointer items-center justify-center rounded-full text-primary hover:bg-primary-container/15 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary transition-colors" aria-label="Article language" title="Article language">
    <span class="material-symbols-outlined text-[24px]" aria-hidden="true">translate</span>
  </summary>
  <div class="absolute right-0 top-full z-10 mt-1 flex w-52 flex-col rounded-xl border border-surface-container bg-surface-container-lowest p-2 shadow-lg">
    <?php foreach (['en' => 'English', 'id' => 'Bahasa Indonesia'] as $code => $label): ?>
    <a href="?<?= htmlspecialchars(http_build_query(array_merge($params, ['lang' => $code]))) ?>"<?= $articleLanguage === $code ? ' aria-current="true"' : '' ?> class="rounded-lg px-3 py-2 hover:bg-primary-container/15 aria-[current=true]:font-semibold aria-[current=true]:text-primary"><?= $label ?></a>
    <?php endforeach; ?>
    <?php if (!empty($translationUnavailable)): ?>
    <p class="px-3 py-2 text-xs text-on-surface-variant">Translation is unavailable. Showing the available article text.</p>
    <?php endif; ?>
  </div>
</details>
