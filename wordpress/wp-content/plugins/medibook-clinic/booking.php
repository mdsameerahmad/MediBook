<?php
defined('ABSPATH') || exit;

// Reject malformed values instead of turning them into another valid choice.
function mb_input($source,$key,$pattern){
    $raw=$source[$key]??null;
    if(!is_string($raw)) return '';
    $value=wp_unslash($raw);
    return preg_match($pattern,$value) ? $value : '';
}

function mb_slots($worker,$date){
    global $easy_ea_app;
    $schedule=get_option('mb_schedule');
    $today=current_datetime();
    $day=DateTimeImmutable::createFromFormat('!Y-m-d',$date,wp_timezone());
    if(!$worker || !$date || !$schedule || !$easy_ea_app || !$day || $day->format('Y-m-d')!==$date ||
        $date<$today->format('Y-m-d') || $date>$today->modify('+30 days')->format('Y-m-d')) return [];
    $logic=$easy_ea_app->get_container()['logic'];
    $slots=$logic->get_open_slots($schedule['location'],$schedule['service'],$worker,$date);
    $available=[];
    foreach($slots as $slot){
        if(is_array($slot) && $slot['count']>0) $available[]=$slot['value'];
    }
    return $available;
}

function mb_reserve($doctor,$date,$time){
    global $wpdb;
    $worker=(int)get_post_meta($doctor[9],'mb_worker',true);
    $key='medibook_worker_'.$worker;
    if(!$worker || !$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s,5)',$key))) return 0;
    try {
        if(!in_array($time,mb_slots($worker,$date),true)) return 0;
        $mapping=get_option('mb_schedule');
        $minutes=(int)$wpdb->get_var($wpdb->prepare("SELECT duration FROM {$wpdb->prefix}ea_services WHERE id=%d",$mapping['service']));
        if(!$minutes) return 0;
        $end=(new DateTimeImmutable("$date $time",wp_timezone()))->modify("+$minutes minutes")->format('H:i');
        $row=$mapping+['worker'=>$worker,'date'=>$date,'end_date'=>$date,'start'=>$time,'end'=>$end,
            'status'=>'confirmed','price'=>$doctor[7],'name'=>'Demo Visitor','email'=>'visitor@medibook.example',
            'token'=>bin2hex(random_bytes(32))];
        if(!$wpdb->insert($wpdb->prefix.'ea_appointments',$row)) return 0;
        $id=(int)$wpdb->insert_id;
    } finally {
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$key));
    }
    do_action('mb_confirmed',$id,$row,$doctor);
    return $id;
}

// Handle submission before rendering so Elementor cannot repeat a write.
add_action('template_redirect',function(){
    if(!is_page('book-appointment') || $_SERVER['REQUEST_METHOD']!=='POST') return;
    $slug=mb_input($_GET,'doctor','/^[a-z0-9%-]+$/D');
    $date=mb_input($_GET,'visit','/^\d{4}-\d{2}-\d{2}$/D');
    $doctor=mb_directory()[$slug]??null;
    $nonce=mb_input($_POST,'mb_ticket','/^[a-zA-Z0-9]{10}$/D');
    $id=0;
    if($doctor && wp_verify_nonce($nonce,"reserve-$slug-$date")){
        $id=mb_reserve($doctor,$date,mb_input($_POST,'slot','/^\d{2}:\d{2}$/D'));
    }
    $GLOBALS['mb_booking_result']=$id;
    if($id) $GLOBALS['mb_booked_time']=mb_input($_POST,'slot','/^\d{2}:\d{2}$/D');
});

function mb_booking(){
    $team=array_filter(mb_directory(),fn($d)=>get_post_meta($d[9],'mb_worker',true));
    $slug=mb_input($_GET,'doctor','/^[a-z0-9%-]+$/D');
    $date=mb_input($_GET,'visit','/^\d{4}-\d{2}-\d{2}$/D');
    $selected=$team[$slug]??null;
    $today=current_datetime();
    $result=$GLOBALS['mb_booking_result']??null;
    if($result){
        echo '<div class="receipt" role="status"><h3>Appointment confirmed · #'.(int)$result.'</h3><p>Dr. '.$selected[0].' · '.esc_html($date.' '.$GLOBALS['mb_booked_time']).' IST · ₹'.$selected[7].'</p>Demo Visitor · MediBook Clinic, Pune</div>';
        echo !empty($GLOBALS['mb_captured']) ? '<p>Confirmation saved to the local test inbox.</p>' : '<p>Local email capture failed. Your booking is still confirmed.</p>';
        echo '<a href="'.esc_url(get_permalink()).'">Book another visit →</a>';
        return;
    }
    if($result===0) echo '<p role="alert">Booking unsuccessful. Check availability and choose an open time.</p>';
    ?>
    <p>Demo reservations only. We use a fictional visitor and collect no patient details. All times are in India Standard Time.</p>
    <form class="schedule" method="get" action="<?= esc_url(get_permalink()) ?>">
        <label>Doctor<select name="doctor" required><option value="">Select a doctor</option>
        <?php foreach($team as $key=>$doctor): ?>
        <option value="<?= esc_attr($key) ?>" <?= selected($slug,$key,false) ?>>Dr. <?= $doctor[0] ?> · <?= $doctor[1] ?></option>
        <?php endforeach; ?></select></label>
        <label>Visit date<input required name="visit" type="date" min="<?= $today->format('Y-m-d') ?>" max="<?= $today->modify('+30 days')->format('Y-m-d') ?>" value="<?= esc_attr($date) ?>"></label>
        <button class="btn">Show available times</button>
    </form>
    <?php if(!$selected || !$date) return;
    $worker=(int)get_post_meta($selected[9],'mb_worker',true);
    $times=mb_slots($worker,$date);
    if(!$times){echo '<p role="status">No available times. Select another date within the next 30 days. Sundays are closed.</p>';return;}
    ?>
    <form class="reserve" method="post">
        <?php wp_nonce_field("reserve-$slug-$date",'mb_ticket',false); ?>
        <fieldset><legend>Dr. <?= $selected[0] ?> · <?= esc_html($date) ?> · ₹<?= $selected[7] ?></legend>
        <?php foreach($times as $time): ?>
        <label><input required type="radio" name="slot" value="<?= esc_attr($time) ?>"><span><?= esc_html($time) ?></span></label>
        <?php endforeach; ?></fieldset>
        <button class="btn">Confirm demo appointment</button>
    </form>
    <?php
}
