<?php
require_once __DIR__ . '/seo.php';

/** Start a public page. $p is the page row. */
function page_head(array $p, bool $preview = false): void {
    global $__faqs; $__faqs = tok_deep(faqs_for_page((int)$p['id']));
    $solid = ($p['template'] === 'thanks');
    ?><!DOCTYPE html>
<html lang="<?= e(substr($p['locale'] ?: 'en-US', 0, 2)) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.className+=' js';setTimeout(function(){if(!window.__ready)document.documentElement.classList.add('fallback')},7000)</script>
<?= seo_head_tags($p, $preview, $__faqs) ?>
<meta name="theme-color" content="#090B14">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@500;700;800;900&family=IBM+Plex+Mono:wght@400;500&family=Manrope:wght@300..700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = { theme: { extend: {
  colors: { night:'#090B14', deep:'#11152A', panel:'#181D3A', volt:'#FFC933', voltd:'#B27A00', arc:'#8C7BFF', ember:'#FF6A45', cloud:'#EEF0F7', mist:'#DCE0EE', ink:'#0B0E1C' },
  fontFamily: { disp:['Big Shoulders Display','Impact','sans-serif'], mono:['IBM Plex Mono','monospace'], body:['Manrope','sans-serif'] }
}}}
</script>
<link rel="stylesheet" href="/assets/site.css">
</head>
<body class="bg-night text-cloud font-body antialiased">
<?php if ($preview): ?><div style="position:fixed;bottom:12px;left:50%;transform:translateX(-50%);z-index:9999;background:#FFC933;color:#090B14;padding:8px 18px;border-radius:99px;font:500 12px 'IBM Plex Mono',monospace;letter-spacing:.12em;text-transform:uppercase">Preview, not public</div><?php endif; ?>
<?php if (c('discourage') === '1' && is_admin()): ?><div style="position:fixed;top:0;left:0;right:0;z-index:9999;background:#b91c1c;color:#fff;text-align:center;padding:6px;font:500 12px 'Manrope',sans-serif">Search engines are discouraged for this site (set in SEO tools).</div><?php endif; ?>
<div id="prog" aria-hidden="true"><i></i></div>
<header id="hdr" class="fixed top-0 inset-x-0 z-50 <?= $solid ? 'solid' : '' ?>" data-solid="<?= $solid ? 1 : 0 ?>">
  <div class="hin">
    <a href="/" class="brandmark hlink leading-none whitespace-nowrap" aria-label="<?= e(c('brand')) ?> home">
      <?= brand_mark() ?>
      <span><span class="disp text-[1.15rem] md:text-[1.3rem] font-extrabold tracking-[.02em] block"><?= e(c('brand')) ?></span><span class="hidden md:block font-mono text-[.54rem] tracking-[.28em] uppercase opacity-60 mt-1"><?= e(c('city')) ?>, <?= e(c('state')) ?></span></span>
    </a>
    <nav class="navlinks hidden lg:flex items-center gap-1 hlink" aria-label="Main">
      <?php foreach (menu_items('header') as $m): ?><a href="<?= e($m['href']) ?>"><?= e($m['label']) ?></a><?php endforeach; ?>
    </nav>
    <div class="flex items-center gap-3">
      <a href="tel:<?= e(c('phone_raw')) ?>" class="hlink hidden xl:inline-flex items-center min-h-[2.75rem] whitespace-nowrap px-2"><?= e(c('phone')) ?></a>
      <a href="/#list" class="hbtn hidden lg:inline-flex" data-magnet>Request a quote</a>
      <button id="burger" class="lg:hidden" aria-label="Open menu" aria-expanded="false" aria-controls="mobileMenu"><span class="bars"><span></span><span></span></span></button>
    </div>
  </div>
</header>
<nav id="mobileMenu" class="lg:hidden fixed inset-0 z-40 px-5 pt-24 pb-8 overflow-y-auto" aria-label="Mobile">
  <div class="mm-bands" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></div>
  <div class="mm-body">
    <p class="mm-tag font-mono text-[.62rem] tracking-[.3em] uppercase text-volt px-2 mb-2">Circuits</p>
    <?php foreach (menu_items('header') as $m): ?><a class="mlink" href="<?= e($m['href']) ?>"><span><?= e($m['label']) ?></span><span class="mtog" aria-hidden="true"><i></i></span></a><?php endforeach; ?>
    <div class="mt-auto pt-8 grid gap-3">
      <a href="tel:<?= e(c('phone_raw')) ?>" class="btn btn-line w-full">Call <?= e(c('phone')) ?></a>
      <a href="/#list" class="btn btn-volt w-full mlq">Request a quote</a>
    </div>
  </div>
</nav>
<div id="cursor" class="hidden md:block fixed top-0 left-0 z-[90] pointer-events-none -translate-x-1/2 -translate-y-1/2" aria-hidden="true"></div>
<main>
<?php }

