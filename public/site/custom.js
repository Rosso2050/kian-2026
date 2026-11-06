function bulk_change_prospect_status(key) {
    var status=$('#bulk_status_'+key).val();
    var checked = $("input[name='selected[]']:checked");
    if (checked.length < 1) {
        Swal.fire({
            icon: "error",
            title: "برجاء اختيار واحد على الاقل Select One at least",
            text: "مدخلات غير صحيحة",
        });
        return;
    }
    var dist_ids = [];
    checked.each(function () {
        dist_ids.push(this.value);
    });
    Swal.fire({
        title: "برجاء التأكد من هذا الإجراء Please Confirm Action",
        showDenyButton: true,
        showCancelButton: true,
        confirmButtonText: "Confirm تأكيد",
        denyButtonText: "الغاء Cancel"
    }).then((result) => {
        if(result.isConfirmed)
    {
        
        var url = "/user/followers/change_status/" + JSON.stringify(dist_ids)+ "/" + status + '?bulk=1';
        $.ajax({
            url: url,
            method: "GET",
            dataType: 'JSON',
            contentType: false,
            cache: false,
            processData: false,
            success: function (data) {
                console.log(data);
                if (data == "done") {
                    Swal.fire({
                        icon: "success",
                        title: "Success",
                        text: "تم تغيير حالة المرشح بنجاح ",
                    }).then(function () {
                        location.reload();
                    });
                } else if (data == "error") {
                    Swal.fire({
                        icon: "error",
                        title: "IR Not Found",
                        text: "مدخلات غير صحيحة",
                    });
                }

            },
            error: function (errorThrown) {
                Swal.fire({
                    icon: "error",
                    title: "error",
                    text: 'خطأ عـــــــام.. !',
                });
                return;
            }
        });
    }
})
    ;
}

function change_prospect_status(dist_id, status) {
    Swal.fire({
        title: "برجاء التأكد من هذا الإجراء Please Confirm Action",
        showDenyButton: true,
        showCancelButton: true,
        confirmButtonText: "Confirm تأكيد",
        denyButtonText: "الغاء Cancel"
    }).then((result) => {
        if(result.isConfirmed
)
    {
        var ref_id = null;
        if (status == 4) {
            ref_id = prompt("Please Enter his Signup IR:");
            if (ref_id == null || ref_id == "") {
                return false;
            }
        }
        var url = "/user/followers/change_status/" + dist_id + "/" + status + (ref_id !== null ? '?ref_id=' + ref_id : '');
        $.ajax({
            url: url,
            method: "GET",
            dataType: 'JSON',
            contentType: false,
            cache: false,
            processData: false,
            success: function (data) {
                console.log(data);
                if (data == "done") {
                    Swal.fire({
                        icon: "success",
                        title: "Success",
                        text: "تم تغيير حالة المرشح بنجاح ",
                    }).then(function () {
                        location.reload();
                    });
                } else if (data == "error") {
                    Swal.fire({
                        icon: "error",
                        title: "IR Not Found",
                        text: "مدخلات غير صحيحة",
                    });
                }

            },
            error: function (errorThrown) {
                Swal.fire({
                    icon: "error",
                    title: "error",
                    text: 'خطأ عـــــــام.. !',
                });
                return;
            }
        });
    }
})
    ;

}

function copyToClipboard(input) {
    var textBox = document.getElementById(input);
    textBox.select();
    document.execCommand("copy");
}

function send_mobile_verify() {
    var mobile = $('#mobile').val();
    if (mobile.length < 10) {
        Swal.fire({
            icon: "error",
            title: "error",
            text: " Mobile Required برجاء ادخال الموبايل اولا",
        });
        return false;
    }
    $.ajax({
        url: '/mobile/otp/send?mobile=' + mobile,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {

            if (response['status'] == 0) {
                Swal.fire({
                    icon: "error",
                    title: "error",
                    text: response['result'],
                });
                return false;
            } else {
                Swal.fire({
                    icon: "success",
                    title: "success",
                    text: 'OTP Sent تم ارسال الكود',
                });
                return false;
            }
        }
    });
}

$(".typeahead").select2({
    ajax: {
        url: '/api/network/descendants/lookup',
        type: "get",
        dataType: 'json',
        delay: 250,
        data: function (params) {
            return {
                searchTerm: params.term
            };
        },
        processResults: function (response) {
            return {
                results: response
            };
        },
        cache: true
    }, search: true,
    minimumInputLength: 3,
    placeholder: 'select IR'
});
$("#search_tree").select2({
    ajax: {
        url: '/api/network/descendants/lookup',
        type: "get",
        dataType: 'json',
        delay: 250,
        data: function (params) {
            return {
                searchTerm: params.term
            };
        },
        processResults: function (response) {
            return {
                results: response
            };
        },
        cache: true
    }, search: true,
    minimumInputLength: 3,
    placeholder: 'select IR'
});

function confirm_action(obj, msg, link) {
    Swal.fire({
        title: " Confirm",
        text: msg,
        icon: "warning",
        showCancelButton: true,
        showConfirmButton: true,
        confirmButtonText: 'Confirm',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if(result.isConfirmed
)
    {
        window.location = link;
    }
})
    ;
}

function enlarge_img(file) {
    $('#file_preview_body')[0].innerHTML = '<div class="modal-header" id="file_preview_title"> <button style="margin-top: -14px;" type="button" class="close"  data-bs-dismiss="modal" aria-label="Close"><span\n' +
        '                            aria-hidden="true">&times;</span></button></div><img src="' + file + '" width="100%" height="500px">';
    $('#file_preview').modal('show');
}

