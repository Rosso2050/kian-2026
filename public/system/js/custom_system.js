function user_contract_change_status(user_id, status) {
    loading_on();
    Swal.fire({
        title: " Confirm",
        text: msg,
        icon: "warning",
        showCancelButton: true,
        showConfirmButton: true,
        confirmButtonText: 'Confirm تأكيد',
        cancelButtonText: 'Cancel إلغاء',
    }).then((result) => {
        if(result.isConfirmed
)
    {
        $.ajax({
            url: '/admin/products/draw_variations/' + p_id,
            type: 'get',
            dataType: 'json',
            async: false,
            success: function (response) {
                if (response > 0) {
                    Swal.fire({
                        type: "success",
                        icon: "success",
                        text: "تم حفظ الاجابة",
                    });
                }
            }
        });
    }
})
    ;


}

function pc_dist_add() {
    var pc_dist_category_id = $("#pc_dist_category_id option:selected");
    var pc_dist_amount = $("#pc_dist_amount").val();


    if (pc_dist_amount === "" || pc_dist_amount < 1) {
        Swal.fire({
            title: "warning",
            type: "warning",
            text: "اختر التصنيف ومبلغ رصيد المشتريات",
        });
        return;
    }


    for (var i = 0; i < pc_dist_arr.length; i++) {
        if (pc_dist_arr[i]['category_id'] == pc_dist_category_id.val()) {
            Swal.fire({
                title: "Warning",
                type: "warning",
                icon: "warning",
                text: "لا يمكن تكرار نفس التصنيف",
            });
            return;
        }
    }
//==========================================================
    pc_dist_arr.push({
        category_name: pc_dist_category_id.text(),
        category_id: pc_dist_category_id.val(),
        amount: pc_dist_amount
    });

    $("#pc_dist_holder").val(JSON.stringify(pc_dist_arr));
    /*------------------------------------------------------------------------*/

    var pc_dist_DT = $('#pc_dist_DT').DataTable();


    $("#pc_dist_holder").val(JSON.stringify(pc_dist_arr));

    pc_dist_reload();

    /*------------------------------------------------------------------------*/


    $('#pc_dist_category_id').val(null);
    $('#pc_dist_category_id').change();
    $('#pc_dist_amount').val(null);
}


function pc_dist_delete(category_id) {
    for (var i = 0; i < pc_dist_arr.length; i++) {
        if (category_id == pc_dist_arr[i]['category_id']) {
            pc_dist_arr.splice(i, 1);
        }
    }
    pc_dist_reload();


}

function pc_dist_reload() {
    $('#pc_dist_DT').dataTable().fnClearTable();
    $("#pc_dist_holder").val(JSON.stringify(pc_dist_arr));
    for (var i = 0; i < pc_dist_arr.length; i++) {
        var pc_dist_DT = $('#pc_dist_DT').DataTable();
        var rowNode = pc_dist_DT.row.add([
            pc_dist_arr[i]['category_name'],
            pc_dist_arr[i]['amount'],
            '<a  onclick="confirm(\'confirm تأكيد\')?pc_dist_delete(' + pc_dist_arr[i]['category_id'] + '):false" class="btn-sm btn-danger text-white" href="javascript:void(0)"><i class="fa fa-minus-square red"></i></a>'
        ]).draw(false).node();

    }
}

function show_answer_modal(message_id, obj) {
    $('#modal_message_id').val(message_id);
    $('#modal_answer_input').val(null);
    $('#solving_note').val(null);
    $('#parent_tr').val(obj);
    $('#question_answer_modal_show_btn').click();
}