function page_foot(): void {
    $fb = tok_deep(block_get('footer')); $cols = [];
    foreach (db()->query("SELECT DISTINCT col FROM menus WHERE location='footer' ORDER BY sort,id")->fetchAll(PDO::FETCH_COLUMN) as $col) $cols[$col ?: 'Explore'] = [];
    foreach (menu_items('footer') as $m) $cols[$m['col'] ?: 'Explore'][] = $m;
    $consent = c('consent_required') === '1' && (trim(c('ga4')) || trim(c('gtm')) || trim(c('fb_pixel')));
    ?>
</main>
<div id="pickbar" class="glass-dark" role="status" aria-live="polite"><span><b id="pickn">0</b> <span id="pickl">jobs</span> on your list</span><a href="/#list" class="btn btn-volt !min-h-[2.75rem] !py-2 !px-5 !text-[.74rem]">Request a quote</a></div>
<footer class="relative bg-deep text-cloud mt-28 md:mt-40 overflow-hidden photo mx-2 md:mx-4 mb-2 md:mb-4 rounded-[2.5rem] md:rounded-[4rem]">
  <?= img('img/dusk-street-light.jpg', 'absolute inset-0 w-full h-full object-cover opacity-25', ['sizes' => '100vw']) ?>
  <div class="absolute inset-0 bg-gradient-to-b from-night via-night/80 to-night/95"></div>
  <?php trace_line('foot-trace'); ?>
  <div class="relative max-w-[88rem] mx-auto px-5 md:px-10 pt-20 md:pt-28 pb-6 md:pb-8">
    <div class="grid lg:grid-cols-12 gap-8 items-end mb-12">
      <p class="lg:col-span-8 disp text-[clamp(2.6rem,6vw,5.6rem)] leading-[.95] font-extrabold uppercase"><?= em($fb['title'] ?? 'Local power, *properly done*.') ?></p>
      <div class="lg:col-span-4 lg:text-right"><a href="/#list" class="btn btn-volt">Request a quote <span class="ar">&#8594;</span></a></div>
    </div>
    <div class="glass-dark !rounded-[2rem] md:!rounded-[3rem] p-7 md:p-12 grid md:grid-cols-12 gap-10 text-sm">
      <div class="md:col-span-4">
        <div class="flex items-center gap-3"><?= brand_mark() ?><div class="disp uppercase text-3xl font-extrabold tracking-[.02em]"><?= e(c('brand')) ?></div></div>
        <div class="font-mono text-[.6rem] tracking-[.35em] uppercase text-volt mt-3"><?= e(c('city')) ?>, <?= e(c('state')) ?></div>
        <p class="mt-6 text-cloud/70 leading-relaxed max-w-xs"><?= e($fb['blurb'] ?? '') ?></p>
        <?php if (trim(c('licence')) !== ''): ?><p class="mt-5 font-mono text-[.64rem] tracking-[.16em] uppercase text-cloud/55 leading-relaxed"><?= e(c('licence')) ?></p><?php endif; ?>
      </div>
      <?php foreach ($cols as $title => $items): ?>
      <div class="md:col-span-2"><div class="lbl light mb-6"><?= e($title) ?></div><ul class="space-y-1 text-cloud/80"><?php foreach ($items as $m): ?><li><a class="inline-flex items-center min-h-[2.75rem] hover:text-volt transition-colors" href="<?= e($m['href']) ?>"><?= e($m['label']) ?></a></li><?php endforeach; ?></ul></div>
      <?php endforeach; ?>
      <div class="md:col-span-3"><div class="lbl light mb-6">Get in touch</div>
        <ul class="space-y-4 text-cloud/85">
          <?php if (c('email')): ?><li><span class="block font-mono text-[.6rem] tracking-[.25em] uppercase text-cloud/45 mb-1">Email</span><a class="inline-flex items-center min-h-[2.75rem] hover:text-volt transition-colors break-all" href="mailto:<?= e(c('email')) ?>"><?= e(c('email')) ?></a></li><?php endif; ?>
          <?php if (c('phone')): ?><li><span class="block font-mono text-[.6rem] tracking-[.25em] uppercase text-cloud/45 mb-1">Phone</span><a class="inline-flex items-center min-h-[2.75rem] hover:text-volt transition-colors" href="tel:<?= e(c('phone_raw') ?: c('phone')) ?>"><?= e(c('phone')) ?></a></li><?php endif; ?>
          <?php if (c('hours')): ?><li><span class="block font-mono text-[.6rem] tracking-[.25em] uppercase text-cloud/45 mb-1">Hours</span><?= e(c('hours')) ?></li><?php endif; ?>
          <?php if (c('street')): ?><li><span class="block font-mono text-[.6rem] tracking-[.25em] uppercase text-cloud/45 mb-1">Address</span><?= e(c('street')) ?>, <?= e(c('city')) ?>, <?= e(c('state')) ?> <?= e(c('postal')) ?></li><?php endif; ?>
        </ul>
        <?php $soc = social_links(); if ($soc): ?><div class="flex flex-wrap gap-2 mt-3"><?php foreach ($soc as $s): ?><a class="soc" href="<?= e($s[1]) ?>" target="_blank" rel="noopener"><?= e($s[0]) ?></a><?php endforeach; ?></div><?php endif; ?>
      </div>
      <div class="md:col-span-3"><div class="lbl light mb-6">Service area</div><ul class="grid grid-cols-2 gap-x-4 text-cloud/80"><?php foreach (areas_list() as $a): ?><li><a class="inline-flex items-center min-h-[2.75rem] hover:text-volt transition-colors" href="/contact.php?city=<?= urlencode($a) ?>"><?= e($a) ?></a></li><?php endforeach; ?></ul></div>
    </div>
    <div class="glass-dark !rounded-[2rem] md:!rounded-full mt-4 px-6 md:px-9 py-4 flex flex-wrap items-center justify-between gap-3 text-xs tracking-wider text-cloud/65">
      <span>&copy; <?= date('Y') ?> <?= e(c('brand')) ?>. All rights reserved. Designed and developed by <a href="https://systematicitsolutions.com/" target="_blank" rel="noopener" class="inline-flex items-center min-h-[2.75rem] text-volt hover:text-cloud underline underline-offset-4 transition-colors">Systematic IT Solutions</a></span>
      <a href="#" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;" class="inline-flex items-center min-h-[2.75rem] hover:text-volt transition-colors font-mono tracking-[.2em] uppercase">Back to top &#8593;</a>
    </div>
  </div>
</footer>
<?php if ($consent): ?><div id="consent" style="display:none;position:fixed;left:12px;right:12px;bottom:12px;z-index:9998;max-width:520px;margin:auto" class="glass-dark !rounded-[2rem] px-6 py-4 text-sm text-cloud"><span>We use analytics cookies to improve this site.</span> <button type="button" onclick="localStorage.setItem('cookie_ok','1');window.__loadTracking&&window.__loadTracking();document.getElementById('consent').remove()" class="ml-3 underline text-volt min-h-[44px]">Accept</button> <button type="button" onclick="localStorage.setItem('cookie_ok','0');document.getElementById('consent').remove()" class="ml-2 underline min-h-[44px]">Decline</button></div><script>if(localStorage.getItem('cookie_ok')===null)document.getElementById('consent').style.display='block'</script><?php endif; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/lenis@1.1.13/dist/lenis.min.js"></script>
<script src="/assets/site.js"></script>
</body></html>
<?php }

