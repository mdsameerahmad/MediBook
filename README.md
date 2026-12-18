# MediBook — Doctor Appointment Booking Website

MediBook is a fictional outpatient clinic for a WordPress developer interview. Visitors can compare specialties, find a doctor and check fees before a visit. Phase 2 adds administrator-managed doctor profiles and department groups. Book a confirmed demo appointment using a fixed fictional identity. No visitor details are requested.

## Run locally on Windows

1. Clone the project into its own folder. Use PowerShell 7 with Git, Windows curl and tar available. The tested runtime is SiteForge PHP 8.4.22 with mysqli, GD, mbstring, ZIP, OpenSSL and OPcache, plus MySQL 8.4.13. See the first lines of [start-local.ps1](start-local.ps1) for the executable paths. Adjust them for another installation. Reserve loopback ports 8088, 3318 and 10258. The PHP development server handles routing, so no shared Apache configuration or XAMPP installation is needed.
2. From the repository root run `pwsh -File .\start-local.ps1`. The first launch downloads WordPress 7.2 and Elementor Free 4.4.3, initializes a separate MySQL data directory in `.local/db`, provisions a database user limited to `medibook_db`, generates configuration and creates the demo pages. Allow time for the initial downloads. Repeat the same command after restarting Windows.
3. Open [the homepage](http://127.0.0.1:8088/) or [WordPress Admin](http://127.0.0.1:8088/wp-admin/). The generated login is in `.local/admin.txt`. The private database administrator password is in `.local/root.txt`. Keep these files local and restrict filesystem access. The web root is only `wordpress/`. Never expose this development server to the network.
4. Confirm Settings → Reading uses Home, Permalinks uses Post name, and Appearance shows MediBook. The site uses Asia/Kolkata time. Scheduled WP-Cron requests are disabled for local development. The launcher starts hidden processes and leaves them running. They stop with Windows. Keep the data directory and configuration together across restarts.

## Tour and implementation

| Page | What to show in an interview |
| --- | --- |
| Home | Navigation, consultation photo, calls to action, departments, featured doctors, services, booking steps, fictional testimonials, expandable FAQs, reception details and footer |
| About Us | Clinic introduction and department link |
| Departments | Three specialty summaries with anchor links from Home and links to matching doctors |
| Doctors | Responsive roster of three fictional specialists |
| Individual profiles | Claire Bennett, Daniel Reed and Maya Shah each have a WordPress page with qualifications, experience, consultation fee and booking link |
| Book Appointment | Choose a doctor, date and open time, then receive a database-backed confirmation |
| Contact Us | Fictional address, hours, phone and reserved example email domain |

The five stock photos show models. Sources on Pexels are [consultation](https://www.pexels.com/photo/5215017/), [clinic](https://www.pexels.com/photo/5214958/), [cardiology](https://www.pexels.com/photo/5215024/), [pediatrics](https://www.pexels.com/photo/8460094/) and [dermatology](https://www.pexels.com/photo/8376277/).

## Architecture and stack

- WordPress Core resolves permalinks, queries content, authenticates administrators and loads plugins and the active theme. PHP handles the setup scripts and server-rendered templates. MySQL persists pages, options and Elementor documents.
- [scripts/router.php](scripts/router.php) passes assets and admin requests through to PHP's server and routes public permalinks to WordPress. [scripts/install.php](scripts/install.php) performs CLI setup. [scripts/pages.php](scripts/pages.php) seeds the Elementor layouts once.
- [The classic theme](wordpress/wp-content/themes/medibook) uses the template hierarchy's fallback `index.php`. Its Loop calls `have_posts()`, `the_post()` and `the_content()`. The last function applies the filters that allow Elementor to render the page. `wp_head()`, `wp_body_open()` and `wp_footer()` provide plugin integration points.
- HTML5 landmarks, native details/summary controls and a skip link support keyboard navigation. CSS Grid and Flexbox adapt the layouts. The stylesheet respects reduced motion. JavaScript uses WordPress's jQuery to toggle the mobile menu, synchronize aria-expanded and restore focus on Escape.
- Git tracks the theme, custom plugin paths prefixed with medibook-, reproducible scripts and documentation. GitHub is the intended remote. Core, vendor plugins, uploads, local credentials and database files are excluded.

### Hooks and shortcodes

The theme registers title and thumbnail support on `after_setup_theme`. It loads assets at priority 100 on `wp_enqueue_scripts`. A dependency ensures WordPress loads jQuery first.

```php
wp_enqueue_script('medibook',get_theme_file_uri('site.js'),['jquery'],'1',true);
add_filter('elementor/frontend/print_google_fonts','__return_false');
```

The action runs code at a lifecycle event. The filter returns a replacement value. The shortcode callback returns markup to the widget at its position in the document.

```php
add_shortcode('medibook',function($args){
    $part = $args['section'] ?? '';
    ob_start();
    require __DIR__.'/sections.php';
    return ob_get_clean();
});
```

For example, `[medibook section="departments"]` outputs specialty links. Home also uses hero, doctors, services, process, stories, faq and contact. About uses about, Departments uses directory, and profiles use a doctor slug such as claire-bennett. The section value selects a known branch inside a fixed PHP file. The theme uses `home_url()` and `esc_url()` for links. The theme uses mb_examples() only for bootstrapping. MediBook Clinic queries published doctor pages, reads their metadata and escapes each field for display.

### Database map

| Table | Purpose here |
| --- | --- |
| wp_posts | Page titles, slugs, fallback content, revisions and Elementor library items |
| wp_postmeta | Page ID in post_id links a page to its Elementor layout and builder flags |
| wp_options | Site URL, permalinks, active theme and plugins, front page ID and medibook_seeded flag |
| wp_users and wp_usermeta | WordPress administrator account and capabilities |
| wp_terms, wp_term_taxonomy and wp_term_relationships | Standard taxonomy infrastructure, unused for the ACF department grouping |
| wp_comments and wp_commentmeta | Core discussion storage. Testimonials are fixed fictional copy |

The seed uses `wp_insert_post()`, `update_post_meta()` and `update_option()`. This read-only query helps explain the relationship between a page and its document.

```sql
SELECT p.post_title, LENGTH(m.meta_value) AS layout_bytes
FROM wp_posts p JOIN wp_postmeta m ON m.post_id = p.ID
WHERE p.post_type = 'page' AND m.meta_key = '_elementor_data';
```

## Plugin inventory

- [Elementor Free 4.4.3](docs/plugins/elementor.md) is active. It supplies visual section ordering, responsive containers and reusable shortcode widgets on every demo page. The guide covers configuration, internal data flow and editing.
- WordPress bundled Akismet 5.7.2 and Hello Dolly 1.7.2. Both remain inactive and unconfigured. Akismet can check comments for spam through its service. Hello Dolly demonstrates an admin hook by showing a lyric. Neither has a role in the clinic UI.

- [Advanced Custom Fields Free 6.8.13.1](docs/plugins/advanced-custom-fields.md) supplies editable doctor fields in Pages. The custom [MediBook Clinic plugin](wordpress/wp-content/plugins/medibook-clinic/clinic.php) registers the field group, loads the directory and renders ordinary profile pages. Run start-local.ps1 to apply the one-time data migration.

- [Easy Appointments Free 4.0.7](docs/plugins/easy-appointments.md) provides worker schedules, slot lookup and reservation management. The clinic plugin uses a worker lock and checks availability again on POST. Open Appointments in admin to review or cancel a booking. Publish a doctor page as an administrator. The clinic plugin creates a worker and a default schedule on save. Adjust hours under Appointments → Connections. Existing schedules survive subsequent profile edits.

### Local confirmation emails

[WP Mail SMTP Free 4.11.0](docs/plugins/wp-mail-smtp.md) sends confirmed booking messages through a local-only SMTP capture process. Look in `.local/inbox` for .eml files. No external emails are sent. See [mail.php](wordpress/wp-content/plugins/medibook-clinic/mail.php) for the mb_confirmed listener and transport guard.

See the [security and compatibility review](docs/REVIEW.md) for validation, permissions, debugging and the limits of the public reservation lock.

## Performance and layout

[Before-and-after Lighthouse measurements](docs/PERFORMANCE.md) cover four routes. Final mobile performance scores were 93 for Home, 94 for Doctors, 95 for Dr. Maya Shah and 90 for Book Appointment. Booking declined by one point. Accessibility and best practices scored 100 on all four routes. CLS was zero throughout. The site serves WebP copies of the demo photos and retains the original photos as source assets.

## Test and publish

With Node.js and Chrome installed, run the optional development checks from the repository root.

```powershell
npm install --prefix .local playwright-core@1.66.1
node scripts/test.cjs
node scripts/booking.cjs
```

The booking check creates one synthetic reservation. Cancel it in Appointments after checking the matching email. The site test follows internal page URLs, checks HTTP status, Elementor widgets, headings, horizontal overflow, mobile menu interaction, FAQ clicks and browser errors. It visits all nine pages at 1440 and 390 pixels, all nine again at 768 and Home at 1024. Inspect screenshots and PHP logs under .local. Check the authenticated editor separately via Pages → Home → Edit with Elementor.

Before each change, inspect `git status -sb`, `git remote -v` and `git fetch origin`. Reconcile upstream commits before publishing. For example, after testing a theme change run the following commands.

```powershell
git add wordpress/wp-content/themes/medibook
git diff --cached --stat
git diff --cached --check
git commit -m "Refine clinic navigation"
git push -u origin main
git rev-parse HEAD
git ls-remote origin refs/heads/main
```

Compare both hashes. If GitHub reports 403, check the account's write access to [MediBook](https://github.com/mdsameerahmad/MediBook). Preserve local commits and retry after authorization. Never force-push.

## Interview questions

**Why use a theme alongside Elementor?** The theme owns shared navigation, responsive card styles and rendering logic. Elementor stores each page's section order and editable headings. A shared roster change reaches several pages.

**Why does a restart preserve edits?** The seed checks an option before importing. The editor saves to MySQL. To reproduce visual changes in another checkout, update the seed explicitly.

**Why return shortcode output?** WordPress inserts the returned string at the shortcode location. Direct echo can send markup before the surrounding widget renders.

**How would you avoid double booking?** Recheck availability on the server and make reservation creation atomic. Test two simultaneous requests for the same slot before enabling reservations. A disabled button alone cannot protect a shared resource.

**What are the limits of the demo?** Scheduling, duplicate protection and confirmations are included in Phase 2. The local demo has no infrastructure for handling real patient information.
