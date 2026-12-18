<?php defined('ABSPATH') || exit;
$menu=[''=>'Home','about-us'=>'About Us','doctors'=>'Doctors','departments'=>'Departments','contact-us'=>'Contact Us'];
$brand='<a class="brand" href="'.mb_url().'">'.mb_icon('logo').'Medi<span>Book</span></a>';
?><!doctype html>
<html <?php language_attributes(); ?>><head>
<meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?></head><body <?php body_class(); ?>><?php wp_body_open(); ?>
<a href="#main" class="skip">Skip to content</a>
<header class="top"><div class="wrap row"><?= $brand ?>
<button class="toggle" aria-controls="navigation" aria-expanded="false">Menu</button>
<nav id="navigation"><?php foreach($menu as $slug=>$label): ?>
<a href="<?= mb_url($slug) ?>" <?= ($slug?is_page($slug):is_front_page())?'aria-current="page"':'' ?>><?= $label ?></a>
<?php endforeach; ?></nav><?= mb_book() ?></div></header>
<main id="main">
<?php if(is_404()): ?><section class="wrap block"><h1>Page unavailable</h1><a href="<?= mb_url() ?>">Return home</a></section>
<?php else: while(have_posts()): the_post(); ?>
<?php if(!is_front_page()): ?><div class="intro"><div class="wrap"><small>MediBook Clinic</small><h1><?php the_title(); ?></h1></div></div><?php endif; ?>
<?php the_content(); endwhile; endif; ?>
</main>
<footer><div class="wrap row"><?= $brand ?><a href="<?= mb_url('doctors') ?>">Find a doctor</a><a href="<?= mb_url('contact-us') ?>">Contact us</a><a href="#main">Back to top ↑</a></div>
<div class="wrap note">© <?= wp_date('Y') ?> MediBook · Portfolio demo. All doctors, clinic details and testimonials are fictional. Photos show models.</div></footer>
<?php wp_footer(); ?></body></html>
