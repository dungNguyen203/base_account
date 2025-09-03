<?php
get_header('', ['page_title' => 'Thông tin tài khoản']);
?>

    <style>
        body {
            background-color: #f8f9fa;
        }

        .profile-card {
            background-color: #fff;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .profile-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .profile-info h5 {
            margin-bottom: 0.5rem;
        }

        .manager-list li {
            margin-bottom: 5px;
        }
    </style>


    <main>
        <div class="container mt-5 h-full">
            <div class="profile-card">
                <div class="profile-header mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <div style="position: relative; width: 100px; height: 100px;">
                            <img src="<?php echo $info_user['avatar_url'] ?? 'public/images/default-avatar.png'; ?>"
                                 alt="Avatar"
                                 class="rounded-circle border"
                                 width="100" height="100"
                                 data-bs-toggle="modal"
                                 data-bs-target="#avatarModal"
                                 style="cursor: pointer; object-fit: cover; width: 100%; height: 100%;">

                            <span style="
                                        position: absolute;
                                        bottom: 4px;
                                        left: 50%;
                                        transform: translateX(-50%);
                                        font-size: 12px;
                                        color: white;
                                        background-color: rgba(0,0,0,0.4);
                                        padding: 2px 8px;
                                        border-radius: 12px;
                                        opacity: 0.8;
                                        pointer-events: none;">
							Edit
						</span>
                        </div>

                        <div>
                            <h3><?php echo $info_user['name']; ?></h3>
                            <h5 class="text-muted"><?php echo $info_user['username'] ?></h5>
                            <span class="text-muted">
							<?php echo empty($info_user['job_title']) ? 'Nhân viên' : $info_user['job_title']; ?>
						</span>
                        </div>
                    </div>


                    <div>
                        <a href="#" class="btn btn-outline-primary" data-bs-toggle="modal"
                           data-bs-target="#editAccountModal">Chỉnh sửa tài khoản</a>
                    </div>
                </div>


                <div class="row">
                    <div class="col-md-6 profile-info">
                        <h5>Contact infor</h5>
                        <p><strong>Email:</strong> <?php echo $info_user['email'] ?> </p>
                        <p><strong>Số điện thoại:</strong>
                            <?php echo $info_user['phone_number']; ?></p>
                        <p><strong>Địa chỉ:</strong> <?php echo $info_user['address']; ?></p>

                    </div>
                    <div class="col-md-6">
                        <h5>Direct managers</h5>
                        <ul class="manager-list list-unstyled">
                            <li>
							<span class="text-primary">
								Phan Thanh Vũ
							</span>
                            </li>
                            <li>
							<span class="text-primary">
								Lê Ngọc Hân
							</span>
                            </li>
                            <li>
							<span class="text-primary">
								Bạch Hưng Kiên
							</span>
                            </li>
                            <li>
							<span class="text-primary">
								Nguyễn Thị Thu Hương
							</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="avatarModal" tabindex="-1" aria-labelledby="avatarModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form method="post" action="?mod=users&action=upload_avatar" enctype="multipart/form-data"
                      class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="avatarModalLabel">Thay đổi ảnh đại diện</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="avatar" class="form-label">Chọn ảnh mới</label>
                            <input type="file" class="form-control" id="avatar" name="avatar" accept="image/*" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Tải lên</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="modal fade" id="editAccountModal" tabindex="-1" aria-labelledby="editAccountModalLabel"
             aria-hidden="true">
            <div class="modal-dialog">
                <form method="post" action="?mod=users&action=update_profile&id=<?php echo $info_user['id']; ?>"
                      class="modal-content edit-profile-form">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editAccountModalLabel">Chỉnh sửa tài khoản</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Họ và tên <span
                                        class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name"
                                   value="<?php echo $info_user['name']; ?>">
                            <div class="text-danger small error-name"></div>
                        </div>
                        <div class="mb-3">
                            <label for="phone_number" class="form-label">Số điện thoại <span
                                        class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="phone_number" name="phone_number"
                                   value="<?php echo $info_user['phone_number']; ?>">
                            <div class="text-danger small error-phone_number"></div>

                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Địa chỉ</label>
                            <input type="text" class="form-control" id="address" name="address"
                                   value="<?php echo $info_user['address']; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Địa chỉ</label>
                            <input type="email" class="form-control" id="email" name="email" readonly disabled
                                   value="<?php echo $info_user['email']; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="job_title" class="form-label">Chức danh</label>
                            <input type="text" class="form-control" id="job_title" name="job_title" readonly disabled
                                   value="<?php echo $info_user['job_title']; ?>">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
    <script src="public/utils/validation.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelectorAll("form.edit-profile-form").forEach(form => {
                form.addEventListener("submit", function (e) {
                    const fields = [
                        {
                            name: "name",
                            isRequired: true,
                            type: "string"
                        },
                        {
                            name: "phone_number",
                            isRequired: true,
                            type: "phone"
                        },
                    ];

                    const isValid = validateFields(fields, form);

                    if (!isValid) {
                        e.preventDefault();
                    }

                });
            });

        });
    </script>

<?php
get_footer();
?>