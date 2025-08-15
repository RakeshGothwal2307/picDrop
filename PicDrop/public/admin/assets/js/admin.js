
$(function () {


    //------------ Summer Note -----------------//
    if ($('.summernote').length > 0) {
        $('.summernote').summernote({
            placeholder: 'Write something...',
            height: 150,
            dialogsInBody: true
            //,airMode: true    
        });
    }


    //------------ Datatable -----------------//


    // $('.table-simple').DataTable({
    //     responsive: true,
    //     lengthChange: true,
    //     autoWidth: false,
    // });

    // $('.table-button').DataTable({
    //     dom: 'Bfrtip',
    //     pagination: true,
    //     buttons: [
    //         'csv', 'excel', 'pdf', 'print'
    //     ]
    // });

    if ($('.datatable').length > 0) {
        $('.datatable').DataTable({
            "bFilter": false,
        });
    }
    if ($('.datatables').length > 0) {
        $('.datatables').DataTable({
            "bFilter": true,
        });
    }

    //------- Date And Time Piker -----//

    // $(".date").datepicker({
    //     dateFormat: 'mm/dd/yy',
    //     defaultDate: new Date(),
    // });
    // $(".today").datepicker({
    //     dateFormat: 'mm/dd/yy', // Format for the date
    //     defaultDate: new Date(), // Sets the default date to today
    //     changeMonth: true, // Allows changing month
    //     changeYear: true, // Allows changing year
    //     showButtonPanel: true, // Shows button panel
    //     todayHighlight: true // Highlights today's date
    // });

    // $(".end_date").datepicker({
    //     endDate: new Date(),
    // });
    // $(".start_date").datepicker({
    //     startDate: new Date(),
    // });

    //------- Fullcalendar --------//

    // $("#calendar").fullCalendar({
    //     header: {
    //         left: 'title',
    //         center: '',
    //         right: 'month, agendaWeek, agendaDay, prev, next'

    //     },
    // });

    //----------------Confirmation Alert----------------//

    $(".confirm").click(function (e) {
        var $this = $(this);
        var url = $this.attr("href");
        var msg = $this.attr("Message");
        e.preventDefault();

        Swal.fire({
            title: "Are You Sure?",
            text: `You Want To ${msg}?`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#75d5fd",
            cancelButtonColor: "#d33",
            allowOutsideClick: false,
            confirmButtonText: `Yes, ${msg} It!`
        }).then((result) => {
            if (result.isConfirmed) {
                if (url) {
                    window.location.href = url;
                } else {
                    let form = $this.closest("form");
                    if (form.length) {
                        form.submit();
                    }
                }
            }
        });
    });

    //----------------Tab Url----------------//

    const activeTab = new URLSearchParams(window.location.search).get('tab');
    if (activeTab) {
        $(`a[href="#${activeTab}"]`).tab('show');
    }

    $('a[data-bs-toggle="tab"]').on('click', function () {
        const tabHref = $(this).attr('href').substring(1); // Get tab ID
        history.replaceState(null, '', `?tab=${tabHref}`); // Update URL without reloading
    });

    //---------- Show Image On Change ----------//
    if ($('.image-upload-single').length > 0) {

        // Single image uploader
        $('.image-upload-single').each(function () {
            const component = $(this);
            const container = component.find('.image-upload-container');
            const fileInput = component.find('.image-upload-input');
            const placeholder = component.find('.image-upload-placeholder');
            const image = component.find('.image-single-preview');
            const removeBtn = component.find('.remove-image-btn');

            container.on('click', function () {
                fileInput.click();
            });

            fileInput.on('change', function () {
                const file = this.files[0];
                if (file && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        image.attr('src', e.target.result).show();
                        placeholder.hide();
                        removeBtn.show();
                    };
                    reader.readAsDataURL(file);
                }
            });

            removeBtn.on('click', function (e) {
                e.stopPropagation();
                image.attr('src', '').hide();
                placeholder.show();
                removeBtn.hide();
                fileInput.val('');
            });
        });
    }
    if ($('.image-upload-multiple').length > 0) {
        // Multiple image uploader
        $('.image-upload-multiple').each(function () {
            const component = $(this);
            const container = component.find('.image-upload-container');
            const fileInput = component.find('.image-upload-input');
            const placeholder = component.find('.image-upload-placeholder');

            container.on('click', function () {
                fileInput.click();
            });

            fileInput.on('change', function () {
                const files = this.files;
                if (files.length) {
                    placeholder.hide();
                    Array.from(files).forEach(file => {
                        if (file.type.startsWith('image/')) {
                            const reader = new FileReader();
                            reader.onload = function (e) {
                                const thumbWrapper = $('<div class="image-thumb-wrapper"></div>');
                                const img = $('<img class="image-thumb" alt="Preview">').attr('src', e.target.result);
                                const removeBtn = $('<button type="button" class="remove-image-btn btn btn-danger btn-sm rounded-circle">×</button>');

                                removeBtn.on('click', function (e) {
                                    e.stopPropagation();
                                    thumbWrapper.remove();
                                    if (container.find('.image-thumb-wrapper').length === 0) {
                                        placeholder.show();
                                    }
                                });

                                thumbWrapper.append(img).append(removeBtn);
                                container.append(thumbWrapper);
                            };
                            reader.readAsDataURL(file);
                        }
                    });
                    fileInput.val('');
                }
            });
        });
    }

    $('.profile').change(function () {
        var curElement = $('.show_image');
        var reader = new FileReader();
        reader.onload = function (e) {
            curElement.attr('src', e.target.result);
        };
        if (this.files && this.files[0]) {
            reader.readAsDataURL(this.files[0]);
        }
    });

});
//-----------Show Toastr messages ------------//
function success(msg) {
    showToast('success', 'Success!', msg);
}

