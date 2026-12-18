# Amberline Electric (placeholder brand), Las Vegas, NV
PHP 8 + SQLite, Tailwind (CDN), GSAP, ScrollTrigger and Lenis. No build step. Includes a single-admin SEO CMS at `/admin/`.

The brand, city, state, phone, areas and licence line are all Settings values. Nothing about the city is hard coded. The brand name is a placeholder and must be replaced before launch.

* Run locally: `php -S 127.0.0.1:8101 -t public public/router.php` then open http://127.0.0.1:8101/
* Create or reset the admin account: `php bin/set_admin.php` (no account exists until you run it)
* Docs: `docs/EDITOR_GUIDE.md` (for the SEO person), `docs/SETUP.md` (setup, deploy, backup), `docs/TEST_REPORT.md` (tests, additions, what was not verified)
* Tests: `CMS_USER=... CMS_PASS=... php tests/cms_test.php` and `CMS_USER=... CMS_PASS=... php tests/quality_test.php`
* Photos are from Pexels (see the Pexels license). The Media library holds the alt text for each.
* Electrical work needs a properly licensed electrician. The site makes no licence, insurance, price or response time claims until the owner adds true ones.
