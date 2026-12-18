# Test report, additions and what was not verified

Run on the local site (PHP 8.2 built-in server, port 8101, Windows). Final run after the last code change to the public site: round trip **62 of 62**, security and quality **31 of 31**. Scripts: `tests/cms_test.php`, `tests/quality_test.php`, `tests/responsive_audit.js` (pasted into the browser console or fetched and evaluated on each page) and `tests/baseline/baseline.php` + `after.php`.

The tests need a signed in admin. A temporary account was created for the run, its password was random and never written down, and the account was deleted when the run ended. The `users` table is empty in the delivered database.

## 1. Round trip tests (dashboard change, then the public HTML source)

The same 18 numbered checks as the plumbing site, adapted to the electrical content (brand "Zeta Wiring" and city "Austin" are used for the Settings test, then undone).

| # | Change | Result |
|---|---|---|
| 1 | H1 and paragraph | Pass, undo restores the old text |
| 2 | Bold, italic, H3, list, table | Pass, a pasted `<script>` is stripped |
| 3 | Internal link, then slug change | Pass, old URLs 301 to the new one |
| 4 | External link new tab and nofollow | Pass |
| 5 | SEO title and description | Pass (title, description, Open Graph, Twitter) |
| 6 | Canonical, noindex, untick sitemap | Pass |
| 7 | Upload image, replace, alt rule | Pass, WebP and 480/960 made, replace keeps id, path and alt, publish blocked without alt, PHP, SVG and HTML uploads refused |
| 8 | Hide, show, reorder section | Pass |
| 9 | Menu item and footer | Pass |
| 10 | Phone, hours, address in Settings | Pass |
| 10c to 10f | Brand, city, state, areas, email, WhatsApp, Facebook | Pass. Every public page follows, no old brand, city or area is left, SEO title pattern `Electrician in <City>, <ST> | <Brand>` follows, schema follows, undo restores everything |
| 11 | FAQ edit | Pass |
| 12 | Schedule | Pass (waits about 90 seconds for the page to go live) |
| 13 | 410, 301, delete, restore | Pass |
| 14 | New page under a parent | Pass |
| 15 | Restore older revision | Pass |
| 16 | Redirect manager | Pass |
| 17 | robots.txt and discourage switch | Pass |
| 18 | Custom JSON-LD | Pass |
| extra | Two editors on one page | Pass, stale save refused |

Business pack: new service page (Service schema, breadcrumb, home list, quote form, sitemap), new area page (starts hidden, noindex, 404 publicly), project and gallery, quote form to enquiry with picked jobs, status change, form without CSRF refused. All pass.

## 2. Quality tests (31 checks)

Signed out access, login (same message for wrong user and wrong password, lockout after 5 tries, expiry, logout), CSRF on every admin POST, SQL injection and XSS payloads, upload attacks, direct access to database and code folders, JSON-LD validity (business type is `Electrician`), no broken links or images, alt on every image, one H1 per page, admin sweep for PHP warnings and dashes, placeholder service pages 404 and absent from the sitemap, SEO tags in the server HTML. All pass.

## 3. Baseline crawl before and after

`tests/baseline/baseline.json` was recorded after the first working build and before the CMS tests. `after.json` was recorded after all CMS and quality tests (which edit and then undo content). Differences, all expected:

* Home H1: the stray `*` after "properly" was fixed (the heading parser did not close an emphasised word that is followed by a full stop). This was found by the baseline, not hidden.
* Home, Services and Contact: 2 fewer words each (a footer line "Prefer to talk? (phone)" became "Call (phone)").

Status codes, titles, descriptions, canonicals, robots, schema, image counts and alt counts did not change, so the CMS tests left no residue.

## 4. Responsive checks (built-in browser, emulated widths)

Method: `tests/responsive_audit.js` measures sideways scroll, elements beyond the viewport, clipped text, labels that wrap inside buttons and pills, tap targets under 44 px, unequal left and right gutters and the number of service columns.

