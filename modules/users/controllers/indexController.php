<?php

function construct()
{
//    echo "DÙng chung, load đầu tiên";
    load_model('index');
    load('lib', 'email');
}

function indexAction()
{
    load('helper', 'format');
    $list_users = get_list_users();
//    show_array($list_users);
    $data['list_users'] = $list_users;
    get_header();
    load_view('index', $data);
    get_footer();
}

function profileAction()
{
    $info_user = get_user_by_email(user_login());
    $data['info_user'] = $info_user;

    load_view('profile', $data);
}

function loginAction()
{
    global $error, $email, $password;
    if (isset($_POST['btn-login'])) {
        $error = array();

        if (empty($_POST['email'])) {
            $error['$email'] = "Không được để trống email";
        } else {
            $pattern = '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/';
            if (!preg_match($pattern, $_POST['email'])) {
                $error['email'] = "Email không đúng định dạng";
            } else {
                $email = $_POST['email'];
            }
        }

        if (empty($_POST['password'])) {
            $error['password'] = "Không được để trống mật khẩu";
        } else {
            $password = $_POST['password'];
        }

        if (empty($error)) {
            if (check_login($email, $password)) {
                // Lưu trữ phiên đăng nhập
                $_SESSION['is_login'] = true;
                $_SESSION['user_login'] = $email;

                // Chuyển hướng vào trong hệ thống
                redirect("?mod=users&action=profile");
            } else {
                $error['account'] = "Username hoặc mật khẩu không chính xác";
            }
        }
    }

    load_view('login');
}

function signupAction()
{
    global $error, $email, $username, $password;

    if (isset($_POST['btn-signup'])) {

        if (!empty($email) && !empty($username)) {
            if (user_exists($username, $email)) {
                $error['account'] = "Email hoặc tên đăng nhập đã tồn tại";
            }
        }

        $raw_password = $_POST['password'];

        if (empty($error)) {
            $hashed_password = password_hash($raw_password, PASSWORD_DEFAULT);

            $data = array(
                'username' => $username,
                'email' => $email,
                'password_hash' => $hashed_password,
                'name' => $_POST['fullname'],
            );

            add_user($data);
        }
    }

    load_view('signup');
}

function logoutAction()
{
    unset($_SESSION['is_login']);
    unset($_SESSION['user_login']);
    redirect("?mod=users&action=login");
}

function upload_avatarAction()
{
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
        $file_tmp = $_FILES['avatar']['tmp_name'];
        $file_name = time() . '_' . $_FILES['avatar']['name'];
        $upload_path = 'public/uploads/' . $file_name;

        move_uploaded_file($file_tmp, $upload_path);

        // Update DB
        $email = $_SESSION['user_login'];
        db_update('users', ['avatar_url' => $upload_path], "email = '{$email}'");

        redirect('?mod=users&action=profile');
    } else {
        echo "Lỗi khi tải ảnh lên.";
    }
}

function update_profileAction()
{
    $id = $_GET['id'];
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $data = array(
            'name' => $_POST['name'],
            'phone_number' => $_POST['phone_number'],
//            'email' => $_POST['email'],
            'address' => $_POST['address'],
//            'job_title' => $_POST['job_title']
        );

        db_update('users', $data, "id = '{$id}'");
    }
    $info_user = get_user_by_id($id);
    $data['info_user'] = $info_user;
    load_view('profile', $data);
}

function update_userAction()
{
    global $errors_edit, $old_edit;

    $id = $_GET['id'];
    $error = [];
    $old = [];

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone_number']);
        $address = trim($_POST['address']);
        $job = trim($_POST['job_title']);

        $old = compact('name', 'email', 'phone', 'address', 'job');

        if (!empty($email)) {
            if (user_exists(null, $email)) {
                $error['account'] = "Email hoặc tên đăng nhập đã tồn tại";
            }
        }

        $data = [
            'name' => $name,
            'email' => $email,
            'phone_number' => $phone,
            'address' => $address,
            'job_title' => $job
        ];

        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
            $file_tmp = $_FILES['avatar']['tmp_name'];
            $file_name = time() . '_' . $_FILES['avatar']['name'];
            $upload_path = 'public/uploads/' . $file_name;
            move_uploaded_file($file_tmp, $upload_path);
            $data['avatar_url'] = $upload_path;
        }

        db_update('users', $data, "id = '{$id}'");
        redirect('?mod=users&action=listUser');

        load_view('listUser', $data);

    }
}

function listUserAction()
{
    $list_users = get_list_users(); // hàm lấy toàn bộ người dùng
    $data['list_users'] = $list_users;
    load_view('listUser', $data);
}

function changePasswordAction()
{
    global $error, $password;
    if (isset($_POST['btn-new-pass'])) {
        $error = array();

        if (empty($_POST['old_password'])) {
            $error['old_password'] = "Không được để trống mật khẩu cũ";
        } else {
            $old_password_hash = info_user('password_hash');
            if (!password_verify($_POST['old_password'], $old_password_hash)) {
                $error['old_password'] = "Mật khẩu cũ không chính xác";
            }
        }

        if (empty($_POST['password'])) {
            $error['password'] = "Không được để trống mật khẩu mới";
        } else {
            $pattern = '/^[A-Za-z0-9_\.!@#$%^&*()]{5,32}$/';
            if (!preg_match($pattern, $_POST['password'])) {
                $error['password'] = "Mật khẩu mới không đúng định dạng";
            } else {
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            }
        }

        if (empty($_POST['confirm_password'])) {
            $error['confirm_password'] = "Không được để trống nhập lại mật khẩu mới";
        } else {
            if ($_POST['confirm_password'] != $_POST['password']) {
                $error['confirm_password'] = "Mật khẩu không trùng khớp";
            }
        }

        if (empty($error)) {
            //update
            $data = array(
                'password_hash' => $password
            );
            update_user_login(user_login(), $data);
        }
    }

    load_view('changePassword');
}

function addAction()
{
    global $error, $old;

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $error = [];
        $old = [];

        // Lấy dữ liệu
        $name = trim($_POST['name']);
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone_number']);
        $address = trim($_POST['address']);
        $job = trim($_POST['job_title']);
        $password = $_POST['password'];

        $old = compact('name', 'username', 'email', 'phone', 'address', 'job');

        if (!empty($email) && !empty($username)) {
            if (user_exists($username, $email)) {
                $error['account'] = "Email hoặc tên đăng nhập đã tồn tại";
            }
        }

        if (empty($error)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $avatar_url = null;
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
                $file_tmp = $_FILES['avatar']['tmp_name'];
                $file_name = time() . '_' . $_FILES['avatar']['name'];
                $upload_path = 'public/uploads/' . $file_name;
                move_uploaded_file($file_tmp, $upload_path);
                $avatar_url = $upload_path;
            }

            $data = [
                'name' => $name,
                'username' => $username,
                'email' => $email,
                'phone_number' => $phone,
                'address' => $address,
                'job_title' => $job,
                'password_hash' => $hashed_password,
                'avatar_url' => $avatar_url
            ];

            add_user($data);
            redirect('?mod=users&action=listUser');
        }
    }

    $list_users = get_list_users();
    $data = [
        'list_users' => $list_users,
        'old_add' => $old,
        'error' => $error
    ];
    load_view('listUser', $data);
//    redirect('?mod=users&action=listUser');
}

function deleteAction()
{
    $id = (int)$_GET['id'];
    delete_user($id);

    redirect('?mod=users&action=listUser');

}