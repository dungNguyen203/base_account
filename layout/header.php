<!DOCTYPE html>
<html>
<head>
    <title><?php echo $page_title ?? 'Base Account'; ?></title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="public/reset.css" rel="stylesheet" type="text/css"/>
    <link href="public/css/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
    <link href="public/style.css" rel="stylesheet" type="text/css"/>
    <link href="public/responsive.css" rel="stylesheet" type="text/css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="public/js/jquery-2.2.4.min.js" type="text/javascript"></script>
    <script src="public/js/bootstrap/bootstrap.min.js" type="text/javascript"></script>
    <script src="public/js/plugins/ckeditor/ckeditor.js" type="text/javascript"></script>
    <script src="public/js/plugins/ckfinder/ckfinder.js" type="text/javascript"></script>
    <script src="public/js/main.js" type="text/javascript"></script>


    <style>
        html, body {
            height: 100%;
            margin: 0;
        }

        #wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main {
            flex: 1;
        }
    </style>
</head>
<body>
<div id="wrapper" class="d-flex flex-column min-vh-100">
    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top"
         style="background-color:#267cde; box-shadow:0 2px 4px rgba(0,0,0,0.1);">
        <div class="container">
            <img src="https://share-gcdn.basecdn.net/brand/logo.full.png" alt="logo"
                 style="width:50px;height:50px; margin-right: 20px"/>
            <!-- Brand -->
            <a class="navbar-brand fw-bold" href="?">Base Account</a>

            <!-- Toggler -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNav"
                    aria-controls="topNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu -->
            <div class="collapse navbar-collapse" id="topNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($_GET['mod'] === 'users' && $_GET['action'] === 'profile') ? 'active' : ''; ?>"
                           href="?mod=users&action=profile">Hồ sơ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($_GET['mod'] === 'users' && $_GET['action'] === 'listUser') ? 'active' : ''; ?>"
                           href="?mod=users&action=listUser">Danh sách người dùng</a>
                    </li>
                </ul>


                <!-- Right area -->
                <ul class="navbar-nav ms-auto align-items-center">

                    <!-- User dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown"
                           role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="<?php echo info_user('avatar_url') ?? 'public/images/default-avatar.png'; ?>"
                                 alt="Avatar" class="rounded-circle me-2" width="32" height="32">
                            <span class="text-white">
              <?php if (!empty(user_login())) echo htmlspecialchars(info_user('username')); ?>
            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="?mod=users&action=profile">Thông tin tài khoản</a></li>
                            <li><a class="dropdown-item" href="?mod=users&action=listUser">Danh sách người dùng</a></li>
                            <li><a class="dropdown-item" href="?mod=users&action=changePassword">Đổi mật khẩu</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger" href="?mod=users&action=logout">Đăng xuất</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
