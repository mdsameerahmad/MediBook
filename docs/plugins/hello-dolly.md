# Hello Dolly 1.7.2 · inactive

This bundled demonstration plugin illustrates actions in the WordPress dashboard. It has no clinic role. Leave it inactive in Plugins → Installed Plugins. There are no settings to provision, application records, custom tables or shortcodes. WordPress would record activation in the active_plugins option in wp_options.

The installed file wp-content/plugins/hello.php contains:

~~~php
add_action( 'admin_notices', 'hello_dolly' );
add_action( 'admin_head', 'dolly_css' );
~~~

When active, the first callback displays a randomly selected line in the dashboard. The second provides its styling.

**What does this teach?** An action can print content when a named event fires. **How does MediBook differ?** Its mb_confirmed action triggers a notification after a successful database insert. Neither callback is intended to transform a filtered value.
