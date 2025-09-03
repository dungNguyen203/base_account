<?php
function password_input($name, $label, $placeholder = '', $required = false, $minLength = 0)
{
    $id = $name . '-' . uniqid();

    ?>
    <div class="mb-3">
        <label for="<?php echo $id; ?>" class="form-label">
            <?php echo $label; ?><?php if ($required) echo '<span class="text-danger">*</span>'; ?>
        </label>
        <div class="input-group">
            <input type="password"
                   class="form-control"
                   name="<?php echo $name; ?>"
                   id="<?php echo $id; ?>"
                   placeholder="<?php echo $placeholder; ?>"
                    <?php echo $required ? 'required' : ''; ?>
                    <?php echo $minLength > 0 ? 'minlength="' . $minLength . '"' : ''; ?>>
            <button class="btn btn-outline-secondary toggle-password" type="button">
                <i class="fa fa-eye"></i>
            </button>
        </div>
        <div class="text-danger small error-<?php echo $name; ?>"></div>
        <?php echo function_exists('form_error') ? form_error($name) : ''; ?>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const wrapper = document.getElementById("<?php echo $id; ?>").closest(".input-group");
            const btn = wrapper.querySelector(".toggle-password");
            const input = wrapper.querySelector("input");
            const icon = btn.querySelector("i");
            const errorDiv = wrapper.parentElement.querySelector(".error-<?php echo $name; ?>");

            // Toggle hiển thị mật khẩu
            btn.addEventListener("click", function () {
                if (input.type === "password") {
                    input.type = "text";
                    icon.classList.replace("fa-eye", "fa-eye-slash");
                } else {
                    input.type = "password";
                    icon.classList.replace("fa-eye-slash", "fa-eye");
                }
            });

            // Validate client-side
            input.addEventListener("input", function () {
                input.classList.remove("is-invalid");
                errorDiv.textContent = "";

                <?php if ($required): ?>
                if (input.value.trim() === "") {
                    errorDiv.textContent = "Trường này không được để trống";
                    input.classList.add("is-invalid");
                }
                <?php endif; ?>

                <?php if ($minLength > 0): ?>
                if (input.value.trim() !== "" && input.value.length < <?php echo $minLength; ?>) {
                    errorDiv.textContent = "Mật khẩu phải từ <?php echo $minLength; ?> ký tự";
                    input.classList.add("is-invalid");
                }
                <?php endif; ?>
            });
        });
    </script>
    <?php
}
