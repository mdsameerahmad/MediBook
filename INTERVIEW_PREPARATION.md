# MediBook interview preparation

## WordPress fundamentals

**1. What business problem does MediBook solve?**

It connects specialty discovery to a time reservation and gives staff a calendar to manage.

**2. What does WordPress Core contribute?**

Routing, the Loop, users, capabilities, editor screens, metadata and plugin hooks provide the foundation.

**3. What happens when someone requests /doctors/?**

WordPress matches the permalink, queries a page and loads the active theme. Elementor renders the saved content inside the Loop.

**4. Why use Pages for doctors?**

Three existing profile URLs and Elementor documents already worked. Adding metadata preserved both.

**5. When would a custom post type help?**

A large roster could benefit from a separate Doctor menu, archive, permissions and templates via register_post_type.

**6. When would you register a taxonomy?**

A department taxonomy would enforce shared terms and support archives. This small demo groups ACF text labels, so spelling matters.

**7. What is the difference between a post and post metadata?**

The page row owns title, status and slug. Related key-value rows hold the fee, department and worker ID.

**8. How do options differ from metadata?**

The consultation service ID is shared through mb_schedule in wp_options. A worker belongs to one page.

## Theme and Elementor

**9. What makes this a classic theme?**

PHP templates and style.css render the frontend. index.php acts as the fallback template.

**10. What is the Loop?**

have_posts checks for a result and the_post sets global context before the_title and the_content run.

**11. Why call wp_head and wp_footer?**

Plugins and Core print assets and metadata there. Omitting them could break Elementor or navigation.

**12. Why enqueue JavaScript?**

Dependencies load in order and WordPress can avoid duplicate jQuery copies. filemtime changes the version after an edit.

**13. What does Elementor store?**

A page's _elementor_data contains the container and widget tree. The theme supplies shared components.

**14. What can a designer change visually?**

They can change headings, spacing and section order. Doctor data is edited in ACF, and the cards are rendered by PHP.

**15. How does a shortcode work?**

add_shortcode registers a callback. The Elementor Shortcode widget evaluates the tag, and the returned HTML replaces it.

**16. Why use output buffering?**

The section template mixes PHP and HTML. ob_get_clean returns that markup at the correct location in the widget.

## Hooks, ACF and PHP

**17. What is an action?**

A named event. After a successful insert, mb_confirmed passes the ID, row and doctor to a mail listener.

**18. What is a filter?**

It transforms and returns a value. The clinic filters the_content for non-Elementor doctor pages.

**19. Why register fields in PHP?**

acf_add_local_field_group versions the definition with the application while field values stay in MySQL.

**20. How does a new doctor become bookable?**

An administrator publishes a doctor page. The save hooks create a worker and a default connection, then save mb_worker.

**21. Why priority 20 on acf/save_post?**

It lets ACF save the submitted fields first. The provisioning callback can then read the new doctor flag.

**22. Why also use wp_after_insert_post?**

Publishing an existing draft can happen without submitting the ACF fields again.

**23. How do you avoid duplicate staff records?**

Check the mapping, acquire the page lock, refresh cached metadata and check again. A transaction groups the three writes.

**24. Why use a static variable in mb_directory?**

Multiple sections can reuse a roster during one PHP request. A new request sees subsequent edits.

**25. What does jQuery do here?**

It controls the mobile menu, Escape handling and pending button text. The server still validates every submission.

## Booking and MySQL

**26. How do the booking tables relate?**

A connection links a worker, location and service to hours. An appointment references those IDs and stores a time interval.

**27. Where do available times come from?**

Easy Appointments get_open_slots evaluates the connection and occupied times. MediBook retains positive counts within its date window.

**28. Why use GET then POST?**

Looking up availability is read-only. Confirming changes the database and requires an intent token.

**29. Why recheck availability?**

Two visitors can see the same time before either confirms. A page snapshot cannot reserve capacity.

**30. How do you handle two public submissions?**

The first request locks the worker, rechecks and inserts. The second waits, rechecks and rejects the occupied time.

**31. Does this protect manual overrides?**

Only writers using the same lock coordinate. The Easy Appointments administrator can override the public rules.

**32. Why a finally block?**

It releases the MySQL named lock even after an early return or exception.

**33. How do you calculate the end time?**

Read duration from the service table, construct the start in wp_timezone and add that many minutes.

**34. What happens on cancellation?**

Easy Appointments changes status to canceled. Reloading availability excludes that reservation from busy times.

**35. How do you verify a real reservation?**

Compare the receipt ID to the wp_ea_appointments row, admin list and local message. Verify the slot disappears.

## Security and email

**36. Is a WordPress nonce a password?**

No. It checks request intent within a time window. Public guests can share tokens and a valid token can be reused.

**37. What authorizes schedule creation?**

The current user must have manage_options and edit_post for the published doctor page.

**38. How do validation and escaping differ?**

mb_input rejects unexpected request shapes. esc_html, esc_attr and esc_url encode values for different output contexts.

**39. How is SQL handled?**

Use wpdb prepare with placeholders for variable query values and wpdb insert for structured rows.

**40. What data does a visitor provide?**

A doctor, date and time. The server supplies a fictional identity. The form asks for no medical details.

**41. How does email work?**

wp_mail passes a message through WP Mail SMTP to a local SMTP listener that saves an .eml file.

**42. What if email fails?**

The reservation remains confirmed. The receipt reports the capture failure separately so the visitor need not book twice.

## Testing, performance and Git

**43. How do you diagnose a PHP notice?**

Reproduce the request, inspect the newest private debug log entries and isolate theme, custom plugin or vendor code.

**44. What do FCP, LCP and CLS measure?**

First visible content, when the largest visible element renders and unexpected visual movement respectively.

**45. Which optimizations did you choose?**

Use smaller WebP assets, prioritize the hero, avoid roster queries in static sections and keep shared scripts versioned.

**46. How do you validate responsive behavior?**

Run Chrome at desktop, tablet and phone widths. Check overflow, headings, menus, photographs and the complete booking flow.

**47. What belongs in Git?**

Custom code, assets, reproducible setup scripts and documentation. Exclude credentials, local mail, the database and vendor installs.

**48. How do you verify a push?**

Fetch, inspect divergence, test, commit and push normally. Compare git rev-parse HEAD with git ls-remote origin refs/heads/main.
