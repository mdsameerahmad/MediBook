# Easy Appointments Free 4.0.7

This plugin provides the scheduling engine and the WordPress Appointments dashboard. The theme uses a custom two-step form to avoid collecting visitor details. All bookings represent Demo Visitor.

## Setup

Run start-local.ps1. scripts/clinic.php activates easy-appointments/main.php. scripts/schedule.php adds a clinic and a 30-minute Consultation service, then links each published doctor to a staff record. Publish the doctor page as an administrator. The acf/save_post and wp_after_insert_post hooks call mb_provision_doctor in scheduling.php. It checks manage_options, edit_post, publication and the doctor flag. Under a per-page lock it checks the mapping again and creates the worker, connection and page metadata in a single transaction. Edit availability in Appointments → Connections without restarting. Existing worker schedules are preserved. If renaming a profile, also rename the corresponding worker in Appointments. The ACF fee is copied into each new reservation and overrides the default service price.

The default schedule runs Monday through Saturday from 09:00 to 18:00 IST with one seat. Adjust hours in Appointments → Connections. Keep the time format at 00-24 and use a single service per doctor. The public booking window extends 30 days from today.

## Data flow

- wp_options stores mb_schedule with location and service IDs. wp_postmeta maps mb_worker to wp_ea_staff.id.
- wp_ea_locations, wp_ea_services, wp_ea_staff and wp_ea_connections define the schedule. wp_ea_options holds plugin preferences. wp_ea_appointments holds location, worker, service, start/end dates and times, price, status and a synthetic visitor identity.
- The Elementor Shortcode widget runs [medibook section="process"]. The theme calls mb_booking on Book Appointment. Doctor and date travel by GET, so availability is shareable. A profile link preselects a doctor.
- The form posts a radio selection and a WordPress nonce bound to doctor and date. template_redirect processes it before rendering. mb_reserve obtains a MySQL advisory lock per worker, rechecks EALogic::get_open_slots, inserts the confirmed row using wpdb and releases the lock in finally. The mb_confirmed action fires after the insert. The receipt uses the actual database ID.
- This adapter uses internal APIs and writes the plugin table directly. Retest before changing plugin versions. The reservation lock serializes MediBook submissions only. Manual admin writes and other plugin endpoints do not acquire it. Keep administrative overrides separate from public booking tests.

## Demonstration and verification

Visit Doctors → Dr. Maya Shah → Book Appointment. Pick next Monday and an open time. Confirm and compare the reference with Appointments → Appointments. Open the entry to change status to canceled and save. Reload the public date to verify the time opens again. Do not add personal data in admin.

Run `node scripts/booking.cjs` with the browser dependencies described in README. It creates one real demo row, retries the same request, and checks slot removal. Cancel that demo row afterward. Two separate PHP processes racing for the same worker and time must return one positive ID and one zero.

During first activation 4.0.7 can probe tables before creating them. PHP 8.4 also logs implicit nullable parameter deprecations from its bundled DI library. The plugin is pinned and vendor code is unmodified.

## Interview questions

**Where is the availability check?** [booking.php](../../wordpress/wp-content/plugins/medibook-clinic/booking.php) calls the installed plugin directly:

~~~php
$slots=$logic->get_open_slots($schedule['location'],$schedule['service'],$worker,$date);
~~~

**Why use the plugin if the public form is custom?** Connections, capacity and the reservation dashboard come from the plugin. The custom form keeps the identity synthetic and validates the submission under a worker lock.
