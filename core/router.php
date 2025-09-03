<?php

$request_path = MODULESPATH . DIRECTORY_SEPARATOR . get_module() . DIRECTORY_SEPARATOR . 'controllers' . DIRECTORY_SEPARATOR . get_controller() . 'Controller.php';

if (file_exists($request_path)) {
    require $request_path;
} else {
    echo "Không tìm thấy:$request_path ";
}

$action_name = get_action() . 'Action';

if (!is_login() && get_action() != 'login' && get_action() != 'signup') {
    redirect('?mod=users&action=login');
}

// Gọi controller và action
call_function(array('construct', $action_name));


