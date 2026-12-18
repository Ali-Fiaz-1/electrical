<?php
// Turns a page row (with its sections) into the public HTML.
require_once __DIR__ . '/layout.php';

function render_page(array $p, bool $preview = false): void {
    $p['h1'] = tok((string)$p['h1']); $p['title'] = tok((string)$p['title']);
    if ($p['template'] === 'thanks') { render_thanks($p, $preview); return; }
    page_head($p, $preview);
    if ($p['template'] === 'home') render_loader();
    foreach (page_sections($p) as $s) {
        if (!$s['visible']) continue;
        $fn = 'sec_' . $s['type'];
        if (function_exists($fn)) $fn($p, tok_deep($s['data']));
    }
    page_foot();
}
function ico(string $d, int $s = 26): string { return '<svg viewBox="0 0 24 24" width="' . $s . '" height="' . $s . '" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . $d . '"/></svg>'; }

function render_loader(): void { ?>
<div id="loader" class="fixed inset-0 z-[100] text-cloud place-items-center" aria-hidden="true">
  <div class="ld-glow"></div>
  <div class="relative text-center w-[min(480px,86vw)]">
    <svg class="bulb mx-auto" viewBox="0 0 100 130" fill="none" aria-hidden="true">
      <path class="glass" d="M50 6C30 6 16 21 16 40c0 12 6 20 12 28 4 5 6 9 6 14v6h32v-6c0-5 2-9 6-14 6-8 12-16 12-28C84 21 70 6 50 6Z" stroke="rgba(255,255,255,.45)" stroke-width="2"/>
      <path d="M36 94h28M36 102h28M41 110h18" stroke="rgba(255,255,255,.45)" stroke-width="2" stroke-linecap="round"/>
      <path id="ldFil" d="M40 88V56l10 14 10-14v32" stroke="#FFC933" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" pathLength="100"/>
    </svg>
    <div class="overflow-hidden mt-8"><div id="loadName" class="disp uppercase text-4xl md:text-6xl font-extrabold tracking-[.02em]"><?= e(c('brand')) ?></div></div>
    <div class="mt-6 flex justify-between font-mono text-[.62rem] tracking-[.3em] uppercase text-cloud/55"><span><?= e(c('city')) ?>, <?= e(c('state')) ?></span><span id="loadNum">0%</span></div>
  </div>
  <div class="ld-flood"></div>
</div>
<?php }

function sec_hero(array $p, array $d): void { hero_banner($p, $d); }

function sec_hero_home(array $p, array $d): void { $facts = array_slice((array)$d['facts'], 0, 3); ?>
<section id="hero" class="relative h-[100svh] min-h-[640px] overflow-hidden bg-night text-cloud photo rounded-b-[2.5rem] md:rounded-b-[4rem]">
  <?= img($d['image'], 'absolute inset-0 w-full h-full object-cover object-[62%_center] md:object-center', ['eager' => true, 'attr' => ' id="heroBg"', 'sizes' => '100vw']) ?>
  <div class="absolute inset-0 bg-gradient-to-t from-night via-night/45 to-night/70"></div>
  <div class="absolute inset-0 bg-gradient-to-r from-night/85 via-night/25 to-transparent"></div>
  <div class="absolute inset-0 hero-glow"></div>
  <svg class="trace hero-trace" viewBox="0 0 1600 120" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path class="t-base" d="M0 70 H300 L350 30 H760 L800 70 H1180 L1230 100 H1600" pathLength="1000"/><path class="t-pulse" d="M0 70 H300 L350 30 H760 L800 70 H1180 L1230 100 H1600" pathLength="1000"/></svg>
  <div id="sparks" class="absolute inset-0 overflow-hidden" aria-hidden="true"></div>
  <div class="relative h-full max-w-[88rem] mx-auto px-5 md:px-10 flex flex-col justify-center pb-28 md:pb-36 pt-24 md:pt-28">
    <p class="hero-in inline-flex self-start glass-dark !rounded-full px-5 py-2 lbl light"><?= e($d['kicker']) ?></p>
    <h1 data-words class="disp uppercase text-[clamp(2.7rem,8.4vw,8rem)] leading-[.92] mt-6 md:mt-7 font-extrabold max-w-6xl"><?= words($p['h1']) ?></h1>
    <p class="hero-in mt-5 md:mt-7 text-[.98rem] md:text-lg text-cloud/80 max-w-lg leading-relaxed"><?= e($d['sub']) ?></p>
    <div class="hero-in mt-7 md:mt-9 flex flex-wrap gap-3"><a data-magnet href="#list" class="btn btn-volt"><?= e($d['btn']) ?> <span class="ar">&#8594;</span></a><a href="tel:<?= e(c('phone_raw')) ?>" class="btn btn-line">Call <?= e(c('phone')) ?></a></div>
  </div>
  <div class="hero-in dock hidden sm:grid glass !rounded-[2rem] md:!rounded-full" aria-label="At a glance">
    <?php foreach ($facts as $f): ?><div class="dk"><span class="dk-l"><?= e($f[0]) ?></span><span class="dk-v"><?= e($f[1]) ?></span></div><?php endforeach; ?>
  </div>
</section>
<?php }

function sec_marquee(array $p, array $d): void { $t = service_titles(); if (!$t) return; ?>
<section class="tickerwrap mx-2 md:mx-4 mt-2 md:mt-4 rounded-[2.5rem] md:rounded-full" aria-hidden="true">
  <div class="marquee"><?php for ($i = 0; $i < 2; $i++) foreach ($t as $x): ?><span class="chip"><?= e(tok($x)) ?></span><?php endforeach; ?></div>
</section>
<?php }

function sec_about_home(array $p, array $d): void { $city = c('city'); ?>
<section id="about" class="max-w-[88rem] mx-auto px-5 md:px-10 pt-28 md:pt-44 grid lg:grid-cols-12 gap-12 lg:gap-16 items-center">
  <div class="lg:col-span-5 relative photo max-w-md lg:max-w-none mx-auto w-full">
    <div data-mask class="stadium overflow-hidden aspect-[3/4]"><?= img($d['image'], 'w-full h-full object-cover', ['attr' => ' data-zoom', 'sizes' => '(min-width:1024px) 40vw, 90vw']) ?></div>
    <div class="badge-ring absolute right-0 md:-right-6 -bottom-6 w-32 h-32 md:w-40 md:h-40 rounded-full glass grid place-items-center">
      <svg class="spin absolute inset-2" viewBox="0 0 120 120" aria-hidden="true"><defs><path id="circ" d="M60 60m-46 0a46 46 0 1 1 92 0a46 46 0 1 1-92 0"/></defs><text font-size="7.4" fill="#FFC933" font-family="IBM Plex Mono" font-weight="500"><textPath href="#circ" textLength="286" lengthAdjust="spacing"><?= e(strtoupper('Electrician in ' . $city)) ?> &#8226; <?= e(strtoupper('Electrician in ' . $city)) ?> &#8226;</textPath></text></svg>
      <?= brand_mark() ?>
    </div>
    <p class="mt-14 md:mt-12 font-mono text-[.62rem] tracking-[.28em] uppercase text-cloud/50"><?= e($d['caption']) ?></p>
  </div>
  <div class="lg:col-span-7">
    <p data-rise class="lbl light"><?= e($d['label']) ?></p>
    <p class="scrub disp uppercase text-[clamp(1.9rem,3.6vw,3.3rem)] leading-[1.02] mt-8 font-bold"><?= scrub_words($d['text']) ?></p>
    <a data-rise href="<?= e(url_for_id(3)) ?>" class="btn btn-line mt-10"><?= e($d['link']) ?> <span class="ar">&#8594;</span></a>
    <div class="mt-14 grid grid-cols-2 md:grid-cols-4 gap-3">
      <?php foreach ($d['stats'] as $s): ?>
      <div data-rise class="meter glass-dark !rounded-[2rem] px-5 py-6 text-center"><div class="disp text-6xl font-extrabold text-volt"><span data-count="<?= e($s[0]) ?>"><?= e($s[0]) ?></span></div><div class="mt-2 font-mono text-[.6rem] tracking-[.2em] uppercase text-cloud/60"><?= e($s[1]) ?></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php }

function sec_services_home(array $p, array $d): void { $svc = services_all(); ?>
<section id="services" class="relative mt-28 md:mt-44 py-20 md:py-32 mx-2 md:mx-4 rounded-[2.5rem] md:rounded-[4rem] bg-cloud text-ink overflow-hidden">
  <div class="relative max-w-[88rem] mx-auto px-4 md:px-10">
    <div class="grid lg:grid-cols-12 gap-8 items-end mb-12 md:mb-16 px-1">
      <div class="lg:col-span-8"><p data-rise class="lbl"><?= e($d['label']) ?></p><h2 data-rise class="disp on-light uppercase text-[clamp(2.8rem,6.4vw,6rem)] leading-[.93] mt-7 font-extrabold"><?= em($d['title']) ?></h2></div>
      <p data-rise class="lg:col-span-4 text-ink/65 leading-relaxed"><?= e($d['intro']) ?></p>
    </div>
    <div id="svcGrid" class="grid gap-3 md:gap-5 md:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4">
    <?php foreach ($svc as $i => $s): $live = !$s['placeholder'] && page_live($s); ?>
      <article data-rise class="svc" data-job="<?= e(tok($s['title'])) ?>">
        <div class="sphoto"><?= img($s['image'], '', ['sizes' => '(min-width:1536px) 22vw, (min-width:1024px) 30vw, (min-width:768px) 45vw, 92vw', 'alt' => ($m = media_get($s['image'])) && $m['alt'] ? $m['alt'] : $s['title']]) ?><i class="wire" aria-hidden="true"></i></div>
        <div class="sbody">
          <span class="font-mono text-[.64rem] tracking-[.24em] text-voltd"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span>
          <h3 class="disp uppercase text-[1.7rem] md:text-[1.85rem] leading-[.98] font-extrabold mt-1"><?= $live ? '<a href="' . e(page_href($s)) . '">' . e(tok($s['title'])) . '</a>' : e(tok($s['title'])) ?></h3>
          <p class="mt-3 mb-5 text-[.9rem] text-ink/65 leading-relaxed"><?= e(tok($s['summary'])) ?></p>
          <button type="button" class="add" aria-pressed="false" data-add="<?= e(tok($s['title'])) ?>"><span class="sw-track" aria-hidden="true"><i></i></span><span class="lbltxt">Add to my list</span></button>
        </div>
      </article>
    <?php endforeach; ?>
    </div>
  </div>
</section>
<?php }

function sec_why(array $p, array $d): void {
    $icons = ['M3 12V4h8l9 9-8 8-9-9zM7.5 8.5h.01', 'M12 21s7-6.2 7-11a7 7 0 10-14 0c0 4.8 7 11 7 11zM12 12.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5z', 'M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z', 'M4 5h16v11H9l-5 4V5z', 'M9 4h6v3H9zM6 6h12v15H6zM9 12h6M9 16h4', 'M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z']; ?>
<section id="why" class="max-w-[88rem] mx-auto px-5 md:px-10 pt-28 md:pt-44">
  <div class="grid lg:grid-cols-12 gap-8 items-end">
    <div class="lg:col-span-8"><p data-rise class="lbl light"><?= e($d['label']) ?></p><h2 data-rise class="disp uppercase text-[clamp(2.8rem,6.2vw,5.8rem)] leading-[.93] mt-7 font-extrabold"><?= em($d['title']) ?></h2></div>
    <div class="lg:col-span-4 lg:text-right"><a data-rise href="#list" class="btn btn-volt">Request a quote <span class="ar">&#8594;</span></a></div>
  </div>
  <div class="mt-12 md:mt-16 grid md:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-4">
    <?php foreach ($d['items'] as $i => $w): ?>
    <div data-rise class="bento <?= $i === 1 ? 'hot' : '' ?>"><span class="bi"><?= ico($icons[$i % 6]) ?></span><span class="bn"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span><h3 class="disp uppercase text-[1.9rem] md:text-[2.1rem] font-extrabold leading-[.98] mt-auto pt-12"><?= e($w[0]) ?></h3><p class="mt-3 leading-relaxed"><?= e($w[1]) ?></p></div>
    <?php endforeach; ?>
  </div>
</section>
<?php }

function sec_band(array $p, array $d): void { ?>
<section id="band" class="relative mt-28 md:mt-44 h-[78svh] min-h-[460px] overflow-hidden photo mx-2 md:mx-4 rounded-[2.5rem] md:rounded-[4rem] bg-night">
  <?= img($d['image'], 'absolute inset-x-0 top-0 w-full h-[135%] object-cover', ['attr' => ' data-parallax="130"', 'sizes' => '100vw']) ?>
  <div class="absolute inset-0 bg-gradient-to-b from-night/70 via-night/50 to-night/85"></div>
  <div class="band-wire" aria-hidden="true"><i></i></div>
  <div class="relative h-full grid place-items-center text-center px-5"><p class="band-text disp uppercase text-cloud text-[clamp(3.4rem,12vw,11rem)] leading-[.88] font-black"><?= nl2br(em($d['title'])) ?></p></div>
</section>
<?php }

function sec_process(array $p, array $d): void { ?>
<section id="process" class="max-w-[88rem] mx-auto px-5 md:px-10 pt-28 md:pt-44">
  <p data-rise class="lbl light"><?= e($d['label']) ?></p>
  <h2 data-rise class="disp uppercase text-[clamp(2.8rem,6.2vw,5.8rem)] leading-[.93] mt-7 max-w-4xl font-extrabold"><?= em($d['title']) ?></h2>
  <div class="mt-12 md:mt-20">
    <?php foreach ($d['steps'] as $i => $s): ?>
    <div data-rise class="prow"><i class="pwire" aria-hidden="true"></i><span class="pnum"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span><h3 class="disp uppercase text-[2rem] md:text-[2.7rem] font-extrabold leading-[.95]"><?= e($s[0]) ?></h3><p class="text-cloud/65 leading-relaxed max-w-md"><?= e($s[1]) ?></p></div>
    <?php endforeach; ?>
  </div>
</section>
<?php }

function sec_rules(array $p, array $d): void { ?>
<section id="rules" class="max-w-[88rem] mx-auto px-4 md:px-10 pt-24 md:pt-36">
  <div data-rise class="rules glass-dark !rounded-[2.4rem] md:!rounded-[3.6rem] px-6 md:px-14 py-10 md:py-14">
    <div class="grid lg:grid-cols-12 gap-8 items-center">
      <div class="lg:col-span-5"><p class="lbl light"><?= e($d['label']) ?></p><h2 class="disp uppercase text-[clamp(2.2rem,4vw,3.6rem)] leading-[.95] mt-5 font-extrabold"><?= em($d['title']) ?></h2></div>
      <p class="lg:col-span-7 text-cloud/75 text-lg leading-relaxed"><?= e($d['body']) ?></p>
    </div>
    <div class="mt-9 grid md:grid-cols-3 gap-3">
      <?php foreach ((array)$d['items'] as $x): ?><div class="rpill"><span class="rd" aria-hidden="true"></span><div><b class="disp uppercase text-xl font-extrabold tracking-[.02em] block"><?= e($x[0]) ?></b><span class="text-sm text-cloud/65 leading-snug block mt-1"><?= e($x[1]) ?></span></div></div><?php endforeach; ?>
    </div>
  </div>
</section>
<?php }

function sec_list(array $p, array $d): void { ?>
<section id="list" class="relative mt-28 md:mt-44 mx-2 md:mx-4 rounded-[2.5rem] md:rounded-[4rem] overflow-hidden bg-volt text-night on-volt">
  <div class="volt-grid" aria-hidden="true"></div>
  <div class="relative max-w-[88rem] mx-auto px-4 md:px-10 py-16 md:py-28 grid lg:grid-cols-12 gap-10 lg:gap-14">
    <div class="lg:col-span-6 px-1">
      <p data-rise class="lbl dark"><?= e($d['label']) ?></p>
      <h2 data-rise class="disp uppercase text-[clamp(2.8rem,6vw,5.6rem)] leading-[.93] mt-7 font-extrabold"><?= em($d['title']) ?></h2>
      <p data-rise class="mt-6 text-night/75 max-w-md leading-relaxed"><?= e($d['intro']) ?></p>
      <div data-rise class="mt-9 flex flex-wrap gap-2.5" id="jobChips">
        <?php foreach (service_titles() as $t): ?><button type="button" class="jobchip" data-t="<?= e(tok($t)) ?>" aria-pressed="false"><span class="box" aria-hidden="true"></span><span class="jl"><?= e(tok($t)) ?></span></button><?php endforeach; ?>
      </div>
    </div>
    <div class="lg:col-span-6"><div class="lg:sticky lg:top-28 formcard !rounded-[2.2rem] md:!rounded-[3rem] p-6 md:p-12">
      <h3 class="disp uppercase text-4xl md:text-5xl font-extrabold leading-none"><?= e($d['form_title']) ?></h3>
      <p id="picked" class="font-mono text-[.68rem] tracking-[.2em] uppercase text-volt mt-4 mb-8">Flip on the jobs you need done</p>
      <?php lead_form('home-list'); ?></div></div>
  </div>
</section>
<?php }

function sec_gallery(array $p, array $d): void {
    $rows = db()->query("SELECT * FROM projects WHERE visible=1 ORDER BY sort,id")->fetchAll(); $ratio = ['r-a', 'r-b', 'r-c']; ?>
<section id="gallery" class="pt-28 md:pt-44">
  <div class="max-w-[88rem] mx-auto px-5 md:px-10 grid lg:grid-cols-12 gap-8 items-end">
    <div class="lg:col-span-8"><p data-rise class="lbl light"><?= e($d['label']) ?></p><h2 data-rise class="disp uppercase text-[clamp(2.8rem,6.2vw,5.8rem)] leading-[.93] mt-7 font-extrabold"><?= em($d['title']) ?></h2></div>
    <p data-rise class="lg:col-span-4 text-cloud/65 leading-relaxed"><?= e($d['intro']) ?></p>
  </div>
  <div class="max-w-[88rem] mx-auto px-4 md:px-10 mt-12 md:mt-16"><div id="galGrid" class="gal photo">
    <?php foreach ($rows as $g): ?><figure data-mask class="tile m-0 <?= $ratio[(int)$g['col'] % 3] ?>"><?= img($g['image'], '', ['attr' => ' data-zoom', 'sizes' => '(min-width:768px) 30vw, 48vw']) ?><figcaption class="glass-dark"><?= e($g['title']) ?></figcaption></figure><?php endforeach; ?>
  </div></div>
</section>
<?php }

function sec_tips(array $p, array $d): void { $icons = ['M12 3 2.5 20h19L12 3zM12 10v4M12 17h.01', 'M12 3S6 10 6 14.5a6 6 0 0012 0C18 10 12 3 12 3z', 'M12 3c1 3 4 5 4 9a4 4 0 01-8 0c0-2 1-3 2-4-.2 2 .8 3 2 3 0-3-1-5 0-8z']; ?>
<section id="tips" class="relative mt-28 md:mt-44 mx-2 md:mx-4 rounded-[2.5rem] md:rounded-[4rem] overflow-hidden bg-deep text-cloud">
  <div class="tips-glow" aria-hidden="true"></div>
  <div class="relative max-w-[88rem] mx-auto px-5 md:px-10 py-20 md:py-32">
    <p data-rise class="lbl light"><?= e($d['label']) ?></p>
    <h2 data-rise class="disp uppercase text-[clamp(2.6rem,5.8vw,5.2rem)] leading-[.93] mt-7 font-extrabold max-w-4xl"><?= em($d['title']) ?></h2>
    <div class="mt-12 md:mt-16 grid md:grid-cols-3 gap-4 md:gap-5">
      <?php foreach ($d['items'] as $i => $v): $warn = $i === 2; ?>
      <div data-rise class="tipc <?= $warn ? 'warn' : '' ?> glass-dark !rounded-[2.2rem] md:!rounded-[2.8rem] p-7 md:p-10 flex flex-col min-h-[280px]">
        <span class="tipi" aria-hidden="true"><?= ico($icons[$i % 3]) ?></span>
        <h3 class="disp uppercase text-[2rem] md:text-[2.3rem] font-extrabold leading-[.98] mt-auto pt-10"><?= e($v[0]) ?></h3>
        <p class="mt-3 text-cloud/70 leading-relaxed"><?= e($v[1]) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
    <?php if (!empty($d['foot'])): ?><p data-rise class="mt-8 font-mono text-[.66rem] tracking-[.12em] uppercase text-cloud/45 leading-relaxed"><?= e($d['foot']) ?></p><?php endif; ?>
  </div>
</section>
<?php }

function sec_pricing(array $p, array $d): void { ?>
<section id="pricing" class="relative mt-28 md:mt-44 mx-2 md:mx-4 rounded-[2.5rem] md:rounded-[4rem] overflow-hidden bg-cloud text-ink">
  <div class="max-w-[88rem] mx-auto px-4 md:px-10 py-16 md:py-28">
    <div class="px-1"><p data-rise class="lbl"><?= e($d['label']) ?></p>
    <h2 data-rise class="disp on-light uppercase text-[clamp(2.8rem,6vw,5.6rem)] leading-[.93] mt-7 font-extrabold max-w-4xl"><?= em($d['title']) ?></h2></div>
    <div class="mt-12 md:mt-16 grid lg:grid-cols-12 gap-4 md:gap-6 items-stretch" id="ptabs">
      <div class="lg:col-span-4 flex flex-col gap-3" role="tablist" aria-label="Pricing options">
        <?php foreach ($d['items'] as $i => $x): ?><button type="button" role="tab" class="ptab <?= $i === 0 ? 'on' : '' ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" data-i="<?= $i ?>"><span class="font-mono text-xs tracking-widest"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span><span class="disp uppercase text-[1.6rem] font-extrabold"><?= e($x[0]) ?></span></button><?php endforeach; ?>
      </div>
      <div class="lg:col-span-8">
        <?php foreach ($d['items'] as $i => $x): ?>
        <div role="tabpanel" data-rise class="ppanel <?= $i === 0 ? 'on' : '' ?>" data-i="<?= $i ?>"><span class="pn"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span><h3 class="disp uppercase text-4xl md:text-5xl font-extrabold leading-[.95] mt-4"><?= e($x[0]) ?></h3><p class="mt-5 leading-relaxed text-lg text-cloud/75 max-w-xl"><?= e($x[1]) ?></p><div class="mt-9"><a href="#list" class="btn btn-volt">Get my quote <span class="ar">&#8594;</span></a></div></div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php }

function sec_areas(array $p, array $d): void {
    $live = []; foreach (db()->query("SELECT * FROM pages WHERE type='area' AND status!='trash'")->fetchAll() as $ap) if (page_live($ap)) $live[strtolower($ap['title'])] = $ap; ?>
<section id="areas" class="max-w-[88rem] mx-auto px-5 md:px-10 pt-28 md:pt-44">
  <p data-rise class="lbl light"><?= e($d['label']) ?></p>
  <h2 data-rise class="disp uppercase text-[clamp(2.8rem,6.2vw,5.8rem)] leading-[.93] mt-7 max-w-4xl font-extrabold"><?= em($d['title']) ?></h2>
  <div class="mt-12 md:mt-16 grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 md:gap-4">
    <?php foreach (areas_list() as $a): $href = isset($live[strtolower($a)]) ? page_href($live[strtolower($a)]) : '/contact.php?city=' . urlencode($a); ?><a href="<?= e($href) ?>" data-rise class="cityp"><span><?= e($a) ?></span><small><?= e(c('state')) ?></small></a><?php endforeach; ?>
  </div>
</section>
<?php }

function sec_faq(array $p, array $d): void { faq_block($d); }
function sec_cta(array $p, array $d): void { cta_band($d); }

function sec_svclist(array $p, array $d): void { $svc = services_all(); ?>
<section class="max-w-[88rem] mx-auto px-4 md:px-10 pt-16 md:pt-24 grid md:grid-cols-2 gap-x-5 gap-y-12 md:gap-y-16">
  <?php foreach ($svc as $i => $s): $live = !$s['placeholder'] && page_live($s); ?>
  <article class="group">
    <div class="photo relative"><div data-mask class="overflow-hidden aspect-[4/3] !rounded-[2.2rem] md:!rounded-[3rem]"><?= img($s['image'], 'w-full h-full object-cover transition-transform duration-[1400ms] group-hover:scale-105', ['attr' => ' data-zoom', 'alt' => ($m = media_get($s['image'])) && $m['alt'] ? $m['alt'] : tok($s['title']), 'sizes' => '(min-width:768px) 48vw, 100vw']) ?></div>
      <span class="absolute left-4 top-4 glass-dark !rounded-full px-4 py-1.5 font-mono text-[.66rem] tracking-[.24em] text-volt"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span></div>
    <div class="px-3 md:px-5 pt-6">
      <h2 data-rise class="disp uppercase text-[2.4rem] md:text-[3rem] leading-[.95] font-extrabold"><?= $live ? '<a href="' . e(page_href($s)) . '">' . e(tok($s['title'])) . '</a>' : e(tok($s['title'])) ?></h2>
      <p data-rise class="mt-4 text-cloud/65 leading-relaxed max-w-md"><?= e(tok($s['summary'])) ?></p>
      <a data-rise href="/#list" class="btn btn-line mt-7">Add to my list <span class="ar">&#8594;</span></a>
    </div>
  </article>
  <?php endforeach; ?>
</section>
<?php }

function sec_note(array $p, array $d): void { ?>
<section class="max-w-[88rem] mx-auto px-4 md:px-10 pt-28 md:pt-40">
  <div data-rise class="glass-dark !rounded-[2.4rem] md:!rounded-[4rem] px-7 md:px-14 py-10 md:py-12 grid md:grid-cols-12 gap-6 md:gap-8 items-center">
    <div class="md:col-span-5 flex items-center gap-4"><?= brand_mark() ?><h2 class="disp uppercase text-4xl md:text-5xl font-extrabold leading-[.95]"><?= em($d['title']) ?></h2></div>
    <p class="md:col-span-7 text-cloud/75 text-lg leading-relaxed"><?= e($d['body']) ?></p>
  </div>
</section>
<?php }

function sec_story(array $p, array $d): void { $paras = paragraphs($d['body']); if (!$paras) return; ?>
<section class="max-w-5xl mx-auto px-5 md:px-10 pt-20 md:pt-36">
  <p class="scrub disp uppercase text-[clamp(2rem,4vw,3.6rem)] leading-[1.02] font-bold"><?= scrub_words($paras[0]) ?></p>
  <div class="mt-14 grid md:grid-cols-2 gap-8 md:gap-12 text-cloud/70 leading-relaxed text-lg"><?php foreach (array_slice($paras, 1) as $x): ?><p data-rise><?= nl2br(e($x)) ?></p><?php endforeach; ?></div>
</section>
<?php }

function sec_photos3(array $p, array $d): void { ?>
<section class="max-w-[88rem] mx-auto px-4 md:px-10 pt-24 md:pt-40 grid md:grid-cols-3 gap-4 md:gap-6 photo">
  <div data-mask class="overflow-hidden md:mt-16 aspect-[3/4] stadium"><?= img($d['a'], 'w-full h-full object-cover', ['attr' => ' data-zoom', 'sizes' => '(min-width:768px) 33vw, 100vw']) ?></div>
  <div data-mask class="overflow-hidden aspect-[3/4] !rounded-[2.4rem]"><?= img($d['b'], 'w-full h-full object-cover', ['attr' => ' data-zoom', 'sizes' => '(min-width:768px) 33vw, 100vw']) ?></div>
  <div data-mask class="overflow-hidden md:mt-32 aspect-[3/4] stadium"><?= img($d['c'], 'w-full h-full object-cover', ['attr' => ' data-zoom', 'sizes' => '(min-width:768px) 33vw, 100vw']) ?></div>
</section>
<?php }

function sec_values(array $p, array $d): void { ?>
<section class="max-w-[88rem] mx-auto px-5 md:px-10 pt-28 md:pt-44">
  <p data-rise class="lbl light"><?= e($d['label']) ?></p><h2 data-rise class="disp uppercase text-[clamp(2.8rem,6vw,5.6rem)] leading-[.93] mt-7 font-extrabold"><?= em($d['title']) ?></h2>
  <div class="mt-12 grid md:grid-cols-3 gap-4 md:gap-5">
    <?php foreach ($d['items'] as $i => $v): ?>
    <div data-rise class="bento <?= $i === 1 ? 'hot' : '' ?>" style="min-height:280px"><span class="bn"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span><h3 class="disp uppercase text-[2rem] md:text-[2.3rem] font-extrabold leading-[.98] mt-auto pt-12"><?= e($v[0]) ?></h3><p class="mt-3 leading-relaxed"><?= e($v[1]) ?></p></div>
    <?php endforeach; ?>
  </div>
</section>
<?php }

function sec_stats(array $p, array $d): void { ?>
<section class="max-w-[88rem] mx-auto px-4 md:px-10 pt-16 md:pt-24 grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4">
  <?php foreach ($d['items'] as $s): ?>
  <div data-rise class="meter glass-dark rounded-[2rem] md:rounded-full px-6 py-8 md:py-10 text-center"><div class="disp text-6xl md:text-7xl font-extrabold text-volt"><span data-count="<?= e($s[0]) ?>"><?= e($s[0]) ?></span></div><div class="mt-2 font-mono text-[.6rem] tracking-[.22em] uppercase text-cloud/60"><?= e($s[1]) ?></div></div>
  <?php endforeach; ?>
</section>
<?php }

function sec_contact(array $p, array $d): void { ?>
<section class="max-w-[88rem] mx-auto px-4 md:px-10 pt-16 md:pt-28 grid lg:grid-cols-12 gap-10 lg:gap-14">
  <div class="lg:col-span-5 space-y-3">
    <?php if (c('phone')): ?><div data-rise class="crow"><span class="lbl light">Phone</span><a class="disp text-5xl md:text-6xl font-extrabold" href="tel:<?= e(c('phone_raw') ?: c('phone')) ?>"><?= e(c('phone')) ?></a></div><?php endif; ?>
    <?php if (c('email')): ?><div data-rise class="crow"><span class="lbl light">Email</span><a class="disp text-3xl md:text-4xl font-bold break-all" href="mailto:<?= e(c('email')) ?>"><?= e(c('email')) ?></a></div><?php endif; ?>
    <?php if (c('hours')): ?><div data-rise class="crow"><span class="lbl light">Hours</span><span class="disp text-3xl md:text-4xl font-bold"><?= e(c('hours')) ?></span></div><?php endif; ?>
    <?php if (c('street')): ?><div data-rise class="crow"><span class="lbl light">Address</span><span class="disp text-3xl md:text-4xl font-bold"><?= e(c('street')) ?>, <?= e(c('city')) ?>, <?= e(c('state')) ?> <?= e(c('postal')) ?></span></div><?php endif; ?>
    <?php $soc = social_links(); if ($soc): ?><div data-rise class="crow"><span class="lbl light">Find us</span><div class="flex flex-wrap gap-2 mt-1"><?php foreach ($soc as $s): ?><a class="soc" href="<?= e($s[1]) ?>" target="_blank" rel="noopener"><?= e($s[0]) ?></a><?php endforeach; ?></div></div><?php endif; ?>
    <div data-rise class="crow"><span class="lbl light">Service area</span><div class="flex flex-wrap gap-2 mt-1"><?php foreach (areas_list() as $a): ?><a href="/contact.php?city=<?= urlencode($a) ?>" class="soc"><?= e($a) ?></a><?php endforeach; ?></div></div>
    <div data-mask class="mt-3 overflow-hidden aspect-[4/3] photo !rounded-[2.2rem] md:!rounded-[3rem]"><?= img($d['image'], 'w-full h-full object-cover', ['attr' => ' data-zoom', 'sizes' => '(min-width:1024px) 40vw, 100vw']) ?></div>
  </div>
  <div class="lg:col-span-7"><div data-rise class="lg:sticky lg:top-28 relative overflow-hidden formcard p-6 md:p-12 rounded-[2.2rem] md:rounded-[3rem]">
    <div class="relative">
    <?php if (isset($_GET['err'])): ?><p class="mb-6 bg-red-500/20 text-red-100 px-5 py-3 rounded-full text-sm" role="alert">Please add your name and a working phone number.</p><?php endif; ?>
    <h2 class="disp uppercase text-4xl md:text-6xl font-extrabold leading-none mb-9"><?= e($d['form_title']) ?></h2>
    <?php lead_form('contact-page'); ?></div>
  </div></div>
</section>
<?php if (!empty($_GET['city'])): ?><script>document.addEventListener('DOMContentLoaded',function(){var s=document.querySelector('select[name=city]');if(s)for(var o of s.options)if(o.text==<?= json_encode((string)$_GET['city']) ?>)s.value=o.text})</script><?php endif; ?>
<?php }

function sec_body(array $p, array $d): void { ?>
<section class="max-w-4xl mx-auto px-4 md:px-10 pt-16 md:pt-28">
  <div class="rich bg-cloud text-ink/80 text-lg leading-relaxed rounded-[2.2rem] md:rounded-[3rem] px-6 md:px-14 py-10 md:py-14"><?= render_rich($d['html']) ?></div>
</section>
<?php }

function sec_children(array $p, array $d): void {
    $q = db()->prepare("SELECT * FROM pages WHERE parent_id=? AND status!='trash' ORDER BY sort,title"); $q->execute([$p['id']]);
    $kids = array_filter($q->fetchAll(), fn($k) => page_live($k) && !$k['placeholder']); if (!$kids) return; ?>
<section class="max-w-[88rem] mx-auto px-5 md:px-10 pt-20">
  <h2 data-rise class="disp uppercase text-4xl md:text-6xl font-extrabold"><?= e($d['title']) ?></h2>
  <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 md:gap-4"><?php foreach ($kids as $k): ?><a href="<?= e(page_href($k)) ?>" class="cityp"><span><?= e(tok($k['title'])) ?></span></a><?php endforeach; ?></div>
</section>
<?php }

function sec_related(array $p, array $d): void {
    $others = array_filter(services_all(true), fn($s) => $s['id'] != $p['id'] && !$s['placeholder']); if (!$others) return; ?>
<section class="max-w-[88rem] mx-auto px-5 md:px-10 pt-20">
  <h2 data-rise class="disp uppercase text-4xl md:text-6xl font-extrabold"><?= e($d['title']) ?></h2>
  <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 md:gap-4"><?php foreach (array_slice($others, 0, 8) as $k): ?><a href="<?= e(page_href($k)) ?>" class="cityp"><span><?= e(tok($k['title'])) ?></span></a><?php endforeach; ?></div>
</section>
<?php }

function render_thanks(array $p, bool $preview): void {
    $d = tok_deep(page_sections($p)[0]['data'] ?? ['text' => '']);
    page_head($p, $preview); ?>
<section class="relative overflow-hidden min-h-[100svh] pt-24 pb-10 grid place-items-center px-5 text-center">
  <div class="absolute -top-24 -left-24 w-[26rem] h-[26rem] rounded-full bg-volt/20 blur-3xl"></div>
  <div class="absolute bottom-0 right-0 w-[26rem] h-[26rem] rounded-full bg-arc/20 blur-3xl"></div>
  <canvas id="confetti" class="absolute inset-0 w-full h-full pointer-events-none" aria-hidden="true"></canvas>
  <div class="relative max-w-2xl">
    <svg class="mx-auto" width="130" height="150" viewBox="0 0 100 120" fill="none" aria-hidden="true"><path id="tkC" d="M50 6C30 6 16 21 16 40c0 12 6 20 12 28 4 5 6 9 6 14v6h32v-6c0-5 2-9 6-14 6-8 12-16 12-28C84 21 70 6 50 6Z" stroke="#FFC933" stroke-width="2.2"/><path d="M36 94h28M36 102h28M41 110h18" stroke="#FFC933" stroke-width="2.2" stroke-linecap="round" opacity=".6"/><path id="tkP" d="M34 42l11 12 21-24" stroke="#FFC933" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <h1 data-words class="disp uppercase font-extrabold text-[clamp(3rem,8vw,6.6rem)] mt-8 leading-[.93]"><?= words($p['h1']) ?></h1>
    <p class="hero-in mt-6 text-lg text-cloud/70 max-w-md mx-auto"><?= e($d['text']) ?> <a class="inline-flex items-center min-h-[2.75rem] text-volt underline underline-offset-4" href="tel:<?= e(c('phone_raw')) ?>"><?= e(c('phone')) ?></a>.</p>
    <a data-magnet href="/" class="hero-in btn btn-line mt-10">Back to home</a>
  </div>
</section>
<script>
addEventListener('load',function(){
  if(!window.gsap) return;
  var c=document.getElementById('tkC'),p=document.getElementById('tkP');
  [c,p].forEach(function(el){var l=el.getTotalLength();el.style.strokeDasharray=l;el.style.strokeDashoffset=l;});
  gsap.to(c,{strokeDashoffset:0,duration:1.1,ease:'power2.inOut'});
  gsap.to(p,{strokeDashoffset:0,duration:.6,delay:.9,ease:'power2.out'});
  if(matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var cv=document.getElementById('confetti'),x=cv.getContext('2d'),W,H,bits=[];
  function size(){W=cv.width=cv.offsetWidth;H=cv.height=cv.offsetHeight}size();
  var cols=['#FFC933','#FFE08A','#8C7BFF','#EEF0F7'];
  for(var i=0;i<70;i++){var a=Math.random()*6.283,s=Math.random()*11+3;bits.push({x:W/2,y:H*.34,vx:Math.cos(a)*s,vy:Math.sin(a)*s-4,r:Math.random()*2.2+1.2,l:Math.random()*14+8,c:cols[i%4],life:1});}
  (function f(){x.clearRect(0,0,W,H);var alive=0;
    bits.forEach(function(b){b.vy+=.22;b.vx*=.985;b.x+=b.vx;b.y+=b.vy;b.life-=.008;if(b.life>0&&b.y<H+20){alive++;x.globalAlpha=Math.max(b.life,0);x.strokeStyle=b.c;x.lineWidth=b.r;x.lineCap='round';x.beginPath();x.moveTo(b.x,b.y);x.lineTo(b.x-b.vx*1.6,b.y-b.vy*1.6);x.stroke();}});
    if(alive)requestAnimationFrame(f);})();
});
</script>
<?php page_foot(); }