function danger(msg) {
    showToast('error', 'Error!', msg);
}

function info(msg) {
    showToast('info', 'Info!', msg);
}

function warning(msg) {
    showToast('warning', 'Warning!', msg);
}

function welcome(msg) {
    showToast('success', 'Welcome!', msg);
}

// ✅ Only trigger the click AFTER all above is declared
$(".admin-toastr").trigger("click");



//--------------- Custom Validation Rule And Form Validation ----------------//
$(function () {
    $.validator.addMethod("validLink", function (value, element) {
        var urlPattern = /^(http:\/\/www\.|https:\/\/www\.|http:\/\/|https:\/\/)?[a-z0-9]+([\-\.]{1}[a-z0-9]+)*\.[a-z]{2,5}(:[0-9]{1,5})?(\/.*)?$/i;
        return this.optional(element) || urlPattern.test(value);
    }, "Please enter a valid URL.");

    $.validator.addMethod("numberFormat", function (value, element) {
        return this.optional(element) || /^[+-]?[\d\s()-]+$/.test(value);
    }, "Please enter valid number.");

    $.validator.addMethod("noNumbersOrSpecialChars", function (value, element) {
        return this.optional(element) || /^[A-Za-z\s]*$/.test(value);
    },
        "This field must not contain numbers or special characters"
    );

    $.validator.addMethod("summernoteRequired", function (value, element) {
        var content = $('.summernote').summernote('code').replace(/<[^>]*>/g, '').trim();
        return content.length > 0;
    }, "Please Enter Blog Content");

    $.validator.addMethod("noWhitespace", function (value, element) {
        return $.trim(value).length > 0;
    }, "Please enter a valid value without blank spaces.");

    $.validator.addMethod("notEqualTo", function (value, element, param) {
        return this.optional(element) || value !== $(param).val();
    }, "The text should not be the same as the current.");

    $.validator.addMethod("validPhoneNumber", function (value, element) {
        let itiInstance = $(element).data("iti");
        return itiInstance && itiInstance.isValidNumber();
    }, "Please enter a valid phone number.");

    $.validator.addMethod("noSpaces", function (value, element) {
        return $.trim(value).length > 0;
    }, "Please enter a valid value without blank spaces.");

    $.validator.addMethod("vaildEmail", function (value, element) {
        return this.optional(element) || /^[a-zA-Z0-90-9._-]+@[a-zA-Z0-90-9.-]+\.[a-zA-Z0-9]{2,4}$/.test(value);
    }, "please enter valid e-mail address. For example: example@example.com");

    $.validator.addMethod("strongPassword", function (value, element) {
        return /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&~`#%^*()_\-+={[}\]|\\:;"'<,>.?\/])[A-Za-z\d@$!%*?&~`#%^*()_\-+={[}\]|\\:;"'<,>.?\/]{8,}$/.test(value);
    }, function (value, element) {
        let password = $(element).val();

        if (!/^.{8,}$/.test(password)) {
            return 'Password must be at least 8 characters long.';
        }
        if (!/(?=.*[A-Z])/.test(password)) {
            return 'Password must contain at least one uppercase letter.';
        }
        if (!/(?=.*[a-z])/.test(password)) {
            return 'Password must contain at least one lowercase letter.';
        }
        if (!/(?=.*\d)/.test(password)) {
            return 'Password must contain at least one number.';
        }
        if (!/(?=.*[@$!%*?&~`#%^*()_\-+={[}\]|\\:;"'<,>.?\/])/.test(password)) {
            return 'Password must contain at least one special character.';
        }

        return false;
    });

    $.validator.addMethod('checkEmailUser', function (value, element) {
        var res = false;
        $.ajax({
            url: base_url + '/admin/user/check-email',
            method: 'POST',
            data: {
                type: 'email',
                useremail: value,
                _token: csrf_token
            },
            dataType: 'json',
            async: false,
            success: function (response) {
                res = response; // Expect true (valid) or false (taken)
            }
        });
        return res; // true = valid, false = invalid
    }, 'Email is already taken.');

    $.validator.addMethod('verifyPassword', function (value, element) {
        var urlss = base_url + '/admin/verify-password';
        var isValid = false;

        $.ajax({
            url: urlss,
            method: 'POST',
            data: {
                _token: csrf_token,
                current_password: value,
            },
            async: false,
            success: function (response) {
                isValid = response.valid;
            }
        });
        return isValid;
    }, 'The current password is incorrect.');

    $.validator.addMethod('checkService', function (value, element) {
        var urlss = base_url + '/admin/service/check';
        var res = true;

        $.ajax({
            url: urlss,
            method: 'POST',
            data: {
                service: value,
                _token: csrf_token
            },
            async: false,
            success: function (response) {
                res = !response.exists;
            }
        });
        return res;
    }, 'This service is already taken.');

    //Check Validation enter click
    $(document).ready(function () {
        $('form').each(function () {
            const $form = $(this);

            $form.on('keypress', 'input, select, textarea', function (e) {
                if (e.which === 13 && !$(this).is('textarea')) {
                    e.preventDefault();
                    if ($form.valid()) {
                        $form.submit();
                    }
                }
            });
        });
    });

    function handleSubmitButton(form) {
        let submitButton = $(form).find('button[type="submit"]');
        submitButton.html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...`);
        submitButton.prop('disabled', true);
    }


    //---------------- Validation ----------------//
    $("#signup").validate({
        rules: {
            firstname: {
                required: true,
                minlength: 2
            },
            lastname: {
                required: true,
                minlength: 2
            },
            email: {
                required: true,
                email: true,
                vaildEmail: true,
                noSpaces: true
            },
            password: {
                required: true,
                strongPassword: true,
                noSpaces: true
            },
            password_confirmation: {
                required: true,
                equalTo: "#password",
                strongPassword: true,
                noSpaces: true
            }
        },
        messages: {
            firstname: {
                required: "Please enter your first name",
                minlength: "First name must be at least 2 characters long"
            },
            lastname: {
                required: "Please enter your last name",
                minlength: "Last name must be at least 2 characters long"
            },
            email: {
                required: "Please enter your email",
                email: "Enter a valid email address"
            },
            password: {
                required: "Please enter a password",
                minlength: "Password must be at least 8 characters long"
            },
            password_confirmation: {
                required: "Please enter a confirm password",
                minlength: "Confirm Password must be at least 8 characters long"
            },
        },
        errorElement: "span",
        errorPlacement: function (error, element) {
            error.addClass("invalid-feedback");
            element.closest(".form-group").append(error);
        },
        invalidHandler: function (event, validator) {
            $(validator.errorList[0].element).focus();
        },
        submitHandler: function (form) {
            handleSubmitButton(form);
            form.submit();
        }
    });
    $('#signin').validate({
        rules: {
            email: {
                required: true,
                email: true,
                vaildEmail: true,
                noSpaces: true

            },
            password: {
                required: true,
                noSpaces: true
            }
        },
        messages: {
            email: {
                required: "Please enter e-mail address",
                email: "Please enter valid e-mail address",
                vaildEmail: "Please enter valid e-mail address"
            },
            password: {
                required: "Please enter your password"
            }
        },
        errorElement: "span",
        errorPlacement: function (error, element) {
            error.addClass("invalid-feedback");
            element.closest(".form-group").append(error);
        },
        invalidHandler: function (event, validator) {
            $(validator.errorList[0].element).focus();
        },
        submitHandler: function (form) {
            handleSubmitButton(form);
            form.submit();
        }

    });
    $('#forgotPassword').validate({
        rules: {
            email: {
                required: true,
                email: true,
                vaildEmail: true,
                noSpaces: true
            }

        },
        messages: {
            email: {
                required: "Please enter your e-mail address",
                email: "Please enter valid e-mail address",
                vaildEmail: "Please enter valid e-mail address"
            }
        },
        errorElement: "span",
        errorPlacement: function (error, element) {
            error.addClass("invalid-feedback");
            element.closest(".form-group").append(error);
        },
        invalidHandler: function (event, validator) {
            $(validator.errorList[0].element).focus();
        },
        submitHandler: function (form) {
            handleSubmitButton(form);
            form.submit();
        }

    });
    $('#resetPassword').validate({
        rules: {
            email: {
                required: true,
                email: true,
                vaildEmail: true,
                noSpaces: true
            },
            password: {
                required: true,
                strongPassword: true,
                noSpaces: true
            },
            password_confirmation: {
                required: true,
                equalTo: '#newPassword',
                noSpaces: true
            }
        },
        messages: {
            email: {
                required: "Please enter e-mail address",
                email: "Please enter valid e-mail address",
                vaildEmail: "Please enter valid e-mail address"
            },
            password: {
                required: "Please enter your password"
            },
            password_confirmation: {
                required: "Please enter confirm password",
                equalTo: "Passwords do not match"
            }
        },
        errorElement: "span",
        errorPlacement: function (error, element) {
            error.addClass("invalid-feedback");
            element.closest(".form-group").append(error);
        },
        invalidHandler: function (event, validator) {
            $(validator.errorList[0].element).focus();
        },
        submitHandler: function (form) {
            handleSubmitButton(form);
            form.submit();
        }

    });
    $("#changePassword").validate({
        rules: {
            current_password: {
                required: true,
                verifyPassword: true
            },
            password: {
                required: true,
                notEqualTo: '#current_password',
                strongPassword: true,
                noSpaces: true,
            },
            confirm_password: {
                required: true,
                equalTo: '#password',
                noSpaces: true
            }
        },
        messages: {
            current_password: {
                required: "Please enter your current password"
            },
            password: {
                required: "Please enter a new password",
                notEqualTo: "New password must be different from the current password."
            },
            confirm_password: {
                required: "Please confirm your new password",
                equalTo: "Passwords do not match"
            }
        },
        errorElement: "span",
        errorPlacement: function (error, element) {
            error.addClass("invalid-feedback");
            element.closest(".form-group").append(error);
        },
        invalidHandler: function (event, validator) {
            $(validator.errorList[0].element).focus();
        },
        submitHandler: function (form) {
            handleSubmitButton(form);
            form.submit();
        }

    });
    $("#changeInfo").validate({
        rules: {
            firstname: {
                required: true,
                minlength: 2
            },
            lastname: {
                required: true,
                minlength: 2
            },
            email: {
                required: true,
                email: true,
                vaildEmail: true,
                noSpaces: true,
            },
            address: {
                required: true,
                minlength: 5
            },
            phone: {
                required: true,
                number: true
            },
            // image: {
            //     required: true,
            // },
        },
        messages: {
            firstname: {
                required: "Please enter your first name",
                minlength: "First name should be at least 2 characters long"
            },
            lastname: {
                required: "Please enter your last name",
                minlength: "Last name should be at least 2 characters long"
            },
            phone: {
                required: "Please enter your phone number",
            },
            email: {
                required: "Please enter the email address.",
                email: "Please enter a valid email address."
            },
            address: {
                required: "Please enter the address.",
                minlength: "Address must be at least 5 characters long."
            },

        },
        errorElement: "span",
        errorPlacement: function (error, element) {
            error.addClass("invalid-feedback");
            element.closest(".form-group").append(error);
        },
        invalidHandler: function (event, validator) {
            $(validator.errorList[0].element).focus();
        },
        submitHandler: function (form) {
            handleSubmitButton(form);
            form.submit();
        }

    });
    $("#deleteAccount").validate({
        rules: {
            password: {
                required: true,
                verifyPassword: true,
                noSpaces: true,
            },
        },
        messages: {
            password: {
                required: "Please enter your password",
            },
        },
        errorElement: "span",
        errorPlacement: function (error, element) {
            error.addClass("invalid-feedback");
            element.closest(".form-group").append(error);
        },
        invalidHandler: function (event, validator) {
            $(validator.errorList[0].element).focus();
        },
        submitHandler: function (form) {
            handleSubmitButton(form);
            form.submit();
        }

    });
    $("#generalSettingForm").validate({
        rules: {
            web_name: {
                required: true,
            },
            email: {
                required: true,
            },
            phone: {
                required: true,
            },
            footer_text: {
                required: true,
            },
            address: {
                required: true,
            },
            content: {
                required: true,
            },

        },
        messages: {
            web_name: {
                required: "Enter website name",
            },
            email: {
                required: "Enter website e-mail address",
            },
            phone: {
                required: "Enter website mobile number",
            },
            footer_text: {
                required: "Enter website footer text",
            },
            address: {
                required: "Enter website address",
            },
            content: {
                required: "Enter website content",
            },
        },
        errorElement: "span",
        errorPlacement: function (error, element) {
            error.addClass("invalid-feedback");
            element.closest(".form-group").append(error);
        },
        invalidHandler: function (event, validator) {
            $(validator.errorList[0].element).focus();
        },
        submitHandler: function (form) {
            handleSubmitButton(form);
            form.submit();
        }
    });
    $("#socialLinkForm").validate({
        rules: {
            facebook: {
                required: true,
                validLink: true
            },
            instagram: {
                required: true,
                validLink: true
            },
            linkedin: {
                required: true,
                validLink: true
            },
            twitter: {
                required: true,
                validLink: true
            },
            youtube: {
                required: true,
                validLink: true
            },
            pinterest: {
                required: true,
                validLink: true
            },
        },
        messages: {
            facebook: {
                required: "Enter website facebook url.",
            },
            instagram: {
                required: "Enter website instagram url.",
            },
            linkedin: {
                required: "Enter website linkedin url.",
            },
            twitter: {
                required: "Enter website twitter url.",
            },
            youtube: {
                required: "Enter website youtube url.",
            },
            pinterest: {
                required: "Enter website pinterest url.",
            },
        },
        errorElement: "span",
        errorPlacement: function (error, element) {
            error.addClass("invalid-feedback");
            element.closest(".form-group").append(error);
        },
        invalidHandler: function (event, validator) {
            $(validator.errorList[0].element).focus();
        },
        submitHandler: function (form) {
            handleSubmitButton(form);
            form.submit();
        }
    });
    $("#smtpForm").validate({
        rules: {
            mail_transport: {
                required: true
            },
            mail_host: {
                required: true
            },
            mail_port: {
                required: true,
                digits: true
            },
            mail_username: {
                required: true
            },
            mail_password: {
                required: true
            },
            mail_encryption: {
                required: true
            },
            mail_from: {
                required: true,
                email: true
            }
        },
        messages: {
            mail_transport: {
                required: "Please enter the mail transport"
            },
            mail_host: {
                required: "Please enter the mail host"
            },
            mail_port: {
                required: "Please enter the mail port",
                digits: "Please enter a valid port number"
            },
            mail_username: {
                required: "Please enter the mail username"
            },
            mail_password: {
                required: "Please enter the mail password"
            },
            mail_encryption: {
                required: "Please enter the mail encryption"
            },
            mail_from: {
                required: "Please enter the mail from address",
                email: "Please enter a valid email address"
            }
        },
        errorElement: "span",
        errorPlacement: function (error, element) {
            error.addClass("invalid-feedback");
            element.closest(".form-group").append(error);
        },
        invalidHandler: function (event, validator) {
            $(validator.errorList[0].element).focus();
        },
        submitHandler: function (form) {
            handleSubmitButton(form);
            form.submit();
        }
    });
    $("#addUser").validate({
        rules: {
            firstname: {
                required: true,
            },
            lastname: {
                required: true,
            },
            email: {
                required: true,
                email: true,
                checkEmailUser: {
                    depends: function (elem) {
                        var fomrs_id = $(this).parents("form").attr("id");
                        return fomrs_id != 'editUser';
                    }
                }
            },
            image: {
                required: {
                    depends: function (elem) {
                        var fomrs_id = $(this).parents("form").attr("id");
                        return fomrs_id != 'editUser';
                    }
                },

            },
            status: {
                required: true,
            },
        },
        messages: {
            firstname: {
                required: "Please Enter User First Name",
            },
            lastname: {
                required: "Please Enter User Last Name",
            },
            email: {
                required: "Please Enter User Email",
            },
            image: {
                required: "Please Choose User Image",
            },
            status: {
                required: "Please Choose User Status",
            },
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
            error.addClass('invalid-feedback');
            element.closest('.form-group').append(error);
        },
        invalidHandler: function (event, validator) {
            $(validator.errorList[0].element).focus();
        },
        submitHandler: function (form) {
            handleSubmitButton(form);
            form.submit();
        }
    });
    $("#addService").validate({
        rules: {
            name: {
                required: true,
                minlength: 2,
                checkService: {
                    depends: function (elem) {
                        var fomrs_id = $(this).parents("form").attr("id");
                        return fomrs_id != 'editService';
                    }
                },
            },
            description: {
                required: true,
                minlength: 10,
            },
            min_weight: {
                required: true,
                numberFormat: true,
            },
            max_weight: {
                required: true,
                numberFormat: true,
                notEqualTo: '#min_weight',
            },
            image: {
                required: function () {
                    return $("#addService").attr("id") === "addService";
                }
            },
            status: {
                required: true,
            }
        },
        messages: {
            name: {
                required: "Please Enter Service Name",
            },
            description: {
                required: "Please Enter Service Description",
                minlength: "Description must be at least 10 characters long"
            },
            min_weight: {
                required: "Please Enter Minimum Weight",
                numberFormat: "Please enter a valid number"
            },
            max_weight: {
                required: "Please Enter Maximum Weight",
                numberFormat: "Please enter a valid number",
                notEqualTo: "Max must be greater than min"
            },
            image: {
                required: "Please Choose Service Image",
            },
            status: {
                required: "Please Select Status",
            }
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
            error.addClass('invalid-feedback');
            element.closest('.form-group').append(error);
        },
        invalidHandler: function (event, validator) {
            $(validator.errorList[0].element).focus();
        },
        submitHandler: function (form) {
            handleSubmitButton(form);
            form.submit();
        }
    });

});

// -----------------  Modal Show ----------//
$('.modal').on('show.bs.modal', function (event) {
    $(".content-wrapper").addClass('model-wrapper');
});

//----------------Reset Data On Modal ----------------//
var fileInput = $('.image-upload-input');
var placeholder = $('.image-upload-placeholder');
var singleImage = $('.image-single-preview');
var removeBtn = $('.remove-image-btn');

$(".modal").on("hidden.bs.modal", function () {
    // Remove error message and reset styles
    $(this).find("form").trigger("reset");
    $(".content-wrapper").removeClass('model-wrapper');

    $("#content-summernote-error").remove();
    $(".note-editable.card-block").css("border", "");
    var imageUrl = base_url + '/admin/profile/profile.jpg'



    if ($(this).find("form").attr("id") == "addUser" || $(this).find("form").attr("id") == "editUser") {
        $(this).find("form").attr("id", "addUser");
        $(this).find("form").attr("action", base_url + "/admin/user/store");
        $("#userModalTitle").html("Add User");
        $('.email').attr('readonly', false);
        $(".user_id").remove();
        singleImage.attr('src', '').hide();
        placeholder.show();
        removeBtn.hide();
        fileInput.val('');
        $(".btn-admin").html("Save");

        var $userform = $("#addUser");
        $userform.validate().resetForm();
        $(this).find("form").trigger("reset");
        $userform.find(".error").removeClass("error");
        $userform.find(".is-invalid").removeClass("is-invalid");

    } else if ($(this).find('form').attr("id") == 'addService' || $(this).find('form').attr("id") == 'editService') {

        $(this).find('form').attr("id", "addService");
        $(this).find('form').attr("action", base_url + '/admin/service/store');
        $("#serviceModalTitle").html('Add Service');
        $('.s_id').remove();
        singleImage.attr('src', '').hide();
        placeholder.show();
        removeBtn.hide();
        fileInput.val('');
        $(".btn-admin").html("Save");

        var $serviceform = $('#addService');
        $serviceform.validate().resetForm();
        $(this).find('form').trigger('reset');
        $serviceform.find('.error').removeClass('error');
        $serviceform.find('.is-invalid').removeClass('is-invalid');

    }
});

//----------------Edit Modal Forms----------------//
//User edit
$("body").on("click", ".editUser", function (e) {
    e.preventDefault();
    var user_id = $(this).attr("userId");
    var fName = $(this).attr("fName");
    var lName = $(this).attr("lName");
    var email = $(this).attr("email");
    var image = $(this).attr("image");
    var status = $(this).attr("status");

    $(".modal_user").modal("show");
    $("#modal-default").find("form").attr("id", "editUser");
    $("#modal-default").find("form").attr("action", base_url + "/admin/user/update");
    $("#userModalTitle").html("Edit User");
    $(".btn-admin").html("Update");
    $('.user_id').remove();

    var input_hidden = '<input type="hidden" name="user_id" value=' + user_id + ' class="user_id">';
    $(".firstname").after(input_hidden);
    $(".firstname").val(fName);
    $(".lastname").val(lName);
    $(".email").val(email);
    singleImage.attr('src', image).show();
    placeholder.hide();
    removeBtn.show();
    $('.email').attr('readonly', true);

    if (status == 1) {
        $(".active").prop('checked', true);
    } else {
        $(".inactive").prop('checked', true);
    }
});
//Service Edit
$("body").on("click", ".editService", function (e) {
    e.preventDefault();

    var service_id = $(this).attr('serviceId');
    var service_name = $(this).attr('serviceName');
    var service_image = $(this).attr('serviceImg');
    var service_desc = $(this).attr('serviceDes');
    var service_min = $(this).attr('serviceMin');
    var service_max = $(this).attr('serviceMax');
    var status = $(this).attr('serviceStatus');

    // Show the modal
    $('.modal_service').modal('show');
    $('#modal-default').find('form').attr("id", "editService");
    $('#modal-default').find('form').attr("action", base_url + '/admin/service/update');
    $("#serviceModalTitle").html('Edit Service');
    $(".btn-admin").html("Update");
    $('.s_id').remove();

    var input_hidden = '<input type="hidden" name="s_id" value="' + service_id + '" class="s_id">';
    $(".name").after(input_hidden);
    $('.name').val(service_name);
    $('.description').val(service_desc);
    $('.min_weight').val(service_min);
    $('.max_weight').val(service_max);

    // Set the status radio button
    if (status == 1) {
        $('.active').prop('checked', true);
    } else {
        $('.inactive').prop('checked', true);
    }
    singleImage.attr('src', service_image).show();
    placeholder.hide();
    removeBtn.show();
});


//==== Add More FAQs ====//
$(function () {
    function validateFAQs() {
        $(".error-message, .message").remove();
        let valid = true;

        $('#faq-container .faq-item').each(function () {
            var $questionInput = $(this).find('.ques');
            var $answerInput = $(this).find('.ans');

            var question = $questionInput.val().trim();
            var answer = $answerInput.val().trim();

            if (!question && answer) {
                $questionInput.after('<span class="text-danger message">Please enter question</span>');
                valid = false;
            } else if (question && !answer) {
                $answerInput.after('<span class="text-danger message">Please enter answer</span>');
                valid = false;
            } else if (!question && !answer) {
                $questionInput.after('<span class="text-danger message">Please enter question</span>');
                $answerInput.after('<span class="text-danger message">Please enter answer</span>');
                valid = false;
            }
        });

        return valid;
    }

    // Add More FAQ
    $(document).on("click", ".add-more", function (e) {
        e.preventDefault();

        if (validateFAQs()) {
            let newRow = $("#faq-container .faq-item:first").clone();
            newRow.find("input").val("");
            $(".error-message, .message").remove();


            newRow.find(".add-more")
                .removeClass("btn btn-block btn-outline-primary add-more")
                .addClass("btn btn-block btn-outline-danger remove-faq")
                .html('<i class="feather-trash-2"></i>');

            $("#faq-container").append(newRow);
        }
    });

    // Remove FAQ Item
    $(document).on("click", ".remove-faq", function () {
        $(this).closest(".faq-item").remove();
    });

    // Submit Form Handler
    $(".faq-submit").on("click", function (e) {
        e.preventDefault();

        if (validateFAQs()) {
            let submitButton = $(this);
            submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...');
            submitButton.prop('disabled', true);
            $(this).closest("form").submit();
        }
    });

    $(document).on('input', '.ques, .ans', function () {
        var $input = $(this);
        var value = $input.val().trim();

        $input.next('.message').remove();

        var errorMessages = {
            'ques': 'Please enter question',
            'ans': 'Please enter answer',
        };

        $.each(errorMessages, function (className, errorMessage) {
            if ($input.hasClass(className) && !value) {
                $input.after(`<span class="text-danger message">${errorMessage}</span>`);
            }
        });
    });
});

//==== Summer Notes ====//
$(function () {
    // Summernote
    if ($('.pagesummernote').length > 0) {

        $('.pagesummernote').summernote({
            placeholder: 'Write something...',
            height: 400,
            dialogsInBody: true
        });
    }

    function validateSummernote(selector) {
        const content = $(selector).summernote('code');
        const textContent = $('<div>').html(content).text().trim();

        const errorContainer = $(selector).closest('.form-group').find('.error-summernote');

        if (textContent === '') {
            errorContainer.text('Content is required.').show();
            return false;
        } else if (textContent.length < 300) {
            errorContainer.text('Content must be at least 300 characters.').show();
            return false;
        } else {
            errorContainer.hide();
            return true;
        }
    }

    //OnChange Summernote
    $('.pagesummernote').on('summernote.change', function () {
        validateSummernote(this);
    });

    //Summernote Validation
    $('#privacy_policy, #terms_and_condition').on('submit', function (e) {
        e.preventDefault();

        let isValid = true;
        let submitButton = $(this).find('button[type="submit"]');

        // Replace button text with spinner + text
        submitButton.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Processing...')
            .prop('disabled', true);

        $(this).find('.pagesummernote').each(function () {
            if (!validateSummernote(this)) {
                isValid = false;
            }
        });

        if (isValid) {
            this.submit();
        } else {
            submitButton.prop('disabled', false).html('Submit'); // Restore original text
        }
    });

});

// Prevent invalid characters in number inputs
$('input[type="number"]').on('keypress', function (event) {
    var invalidChars = ['e', 'E', '+', '-'];

    if (invalidChars.includes(event.key)) {
        event.preventDefault();
    }
});

// ----------------- Notifications -----------------//
// Mark notifications as read
$('.mark-as-read').on('click', function (e) {
    e.preventDefault();

    const notificationId = $(this).data('id');
    const url = $(this).attr('href');

    $.ajax({
        url: base_url + '/admin/notifications/mark-as-read',
        method: 'POST',
        data: {

            _token: csrf_token,
            id: notificationId

        },
        success: function () {
            window.location.href = url;
        }
    });
});