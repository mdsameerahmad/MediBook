<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
});
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('medibook',get_stylesheet_uri(),[],filemtime(get_stylesheet_directory().'/style.css'));
    wp_enqueue_script('medibook',get_theme_file_uri('site.js'),['jquery'],filemtime(get_stylesheet_directory().'/site.js'),true);
},100);
add_action('wp_head',function(){
    if(!is_page()) return;
    $description=is_front_page() ? 'Explore the fictional MediBook clinic in Pune, compare specialists and reserve a demo appointment.' :
        get_the_title().' at MediBook Clinic. Explore specialties, check consultation fees and book a fictional visit in Pune.';
    echo '<meta name="description" content="'.esc_attr(wp_strip_all_tags($description)).'">';
});
add_filter('elementor/frontend/print_google_fonts','__return_false');

function mb_url($slug=''){
    return esc_url(home_url('/'.($slug ? $slug.'/' : '')));
}
function mb_photo($id){
    if(!is_numeric($id)) return esc_url($id);
    $id=$id ?: 5214958;
    return esc_url(get_theme_file_uri("images/$id.webp"));
}
function mb_icon($name){
    $lines = [
        'heart'=>'M12 21 3 12C-2 5 7 0 12 6 17 0 26 5 21 12Z M3 12h5l2-3 3 6 2-3h6',
        'baby'=>'M4 10a8 8 0 0 1 16 0q4 2 0 5a8.5 8.5 0 0 1-16 0q-4-3 0-5M12 2q-4 4 1 5M9 11v1m6-1v1m-5 4q2 2 4 0',
        'skin'=>'M12 2Q4 11 4 15a8 8 0 0 0 16 0Q20 11 12 2ZM8 15q0 3 3 3',
        'clock'=>'M22 12a10 10 0 1 1-20 0 10 10 0 1 1 20 0M12 6v6l4 2',
        'date'=>'M3 5h18v16H3zM7 3v4m10-4v4M3 10h18m-12 5 2 2 4-4',
        'arrow'=>'M4 12h16m-6-6 6 6-6 6',
        'logo'=>'M9 3h6v6h6v6h-6v6H9v-6H3V9h6z',
    ];
    return '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="'.$lines[$name].'"/></svg>';
}
function mb_team(){
    return function_exists('mb_directory') ? mb_directory() : [];
}
function mb_examples(){
    return [
        'claire-bennett'=>['Claire Bennett','Cardiology',5215024,'heart','MD, Cardiology','14','Heart health, blood pressure and preventive consultations.'],
        'daniel-reed'=>['Daniel Reed','Pediatrics',8460094,'baby','MD, Pediatrics','18','Child development, routine checkups and family guidance.'],
        'maya-shah'=>['Maya Shah','Dermatology',8376277,'skin','MD, Dermatology','10','Skin, hair and nail concerns for teens and adults.']
    ];
}
function mb_book(){
    return '<a class="btn" href="'.esc_url(add_query_arg(get_post_meta(get_queried_object_id(),'mb_doctor',true) ? ['doctor'=>get_post_field('post_name',get_queried_object_id())] : [],home_url('/book-appointment/'))).'">'.mb_icon('date').' Book Appointment</a>';
}
add_shortcode('medibook',function($args){
    $part = $args['section'] ?? '';
    ob_start();
    require __DIR__.'/sections.php';
    return ob_get_clean();
});