/** Split a heading into words for the reveal animation. *word* pairs become glowing accents. */
function words(string $s): string {
    $out = []; $it = false;
    foreach (explode(' ', $s) as $x) {
        $open = str_starts_with($x, '*'); $close = (bool)preg_match('/\*[.,!?;:]*$/', $x) && strlen($x) > 1;
        if ($open) $it = true;
        $t = str_replace('*', '', $x); if ($t === '') continue;
        $out[] = '<span class="word-wrap"><span class="w inline-block">' . ($it ? '<em>' . e($t) . '</em>' : e($t)) . '</span></span>';
        if ($close) $it = false;
    }
    return implode(' ', $out);
}
function scrub_words(string $s): string { return implode(' ', array_map(fn($w) => '<span class="sw">' . e($w) . '</span>', explode(' ', $s))); }

/** A circuit line with a pulse that travels along it. Decorative. */
function trace_line(string $cls = ''): void { ?>
<svg class="trace <?= e($cls) ?>" viewBox="0 0 1600 120" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path class="t-base" d="M0 60 H260 L300 24 H700 L740 60 H1100 L1140 96 H1600" pathLength="1000"/><path class="t-pulse" d="M0 60 H260 L300 24 H700 L740 60 H1100 L1140 96 H1600" pathLength="1000"/></svg>
<?php }

