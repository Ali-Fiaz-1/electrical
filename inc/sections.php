<?php
// Section registry: which sections each template has, their editable fields and default text.
// Field types: text, textarea, rich, image, list (with 'item' sub-fields).
// Any text may use {city} {state} {brand} {phone}; they are filled in when the page is shown.
function services_default(): array {
    return [
     ['Outlet and switch repair', 'Dead outlets, loose plates and switches that no longer click, checked and repaired or replaced.', 'outlet-wall-pliers'],
     ['Panel upgrades', 'An older or crowded panel assessed, with the options explained before any work is planned.', 'breaker-panel-wiring'],
     ['Lighting installation', 'New pendants, fixtures and recessed lights fitted and tested, indoors and out.', 'pendant-bulb-install'],
     ['Ceiling fan installation', 'A new fan hung and wired on the right support, or an old one swapped like for like.', 'metal-fan-brick'],
     ['EV charger installation', 'A home charger planned around your panel and your parking spot, then fitted and tested.', 'ev-charger-garage'],
     ['GFCI outlet installation', 'Protected outlets for kitchens, bathrooms, garages and outdoor spaces.', 'double-socket-fittings'],
     ['Whole home surge protection', 'Protection fitted at the panel to help guard your electronics against power surges.', 'electrician-outdoor-cabinet'],
     ['Smoke and CO detector wiring', 'Hardwired smoke and carbon monoxide detectors fitted or replaced and tested.', 'ceiling-fire-alarm'],
     ['Rewiring', 'Old or damaged wiring assessed and replaced, one room or a whole house at a time.', 'wires-in-wall-box'],
     ['Generator hookup', 'A safe connection between your generator and your home, planned and permitted properly.', 'electrician-drill-panel'],
     ['Outdoor lighting', 'Porch, path, security and patio lighting installed and set up to switch the way you want.', 'porch-lanterns'],
     ['Tripping breaker troubleshooting', 'Breakers that keep tripping or circuits that went quiet, traced to the cause.', 'hands-pliers-sockets'],
    ];
}

