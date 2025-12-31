<?php 
if (!defined('BASEPATH')) exit('No direct script access allowed');

function check_already_login()
{
    // buat instance variabel
    $ci = &get_instance();

    $user_session = $ci->session->userdata('logged_in');
    if ($user_session) {
        redirect('home');
    }
}

function is_logged_in()
{
    $ci = &get_instance();
    if(!$ci->session->userdata('logged_in')){
        redirect('login');
    }
}