function lead_form(string $source): void { ?>
<form action="/contact.php" method="post" class="space-y-6" id="leadform">
  <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
  <input type="hidden" name="source" value="<?= e($source) ?>">
  <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
  <input type="hidden" name="tasks" id="tasksField">
  <div class="grid sm:grid-cols-2 gap-x-6 gap-y-6">
    <label class="fld">Name<input required name="name" class="inp" autocomplete="name"></label>
    <label class="fld">Phone<input required name="phone" type="tel" class="inp" autocomplete="tel"></label>
    <label class="fld">Email (optional)<input name="email" type="email" class="inp" autocomplete="email"></label>
    <label class="fld">City<select name="city" class="inp"><?php foreach (areas_list() as $a): ?><option><?= e($a) ?></option><?php endforeach; ?><option>Other nearby area</option></select></label>
  </div>
  <label class="fld">What is going on?<textarea name="message" rows="3" class="inp" placeholder="What you noticed, where in the house, how long it has been happening, the best days for a visit"></textarea></label>
  <button class="btn btn-volt w-full !justify-between">Send my request <span class="ar">&#8594;</span></button>
  <p class="text-xs text-cloud/60 leading-relaxed">We only use your details to reply about this request.</p>
</form>
<?php }

function hero_banner(array $p, array $d): void {
    $img = $d['image'] ?? ''; ?>
<section class="relative min-h-[68svh] md:min-h-[72svh] bg-night text-cloud overflow-hidden flex items-end photo rounded-b-[2.5rem] md:rounded-b-[4rem]">
  <?= img($img, 'absolute inset-0 w-full h-[118%] object-cover', ['eager' => true, 'attr' => ' data-parallax="70"', 'sizes' => '100vw']) ?>
  <div class="absolute inset-0 bg-gradient-to-t from-night via-night/70 to-night/60"></div>
  <div class="absolute inset-0 hero-glow"></div>
  <?php trace_line('hero-trace'); ?>
  <div class="relative w-full max-w-[88rem] mx-auto px-5 md:px-10 pb-20 md:pb-28 pt-40">
    <p class="hero-in inline-flex glass-dark !rounded-full px-5 py-2 lbl light"><?= e(($d['kicker'] ?? '') !== '' ? $d['kicker'] : $p['title']) ?></p>
    <h1 data-words class="disp uppercase text-[clamp(2.7rem,7vw,6.6rem)] mt-7 leading-[.93] font-extrabold max-w-5xl"><?= words($p['h1']) ?></h1>
    <?php if (!empty($d['sub'])): ?><p class="hero-in mt-7 text-base md:text-lg text-cloud/80 max-w-xl leading-relaxed"><?= e($d['sub']) ?></p><?php endif; ?>
  </div>
</section>
<?php }

