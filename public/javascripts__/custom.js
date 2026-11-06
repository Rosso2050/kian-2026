var _validFileExtensions = [".jpg", ".jpeg", ".bmp", ".gif", ".png"];

function validate_photo(oInput) {
    if (oInput.type == "file") {
        var sFileName = oInput.value;
        if (sFileName.length > 0) {
            var blnValid = false;
            for (var j = 0; j < _validFileExtensions.length; j++) {
                var sCurExtension = _validFileExtensions[j];
                if (sFileName.substr(sFileName.length - sCurExtension.length, sCurExtension.length).toLowerCase() == sCurExtension.toLowerCase()) {
                    blnValid = true;
                    break;
                }
            }
            if (!blnValid) {
                swal({
                    title: "Warning",
                    text: "Sorry, " + sFileName + " is invalid, allowed extensions are: " + _validFileExtensions.join(", "),
                    icon: "warning"
                });
                oInput.value = "";
                return false;
            }
        }
    }
    oInput.classList.add('oper_photo_input_has_file');

    return true;
}

function validate_text_area(input) {
    var re = /^[\u0600-\u065F\u066A-\u06EF\u06FA-\u06FFa-zA-Z]+[\u0600-\u065F\u066A-\u06EF\u06FA-\u06FFa-zA-Z-_]*$/;

    // validation fails if the input doesn't match our regular expression
    if (!re.test(input.value)) {
        alert("Error: Input contains invalid characters!");
        input.focus();
        input.value = null;
        return false;
    }
}

function get_freq_questions_byCatId(cat_id) {
    if (cat_id != "") {
        $.get("/public/index.php/data/freq_question/get/" + cat_id,
            function (data) {
                console.log(data);
                var res = JSON.parse(data);
                if (res != "" && res != null) {
                    $('#freq_question_id').empty();
                    $('#freq_question_id').html('<option value="">Loading</option>');
                    var output = '<option value="">Select Freq Question</option>';
                    for (var i = 0; i < res.length; i++) {

                        output += '<option value="' + res[i]['id'] + '">' + res[i]['question'] + '</option>';
                    }

                    $('#freq_question_id').empty();
                    $('#freq_question_id').html(output);
                    console.log(output);
                } else {

                }
            });
    } else {
        var output = '<option value="">Select Category First</option>';
        $('#freq_question_id').html(output);
    }
}

function send_question() {
    if ($('#other').val() != "" || $('#freq_question_id').val() != "") {
        $('#send_question_form').submit();
    } else {
        swal({
            title: "Warning :: تحذير",
            text: "من فضلك اختر القسم والسؤال وقم بملئ خانة تفاصيل المشكلة  ا!",
            icon: "warning",
        });
        return false;

    }
}

function show_answer_modal(message_id, obj) {
    $('#modal_message_id').val(message_id);
    $('#parent_tr').val(obj);
    $('#question_answer_modal_show_btn').click();
}

function show_img_modal(img_src) {
    $('#question_file')[0].setAttribute('src', img_src);
    $('#question_file_modal_show_btn').click();
}

function generic_show_img_modal(img_src) {
    $('#photo')[0].setAttribute('src', img_src);
    $('#file_modal_show_btn').click();
}

function modal_send_answer() {
    if ($('#modal_answer_input').val() !== "") {
        if ($('#modal_message_id').val() !== "") {
            var form_data = new FormData();
            form_data.append('message_id', $('#modal_message_id').val());
            form_data.append('answer', $('#modal_answer_input').val());
            form_data.append('_token', $('input[name="_token"]').val());

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('input[name="_token"]').val()
                }
            });
            $.ajax({
                url: "/admin/admin.php/admin/messages/answer",
                method: "POST",
                data: form_data,
                dataType: 'JSON',
                contentType: false,
                cache: false,
                processData: false,
                success: function (data) {
                    if (data == "1")
                        swal({
                            type: "Success",
                            title: "Success",
                            text: "Answer has been Sent",
                        }).then(function () {
                            $('#' + $('#modal_message_id').val())[0].getElementsByTagName('td')[5].innerText = $('#modal_answer_input').val();
                            $('#' + $('#modal_message_id').val())[0].style = "color:green";
                            $('#answer_modal_close_btn').click();
                        });
                },
                error: function (errorThrown) {
                    swal({
                        title: "Warning",
                        text: "Something went wrong!",
                    });
                    return;
                }
            });
        }
    } else {
        swal({
            title: "Warning :: تحذير",
            text: "Please write answer ا!",
            icon: "warning",
        });
    }
}

