<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký tài khoản</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .form-section {
            background-color: #fff;
            padding: 40px;
            height: 100vh;
            display: flex;
            align-items: center;
        }

        .image-section {
            background-image: url('https://static-gcdn.basecdn.net/account/image/background.png');
            background-size: cover;
            background-position: center;
            height: 100vh;
        }

        .logo {
            max-width: 150px;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Form Section -->
        <div class="col-md-4 form-section">
            <div class="w-100">
                <div class="text-center">
                    <img src="https://share-gcdn.basecdn.net/brand/logo.full.png" alt="Logo" class="logo">
                    <h4 class="mb-4">Đăng ký tài khoản</h4>
                </div>
                <form method="post" action="">
                    <div class="mb-2">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?php echo set_value('email'); ?>">
                        <?php echo form_error('email'); ?>
                    </div>
                    <div class="mb-2">
                        <label for="username" class="form-label">Tên đăng nhập <span
                                    class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="username" name="username"
                               value="<?php echo set_value('username'); ?>">
                        <?php echo form_error('username'); ?>
                    </div>
                    <div class="mb-2">
                        <label for="name" class="form-label">Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="fullname" name="fullname"
                               value="<?php echo set_value('fullname'); ?>">
                        <?php echo form_error('fullname'); ?>
                    </div>
                    <div class="mb-2">
                        <label for="name" class="form-label">Địa chỉ </label>
                        <input type="text" class="form-control" id="address" name="address"
                               value="<?php echo set_value('address'); ?>">
                        <?php echo form_error('address'); ?>
                    </div>
                    <div class="mb-2">
                        <label for="name" class="form-label">Số điện thoại </label>
                        <input type="text" class="form-control" id="phone_number" name="phone_number"
                               value="<?php echo set_value('phone_number'); ?>">
                        <?php echo form_error('phone_number'); ?>
                    </div>
                    <div class="mb-2">
                        <label for="password" class="form-label">Mật khẩu <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password" name="password">
                        <?php echo form_error('password'); ?>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Nhập lại mật khẩu <span
                                    class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                        <?php echo form_error('confirm_password'); ?>
                    </div>
                    <button type="submit" name="btn-signup" class="btn btn-primary w-100">Đăng ký</button>
                    <?php echo form_error('account'); ?>
                    <div class="text-center mt-3">
                        <a href="users-login.html" class="btn btn-outline-secondary w-100">Đã có tài khoản? Đăng
                            nhập</a>
                    </div>

                </form>
            </div>
        </div>

        <!-- Image Section -->
        <div class="col-md-8 image-section d-none d-md-block">
            <!-- Background image is handled via CSS -->
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
