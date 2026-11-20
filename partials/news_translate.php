<?php
/**
 * Language switcher (auto-translate) — News pages only.
 * Include this on news.php / articles.php, right after the shared header.
 * Renders a floating translate button (bottom-right) + the hidden Google widget.
 */
?>
<!-- Floating language switcher (News pages only) -->
<div class="fixed bottom-5 right-5 z-[70]" id="langSwitcher">
  <div id="langMenu" class="hidden mb-2 w-44 bg-surface-container-lowest rounded-2xl shadow-[0_8px_24px_rgba(0,0,0,0.18)] border border-surface-container overflow-hidden">
    <button type="button" onclick="setSiteLang('id')" class="w-full text-left px-4 py-3 font-label-md text-on-surface hover:bg-surface-container transition-colors flex items-center gap-2"><span>🇮🇩</span> Bahasa Indonesia</button>
    <button type="button" onclick="setSiteLang('en')" class="w-full text-left px-4 py-3 font-label-md text-on-surface hover:bg-surface-container transition-colors flex items-center gap-2"><span>🇬🇧</span> English</button>
  </div>
  <button type="button" onclick="document.getElementById('langMenu').classList.toggle('hidden')" aria-label="Change language"
    class="flex items-center gap-2 px-4 h-12 rounded-full bg-primary text-on-primary shadow-[0_6px_20px_rgba(122,88,47,0.35)] hover:bg-primary-container hover:text-on-primary-container transition-colors font-label-md font-semibold">
    <span class="material-symbols-outlined text-[22px]">translate</span>
    <span>Translate</span>
  </button>
</div>

<!-- Hidden Google Translate widget: performs the actual translation -->
<div id="google_translate_element" style="display:none;"></div>
<style>
.goog-te-banner-frame.skiptranslate { display: none !important; }
body { top: 0 !important; position: static !important; }
.goog-te-gadget { height: 0; overflow: hidden; }
.skiptranslate iframe { display: none !important; }
</style>
<script>
function googleTranslateElementInit() {
  new google.translate.TranslateElement({ pageLanguage: 'id', includedLanguages: 'id,en', autoDisplay: false }, 'google_translate_element');
}
function setSiteLang(lang) {
  var expireOld = 'expires=Thu, 01 Jan 1970 00:00:00 UTC;';
  document.cookie = 'googtrans=; ' + expireOld + ' path=/;';
  document.cookie = 'googtrans=; ' + expireOld + ' path=/; domain=' + window.location.hostname + ';';
  if (lang !== 'id') { document.cookie = 'googtrans=/id/' + lang + '; path=/;'; }
  window.location.reload();
}
document.addEventListener('click', function (e) {
  var box = document.getElementById('langSwitcher');
  var menu = document.getElementById('langMenu');
  if (box && menu && !box.contains(e.target)) { menu.classList.add('hidden'); }
});
</script>
<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