function section_types(): array {
    $why = [['Plain quotes', 'Tell us the job and a few details and we explain how the price is worked out before work starts. If a wall opens up something unexpected, you hear about it first.'], ['Local to {city}', 'Homes in {city} range from older streets with original wiring to new builds full of smart devices. We look at what your house really has.'], ['Careful with your home', 'Dust sheets down, tools tidy, the work area cleaned up and the circuit tested before we call it done.'], ['We explain, you decide', 'We show you what we found, describe it in everyday words and let you choose what happens next.'], ['Straight about the rules', 'Permits and inspections follow local rules. We tell you when your job may need one and what to expect.'], ['Easy to reach', 'Call or use the form. Pick whatever suits you and we take it from there.']];
    $steps = [['Tell us what is going on', 'Flip on your jobs and add a short note. It takes about a minute.'], ['We read it and reply', 'We review your request, ask any questions and explain the next step.'], ['Agree the plan', 'You get the scope and how the price is worked out before work starts, then we find a time that suits you.'], ['Done and tested', 'We finish the work, test it, tidy up and walk you through what we did.']];
    $price = [['Fixed price', 'When the job is clear, like a new light fitting or a ceiling fan, we agree the price before work starts.'], ['Diagnose first', 'For a tripping breaker or a circuit that has stopped working, we find the cause first, then explain your options and the cost before going further.'], ['Bundled visit', 'Several jobs can share one visit instead of being booked one at a time.']];
    $stats = [['{jobs}', 'Everyday jobs'], ['{areas}', 'Areas served'], ['4', 'Steps to done'], ['2', 'Ways to reach us']];
    $values = [['Straight talk', 'You hear what is wrong, what we suggest and how the work is priced before anything begins.'], ['Respect for your home', 'We protect the area we work in and leave it tidy.'], ['The rules, followed', 'Licensed work, permits and inspections where they apply. We tell you early what to expect.']];
    $rules = [['Licensed work', 'Electrical work needs a properly licensed electrician.'], ['Permits', 'Permits are pulled where local rules call for them.'], ['Inspections', 'Inspections follow the rules where you live.']];
    $T = fn($k, $l, $d = '') => ['k' => $k, 'label' => $l, 'type' => 'text', 'default' => $d];
    $A = fn($k, $l, $d = '') => ['k' => $k, 'label' => $l, 'type' => 'textarea', 'default' => $d];
    $I = fn($k, $l, $d = '') => ['k' => $k, 'label' => $l, 'type' => 'image', 'default' => $d];
    $R = fn($k, $l, $d = '') => ['k' => $k, 'label' => $l, 'type' => 'rich', 'default' => $d];
    $L = fn($k, $l, $a, $b, $d) => ['k' => $k, 'label' => $l, 'type' => 'list', 'sub' => [$a, $b], 'default' => $d];
    return [
      'hero' => ['label' => 'Banner', 'fixed' => true, 'fields' => [$T('kicker', 'Small line above the headline', ''), $A('sub', 'Paragraph under the headline'), $I('image', 'Banner picture', 'img/breaker-panel-wiring.jpg')]],
      'hero_home' => ['label' => 'Home banner', 'fixed' => true, 'fields' => [$T('kicker', 'Small line above the headline', 'Electrician in {city}, {state}'), $A('sub', 'Paragraph under the headline'), $I('image', 'Banner picture', 'img/hero-home-dusk.jpg'), $T('btn', 'Main button text', 'Request a quote'), $L('facts', 'Three facts in the glass dock', 'Label', 'Value', [['Serving', '{city} and nearby'], ['Request', 'Online or by phone'], ['Jobs', 'Small and large']])]],
      'marquee' => ['label' => 'Moving job strip (uses your services list)', 'fields' => []],
      'about_home' => ['label' => 'About teaser', 'fields' => [$T('label', 'Label', 'About us'), $A('text', 'Statement (lights up as you scroll)', 'A flickering light or a dead outlet is never convenient, and finding an electrician in {city} should not feel like a gamble. We keep it simple. We explain the problem in plain words, agree how the work is priced before we start, protect your home while we work in it, and tell you straight when a job may need a permit or an inspection.'), $T('link', 'Link text', 'Our story'), $I('image', 'Picture', 'img/smiling-outlet-fix.jpg'), $T('caption', 'Picture caption', 'Serving {city} and nearby'), $L('stats', 'Numbers', 'Number', 'Label', $stats)]],
      'services_home' => ['label' => 'Services list', 'fields' => [$T('label', 'Label', 'Electrical services'), $T('title', 'Heading (use *stars* for the glowing word)', 'Everyday jobs, *one call*.'), $A('intro', 'Intro', 'Flip the switch on any job to add it to your list. Bundle as many as you like into one visit.')]],
      'why' => ['label' => 'Why choose us', 'fields' => [$T('label', 'Label', 'Why locals call us'), $T('title', 'Heading', 'Electrical work that respects your *home*.'), $L('items', 'Reasons', 'Title', 'Text', $why)]],
      'band' => ['label' => 'Full width picture', 'fields' => [$T('title', 'Words on the picture (new line allowed)', "Fewer flickers.\n*Brighter rooms.*"), $I('image', 'Picture', 'img/pendant-lights-room.jpg')]],
      'process' => ['label' => 'How it works', 'fields' => [$T('label', 'Label', 'How it works'), $T('title', 'Heading', 'From first message to finished in *four steps*.'), $L('steps', 'Steps', 'Title', 'Text', $steps)]],
      'rules' => ['label' => 'Licensing, permits and inspections strip', 'fields' => [$T('label', 'Label', 'The rules'), $T('title', 'Heading', 'Licensed work, *permits* and inspections.'), $A('body', 'Text', 'Electrical work needs a properly licensed electrician, and permits and inspections follow local rules in {city}. [Owner to confirm: licence type and number, and how permits are handled.]'), $L('items', 'Three short points', 'Title', 'Text', $rules)]],
      'list' => ['label' => 'Quote form with job list', 'fixed' => true, 'fields' => [$T('label', 'Label', 'Request a quote'), $T('title', 'Heading', 'Flip on what *needs doing*.'), $A('intro', 'Intro', 'Choose the jobs, add a few details and we reply with the next steps.'), $T('form_title', 'Form heading', 'Where should we send your quote?')]],
      'gallery' => ['label' => 'Photo gallery (uses Projects)', 'fields' => [$T('label', 'Label', 'On the job'), $T('title', 'Heading', 'Tools out. *Power on*.'), $A('intro', 'Intro', 'Cables, breakers, ladders and plenty of patience all come with us. You do not need to supply a thing.')]],
      'pricing' => ['label' => 'Pricing', 'fields' => [$T('label', 'Label', 'How we price'), $T('title', 'Heading', 'How we price an *electrical job*.'), $L('items', 'Options', 'Title', 'Text', $price)]],
      'tips' => ['label' => 'While you wait (safety tips)', 'fields' => [$T('label', 'Label', 'While you wait'), $T('title', 'Heading', 'Something looks wrong? *Stay clear*, then do this.'), $L('items', 'Tips', 'Title', 'Text', [['Leave damaged parts alone', 'Do not touch outlets, cords or panels that are cracked, scorched or hot. Keep children and pets away from them and get in touch.'], ['Keep water away from power', 'If water has reached outlets, appliances or the panel, stay clear and do not switch anything on. Call a licensed electrician.'], ['Smoke or a burning smell', 'If you see smoke or smell burning, get everyone outside and call 911. Do not go back in.']]), $T('foot', 'Small print', 'General safety information only. It does not replace advice from a qualified professional. Electrical repairs are for licensed electricians, never a do it yourself job.')]],
      'areas' => ['label' => 'Service areas', 'fields' => [$T('label', 'Label', 'Where we work'), $T('title', 'Heading', 'Electrician in {city}, {state} *and nearby*.')]],
      'faq' => ['label' => 'Questions and answers', 'fields' => [$T('title', 'Heading', 'Electrical questions, *answered*.')]],
      'cta' => ['label' => 'Call to action (edit once under Blocks)', 'fields' => [$T('title', 'Heading for this page only (leave empty to use the shared block)', '')]],
      'svclist' => ['label' => 'Services rows (uses your services list)', 'fields' => []],
      'note' => ['label' => 'Note box', 'fields' => [$T('title', 'Heading', 'Always a *licensed electrician*.'), $A('body', 'Text', 'Electrical work needs a properly licensed electrician, and permits and inspections follow the rules where you live. If your job may need a permit we say so up front. [Owner to confirm: licence details.]')]],
      'story' => ['label' => 'Our story', 'fields' => [$A('body', 'Text (blank line starts a new paragraph, first paragraph is large)', "Electrical problems are the ones you cannot see, which is why they feel so stressful. We want your call to {brand} to be the calm part of the day.\n\nYou get a plain explanation of what is wrong, the options for putting it right and how the price is worked out before work starts. We protect floors and furniture, test our work and clean up after ourselves.\n\nEvery home in {city} has its own age, its own wiring and its own quirks, so we look for the cause of a problem and not only the symptom.\n\nElectrical work must be done by a properly licensed electrician, and permits and inspections follow local rules. When your job may need one, we tell you at the start.")]],
      'photos3' => ['label' => 'Three photos', 'fields' => [$I('a', 'Photo 1', 'img/hardhat-portrait.jpg'), $I('b', 'Photo 2', 'img/electrician-outdoor-cabinet.jpg'), $I('c', 'Photo 3', 'img/ladder-ceiling-light.jpg')]],
      'values' => ['label' => 'Principles', 'fields' => [$T('label', 'Label', 'Principles'), $T('title', 'Heading', 'What we *stand for*.'), $L('items', 'Principles', 'Title', 'Text', $values)]],
      'stats' => ['label' => 'Numbers', 'fields' => [$L('items', 'Numbers', 'Number', 'Label', $stats)]],
      'contact' => ['label' => 'Contact details and form', 'fixed' => true, 'fields' => [$T('form_title', 'Form heading', 'Request your quote'), $I('image', 'Picture', 'img/dusk-back-deck.jpg')]],
      'body' => ['label' => 'Main text', 'fixed' => true, 'fields' => [$R('html', 'Content', '')]],
      'children' => ['label' => 'List of child pages', 'fields' => [$T('title', 'Heading', 'Pages in this section')]],
      'related' => ['label' => 'Related services', 'fields' => [$T('title', 'Heading', 'Other electrical jobs we do')]],
      'thanks' => ['label' => 'Thank you message', 'fixed' => true, 'fields' => [$A('text', 'Message', 'We will be in touch soon. If it is urgent, ring the number below.')]],
    ];
}

