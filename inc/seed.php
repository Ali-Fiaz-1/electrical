<?php
// One time setup: fills an empty database with the starting pages, services, FAQs, menus, gallery and media.
// All text may use {city} {state} {brand} {phone}, which are filled in when the page is shown.
require_once __DIR__ . '/sections.php';
require_once __DIR__ . '/content.php';

function seed_all(PDO $p): void {
    if ($p->query("SELECT COUNT(*) FROM pages")->fetchColumn() > 0) return;
    $now = date('Y-m-d H:i:s');
    $ins = $p->prepare("INSERT INTO pages(type,template,system,slug,path,title,h1,status,seo_title,seo_desc,robots_index,in_sitemap,summary,image,sections,sort,listed,placeholder,parent_id,created_at,updated_at,published_at) VALUES(:type,:template,:system,:slug,:path,:title,:h1,:status,:seo_title,:seo_desc,:ri,:sm,:summary,:image,:sections,:sort,:listed,:ph,:parent,:now,:now,:now)");
    $add = function (array $a) use ($ins, $now) {
        $ins->execute($a + [':type' => 'page', ':system' => 0, ':summary' => '', ':image' => '', ':sections' => '[]', ':sort' => 0, ':listed' => 1, ':ph' => 0, ':parent' => null, ':ri' => 1, ':sm' => 1, ':status' => 'published', ':now' => $now]);
    };
    $sec = fn(array $over) => json_encode($over, JSON_UNESCAPED_UNICODE);
    $add([':template' => 'home', ':system' => 1, ':slug' => '', ':path' => 'index.php', ':title' => 'Home',
        ':h1' => 'Lights on across {city}. Electrical work done *properly*.',
        ':seo_title' => 'Electrician in {city}, {state} | {brand}',
        ':seo_desc' => 'Need an electrician in {city}, {state}? Outlets, panels, lighting, ceiling fans and EV chargers. Request a quote and tell us what is going on.',
        ':sections' => $sec([['type' => 'hero_home', 'visible' => true, 'data' => ['sub' => 'From a dead outlet to a panel upgrade or a new EV charger, tell us what is going on and a local electrician gets back to you.']]])]);
    $add([':template' => 'services', ':system' => 1, ':slug' => 'services', ':path' => 'services.php', ':title' => 'Services', ':h1' => 'Electrical services in {city} and nearby.',
        ':seo_title' => 'Electrical Services in {city}, {state} | {brand}',
        ':seo_desc' => 'Outlet and switch repair, panel upgrades, lighting, ceiling fans, EV chargers and more across {city}, {state} and nearby areas.',
        ':sections' => $sec([['type' => 'hero', 'visible' => true, 'data' => ['kicker' => 'Services', 'sub' => 'Everyday electrical jobs, bundled into one visit whenever you like.', 'image' => 'img/electrician-outdoor-cabinet.jpg']]])]);
    $add([':template' => 'about', ':system' => 1, ':slug' => 'about', ':path' => 'about.php', ':title' => 'About', ':h1' => 'Local electricians who explain the problem before they fix it.',
        ':seo_title' => 'About | {brand}, Electrician in {city}, {state}',
        ':seo_desc' => 'Meet the local electrical team behind {brand}. Plain explanations, tidy work and straight answers for {city} homes.',
        ':sections' => $sec([['type' => 'hero', 'visible' => true, 'data' => ['kicker' => 'About us', 'sub' => '', 'image' => 'img/pendant-lights-portrait.jpg']], ['type' => 'cta', 'visible' => true, 'data' => ['title' => 'Got an electrical job on your list?']]])]);
    $add([':template' => 'contact', ':system' => 1, ':slug' => 'contact', ':path' => 'contact.php', ':title' => 'Contact', ':h1' => 'Tell us what is flickering, dead or not working.',
        ':seo_title' => 'Contact | {brand}, Electrician in {city}, {state}',
        ':seo_desc' => 'Request an electrical quote in {city}, {state} and nearby. Call or send a few details and we will get back to you.',
        ':sections' => $sec([['type' => 'hero', 'visible' => true, 'data' => ['kicker' => 'Contact', 'sub' => 'Call, or fill in the form and we will come back to you.', 'image' => 'img/night-glowing-windows.jpg']]])]);
    $add([':template' => 'thanks', ':system' => 1, ':slug' => 'thanks', ':path' => 'thanks.php', ':title' => 'Thank you', ':h1' => 'Got it. We are on it.', ':seo_title' => 'Thank you | {brand}', ':seo_desc' => 'We got your request.', ':ri' => 0, ':sm' => 0]);
    $add([':template' => 'hub', ':slug' => 'areas', ':path' => '/areas/', ':title' => 'Areas we cover', ':h1' => 'Areas we cover', ':status' => 'draft', ':ph' => 1, ':ri' => 0, ':seo_title' => '', ':seo_desc' => '']);
    // services as pages (hidden placeholders until the owner writes real content)
    $svc = $p->prepare("INSERT INTO pages(type,template,slug,path,title,h1,status,placeholder,robots_index,in_sitemap,summary,image,sort,listed,parent_id,seo_title,seo_desc,created_at,updated_at) VALUES('service','service',?,?,?,?, 'draft',1,0,1,?,?,?,1,2,?,?,?,?)");
    foreach (services_default() as $i => $s) {
        $slug = slugify($s[0]);
        $svc->execute([$slug, "/services/$slug/", $s[0], $s[0] . ' in {city}, {state}', $s[1], 'img/' . $s[2] . '.jpg', $i + 1,
            $s[0] . ' in {city}, {state} | {brand}', $s[0] . ' in {city}, {state}. ' . $s[1] . ' Tell us what is going on and we will get back to you.', $now, $now]);
    }
    // FAQs
    $faq = [
        ['What should I do if an outlet or switch feels hot or looks scorched?', 'Stop using it and keep people and pets away from it. If you see smoke or smell burning, get everyone outside and call 911. Otherwise get in touch and tell us what you noticed so a licensed electrician can look at it. Please do not open the cover plate or try to fix it yourself.'],
        ['How do you price electrical work?', 'When the job is clear we agree the price before we start. If we need to find the cause first, such as a circuit that has stopped working, we explain what we found and your options before anything else happens. If the job changes once work begins, you hear about it first.'],
        ['Does my job need a permit or an inspection?', 'That depends on the work and on the rules in {city}. Larger jobs such as panel upgrades, EV chargers and generator hookups can need one. We tell you at the start what we expect and what happens next. It is also worth checking with your local building office.'],
        ['Why does my breaker keep tripping?', 'A breaker trips when a circuit is asked to carry more than it should. The cause can be as simple as too many things on one circuit, or as serious as a fault in the wiring or an appliance. Some causes are not safe to investigate yourself, so we recommend having a licensed electrician find the cause instead of resetting it again and again.'],
        ['Can you install an EV charger at my home?', 'EV charger installation is on our list of jobs. What it involves depends on your panel, the distance from the panel to the charger and the charger you choose. Tell us about your setup on the quote form and we explain the options.'],
        ['Which areas do you cover?', 'We cover {city} and the nearby areas listed on this page. If your area is not listed, send a message and ask.'],
        ['Can I ask for more than one job at once?', 'Yes. Flip on every job you need on the quote form and we will look at them together. Several small jobs can share one visit.'],
    ];
    $fi = $p->prepare("INSERT INTO faqs(q,a,sort,owner_page_id) VALUES(?,?,?,1)"); $fp = $p->prepare("INSERT OR IGNORE INTO faq_pages(faq_id,page_id) VALUES(?,?)");
    foreach ($faq as $i => $f) { $fi->execute([$f[0], $f[1], $i]); $id = $p->lastInsertId(); foreach ([1, 2, 4] as $pg) $fp->execute([$id, $pg]); }
    // menus
    $mi = $p->prepare("INSERT INTO menus(location,label,page_id,url,sort,col) VALUES(?,?,?,?,?,?)");
    foreach ([['header', 'Services', null, 'index.php#services'], ['header', 'About', 3, ''], ['header', 'FAQ', null, 'index.php#faq'], ['header', 'Contact', 4, ''], ['footer', 'Home', 1, ''], ['footer', 'Services', 2, ''], ['footer', 'About', 3, ''], ['footer', 'Contact', 4, '']] as $i => $m)
        $mi->execute([$m[0], $m[1], $m[2], $m[3], $i, $m[0] === 'footer' ? 'Explore' : '']);
    // projects (gallery). Last number is the tile shape: 0 standard, 1 tall, 2 wide.
    $pj = $p->prepare("INSERT INTO projects(title,image,sort,col) VALUES(?,?,?,?)");
    foreach ([['Fitting a pendant light', 'img/pendant-bulb-install.jpg', 0, 1], ['Breaker panel with colour coded wiring', 'img/breaker-panel-wiring.jpg', 1, 2], ['Working in an outdoor cabinet', 'img/electrician-outdoor-cabinet.jpg', 2, 0], ['Preparing sockets at a wall', 'img/outlet-wall-pliers.jpg', 3, 1], ['Home EV charger in a garage', 'img/ev-charger-garage.jpg', 4, 2], ['Porch lanterns at dusk', 'img/porch-lanterns.jpg', 5, 1], ['Cutting wire with pliers', 'img/pliers-cutting-wire.jpg', 6, 2], ['Drilling at a distribution panel', 'img/electrician-drill-panel.jpg', 7, 0], ['Lights on at dusk', 'img/night-glowing-windows.jpg', 8, 1]] as $r) $pj->execute($r);
    // blocks
    $b = $p->prepare("INSERT INTO blocks(k,label,data) VALUES(?,?,?)");
    $b->execute(['cta', 'Call to action band (before the footer)', json_encode(['kicker' => 'Start here', 'title' => 'Got an electrical job waiting? *Flip the switch.*', 'btn' => 'Request a quote'])]);
    $b->execute(['footer', 'Footer heading and blurb', json_encode(['title' => 'Local power, *properly done*.', 'blurb' => 'Local electricians for {city} homes. Plain explanations, tidy work and straight answers about permits and inspections.'])]);
    // media: register the pictures already on the site (alt text written for each)
    $alts = [
        'hero-home-dusk' => 'Stone and siding home at dusk with warm light glowing from the windows and porch',
        'outlet-wall-pliers' => 'Hands holding pliers and red connectors beside two wall boxes on a dark grey wall',
        'hands-pliers-sockets' => 'Pair of hands using orange pliers on wiring at open socket boxes in a dark grey wall',
        'breaker-panel-wiring' => 'Row of circuit breakers in a white panel with red, yellow, blue and black wires beneath',
        'pendant-bulb-install' => 'Man reaching up to fit a bulb in a black wire cage pendant light on a white ceiling',
        'metal-fan-brick' => 'Metal fan with a wire guard mounted on a red brick wall',
        'ev-charger-garage' => 'Electric car plugged into a wall mounted home charger with a power reading on its screen',
        'double-socket-fittings' => 'Two socket mechanisms with blue backs mounted side by side on a white wall',
        'electrician-outdoor-cabinet' => 'Electrician in a blue hard hat and orange hi vis jacket working inside an outdoor cabinet',
        'ceiling-fire-alarm' => 'Ceiling mounted alarm with a speaker grille and a flashing light fitting',
        'wires-in-wall-box' => 'Bundle of loose wires coming out of a green wall box in a room under renovation',
        'electrician-drill-panel' => 'Man in a light sweater using a cordless drill inside an open electrical distribution panel',
        'porch-lanterns' => 'Three glowing cage lanterns hanging from the roof of a wooden porch',
        'pendant-lights-room' => 'Man in a checked shirt reaching up to fit bulbs in hanging lamps in a room with a sloped ceiling',
        'pendant-lights-portrait' => 'Man in a checked shirt changing the bulb in a pendant lamp in a dark panelled room',
        'smiling-outlet-fix' => 'Smiling man with curly hair working on a wall outlet in a plain room',
        'hardhat-portrait' => 'Smiling worker in a yellow hard hat and orange hi vis vest',
        'ladder-ceiling-light' => 'Man standing on a stepladder working on a ceiling light in an empty room',
        'dusk-street-light' => 'Street light glowing on a house wall at dusk beside power lines',
        'dusk-back-deck' => 'Back of a house at dusk with warm light in the windows and a deck',
        'night-glowing-windows' => 'House at night with windows lit warm amber and a deck rail in the foreground',
        'pliers-cutting-wire' => 'Hand holding yellow handled pliers cutting a blue wire',
        'ladder-street-lantern' => 'Black and white photo of a worker on a ladder at an ornate street lantern',
    ];
    $mm = $p->prepare("INSERT OR IGNORE INTO media(path,orig_name,alt,w,h,bytes,mime,created_at) VALUES(?,?,?,?,?,?,?,?)");
    foreach (glob(__DIR__ . '/../public/img/*.jpg') as $f) {
        $n = basename($f, '.jpg'); if (preg_match('/-(480|960)$/', $n)) continue; $sz = @getimagesize($f);
        $mm->execute(["img/$n.jpg", "$n.jpg", $alts[$n] ?? '', $sz[0] ?? 0, $sz[1] ?? 0, filesize($f), 'image/jpeg', $now]);
        if (function_exists('imagewebp') && !is_file(preg_replace('/\.jpg$/', '.webp', $f))) media_make_variants("img/$n.jpg");
    }
    $cl = $p->prepare("INSERT OR IGNORE INTO checklist(k,done) VALUES(?,0)");
    foreach (['robots', 'sitemap', 'canonical', 'analytics', 'search_console', 'redirects_old', 'real_phone', 'real_content', 'licence', 'gbp', 'noindex_off'] as $k) $cl->execute([$k]);
}