| Width | Pages | Result |
|---|---|---|
| 320 | Home, Services, About, Contact, Thank you, 404 | No issues after fixes (Home re-run after the last fix) |
| 375 | the same six | No issues, one service column |
| 768 | the same six | No issues, two service columns |
| 1024 | the same six | No issues, three service columns |
| 1536 | the same six | No issues, four service columns on Home |
| 414, 600, 820, 1280, 1920 | Home | 414 and 1280 clean. At 600, 820 and 1920 the only flag was the area pills ("wrapped" on city and state); that turned out to be a false positive in the audit (it compared text tops, and the state label is smaller than the city). The audit now compares vertical centres. The same pills pass at 320, 1024 and 1536 after that change. **600, 820 and 1920 were not re-run after the audit change.** |

Fixes made during the audit: FAQ rows clipped their own marker bar at 375 (overflow removed), area pills lost their text line box (padding added to the label), and the hero circuit line sat on top of the sub heading on Services (moved down).

The mobile menu (six sliding bands, each link with a switch that flips on) was opened at 375 and shows all links, Call and Request a quote.

## 5. Content checks

* No em dash or en dash in the visible text of Home, Services, About, Contact, Thank you or the 404 page, and none in source strings of `inc/` and `public/`.
* No "24/7", "same day", "free estimate", "fully licensed", "fully insured", "guarantee", "years of experience" or star rating text on the public pages. The Suggestions "claims" rule in the dashboard also flags these if an editor adds them.
* Licence details, permit handling and the footer licence line are placeholders marked for the owner to confirm.

## 6. Additions compared with the plumbing site

* New design "Nightline": midnight canvas, electric amber, arc violet, Big Shoulders Display, Manrope, IBM Plex Mono.
* Loader with a glowing filament that "switches on" and floods the screen with light.
* Hero that lights up after a flicker, circuit traces with travelling pulses, drifting embers, glass facts dock.
* Service tiles and job chips behave like switches; a big "Flip the switch" call to action that turns on when scrolled into view.
* Spotlight tiles, rows whose numbers light up, a licensing and permits strip, a volt coloured quote panel.
* Mobile menu with six sliding bands (plumbing uses a circular reveal).
* New Settings field "Licence line" and a new launch checklist item "Licence details confirmed".
* Business schema type `Electrician`; the claims rule knows more risky phrases.
* Session cookie renamed `elsess` so it does not clash with other local sites on 127.0.0.1.

## 7. What was not built

* No real photos of a team, no logo (the bolt mark is a placeholder; Settings accepts a logo).
* No service page copy: the 12 service pages are hidden placeholders (draft, noindex) by design.
* No reviews, ratings, licence numbers, years in business, prices or response times, because none were supplied.
* No analytics, no live email delivery, no domain or deployment.

## 8. What was not verified

* Real phones and tablets. Everything was emulated in the app browser pane.
* Safari, Firefox and older browsers (the glass blur and `clip-path` effects were only seen in the Chromium based pane).
* The animations in real time. The pane throttles timers, so the scroll driven motion was judged from forced end states and the CSS, not from a smooth recording.
* Email notices (PHP `mail()` is not set up locally; the enquiry list records the attempt).
* Page speed scores. The pages load Tailwind, GSAP, Lenis and fonts from CDNs.
* Hosting on Apache or nginx; only the PHP built in server was used.
* The stock photos were chosen by eye for brand text, unsafe poses and logos. They were not reverse searched, so Pexels licence terms and any other use elsewhere should be checked if the same pictures matter.

## 9. Photo credits

All photos are from Pexels (free licence), saved locally in `public/img` and registered in the Media library with alt text. Pexels photo ids: 36777965, 5691588, 28950842, 4792521, 6926600, 34800678, 5691583, 17842832 (cropped), 39183052 (cropped), 5691642, 27928762 (cropped), 13701398, 5691590, 7641361, 7647233, 8487754, 32391477, 20081381, 20081378, 18667511, 6412540, 7640984, 18969926.