function give_certificate(obj, user_id) {
    $.ajax({
        url: "/admin/admin.php/admin/esmc/give/" + user_id,
        method: "GET",
        success: function (data) {
            if (data == "1")
                obj.parentNode.innerText = 'تم اصدار الشهادة';
            obj.remove();
            swal({
                type: "Success",
                title: "Success",
                text: "تم اصدار الشهادة للمتدرب",
            });
        },
        error: function (errorThrown) {
            swal({
                title: "Warning",
                text: "Something went wrong!",
            });
            return;
        }
    });
}


function buypc_by_em(cashAmount) {
    var form_data = new FormData();
    form_data.append('cashAmount', cashAmount);
    form_data.append('_token', $('input[name="_token"]').val());
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('input[name="_token"]').val()
        }
    });
    $.ajax({
        url: "/public/index.php/shopping/buypc",
        method: "POST",
        data: form_data,
        dataType: 'JSON',
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
            console.log(data);
            if (data == "done")
                swal({
                    icon: "success",
                    title: "Success",
                    text: "Pc Has been Added , Now You can complete Order",
                }).then(function () {
                    location.reload();
                });
        }
        ,
        error: function (errorThrown) {
            swal({
                title: "Warning",
                text: "Something went wrong!",
            });
            return;
        }
    });

}

function change_order_status(order_id, status) {
    $.ajax({
        url: "/admin/admin.php/shop_admin/1/orders/" + order_id + "/change/status/" + status,
        method: "POST",
        dataType: 'JSON',
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
            console.log(data);
            if (data == "done")
                swal({
                    icon: "success",
                    title: "Success",
                    text: "تم تغيير حالة الاوردر بنجاح ",
                }).then(function () {
                    location.reload();
                });
        },
        error: function (errorThrown) {
            swal({
                title: "Warning",
                text: " خطأ عـــــــام.. !",
            });
            return;
        }
    });
}
function confirm_action(link){
    swal({
        title: " تأكيد ",
        text: "برجاء التأكد من هذا الإجراء حيث أنه لا يمكن التراجع ",
        icon: "warning",
        buttons: {
            cancel: true,
            confirm: true,
        }
    }).then(function (ev) {
        if (ev == true) {
            window.location.href=link;
        } else {
            return false;
        }
    });
}


function forward_prospect(dist_id, dox_id) {
    if ($('#forward_id_' + dist_id).val() == undefined || $('#forward_id_' + dist_id).val() == "") {
        swal({
            icon: "error",
            title: "Dox ID Required",
            text: " DOX ID " + "برجاء ادخال ",
        });
        return false;
    }
    $.ajax({
        url: "/public/index.php/prospect/buy/" + dist_id + "/forward/" + dox_id,
        method: "POST",
        dataType: 'JSON',
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
            console.log(data);
            if (data == "done") {
                swal({
                    icon: "success",
                    title: "Success",
                    text: dox_id + " تم تحويل المرشح الى  ",
                }).then(function () {
                    location.reload();
                });
            } else if (data == "error") {
                swal({
                    icon: "error",
                    title: "Dox ID Not Found",
                    text: "مدخلات غير صحيحة",
                });
            } else if (data == "self") {
                swal({
                    icon: "error",
                    title: "Dox ID Same Yours",
                    text: "لا يمكن تحويل المرشح لنفسك",
                });
            }

        },
        error: function (errorThrown) {
            swal({
                title: "Warning",
                text: " خطأ عـــــــام.. !",
            });
            return;
        }
    });
}

function buy_from_store() {
    $('#dox-govern').val(1);
    $('#dox-govern').change();
    $('#dox-address').val('من المحل');
    $('#dox-address').change();
    $('#mobile').val('من المحل');
    $('#mobile').change();
    $('#other_person_name').val('من المحل');
    $('#other_person_name').change();
    $('#other_person_mobile').val('من المحل');
    $('#other_person_mobile').change();
    $('#suit_hours').val('من المحل');
    $('#suit_hours').change();
    $('#shipping_details_step').click();
}