function show_img_modal(img_src) {
    $('#question_file')[0].setAttribute('src', img_src);
    $('#show_question_file_modal').modal('show')

}
function make_solved(id){
    Swal.fire({
        title: " Confirm",
        text: 'Confirm تأكيد',
        icon: "warning",
        showCancelButton: true,
        showConfirmButton: true,
        confirmButtonText: 'Confirm',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if(result.isConfirmed
        )
        {
            loading_on();
            $.ajax({
                url: '/admin/questions/solved/' + id,
                type: 'get',
                dataType: 'json',
                async: false,
                success: function (response) {
                    if (response== '1') {
                        $('#' + id)[0].getElementsByTagName('td')[8].innerText = 'Solved';
                    }
                }
            });
            loading_off();
        }
    })
    ;
}
function modal_send_answer() {
    if ($('#modal_answer_input').val() !== "") {
        if ($('#modal_message_id').val() !== "") {
            var form_data = new FormData();
            form_data.append('message_id', $('#modal_message_id').val());
            form_data.append('answer', $('#modal_answer_input').val());
            form_data.append('solving_note', $('#solving_note').val());
            form_data.append('_token', $('input[name="_token"]').val());

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('input[name="_token"]').val()
                }
            });
            $.ajax({
                url: "/admin/questions/answer",
                method: "POST",
                data: form_data,
                dataType: 'JSON',
                contentType: false,
                cache: false,
                processData: false,
                success: function (data) {
                    if (data == "1")
                        Swal.fire({
                            type: "success",
                            icon: "success",
                            text: "تم حفظ الاجابة",
                        }).then(function () {
                            $('#' + $('#modal_message_id').val())[0].getElementsByTagName('td')[7].innerText = $('#modal_answer_input').val();
                            $('#' + $('#modal_message_id').val())[0].getElementsByTagName('td')[9].innerText = $('#solving_note').val();
                            $('#' + $('#modal_message_id').val())[0].style = "color:green";
                            $('#question_answer_modal').modal('hide');
                        });
                },
                error: function (errorThrown) {
                    Swal.fire({
                        type: "warning",
                        icon: "warning",
                        text: "خطأ عــام !",
                    });
                    return;
                }
            });
        }
    } else {
        Swal.fire({
            title: "Warning :: تحذير",
            text: "برجاء كتابة الاجابة  ا!",
            icon: "warning",
        });
    }
}


function product_dist_add() {
    var product_dist_product_id = $("#product_dist_product_id option:selected");
    var product_dist_amount = $("#product_dist_amount").val();


    if (product_dist_amount === "" || product_dist_amount < 1) {
        Swal.fire({
            title: "warning",
            type: "warning",
            text: "اختر التصنيف ومبلغ رصيد المشتريات",
        });
        return;
    }


    for (var i = 0; i < product_dist_arr.length; i++) {
        if (product_dist_arr[i]['product_id'] == product_dist_product_id.val()) {
            Swal.fire({
                title: "warning",
                icon: "warning",
                text: "لا يمكن تكرار نفس المنتج",
            });
            return;
        }
    }
//==========================================================
    product_dist_arr.push({
        product_name: product_dist_product_id.text(),
        product_id: product_dist_product_id.val(),
        amount: product_dist_amount
    });

    $("#product_dist_holder").val(JSON.stringify(product_dist_arr));
    /*------------------------------------------------------------------------*/

    var product_dist_DT = $('#product_dist_DT').DataTable();


    $("#product_dist_holder").val(JSON.stringify(product_dist_arr));

    product_dist_reload();

    /*------------------------------------------------------------------------*/


    $('#product_dist_product_id').val(null);
    $('#product_dist_product_id').change();
    $('#product_dist_amount').val(null);
}


function product_dist_delete(product_id) {
    for (var i = 0; i < product_dist_arr.length; i++) {
        if (product_id == product_dist_arr[i]['product_id']) {
            product_dist_arr.splice(i, 1);
        }
    }
    product_dist_reload();


}

function product_dist_reload() {
    $('#product_dist_DT').dataTable().fnClearTable();
    $("#product_dist_holder").val(JSON.stringify(product_dist_arr));
    for (var i = 0; i < product_dist_arr.length; i++) {
        var product_dist_DT = $('#product_dist_DT').DataTable();
        var rowNode = product_dist_DT.row.add([
            product_dist_arr[i]['product_name'],
            product_dist_arr[i]['amount'],
            '<a  onclick="confirm(\'confirm تأكيد\')?product_dist_delete(' + product_dist_arr[i]['product_id'] + '):false" class="btn-sm btn-danger text-white" href="javascript:void(0)"><i class="fa fa-minus-square red"></i></a>'
        ]).draw(false).node();
    }
}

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

function loading_off() {
    if (typeof Swal !== 'undefined') {
        Swal.close();
    }
}