function cta_band(array $own = []): void {
    $b = tok_deep(block_get('cta')); $title = trim($own['title'] ?? '') !== '' ? $own['title'] : ($b['title'] ?? 'Got an electrical job waiting? *Flip the switch.*'); ?>
<section id="cta" class="relative mt-28 md:mt-40 bg-night text-cloud overflow-hidden photo mx-2 md:mx-4 rounded-[2.5rem] md:rounded-[4rem]">
  <?= img('img/porch-lanterns.jpg', 'absolute inset-0 w-full h-full object-cover opacity-40', ['attr' => ' data-zoom', 'sizes' => '100vw']) ?>
  <div class="absolute inset-0 bg-gradient-to-br from-night/90 via-deep/70 to-night/90"></div>
  <div class="cta-glow" aria-hidden="true"></div>
  <?php trace_line('cta-trace'); ?>
  <div class="relative max-w-[88rem] mx-auto px-4 md:px-10 py-16 md:py-32"><div class="glass-dark !rounded-[2.2rem] md:!rounded-[3.5rem] px-5 py-16 md:py-24 text-center">
    <button type="button" id="bigSwitch" class="bswitch mx-auto" aria-pressed="false" aria-label="Flip the switch"><span class="bs-track"><i class="bs-knob"></i></span><span class="bs-txt"><span class="off">Flip the switch</span><span class="on">Lights on</span></span></button>
    <p data-rise class="lbl light justify-center mt-10"><?= e($b['kicker'] ?? 'Start here') ?></p>
    <h2 data-rise class="disp uppercase text-[clamp(2.6rem,6.6vw,6rem)] leading-[.95] mt-6 max-w-4xl mx-auto font-extrabold"><?= em($title) ?></h2>
    <div data-rise class="mt-12 flex flex-wrap justify-center gap-3"><a href="/#list" class="btn btn-volt"><?= e($b['btn'] ?? 'Request a quote') ?> <span class="ar">&#8594;</span></a><a href="tel:<?= e(c('phone_raw')) ?>" class="btn btn-line">Call <?= e(c('phone')) ?></a></div>
  </div></div>
</section>
<?php }

function faq_block(array $d = []): void {
    global $__faqs; if (empty($__faqs)) return; ?>
<section id="faq" class="relative mt-28 md:mt-44 mx-2 md:mx-4 rounded-[2.5rem] md:rounded-[4rem] bg-cloud text-ink overflow-hidden">
<div class="max-w-[88rem] mx-auto px-4 md:px-10 py-16 md:py-28 grid lg:grid-cols-12 gap-10 lg:gap-14">
  <div class="lg:col-span-4 px-1"><div class="lg:sticky lg:top-28"><p data-rise class="lbl">FAQ</p><h2 data-rise class="disp on-light uppercase text-[clamp(2.6rem,5vw,4.6rem)] leading-[.95] mt-6 font-extrabold"><?= em($d['title'] ?? 'Electrical questions, *answered*.') ?></h2>
  <a data-rise href="tel:<?= e(c('phone_raw')) ?>" class="btn btn-line dark mt-8">Call <?= e(c('phone')) ?></a></div></div>
  <div class="lg:col-span-8 space-y-3">
    <?php foreach ($__faqs as $i => $f): ?>
    <div data-rise class="faq"><button class="faq-q w-full grid grid-cols-[2.4rem_1fr_auto] items-center gap-3 text-left px-5 md:px-7 py-3" aria-expanded="false"><span class="font-mono text-xs tracking-widest text-voltd"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span><span class="disp text-[1.3rem] md:text-[1.7rem] leading-[1.05] font-bold"><?= e($f['q']) ?></span><span class="plus" aria-hidden="true">+</span></button><div class="faq-a h-0 overflow-hidden"><p class="px-5 md:px-7 pb-7 pl-[4.2rem] md:pl-[4.9rem] text-ink/70 max-w-2xl leading-relaxed"><?= nl2br(e($f['a'])) ?></p></div></div>
    <?php endforeach; ?>
  </div>
</div>
</section>
<?php }

/** Logo from Settings if one is set, otherwise the bolt mark. */
function brand_mark(): string {
    $l = trim((string)c('logo'));
    if ($l === '') return '<span class="bolt" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M13.5 2 4.5 13.6h5.7L9.2 22l9.3-12.2h-5.8z"/></svg></span>';
    return '<img src="/' . e(ltrim($l, '/')) . '" alt="" class="brandlogo" height="32" decoding="async">';
}
/** WhatsApp and social links that the owner filled in under Settings. Empty ones are skipped. */
function social_links(): array {
    $out = [];
    $w = preg_replace('/\D+/', '', (string)c('whatsapp')); if ($w !== '') $out[] = ['WhatsApp', 'https://wa.me/' . $w];
    foreach ([['Facebook', 'facebook'], ['Instagram', 'instagram'], ['Google profile', 'google_profile']] as [$n, $k]) {
        $u = trim((string)c($k)); if ($u !== '' && preg_match('#^https?://#i', $u)) $out[] = [$n, $u];
    }
    return $out;
}
