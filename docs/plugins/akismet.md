# Akismet 5.7.2 · inactive

WordPress includes this spam-filtering plugin. MediBook has no public comment workflow, so the plugin remains inactive. Confirm its status under Plugins → Installed Plugins. No API key is configured and no reservation uses it.

In the installed copy, wp-content/plugins/akismet/class.akismet.php registers this filter when enabled:

~~~php
add_filter( 'preprocess_comment', array( 'Akismet', 'auto_check_comment' ), 1 );
~~~

The callback can classify submitted comments with an external service before moderation. Settings belong in wp_options, comments in wp_comments and per-comment information in wp_commentmeta. No MediBook table or shortcode depends on it.

**Why leave it off?** It addresses a different workflow and the portfolio does not need an external anti-spam service. **Would it prevent duplicate bookings?** No. The booking path uses a worker lock and a fresh availability check.
