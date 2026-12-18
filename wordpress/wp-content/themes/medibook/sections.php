<?php defined('ABSPATH') || exit;
$team=in_array($part,['hero','about','faq','stories','services','contact','process'],true) ? [] : mb_team();
$current=get_post_field('post_name',get_the_ID());
if($part==='profile' || isset($team[$part])) $part=$current;
$groups=[];
foreach($team as $key=>$entry) $groups[$entry[1]][$key]=$entry;
if ($part==='hero'): ?>
<div class="hero"><div class="wrap split">
<div><small>Multispecialty clinic</small>
<h1>Good health<br>starts <em>here.</em></h1>
<p>Find the right specialist for you and your family, with personal care every step of the way.</p>
<div class="actions"><?= mb_book() ?><a href="<?= mb_url('doctors') ?>">Meet our doctors <?= mb_icon('arrow') ?></a></div></div>
<div class="portrait"><img fetchpriority="high" src="<?= mb_photo(5215017) ?>" alt="Doctor talking with a patient">
<div class="hours"><?= mb_icon('clock') ?><div><strong>Clinic hours</strong><br>Mon – Sat · 9 am – 6 pm</div></div></div>
</div></div>
<?php elseif ($part==='departments' || $part==='doctors'): ?>
<div class="cards"><?php $seen=[]; foreach ($team as $slug=>[$name,$dept,$photo,$icon,$degree,$years,$desc]):
if ($part==='departments'): if(isset($seen[$dept])) continue; $seen[$dept]=true; ?>
<a class="card dept" href="<?= mb_url('departments').'#'.esc_attr(sanitize_title($dept)) ?>"><?= mb_icon($icon) ?><h3><?= $dept ?></h3><?= mb_icon('arrow') ?></a>
<?php else: ?>
<a class="card doc" href="<?= esc_url($team[$slug][8]) ?>"><img loading="<?= is_front_page()?'lazy':'eager' ?>" src="<?= mb_photo($photo) ?>" alt=""><div><h3>Dr. <?= $name ?></h3><?= $dept ?> · <?= $years ?> years<br><b>View profile →</b></div></a>
<?php endif; endforeach; ?></div>
<?php elseif ($part==='directory'): ?>
<div class="wrap block"><?php foreach ($groups as $dept=>$members): $icon=reset($members)[3]; ?>
<article class="listing" id="<?= esc_attr(sanitize_title($dept)) ?>"><?= mb_icon($icon) ?><div><h2><?= $dept ?></h2><?php foreach($members as $slug=>[$name,,,,,,$desc]): ?><p><?= $desc ?></p>
<a href="<?= esc_url($team[$slug][8]) ?>">Meet Dr. <?= $name ?> →</a><?php endforeach; ?></div></article>
<?php endforeach; ?></div>
<?php elseif (isset($team[$part]) || $part==='about'):
$about=$part==='about';
if (!$about) [$name,$dept,$photo,$icon,$degree,$years,$desc]=$team[$part]; ?>
<div class="wrap block split"><img class="bio" fetchpriority="high" src="<?= mb_photo($about?5214958:$photo) ?>" alt="">
<div><?php if($about): ?><small>About our clinic</small><h2>One clinic for the whole family</h2>
<p>MediBook brings heart care, pediatrics and dermatology together in one neighborhood clinic. Our team makes time to listen, explain your options and plan follow-up visits with you.</p>
<a href="<?= mb_url('departments') ?>">Explore departments →</a>
<?php else: ?><small><?= $dept ?></small><h2><?= $degree ?></h2>
<p><?= $years ?> years of experience · ₹<?= $team[$part][7] ?> consultation</p><p><?= $desc ?></p><?= mb_book() ?>
<?php endif; ?></div></div>
<?php elseif ($part==='services'): ?>
<div class="cards"><?php foreach(['Specialist consultations'=>'Discuss a concern one-on-one with a doctor in the relevant department.','Preventive checkups'=>'Review routine health checks for your age and family history.','Follow-up visits'=>'Meet your doctor again to review progress and discuss next steps.'] as $title=>$copy): ?>
<div><h3><?= $title ?></h3><p><?= $copy ?></p></div><?php endforeach; ?></div>
<?php elseif ($part==='process'): ?>
<?php if(is_page('book-appointment') && function_exists('mb_booking')): mb_booking(); else: ?>
<ol class="cards"><li>Choose a department</li><li>Pick your doctor</li><li>Select a time and confirm</li></ol>
<p>Reserve a demo visit up to 30 days ahead. No personal information is needed.</p>
<a href="<?= mb_url('doctors') ?>">Browse doctors →</a><?php endif; ?>
<?php elseif ($part==='stories'): ?>
<p>Fictional testimonials for this portfolio demo</p>
<div class="cards"><?php foreach(['Asha'=>'I found a heart specialist and checked the consultation fee in a minute.','Neil'=>'Our pediatrician took time to answer my daughter’s questions first.','Riya'=>'I knew where to go and what to bring before I left home.'] as $who=>$quote): ?><blockquote>“<?= $quote ?>”<br><b>— <?= $who ?></b></blockquote><?php endforeach; ?></div>
<?php elseif ($part==='faq'): ?>
<?php foreach(['Can I book a visit here?'=>'Yes. Choose a doctor, date and available time on Book Appointment. All reservations are fictional.','Where can I see consultation fees?'=>'Open Doctors and select a profile to see the consultation fee and qualifications.','Is the clinic open on weekends?'=>'Our example schedule includes Saturdays from 9 am to 6 pm. Sundays are closed.'] as $q=>$answer): ?>
<details><summary><?= $q ?></summary><p><?= $answer ?></p></details><?php endforeach; ?>
<?php elseif ($part==='contact'): ?>
<div class="wrap block"><small>Fictional clinic details</small><h2>Contact our team</h2><div class="cards">
<div><h3>Visit</h3>18 Willow Lane, Demo Park, Pune</div>
<div><h3>Opening hours</h3>Monday – Saturday, 9 am – 6 pm IST</div>
<div><h3>Reception</h3>hello@medibook.example<br>+91 00000 00000</div></div><p>Demo only. Please do not send personal or medical information.</p></div>
<?php endif; ?>
