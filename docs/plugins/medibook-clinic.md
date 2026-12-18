# MediBook Clinic 2.0

The custom plugin connects existing WordPress pages to Easy Appointments and the local test inbox. Install it by running start-local.ps1. Keep ACF, Easy Appointments, WP Mail SMTP and the MediBook theme active. Elementor controls the page layout. No extra settings screen is needed.

## Trace one visit

1. [clinic.php](../../wordpress/wp-content/plugins/medibook-clinic/clinic.php) registers a field group on acf/init. The Doctor toggle reveals required department, qualifications, experience, fee and focus fields. These belong to an ordinary page. A featured image overrides the seed portrait.
2. [scheduling.php](../../wordpress/wp-content/plugins/medibook-clinic/scheduling.php) listens after ACF saves fields and after WordPress writes a post. An administrator publishing a doctor triggers mb_provision_doctor. The code checks capabilities and the existing mapping, locks that page, clears its metadata cache and checks again. It inserts a staff row, a default connection and a unique mb_worker mapping in a transaction. A failed insert rolls back. The finally block releases the named lock. Edit the resulting worker in Appointments → Connections. Subsequent page saves leave its hours alone.
3. mb_directory queries published, unprotected pages with mb_doctor set to 1. Its request-local array is keyed by slug. In order the fields are display name, department, photo, icon, qualification, experience, focus, fee, permalink and page ID. The theme groups the roster by department. The the_content filter supplies a profile on an ordinary doctor page if the Elementor biography is absent.
4. [booking.php](../../wordpress/wp-content/plugins/medibook-clinic/booking.php) renders a GET lookup inside the booking shortcode. mb_slots checks the date in the site timezone and calls the plugin's scheduling logic. Only times with positive capacity get a radio button. WordPress prints a nonce bound to the selected doctor and date.
5. template_redirect handles the POST before the page template runs. mb_input accepts scalar values matching the expected format. A successful nonce check leads to mb_reserve, which locks the worker and checks live availability again. The service determines the end time. The doctor record supplies the fee. wpdb insert returns an affected row count. The code reads insert_id before releasing the lock. A stale request returns zero and the page displays a failure.
6. [mail.php](../../wordpress/wp-content/plugins/medibook-clinic/mail.php) receives mb_confirmed after the write. wp_mail targets visitor@medibook.example through the local SMTP transport. The receipt distinguishes booking confirmation from message capture. The handler does not process manual dashboard changes.

## Storage and actual examples

| Storage | Role |
|---|---|
| wp_posts and wp_postmeta | Page state, ACF values, featured image and mb_worker |
| wp_options | mb_schedule maps the clinic and service. wp_mail_smtp holds local transport settings |
| wp_ea_locations, wp_ea_services, wp_ea_staff | Clinic, duration and specialist |
| wp_ea_connections and wp_ea_options | Working intervals, seat count and plugin preferences |
| wp_ea_appointments | Reservation times, price, status and demo identity |

The plugin creates no custom tables. The theme owns the medibook shortcode. The public profile can be previewed with [medibook section="profile"] on a doctor page.

~~~php
add_action('acf/save_post','mb_provision_doctor',20);
add_action('wp_after_insert_post','mb_provision_doctor',20);
~~~

In the booking callback, after releasing the lock:

~~~php
do_action('mb_confirmed',$id,$row,$doctor);
~~~

## Interview questions

**Why separate the plugin and theme?** Availability checks and data management belong together. The theme handles layout, photos and the shortcode entry point. A theme switch would require replacing that presentation layer.

**Why two locks?** One protects worker creation for a page. Another serializes public bookings for a worker. Neither automatically locks the Easy Appointments admin editor.

**What happens when a doctor leaves?** Unpublish the page to hide it and review appointments in admin. The plugin intentionally preserves staff history. Renames and removals need manual review.

**What would you check after an upgrade?** Verify the Easy Appointments table schema and slot return type, a complete booking, a duplicate, cancellation and the captured message. The adapter relies on plugin internals.
