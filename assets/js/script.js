$(document).ready(function () {
    // 1. Auto-uppercase USN as user types
    $('#usn').on('input', function () {
        $(this).val($(this).val().toUpperCase().replace(/\s+/g, ''));
    });

    // 2. Restrict phone field to numeric digits only (max 10)
    $('#phone').on('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
    });

    // 3. Helper function to show/clear field validation feedback
    function setFieldValidation($field, isValid, message) {
        const $feedback = $field.closest('.mb-3, .col-md-6, .col-12').find('.invalid-feedback');
        if (isValid) {
            $field.removeClass('is-invalid').addClass('is-valid');
            $feedback.text('');
        } else {
            $field.removeClass('is-valid').addClass('is-invalid');
            $feedback.text(message);
        }
        return isValid;
    }

    // 4. Individual Field Validators (JavaScript + jQuery)
    function validateFullName() {
        const $el = $('#full_name');
        const val = $.trim($el.val());
        const nameRegex = /^[a-zA-Z\s.'-]{3,100}$/;
        if (val === '') {
            return setFieldValidation($el, false, 'Full Name is required.');
        }
        if (!nameRegex.test(val)) {
            return setFieldValidation($el, false, 'Enter a valid name (letters, spaces, dots only, min 3 characters).');
        }
        return setFieldValidation($el, true, '');
    }

    function validateUSN() {
        const $el = $('#usn');
        const val = $.trim($el.val());
        const usnRegex = /^[A-Z0-9]{5,20}$/;
        if (val === '') {
            return setFieldValidation($el, false, 'University Seat Number (USN) is required.');
        }
        if (!usnRegex.test(val)) {
            return setFieldValidation($el, false, 'USN must be 5 to 20 alphanumeric characters (e.g., 1MS22CS045).');
        }
        return setFieldValidation($el, true, '');
    }

    function validateEmail() {
        const $el = $('#email');
        const val = $.trim($el.val());
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
        if (val === '') {
            return setFieldValidation($el, false, 'Email Address is required.');
        }
        if (!emailRegex.test(val)) {
            return setFieldValidation($el, false, 'Please enter a valid email address (e.g., student@college.edu).');
        }
        return setFieldValidation($el, true, '');
    }

    function validatePhone() {
        const $el = $('#phone');
        const val = $.trim($el.val());
        const phoneRegex = /^[0-9]{10}$/;
        if (val === '') {
            return setFieldValidation($el, false, 'Phone Number is required.');
        }
        if (!phoneRegex.test(val)) {
            return setFieldValidation($el, false, 'Phone Number must contain exactly 10 digits.');
        }
        return setFieldValidation($el, true, '');
    }

    function validateDepartment() {
        const $el = $('#department');
        const val = $el.val();
        if (!val || val === '') {
            return setFieldValidation($el, false, 'Please select your Engineering Department.');
        }
        return setFieldValidation($el, true, '');
    }

    function validateSemester() {
        const $el = $('#semester');
        const val = $el.val();
        if (!val || val === '') {
            return setFieldValidation($el, false, 'Please select your current Semester.');
        }
        return setFieldValidation($el, true, '');
    }

    function validateAddress() {
        const $el = $('#address');
        const val = $.trim($el.val());
        if (val === '') {
            return setFieldValidation($el, false, 'Residential Address is required.');
        }
        if (val.length < 10) {
            return setFieldValidation($el, false, 'Please enter a complete address (at least 10 characters).');
        }
        return setFieldValidation($el, true, '');
    }

    // Real-time validation on blur/change
    $('#full_name').on('blur input', validateFullName);
    $('#usn').on('blur input', validateUSN);
    $('#email').on('blur input', validateEmail);
    $('#phone').on('blur input', validatePhone);
    $('#department').on('change blur', validateDepartment);
    $('#semester').on('change blur', validateSemester);
    $('#address').on('blur input', validateAddress);

    // 5. Registration Form Submission Validation
    $('#studentRegistrationForm').on('submit', function (e) {
        const v1 = validateFullName();
        const v2 = validateUSN();
        const v3 = validateEmail();
        const v4 = validatePhone();
        const v5 = validateDepartment();
        const v6 = validateSemester();
        const v7 = validateAddress();

        if (!(v1 && v2 && v3 && v4 && v5 && v6 && v7)) {
            e.preventDefault();
            // Scroll smoothly to first invalid field
            const $firstError = $('.is-invalid').first();
            if ($firstError.length) {
                $('html, body').animate({
                    scrollTop: $firstError.offset().top - 130
                }, 350);
                $firstError.focus();
            }
        }
    });

    // 6. Clear Form Button Handler
    $('#clearFormBtn').on('click', function () {
        const form = $('#studentRegistrationForm')[0];
        if (form) {
            form.reset();
            $('#studentRegistrationForm .form-control, #studentRegistrationForm .form-select')
                .removeClass('is-valid is-invalid')
                .val('');
            $('#studentRegistrationForm .invalid-feedback').text('');
        }
    });

    // 7. Contact Form Validation
    $('#contactForm').on('submit', function (e) {
        let valid = true;
        $(this).find('[required]').each(function () {
            const $input = $(this);
            const val = $.trim($input.val());
            if (val === '') {
                $input.addClass('is-invalid');
                valid = false;
            } else if ($input.attr('type') === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(val)) {
                $input.addClass('is-invalid');
                valid = false;
            } else {
                $input.removeClass('is-invalid').addClass('is-valid');
            }
        });
        if (!valid) {
            e.preventDefault();
        }
    });
});