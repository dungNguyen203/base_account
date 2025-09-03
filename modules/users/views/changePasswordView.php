<?php get_header(); ?>

<main class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-sm border-0">
                    <div class="card-header text-center" style="background-color: #267cde; color: #fff;">
                        <h4 class="mb-0">Đổi mật khẩu</h4>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" class="form-change-password">
                            <div class="mb-3">
                                <label for="old_password" class="form-label">Mật khẩu cũ <span
                                            class="text-danger">*</span></label>
                                <input type="password" name="old_password" id="old_password" class="form-control">
                                <div class="text-danger small error-old_password"></div>
                                <?php echo form_error('old_password') ?>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Mật khẩu mới <span
                                            class="text-danger">*</span></label>
                                <input type="password" name="password" id="password" class="form-control">
                                <div class="text-danger small error-password"></div>
                                <?php echo form_error('password') ?>
                            </div>

                            <div class="mb-4">
                                <label for="confirm_password" class="form-label">Xác nhận mật khẩu <span
                                            class="text-danger">*</span></label>
                                <input type="password" name="confirm_password" id="confirm_password"
                                       class="form-control">
                                <div class="text-danger small error-confirm_password"></div>
                                <?php echo form_error('confirm_password') ?>
                            </div>

                            <div class="d-grid">
                                <button type="submit" name="btn-new-pass" id="btn-submit" class="btn btn-primary">
                                    Cập nhật
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<script src="public/utils/validation.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll("form.form-change-password").forEach(form => {
            form.addEventListener("submit", function (e) {
                const fields = [
                    {
                        name: "password",
                        isRequired: true,
                        type: "password"
                    },
                    {
                        name: "old_password",
                        isRequired: true,
                        type: "password"
                    },
                    {
                        name: "confirm_password",
                        isRequired: true,
                        type: "password",
                    },
                ];

                const isValid = validateFields(fields, form);
                const matchPassword = form.querySelector('input[name="password"]').value === form.querySelector('input[name="confirm_password"]').value;
                if (!matchPassword) {
                    const errorElement = form.querySelector('.error-confirm_password');
                    if (errorElement) {
                        errorElement.innerText = "Mật khẩu xác nhận không khớp";
                    }
                }

                if (!isValid || !matchPassword) {
                    e.preventDefault();
                }

            });
        });

    });
</script>

<?php get_footer(); ?>