function loading_on(customTitle, customText) {
    var isAr = $('html').attr('lang') === 'ar' || $('html').attr('dir') === 'rtl' || !$('html').attr('lang');
    var defaultTitle = isAr ? 'جاري المعالجة...' : 'Processing...';
    var defaultText = isAr ? 'يرجى الانتظار لحظات، جاري تنفيذ طلبك' : 'Please wait a moment, processing your request...';

    var finalTitle = (typeof customTitle === 'string' && customTitle.trim().length > 0) ? customTitle : defaultTitle;
    var finalText = (typeof customText === 'string' && customText.trim().length > 0) ? customText : defaultText;

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            html: `
                <div class="kian-loading-card">
                    <div class="kian-loader-orbit">
                        <div class="kian-loader-ring"></div>
                        <div class="kian-loader-ring-inner"></div>
                        <div class="kian-loader-core">
                            <img src="/site/images/icon.png" alt="KIAN" onerror="this.onerror=null; this.src='/site/images/logo5.png';">
                        </div>
                    </div>
                    <h4 class="kian-loading-title">${finalTitle}</h4>
                    <p class="kian-loading-text">${finalText}</p>
                    <div class="kian-loader-progress">
                        <div class="kian-loader-progress-bar"></div>
                    </div>
                </div>
            `,
            showConfirmButton: false,
            allowOutsideClick: false,
            allowEscapeKey: false,
            background: 'transparent',
            backdrop: 'rgba(8, 11, 20, 0.72)',
            customClass: {
                popup: 'kian-swal-loading-popup',
                container: 'kian-swal-loading-container'
            }
        });
    }
}

function variation_add_draw(product_id) {
    $('#product_id').val(product_id);
    $(".image-picker").imagepicker();
    loading_on();

    var $this = $(this);
    var page = 1;
    var gallery_id = 0;
    var container = $('#gallery-select');
    var output = "";
    $this.addClass("disabled");
    $.get('/images/pagination/' + gallery_id + '?page=' + page, function (data) {
        $.each(JSON.parse(data), function (key, value) {
            output += '<option data-img-src="' + value.url + '" value="' + value.id + '"></option>';
        });
        container.html(output != "" ? output : 'لا يوجد المزيد من الصور');

        container.imagepicker();
        $(".ajaxPagination.next").data('page', page + 1);
        $(".ajaxPagination.prev").data('page', page - 1);
        $this.removeClass("disabled");
    });
    loading_off();
    $('#variation_add_modal').modal('show');
}


function draw_variations(p_id) {
    loading_on();
    $.ajax({
        url: '/admin/products/draw_variations/' + p_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            if (response.length > 0) {
                $('#general_modal_body').html(response);
                $('#general_modal').modal('show');
            }
        }
    });
    loading_off();
}

function notes_initial_popup(entity_type, entity_id,title) {

    $.ajax({
        url: '/admin/notes/popup/' + entity_type + '/' + entity_id+'?title='+title,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            $('#general_modal_body').html(response['html']);
            $('#general_modal').modal('show');

        }
    });

}
function user_alert_initial_popup(user_id) {

    $.ajax({
        url: '/admin/user-alerts/popup/' +user_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            $('#general_modal_body').html(response['html']);
            $('#general_modal').modal('show');

        }
    });

}
function emp_report(id) {

    $.ajax({
        url: '/admin/EmployeeNote/popup/today/' + id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {

            console.log(response, response.html);
            $('#general_modal_body').html(response['html']);
            $('#general_modal').modal('show');

        }
    });

}

function give_bounce_draw(user_id) {
    loading_on();
    $.ajax({
        url: '/admin/give/bounce_draw/' + user_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            if (response.length > 0) {
                $('#general_modal_body').html(response);
                $('#general_modal').modal('show');
            }
        }
    });
    loading_off();
}

function give_virtual_check_draw(user_id) {
    loading_on();
    $.ajax({
        url: '/admin/give/virtual_check_draw/' + user_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            if (response.length > 0) {
                $('#general_modal_body').html(response);
                $('#general_modal').modal('show');
            }
        }
    });
    loading_off();
}

function give_pc_draw(user_id) {
    loading_on();
    $.ajax({
        url: '/admin/give/pc_draw/' + user_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            if (response.length > 0) {
                $('#general_modal_body').html(response);
                $('#general_modal').modal('show');
            }
        }
    });
    loading_off();
}

function admin_node_activate(id) {
    $.ajax({
        url: '/admin/users/activate/' + id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            if (response.length > 0) {
                $('#general_modal_body').html(response);
                $('#general_modal').modal('show');
            }
        }
    });
}

