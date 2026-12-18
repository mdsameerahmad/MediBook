# WP Mail SMTP Free 4.11.0

All site mail is local. No providers, credentials, ports on external interfaces or real recipients are needed. The free Other SMTP transport allows an end-to-end demonstration without sending any messages outside the computer.

## Startup and settings

Run start-local.ps1 to start scripts/inbox.php on 127.0.0.1 port 10258. It accepts basic SMTP commands, saves a separate .eml for each accepted message in .local/inbox and never relays mail. Open a file in a text editor to view the subject, recipient and body. This is an isolated development tool with a 1 MiB message limit.

Check WP Mail SMTP → Settings. The sender is clinic@medibook.example, the name is MediBook and both are forced. Other SMTP uses 127.0.0.1, port 10258, no encryption, Auto TLS off and authentication off. This is suitable only for the local capture process. scripts/clinic.php sets the mail and smtp sections of the wp_mail_smtp option in wp_options each launch. Captured messages stay outside WordPress and Git.

## How a message travels

After a successful wp_ea_appointments insert, mb_reserve releases the worker lock and calls do_action('mb_confirmed', $id, $row, $doctor). The listener in mail.php uses wp_mail with the synthetic recipient visitor@medibook.example. WP Mail SMTP's MailCatcher uses PHPMailer to open a loopback connection. The clinic plugin checks the configured transport in pre_wp_mail and pins the local host in phpmailer_init. A failed delivery leaves the reservation confirmed and displays a separate warning.

## Test

Run node scripts/booking.cjs. The script checks for exactly one new message matching the receipt after a successful booking and a rejected replay. For a manual test compare the receipt number to the subject in the newest .eml. If capture fails, check .local/inbox.log, the listener port and the active plugin list. Restart the launcher before testing again. No external delivery is configured.

## Interview questions

**How does booking reach the transport?** [The confirmation listener](../../wordpress/wp-content/plugins/medibook-clinic/mail.php) runs after the insert and calls:

~~~php
$GLOBALS['mb_captured']=wp_mail('visitor@medibook.example',"MediBook appointment #$id confirmed",$body);
~~~

**How do you prove delivery in this environment?** Match the receipt number with a new .eml in the local inbox. A successful wp_mail return alone cannot demonstrate external delivery.