function template_sections(): array {
    return [
      'home' => ['hero_home', 'marquee', 'about_home', 'services_home', 'why', 'band', 'process', 'rules', 'list', 'gallery', 'pricing', 'tips', 'areas', 'faq', 'cta'],
      'services' => ['hero', 'svclist', 'note', 'faq', 'cta'],
      'about' => ['hero', 'story', 'photos3', 'values', 'stats', 'cta'],
      'contact' => ['hero', 'contact', 'faq'],
      'thanks' => ['thanks'],
      'content' => ['hero', 'body', 'faq', 'cta'],
      'service' => ['hero', 'body', 'faq', 'related', 'cta'],
      'hub' => ['hero', 'body', 'children', 'cta'],
    ];
}
function template_label(string $t): string {
    return ['home' => 'Home', 'services' => 'Services hub', 'about' => 'About', 'contact' => 'Contact', 'thanks' => 'Thank you', 'content' => 'Standard page', 'service' => 'Service page', 'hub' => 'Section hub'][$t] ?? $t;
}

function section_default_data(string $type): array {
    $out = [];
    foreach (section_types()[$type]['fields'] ?? [] as $f) $out[$f['k']] = $f['default'];
    return $out;
}

/** Merge stored sections with the template list: keeps order, fills defaults, ignores unknown types. */
function page_sections(array $page): array {
    $types = section_types(); $order = template_sections()[$page['template']] ?? ['hero', 'body'];
    $stored = json_decode($page['sections'] ?: '[]', true) ?: [];
    $byType = []; $seq = [];
    foreach ($stored as $s) { if (isset($types[$s['type'] ?? '']) && in_array($s['type'], $order, true) && !isset($byType[$s['type']])) { $byType[$s['type']] = $s; $seq[] = $s['type']; } }
    foreach ($order as $t) if (!isset($byType[$t])) { $byType[$t] = ['type' => $t, 'visible' => true, 'data' => []]; $seq[] = $t; }
    $res = [];
    foreach ($seq as $t) {
        $s = $byType[$t];
        $d = array_merge(section_default_data($t), array_filter((array)($s['data'] ?? []), fn($v) => $v !== null));
        $vis = !empty($types[$t]['fixed']) ? true : (($s['visible'] ?? true) !== false);
        $res[] = ['type' => $t, 'visible' => $vis, 'data' => $d];
    }
    return $res;
}
