<?php

function is_username($username)
{
    $partten = "/^[A-Za-z0-9_\.]{6,32}$/";

    if (!preg_match($partten, $username, $matchs)) {
        return false;
    }
    return true;
}

function is_password($password)
{
    $partten = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d]{8,}$/";

    if (!preg_match($partten, $password, $matchs)) {
        return false;
    }
    return true;
}

function is_email($email)
{
    $partten = "/^[A-Za-z0-9_.]{6,32}@([a-zA-Z0-9]{2,12})(.[a-zA-Z]{2,12})+$/";

    if (!preg_match($partten, $email, $matchs)) {
        return false;
    }
    return true;
}

function is_phone($phone)
{
    $partten = "/^(09|03|08|01[2|6|8|9])+([0-9]{8})$/";

    if (!preg_match($partten, $phone, $matchs)) {
        return false;
    }
    return true;
}

function form_error($field)
{
    global $error;
    return isset($error[$field]) ? "<div class='text-danger small mt-1'>{$error[$field]}</div>" : '';
}

function form_toast_error($field, $timeout = 4000)
{
    global $error;
    return isset($error[$field]) ? '
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1055">
        <div id="liveToast" class="toast align-items-center border-0 shadow fade show" role="alert" aria-live="assertive" aria-atomic="true"
             style="min-width: 300px; background-color: #fff;">
            <div class="toast-header text-white" style="background-color: #dc3545;">
                <img src="https://share-gcdn.basecdn.net/brand/logo.full.png" alt="logo"
                     style="width:14px;height:14px; margin-right: 8px"/>
                <strong class="me-auto">Base Account</strong>
                <small>Lỗi</small>
                <button type="button" class="btn-close btn-close-white ms-2 mb-1" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body text-danger fw-semibold">
                ' . htmlspecialchars($error[$field]) . '
            </div>
        </div>
    </div>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        var toastEl = document.getElementById("liveToast");
        if (toastEl) {
            var toast = bootstrap.Toast.getOrCreateInstance(toastEl, { delay: ' . intval($timeout) . ' });
            toast.show();
        }
    });
    </script>
    ' : '';
}

function set_value($label_field)
{
    global $$label_field;
    if (!empty($$label_field)) {
        return $$label_field;
    }
}