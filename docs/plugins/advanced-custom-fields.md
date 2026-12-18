# Advanced Custom Fields Free 6.8.13.1

MediBook Clinic registers a local field group on acf/init. The free text, number and toggle controls are sufficient. The group lives in clinic.php so a fresh checkout does not need a field export.

1. Run start-local.ps1 to install and activate ACF and MediBook Clinic. The clinic installer seeds the three existing profiles once.
2. Use Pages → All Pages → Dr. Maya Shah → Edit in WordPress. Scroll to MediBook doctor. Keep Doctor checked, change Fee, save and reload the public page. Use whole rupees and years. Set a featured image to override the theme photo.
3. To add a profile, publish a top-level page with a unique slug and a title such as Dr. Demo. Check Doctor and complete Department, Qualifications, Experience, Fee and Focus. Match department spelling to group colleagues. Use only fictional data. Publishing as an administrator also creates the Easy Appointments worker. Set the hours in Appointments → Connections. Saving the profile again preserves the schedule. Unpublish the page to hide it.

Each doctor remains a wp_posts page. wp_postmeta stores mb_doctor, mb_department, mb_qualifications, mb_experience, mb_fee and mb_focus plus ACF's underscore-prefixed field key references. The installer also saves mb_photo for the default portraits. ACF validates fields in the editor. The directory reads raw metadata with get_post_meta and escapes values on output. This avoids formatting plugins changing the strings. mb_directory queries published pages once per request, groups use the department label, and the_content supplies profile markup on ordinary pages. Keep the theme and clinic plugin active.

Example for a disposable test profile, where $id is its WordPress page ID:

~~~php
update_field('field_mb_fee', 950, $id);
echo esc_html(get_field('mb_fee', $id));
~~~

The directory itself has no scheduling side effects. Do not use personal information in profile fields.

## Interview questions

**Why read raw metadata on the frontend?** The fields are simple strings and numbers. The plugin escapes the values at output and avoids field formatting overhead.

**Which hook creates schedules?** [scheduling.php](../../wordpress/wp-content/plugins/medibook-clinic/scheduling.php) registers acf/save_post at priority 20 and wp_after_insert_post. The first reads saved ACF values. The second covers an existing draft being published.