function variation_feature(p_id, var_id) {
    $.ajax({
        url: '/admin/products/variation_feature/' + p_id + '/' + var_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            if (response == 1) {
                Swal.fire({
                    title: "success",
                    icon: "success",
                    text: "تم حفظ البيانات",
                });
                $('#general_modal').modal('hide');
                draw_variations(p_id);
                return;
            }
            Swal.fire({
                title: "error",
                icon: "error",
                text: "خطأ عام",
            });
            return;
        }
    });
}

function add_stock_draw(variation_id) {
    $.ajax({
        url: '/admin/products/add_stock_draw/' + variation_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            if (response.length > 0) {
                $('#general_modal_body').html(response);
                $('#general_modal').modal('show');
            }
        }
    });
}

function medical_card_activate_inital(user_med_card_id) {
    $.ajax({
        url: '/admin/med_card/activate/' + user_med_card_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            $('#general_modal_body')[0].innerHTML = response;
            $('#general_modal').modal('show');
        }
    });

}

function course_activate_inital(user_course_id) {
    $.ajax({
        url: '/admin/user_course/activate/' + user_course_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            $('#general_modal_body')[0].innerHTML = response;
            $('#general_modal').modal('show');
        }
    });

}

function course_group_edit(group_id) {
    $.ajax({
        url: '/admin/course_group/edit/' + group_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            $('#general_modal_body')[0].innerHTML = response;
            $('#general_modal').modal('show');
            $("#students_ids").select2();
        }
    });

}

function group_lectures(group_id) {
    $.ajax({
        url: '/admin/course_group/lectures/' + group_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            $('#general_modal_body')[0].innerHTML = response;
            $('#general_modal').modal('show');
        }
    });

}

function course_contact_proof_draw(user_course_id) {
    $.ajax({
        url: '/admin/user_course/' + user_course_id + '/contact-proofs-draw',
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            $('#general_modal_body')[0].innerHTML = response;
            $('#general_modal').modal('show');
        },
        error: function() {
            alert('حدث خطأ أثناء تحميل النافذة');
        }
    });
}

function recorded_course_contact_proof_draw(id) {
    $.ajax({
        url: '/admin/recorded-courses/users/' + id + '/contact-proofs-draw',
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            $('#general_modal_body')[0].innerHTML = response;
            $('#general_modal').modal('show');
        },
        error: function() {
            alert('حدث خطأ أثناء تحميل النافذة');
        }
    });
}

function doUploadContactProof(uploadUrl, targetId, drawFnStr) {
    var fileInput = document.getElementById('draw_proof_images');
    if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
        alert('يرجى اختيار صورة واحدة على الأقل');
        return;
    }
    var form = document.getElementById('contactProofDrawForm');
    var formData = new FormData(form);
    var submitBtn = $('#btn_submit_draw_proof');
    submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> جاري الرفع...');

    $.ajax({
        url: uploadUrl,
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        dataType: 'json',
        success: function (response) {
            submitBtn.prop('disabled', false).html('<i class="fa fa-upload mr-1"></i> رفع');
            if (response.success) {
                updateProofRowBadge(targetId, response.count);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'تم الحفظ',
                        text: 'تم رفع إثبات محاولة التواصل بنجاح',
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
                eval(drawFnStr);
            } else {
                alert(response.message || 'فشل رفع الصور');
            }
        },
        error: function (xhr) {
            submitBtn.prop('disabled', false).html('<i class="fa fa-upload mr-1"></i> رفع');
            var msg = 'حدث خطأ أثناء رفع الصور';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                msg = xhr.responseJSON.message;
            }
            alert(msg);
        }
    });
}

function doDeleteContactProof(deleteUrl, proofId, targetId, drawFnStr) {
    if (!confirm('هل أنت متأكد من حذف هذا الإثبات؟')) {
        return;
    }

    var token = $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').val();

    $.ajax({
        url: deleteUrl,
        type: 'POST',
        data: {
            _token: token,
            _method: 'DELETE'
        },
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                updateProofRowBadge(targetId, response.remaining_count);
                eval(drawFnStr);
            } else {
                alert(response.message || 'فشل حذف الصورة');
            }
        },
        error: function () {
            alert('حدث خطأ أثناء الحذف');
        }
    });
}

function updateProofRowBadge(targetId, count) {
    var badge = $('#proof-count-' + targetId);
    if (badge.length) {
        badge.text(count);
        var btn = $('#proof-btn-' + targetId);
        if (btn.length) {
            if (count > 0) {
                btn.removeClass('btn-info').addClass('btn-danger');
            } else {
                btn.removeClass('btn-danger').addClass('btn-info');
            }
        }
    }
}
