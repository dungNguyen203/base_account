function validateFields(fields, formElement) {
    let isValidate = true;

    formElement.querySelectorAll(".text-danger").forEach(el => el.textContent = "");
    formElement.querySelectorAll(".form-control").forEach(el => el.classList.remove("is-invalid"));

    fields.forEach(field => {
        const input = formElement.querySelector(`[name="${field.name}"]`);
        const errorDiv = formElement.querySelector(`.error-${field.name}`);
        const val = input?.value.trim() || "";

        if (!input || !errorDiv) return;

        if (field.isRequired && val === "") {
            errorDiv.textContent = "Trường này không được để trống";
            isValidate = false;
        }

        if (val !== "") {
            switch (field.type) {
                case "email":
                    if (!/^[^@]+@[^@]+\.[^@]+$/.test(val)) {
                        errorDiv.textContent = "Email không hợp lệ";
                        isValidate = false;
                    }
                    break;
                case "phone":
                    if (!/^0[0-9]{9}$/.test(val)) {
                        errorDiv.textContent = "Số điện thoại không hợp lệ";
                        isValidate = false;
                    }
                    break;
                case "password":
                    if (val.length < 5) {
                        errorDiv.textContent = "Mật khẩu phải từ 5 ký tự";
                        isValidate = false;
                    }
                    break;
                case "number":
                    if (isNaN(val)) {
                        errorDiv.textContent = "Giá trị phải là số";
                        isValidate = false;
                    }
                    if (field.min !== undefined && Number(val) < field.min) {
                        errorDiv.textContent = `Giá trị phải lớn hơn hoặc bằng ${field.min}`;
                        isValidate = false;
                    }
                    if (field.max !== undefined && Number(val) > field.max) {
                        errorDiv.textContent = `Giá trị phải nhỏ hơn hoặc bằng ${field.max}`;
                        isValidate = false;
                    }
                    break;
                default:
                    break;

            }
        }

        if (!isValidate) {
            input.classList.add("is-invalid");
        }
    });

    return isValidate;
}
