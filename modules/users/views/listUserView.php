<?php
get_header('', ['page_title' => 'Danh sách người dùng']);
require_once 'components/password_input.php';
?>

<style>
    body {
        background-color: #f8f9fa;
    }

    .table-avatar {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 50%;
    }

    .text-danger {
        font-size: 0.875rem;
    }
</style>
<main>


    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Danh sách người dùng</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">Thêm người dùng
            </button>
        </div>

        <table class="table table-bordered table-hover bg-white">
            <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Ảnh</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Số điện thoại</th>
                <th>Địa chỉ</th>
                <th>Chức danh</th>
                <th>Thao tác</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($list_users as $index => $user): ?>
                <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td><img src="<?php echo $user['avatar_url'] ?? 'public/images/default-avatar.png'; ?>"
                             class="table-avatar" alt="Avatar"></td>
                    <td><?php echo $user['name']; ?></td>
                    <td><?php echo $user['email']; ?></td>
                    <td><?php echo $user['phone_number']; ?></td>
                    <td><?php echo $user['address']; ?></td>

                    <td><?php echo $user['job_title'] ?? 'Nhân viên'; ?></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                data-bs-target="#editUserModal<?php echo $user['id']; ?>">Sửa
                        </button>
                        <a href="?mod=users&action=delete&id=<?php echo $user['id']; ?>"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Bạn có chắc chắn muốn xóa người dùng này?')">Xóa</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!--add user modal-->
    <div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" style="max-width: 80vw; max-height: 80vh; width: 700px">
            <form method="post" action="?mod=users&action=add" enctype="multipart/form-data"
                  class="modal-content add-user-form">
                <div class="modal-header">
                    <h5 class="modal-title" id="createUserModalLabel">Thêm người dùng mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">
                    <?php $old = $old_add ?? [];
                    $error = $errors_add ?? []; ?>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" placeholder="Nguyễn Văn A"
                                       value="<?php echo $old['name'] ?? ''; ?>" required>
                                <div class="text-danger small error-name"></div>
                                <?php echo form_error('name'); ?>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tên đăng nhập <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="username" placeholder="user123"
                                       value="<?php echo $old['username'] ?? ''; ?>" required>
                                <div class="text-danger small error-username"></div>
                                <?php echo form_error('username'); ?>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" placeholder="example@gmail.com"
                                       value="<?php echo $old['email'] ?? ''; ?>" required>
                                <div class="text-danger small error-email"></div>
                                <?php echo form_error('email'); ?>
                            </div>


                            <div class="mb-3">
                                <label class="form-label">Địa chỉ</label>
                                <input type="text" class="form-control" name="address" placeholder="Lê Lợi, Hà Nội"
                                       value="<?php echo $old['address'] ?? ''; ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="phone_number" placeholder="0987654321"
                                       value="<?php echo $old['phone_number'] ?? ''; ?>">
                                <div class="text-danger small error-phone_number"></div>
                                <?php echo form_error('phone_number'); ?>
                            </div>

                            <div class="mb-3">
                                <?php password_input('password', 'Mật khẩu ', 'Nhập mật khẩu', true); ?>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Chức danh</label>
                                <input type="text" class="form-control" name="job_title" placeholder="Nhân viên,..."
                                       value="<?php echo $old['job_title'] ?? ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Ảnh đại diện</label>
                                <input type="file" class="form-control" name="avatar" accept="image/*">
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($error['account'])): ?>
                        <div class="text-danger"><?php echo $error['account']; ?></div>
                    <?php endif; ?>
                </div>

                <div class="modal-footer">
                    <button type="submit" name="btn-add" class="btn btn-success">Thêm</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                </div>
            </form>
        </div>
    </div>

    <?php echo form_toast_error('account'); ?>

    <?php foreach ($list_users as $user): ?>
        <?php
        $old = $old_edit[$user['id']] ?? [];
        ?>
        <div class="modal fade" id="editUserModal<?php echo $user['id']; ?>" tabindex="-1"
             aria-labelledby="editUserModalLabel<?php echo $user['id']; ?>" aria-hidden="true">
            <div class="modal-dialog">
                <form method="post"
                      action="?mod=users&action=update_user&id=<?php echo $user['id']; ?>"
                      enctype="multipart/form-data"
                      class="modal-content edit-user-form"
                      data-user-id="<?php echo $user['id']; ?>">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editUserModalLabel<?php echo $user['id']; ?>">Chỉnh sửa người
                            dùng</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Họ và tên <span
                                        class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name"
                                   value="<?php echo $old['name'] ?? $user['name']; ?>" required>
                            <div class="text-danger small error-name"></div>
                            <?php echo form_error('name'); ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email <span
                                        class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email"
                                   value="<?php echo $old['email'] ?? $user['email']; ?>" required>
                            <div class="text-danger small error-email"></div>
                            <?php echo form_error('email'); ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Số điện thoại <span
                                        class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="phone_number"
                                   value="<?php echo $old['phone_number'] ?? $user['phone_number']; ?>">
                            <div class="text-danger small error-phone_number"></div>
                            <?php echo form_error('phone_number'); ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Địa chỉ</label>
                            <input type="text" class="form-control" name="address"
                                   value="<?php echo $old['address'] ?? $user['address']; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Chức danh</label>
                            <input type="text" class="form-control" name="job_title"
                                   value="<?php echo $old['job_title'] ?? $user['job_title']; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ảnh đại diện</label>
                            <input type="file" class="form-control" name="avatar" accept="image/*">
                        </div>
                        <?php echo form_error('account'); ?>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Lưu</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Huỷ</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endforeach; ?>

    <script src="public/utils/validation.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelectorAll("form.edit-user-form").forEach(form => {
                form.addEventListener("submit", function (e) {
                    const fields = [
                        {name: "email", isRequired: true, type: "email"},
                        {name: "name", isRequired: true, type: "string"},
                        {name: "phone_number", isRequired: true, type: "phone"},
                    ];

                    const isValid = validateFields(fields, form);

                    if (!isValid) {
                        e.preventDefault();
                    }

                });
            });

            document.querySelector("form.add-user-form").addEventListener("submit", function (e) {
                const fields = [
                    {name: "email", isRequired: true, type: "email"},
                    {name: "username", isRequired: true, type: "string"},
                    {name: "phone_number", isRequired: true, type: "phone"},
                    {name: "password", isRequired: true, type: "password"},
                ];

                const isValid = validateFields(fields, this);

                if (!isValid) {
                    e.preventDefault();
                }

            });
        });
    </script>
</main>
<?php
get_footer();
?>
