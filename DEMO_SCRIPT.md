# Five-minute MediBook demonstration

Before the interview, run start-local.ps1. Open Home in a guest window and sign into WordPress Admin separately. Prepare the Appointments list, Pages, Plugins and the .local/inbox folder sorted newest first. Use one fictional booking. Choose a date with availability and keep a second guest tab open on the same list of times.

## 0:00–0:30 · Introduction

“I built MediBook for a fictional clinic in Pune. A visitor can find a specialist, compare fees and reserve a time. The receptionist can manage that visit in WordPress. My focus was keeping content editable while making sure two visitors cannot take the same public slot. I’ll demonstrate the complete path with a fictional identity, including a real database write and a confirmation captured on this computer.”

## 0:30–1:05 · Homepage and directory

Show the home hero, department cards and responsive navigation. Open Departments and follow Dermatology to Dr. Maya Shah. Point out the fee, qualifications and years of experience. Show where an administrator edits these ACF fields in Pages. Explain that the roster reads published pages.

## 1:05–2:00 · Reservation and duplicate check

Choose Book Appointment. The profile preselects the doctor. Pick a future weekday, show times and duplicate that results tab before booking. Select the same time in both tabs. Confirm in the first and read the reference. Submit the stale selection in the second. Show the rejection and the missing time. A worker lock protects this public route. Staff can override availability separately.

## 2:00–2:35 · Email

Open the newest .eml in a text editor and match its subject to the reference. Show the time and fictional recipient. Explain that WP Mail SMTP delivered it to a loopback capture process. No external email was sent. If the inbox is offline, explain the separate warning and check the existing appointment before retrying.

## 2:35–3:40 · Administration

Find the reference under Appointments. Show Connections for the doctor's hours. Cancel only the visit just created and reload the results to show the reopened time. In Plugins identify Elementor for layout, ACF for profile fields, Easy Appointments for scheduling, WP Mail SMTP for delivery and MediBook Clinic for the integration. Explain that publishing a new doctor provisions a default schedule automatically.

## 3:40–4:40 · One-minute architecture explanation

“WordPress resolves each URL to a page. My theme calls the content filter, where Elementor renders a container tree stored in post metadata. A shortcode loads reusable sections. Each doctor is a page, with ACF values in wp_postmeta. The mb_worker value links that page to an Easy Appointments staff row. A connection joins a worker, location and service with working hours. The first form reads availability. The second posts a nonce and selected time. PHP checks the request and obtains a worker lock before checking availability again. A successful insert into wp_ea_appointments gives us a reference. After releasing the lock, a WordPress action triggers local email delivery. That separation lets us tell a visitor whether booking succeeded even when mail fails.”

## 4:40–5:00 · Close

Show the Git history, before-and-after measurements and the public booking limitation. Explain that a production system would need appropriate identity, privacy controls, monitoring and coordination across all writers.

## Likely follow-ups

- **Why Pages?** They preserve the existing Elementor layouts. A custom type would be useful for a larger directory.
- **Can a nonce stop duplicates?** It checks intent. The lock and fresh slot lookup prevent a second public insert.
- **Why does SEO fall short of 100?** The local demo intentionally discourages indexing.
- **How do staff change availability?** Edit the existing connection. Saving the doctor page preserves it.
- **What is the recovery procedure if SMTP fails?** Check the receipt and admin row first. Restore the local listener without recreating the booking.
