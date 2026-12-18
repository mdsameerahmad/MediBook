# WordPress functions in MediBook

Each link points to the first matching call in this checkout. Examples are source lines, sometimes shortened at callback boundaries. The signature lists the relevant arguments and result. The final column explains the design choice to discuss in an interview.


## Registration and rendering

| API and return | Actual call | Purpose and interview point |
|---|---|---|
| `add_action(hook, callback, priority) → true` | [functions.php:3](../wordpress/wp-content/themes/medibook/functions.php#L3)<br>`add_action('after_setup_theme',function(){ …` | Schedule work such as creating a connection after ACF saves. Higher priorities run later. |
| `add_filter(hook, callback, priority) → true` | [functions.php:17](../wordpress/wp-content/themes/medibook/functions.php#L17)<br>`add_filter('elementor/frontend/print_google_fonts','__return_false')` | Register a value transformation. A content filter must return its result. |
| `do_action(hook, ...args) → void` | [booking.php:47](../wordpress/wp-content/plugins/medibook-clinic/booking.php#L47)<br>`do_action('mb_confirmed',$id,$row,$doctor)` | Notify the mail listener after the database write succeeds and the worker lock is released. |
| `add_shortcode(tag, callback) → void` | [functions.php:52](../wordpress/wp-content/themes/medibook/functions.php#L52)<br>`add_shortcode('medibook',function($args){ …` | Connect Elementor's medibook tag to a PHP renderer. Return buffered HTML for correct placement. |
| `do_shortcode(content) → string` | [clinic.php:45](../wordpress/wp-content/plugins/medibook-clinic/clinic.php#L45)<br>`do_shortcode('[medibook section="profile"]')` | Render a profile for an ordinary page without requiring an Elementor layout. |
| `add_theme_support(feature) → void or false` | [functions.php:4](../wordpress/wp-content/themes/medibook/functions.php#L4)<br>`add_theme_support('title-tag')` | Declare title and featured image support so WordPress can manage them. |
| `wp_enqueue_style(handle, URL, dependencies, version) → void` | [functions.php:8](../wordpress/wp-content/themes/medibook/functions.php#L8)<br>`wp_enqueue_style('medibook',get_stylesheet_uri(),[],filemtime(get_stylesheet_directory().'/style.css'))` | Load theme CSS once with a modification-time cache key. |
| `wp_enqueue_script(handle, URL, dependencies, version, footer) → void` | [functions.php:9](../wordpress/wp-content/themes/medibook/functions.php#L9)<br>`wp_enqueue_script('medibook',get_theme_file_uri('site.js'),['jquery'],filemtime(get_stylesheet_directory().'/site.js'),true)` | Load site.js after WordPress jQuery without shipping another copy. |
| `get_stylesheet_uri() → string` | [functions.php:8](../wordpress/wp-content/themes/medibook/functions.php#L8)<br>`get_stylesheet_uri()` | Resolve the active stylesheet URL for the browser. |
| `get_stylesheet_directory() → string` | [functions.php:8](../wordpress/wp-content/themes/medibook/functions.php#L8)<br>`get_stylesheet_directory()` | Resolve the server path used by filemtime. URLs and paths serve different roles. |
| `get_theme_file_uri(file) → string` | [functions.php:9](../wordpress/wp-content/themes/medibook/functions.php#L9)<br>`get_theme_file_uri('site.js')` | Build a theme asset URL that respects overrides. |
| `acf_add_local_field_group(settings) → bool` | [clinic.php:21](../wordpress/wp-content/plugins/medibook-clinic/clinic.php#L21)<br>`acf_add_local_field_group(['key'=>'group_mb','title'=>'MediBook doctor','fields'=>$fields, …` | ACF registers editor fields in PHP. Keeping the definition in Git avoids manual import. |

## Template and Loop

| API and return | Actual call | Purpose and interview point |
|---|---|---|
| `language_attributes() → void` | [index.php:5](../wordpress/wp-content/themes/medibook/index.php#L5)<br>`language_attributes()` | Print the correct HTML language and direction. |
| `bloginfo(key) → void` | [index.php:6](../wordpress/wp-content/themes/medibook/index.php#L6)<br>`bloginfo('charset')` | Print the configured charset instead of assuming the encoding. |
| `wp_head() → void` | [index.php:7](../wordpress/wp-content/themes/medibook/index.php#L7)<br>`wp_head()` | Fire head hooks for enqueued CSS, metadata and Elementor. |
| `body_class() → void` | [index.php:7](../wordpress/wp-content/themes/medibook/index.php#L7)<br>`body_class()` | Print contextual CSS classes that distinguish home and inner pages. |
| `wp_body_open() → void` | [index.php:7](../wordpress/wp-content/themes/medibook/index.php#L7)<br>`wp_body_open()` | Expose the start of the body to compatible plugins. |
| `wp_footer() → void` | [index.php:22](../wordpress/wp-content/themes/medibook/index.php#L22)<br>`wp_footer()` | Let WordPress print queued footer scripts before the closing body tag. |
| `is_front_page() → bool` | [functions.php:13](../wordpress/wp-content/themes/medibook/functions.php#L13)<br>`is_front_page()` | Distinguish the static landing page from other pages and the blog index. |
| `is_page(slug optional) → bool` | [functions.php:12](../wordpress/wp-content/themes/medibook/functions.php#L12)<br>`is_page()` | Limit the booking POST handler to the intended page. |
| `is_404() → bool` | [index.php:15](../wordpress/wp-content/themes/medibook/index.php#L15)<br>`is_404()` | Provide a useful return link on missing URLs. |
| `have_posts() → bool` | [index.php:16](../wordpress/wp-content/themes/medibook/index.php#L16)<br>`have_posts()` | Check if the main query has another record. |
| `the_post() → void` | [index.php:16](../wordpress/wp-content/themes/medibook/index.php#L16)<br>`the_post()` | Advance the Loop and establish global post context for template tags. |
| `the_title() → void by default` | [index.php:17](../wordpress/wp-content/themes/medibook/index.php#L17)<br>`the_title()` | Print the current page title inside the shared heading. |
| `the_content() → void` | [index.php:18](../wordpress/wp-content/themes/medibook/index.php#L18)<br>`the_content()` | Apply the content pipeline, including Elementor and the profile filter. |
| `in_the_loop() → bool` | [clinic.php:43](../wordpress/wp-content/plugins/medibook-clinic/clinic.php#L43)<br>`in_the_loop()` | Avoid replacing arbitrary content outside the Loop. |
| `is_main_query() → bool` | [clinic.php:43](../wordpress/wp-content/plugins/medibook-clinic/clinic.php#L43)<br>`is_main_query()` | Prevent profile substitution in secondary queries. |
| `wp_date(format) → string or false` | [index.php:21](../wordpress/wp-content/themes/medibook/index.php#L21)<br>`wp_date('Y')` | Render the footer year in the site timezone. |

## Pages, metadata and schedules

| API and return | Actual call | Purpose and interview point |
|---|---|---|
| `get_posts(args) → array` | [clinic.php:28](../wordpress/wp-content/plugins/medibook-clinic/clinic.php#L28)<br>`get_posts(['post_type'=>'page','post_status'=>'publish','has_password'=>false,'numberposts'=>-1,'meta_key'=>'mb_doctor','meta_value'=>'1','orderby'=>'title','order'=>'ASC'])` | Fetch published, unprotected doctor pages sorted by title. This small directory is cached per request. |
| `get_post_meta(id, key, single) → mixed` | [functions.php:50](../wordpress/wp-content/themes/medibook/functions.php#L50)<br>`get_post_meta(get_queried_object_id(),'mb_doctor',true)` | Read one field or worker mapping. Numeric metadata usually arrives as a string. |
| `add_post_meta(id, key, value, unique) → int or false` | [scheduling.php:30](../wordpress/wp-content/plugins/medibook-clinic/scheduling.php#L30)<br>`add_post_meta($id,'mb_worker',$worker,true)` | Store one worker ID per page. The surrounding lock guards concurrent saves. |
| `get_post_type(id) → string or false` | [scheduling.php:12](../wordpress/wp-content/plugins/medibook-clinic/scheduling.php#L12)<br>`get_post_type($id)` | Reject revisions and unrelated content before creating schedules. |
| `get_post_status(id) → string or false` | [scheduling.php:12](../wordpress/wp-content/plugins/medibook-clinic/scheduling.php#L12)<br>`get_post_status($id)` | Provision only published doctors. |
| `get_post_field(field, id, context) → string` | [functions.php:50](../wordpress/wp-content/themes/medibook/functions.php#L50)<br>`get_post_field('post_name',get_queried_object_id())` | Read a slug for routing or the raw title for staff storage. Escape at display time. |
| `get_queried_object_id() → int` | [functions.php:50](../wordpress/wp-content/themes/medibook/functions.php#L50)<br>`get_queried_object_id()` | Preselect a doctor using the requested profile, independent of nested loops. |
| `get_the_title(id optional) → string` | [functions.php:14](../wordpress/wp-content/themes/medibook/functions.php#L14)<br>`get_the_title()` | Read a title for the meta description without printing it. |
| `get_the_post_thumbnail_url(id, size) → string or false` | [clinic.php:35](../wordpress/wp-content/plugins/medibook-clinic/clinic.php#L35)<br>`get_the_post_thumbnail_url($id,'large')` | Use an administrator-selected portrait and fall back to the demo asset. |
| `get_option(name, default) → mixed` | [booking.php:14](../wordpress/wp-content/plugins/medibook-clinic/booking.php#L14)<br>`get_option('mb_schedule')` | Read site-wide schedule IDs or transport settings from wp_options. |
| `wp_cache_delete(key, group) → bool` | [scheduling.php:19](../wordpress/wp-content/plugins/medibook-clinic/scheduling.php#L19)<br>`wp_cache_delete($id,'post_meta')` | Discard stale metadata after acquiring a lock so another save is visible. |
| `current_user_can(capability, object ID optional) → bool` | [scheduling.php:11](../wordpress/wp-content/plugins/medibook-clinic/scheduling.php#L11)<br>`current_user_can('manage_options')` | Require administrative permission and permission to edit this particular page. |
| `current_datetime() → DateTimeImmutable` | [booking.php:15](../wordpress/wp-content/plugins/medibook-clinic/booking.php#L15)<br>`current_datetime()` | Compute the booking window in the configured local timezone. |
| `current_time(format) → string or int` | [scheduling.php:28](../wordpress/wp-content/plugins/medibook-clinic/scheduling.php#L28)<br>`current_time('Y-m-d')` | Set the connection start date according to the clinic clock. |
| `wp_timezone() → DateTimeZone` | [booking.php:16](../wordpress/wp-content/plugins/medibook-clinic/booking.php#L16)<br>`wp_timezone()` | Parse the selected date and calculate the visit end consistently. |

## Links and request safety

| API and return | Actual call | Purpose and interview point |
|---|---|---|
| `home_url(path) → string` | [functions.php:20](../wordpress/wp-content/themes/medibook/functions.php#L20)<br>`home_url('/'.($slug ? $slug.'/' : ''))` | Build a frontend path without hardcoding the local domain. |
| `get_permalink(id optional) → string or false` | [clinic.php:37](../wordpress/wp-content/plugins/medibook-clinic/clinic.php#L37)<br>`get_permalink($id)` | Link each card to the canonical WordPress page. |
| `add_query_arg(array, URL) → string` | [functions.php:50](../wordpress/wp-content/themes/medibook/functions.php#L50)<br>`add_query_arg(get_post_meta(get_queried_object_id(),'mb_doctor',true) ? ['doctor'=>get_post_field('post_name',get_queried_object_id())] : [],home_url('/book-appointment/'))` | Add the doctor slug to the booking link. Escape the returned URL separately. |
| `esc_url(URL) → string` | [functions.php:20](../wordpress/wp-content/themes/medibook/functions.php#L20)<br>`esc_url(home_url('/'.($slug ? $slug.'/' : '')))` | Escape a link or image URL and reject disallowed protocols. |
| `esc_attr(value) → string` | [functions.php:15](../wordpress/wp-content/themes/medibook/functions.php#L15)<br>`esc_attr(wp_strip_all_tags($description))` | Encode dynamic input attributes and metadata for HTML. |
| `esc_html(value) → string` | [clinic.php:31](../wordpress/wp-content/plugins/medibook-clinic/clinic.php#L31)<br>`esc_html((string)get_post_meta($id,'mb_'.$key,true))` | Keep doctor text from becoming HTML in the directory. |
| `wp_strip_all_tags(text) → string` | [functions.php:15](../wordpress/wp-content/themes/medibook/functions.php#L15)<br>`wp_strip_all_tags($description)` | Remove markup from a page title before attribute escaping. |
| `sanitize_title(text) → string` | [sections.php:19](../wordpress/wp-content/themes/medibook/sections.php#L19)<br>`sanitize_title($dept)` | Turn the department label into the same fragment on both pages. |
| `selected(value, expected, echo) → string` | [booking.php:85](../wordpress/wp-content/plugins/medibook-clinic/booking.php#L85)<br>`selected($slug,$key,false)` | Restore the chosen doctor in the dropdown without custom string comparison markup. |
| `wp_unslash(value) → mixed` | [booking.php:8](../wordpress/wp-content/plugins/medibook-clinic/booking.php#L8)<br>`wp_unslash($raw)` | Undo WordPress request escaping before strict pattern validation. |
| `wp_nonce_field(action, name, referer) → string` | [booking.php:96](../wordpress/wp-content/plugins/medibook-clinic/booking.php#L96)<br>`wp_nonce_field("reserve-$slug-$date",'mb_ticket',false)` | Print a hidden intent token tied to one doctor and date. |
| `wp_verify_nonce(token, action) → 1, 2 or false` | [booking.php:59](../wordpress/wp-content/plugins/medibook-clinic/booking.php#L59)<br>`wp_verify_nonce($nonce,"reserve-$slug-$date")` | Accept valid time windows. A nonce does not lock a slot or grant a role. |

## Storage and notification

| API and return | Actual call | Purpose and interview point |
|---|---|---|
| `$wpdb->prepare(SQL, ...values) → string or null` | [booking.php:32](../wordpress/wp-content/plugins/medibook-clinic/booking.php#L32)<br>`$wpdb->prepare('SELECT GET_LOCK(%s,5)',$key)` | Bind typed placeholders for lock names and service IDs. |
| `$wpdb->get_var(SQL) → string or null` | [booking.php:32](../wordpress/wp-content/plugins/medibook-clinic/booking.php#L32)<br>`$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s,5)',$key))` | Read a single duration or lock result and validate it before proceeding. |
| `$wpdb->query(SQL) → int, bool` | [scheduling.php:21](../wordpress/wp-content/plugins/medibook-clinic/scheduling.php#L21)<br>`$wpdb->query('START TRANSACTION')` | Run transaction control statements and release advisory locks. A transaction and a lock have distinct lifetimes. |
| `$wpdb->insert(table, fields) → int or false` | [booking.php:42](../wordpress/wp-content/plugins/medibook-clinic/booking.php#L42)<br>`$wpdb->insert($wpdb->prefix.'ea_appointments',$row)` | Write a structured row and check success before using insert_id. |
| `wp_specialchars_decode(text, flags) → string` | [mail.php:20](../wordpress/wp-content/plugins/medibook-clinic/mail.php#L20)<br>`wp_specialchars_decode($doctor[0],ENT_QUOTES)` | Convert escaped display text back to plain text for the email body. |
| `wp_mail(to, subject, message) → bool` | [mail.php:22](../wordpress/wp-content/plugins/medibook-clinic/mail.php#L22)<br>`wp_mail('visitor@medibook.example',"MediBook appointment #$id confirmed",$body)` | Submit a notification to the configured local transport. Success does not prove external delivery. |