// $(".typeahead").select2({
//     ajax: {
//         url: '/api/network/descendants/lookup',
//         method: 'POST',
//         delay: 500,
//         minimumInputLength: 3,
//         data: function (params) {
//             return {
//                 action: "search.tree",
//                 query: params.term
//             };
//         },
//         processResults: function (data) {
//             return {
//                 results: data
//             };
//         }
//     }
// });
function show_pin_creation_form() {
    $.ajax({
        url: '/show_pin_creation_form',
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            $('#general_modal_body')[0].innerHTML = response;
            $('#general_modal').modal('show');
        }
    });

}

function show_notifications_area() {
    $.ajax({
        url: '/notifications/show',
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            $('#noti_modal_body')[0].innerHTML = response['html'];
            $('#noti_modal').modal('show');
        }
    });

}

function notifications_reload() {

    $.ajax({
        url: '/notifications/reload/count',
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            if (response === 0) {
                $('#count_area').hide();
                return;
            } else {
                $('#count_area')[0].innerText = response;
                $('#count_area').show();
            }
        }
    });

}

function verify_pin_form_submit(form_to_submit) {
    var pin = $('#dialog-pin-code').val();
    console.log(pin);
    if (pin != '' && pin != undefined && pin.length >= 6) {
        console.log(form_to_submit);
        $('#' + form_to_submit + '_pin').val(pin);
        $('#' + form_to_submit).submit();
    } else {
        Swal.fire({
            title: "warning",

            icon: "warning",
            text: 'Enter PinCode ادخل كلمة الامان'
        });
        return false;
    }

}

function verify_pin(form_to_submit) {
    if (
        validate_input($('#uid_' + form_to_submit), 'الحساب ') &&
        validate_input($('#node_' + form_to_submit), 'الوكالة  ') &&
        validate_input($('#position_' + form_to_submit), 'الاتجاه(يمين - يسار)  ')
    ) {
        $('#request-pin-btn')[0].setAttribute('onclick', 'verify_pin_form_submit("form_' + form_to_submit + '")');
        $('#show-pin').modal('show');
    }


}

function general_verify_pin(form_to_submit) {
    $('#request-pin-btn')[0].setAttribute('onclick', 'verify_pin_form_submit("' + form_to_submit + '")');
    $('#show-pin').modal('show');
}

function validate_input(input, $input_name) {
    if (input.val() != undefined && input.val() != '') {
        return true;
    } else {
        Swal.fire({
            title: "warning",

            icon: "warning",
            text: ' مفقود ' + $input_name
        });
        return false;
    }

}

function loading_off() {
    Swal.close();
}

function loading_on() {
    Swal.fire({
        title: "Processing...",
        text: "Please wait...",
        imageUrl: "/site/images/animated_logo.gif",
        background: '#e3ebef',
        showConfirmButton: false,
        allowOutsideClick: false
    });
}

function load_cart() {
    $.ajax({
        url: '/cart/get',
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            if (response.length > 0) {
                $('.dropdown-cart-menu')[0].innerHTML = response;
                $('.badge-circle')[0].innerText=$('.dropdown-cart-menu').children("div.product").length;
            }
        }
    });

}

function validateRecaptcha() {
    var response = grecaptcha.getResponse();
    if (response.length === 0) {
        Swal.fire({
            title: "warning",
            type: "warning",
            icon: "warning",
            text: 'Click Recaptcha'
        });
        return false;
    } else {
        return true;
    }
}

function cart_delete_item(variation_id) {
    loading_on();
    var form_data = new FormData();
    form_data.append('variation_id', variation_id);
    form_data.append('_token', $('input[name="_token"]').val());

    //-----------------------------------------------
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('input[name="_token"]').val()
        }
    });
    $.ajax({
        url: "/cart/add",
        method: "POST",
        data: form_data,
        dataType: 'JSON',
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
            if (data) {
                loading_off();
                load_cart();
                Swal.fire({
                    title: "success",
                    icon: "success",
                    text: data,
                });

                return false;
            }
        }
    });

}

function add_to_cart(variation_id) {
    loading_on();
    var form_data = new FormData();
    form_data.append('variation_id', variation_id);
    form_data.append('quantity', $('#update_cart').val());
    form_data.append('_token', $('input[name="_token"]').val());

    //-----------------------------------------------
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('input[name="_token"]').val()
        }
    });
    $.ajax({
        url: "/cart/add",
        method: "POST",
        data: form_data,
        dataType: 'JSON',
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
            if (data) {
                console.log(data);
                loading_off();
                load_cart();
                Swal.fire({
                    title: data['status'],
                    icon: data['status'],
                    text: data['message'],
                });

                return false;
            }
            Swal.fire({
                title: "error",
                icon: "error",
                text: 'خطأ فى اختيار المنتج',
            });
            return false;
        }
    });

}

function instant_add_to_cart(variation_id) {
    loading_on();
    var form_data = new FormData();
    form_data.append('variation_id', variation_id);
    form_data.append('quantity', 1);
    form_data.append('_token', $('input[name="_token"]').val());

    //-----------------------------------------------
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('input[name="_token"]').val()
        }
    });
    $.ajax({
        url: "/cart/add",
        method: "POST",
        data: form_data,
        dataType: 'JSON',
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
            if (data) {
                loading_off();
                load_cart();
                Swal.fire({
                    title: data['status'],
                    icon: data['status'],
                    text: data['message'],
                });

                return false;
            }
        }
    });

}