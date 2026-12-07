$(document).ready(function () {
    if ($('#radio_test')[0] != undefined) {
        $('#radio_test').select2();
        $('#radio_test').on('change', function () {
            if ($('#radio_test').val() != 0) {
                draw_radio($('#radio_request_id').val());
            }
        });
    }
    if ($('#result_panel')[0] != undefined) {
        $('#result_panel').on('change', function () {
            if ($('#result_panel').val() != 0) {
                $("#result_test").prop("selectedIndex", 0);
                $("#result_test").change();
                draw_labs($('#lab_request_id').val());
            }
        });
        $('#result_test').on('change', function () {
            if ($('#result_test').val() != 0) {
                // $('#result_panel').val('');
                $("#result_panel").prop("selectedIndex", 0);
                $("#result_panel").change();
                draw_labs($('#lab_request_id').val());
            }
        });
    }

    $("#ucaf_form").submit(function (e) {
        if ($('#visit_order_holder').val() != "" && $('#dx_holder').val() != "" && $('#visit_order_holder').val() != "[]" && $('#dx_holder').val() != "[]") {
            $('#ucaf_submit')[0].innerText = 'Loading...';
            $('#ucaf_submit')[0].disabled = 'true';
            $('#ucaf_submit')[0].classList.add('disabled');
            $("#ucaf_form").submit();
        } else {
            e.preventDefault();
            if ($('#dx_holder').val() == "" || $('#dx_holder').val() == "[]") {
                Swal.fire({
                    icon: "warning",
                    title: "Warning",
                    text: "Select Dx!",
                });
                return;
            }
            if ($('#visit_order_holder').val() == "" || $('#visit_order_holder').val() == "[]") {
                Swal.fire({
                    icon: "warning",
                    title: "Warning",
                    text: "Select Services !",
                });
                return;
            }

        }
    });
    $('#user_type').on('change', function () {
        var position_id = $('#user_type').val();
        if (position_id != "" && position_id != undefined) {
            if (position_id == 2) {
                $('#class_id')[0].removeAttribute('disabled');
                $('#stamp')[0].removeAttribute('disabled');
                $('#nurse_area')[0].style.display = 'none';
                $('#doctors_ids')[0].removeAttribute('required');
                $('#clinics_ids')[0].removeAttribute('required');
            } else if (position_id == 4) {
                $('#class_id')[0].setAttribute('disabled', true);
                $('#stamp')[0].setAttribute('disabled', true);
                $('#nurse_area')[0].style.display = 'block';
                $('#doctors_ids')[0].setAttribute('required', '');
                $('#clinics_ids')[0].setAttribute('required', '');
            } else {
                $('#class_id')[0].setAttribute('disabled', true);
                $('#stamp')[0].setAttribute('disabled', true);
                $('#nurse_area')[0].style.display = 'none';
                $('#doctors_ids')[0].removeAttribute('required');
                $('#clinics_ids')[0].removeAttribute('required');
            }
        }
    });
    $('#insurance_company_id').on('change', function () {
        if ($('#insurance_company_id').val() !== "") {
            $('#insurance_policy_id').empty();
            $.ajax({
                url: '/get/policies/' + $('#insurance_company_id').val(),
                type: 'get',
                dataType: 'json',
                success: function (response) {
                    console.log(response);
                    var out = '';
                    for (var i = 0; i < response.length; i++) {
                        out += '<option value="' + response[i]['id'] + '">' + response[i]['title'] + ' </option>'
                    }
                    $('#insurance_policy_id').html(out);
                    $('#insurance_policy_id').change();
                }
            });
        } else {
            $('#insurance_policy_id').empty();
        }
    });
    $('#clinic_id').on('change', function () {
        if ($('#clinic_id').val() !== "" && $('#doctor_id') != undefined) {
            $('#doctor_id').html('<option value="">-- Choose Clinic --</option>');
            $.ajax({
                url: '/get/doctors/' + $('#clinic_id').val(),
                type: 'get',
                dataType: 'json',
                success: function (response) {
                    console.log(response);
                    var out = '';
                    for (var i = 0; i < response.length; i++) {
                        out += '<option value="' + response[i]['id'] + '">' + response[i]['name_1'] + ' </option>'
                    }
                    $('#doctor_id').html(out);
                    $('#doctor_id').change();
                }
            });
        } else {
            $('#doctor_id').html('<option value="">-- Choose Clinic --</option>');
        }
    });
    // $('#doctor_id').on('change', function () {
    //     if ($('#doctor_id').val() !== "" && $('#days') != undefined) {
    //         $('#days').html('<option value="">-- Choose Doctor --</option>');
    //         $('#slot').html('<option value="">-- Choose Doctor --</option>');
    //         $.ajax({
    //             url: '/get/days/' + $('#doctor_id').val(),
    //             type: 'get',
    //             dataType: 'json',
    //             success: function (response) {
    //
    //                 var out = '';
    //                 for (var i = 0; i < response.length; i++) {
    //                     var val = response[i].split(" ")[1];
    //                     out += '<option value="' + val + '">' + response[i] + ' </option>'
    //                 }
    //                 $('#days').html(out);
    //                 $('#days').change();
    //             }
    //         });
    //     } else {
    //         $('#days').html('<option value="">-- Choose doctor --</option>');
    //     }
    // });

    // $('#days').on('change', function () {
    //     if ($('#doctor_id').val() !== undefined && $('#days') !== undefined && $('#type') !== undefined) {
    //         $('#slot').html('<option value="">-- Choose Doctor --</option>');
    //
    //         $.ajax({
    //             url: '/get/times/' + $('#doctor_id').val() + '/' + 'Doctor' + '/' + $('#days').val() + '/' + $('#type').val(),
    //             type: 'get',
    //             dataType: 'json',
    //             success: function (response) {
    //
    //                 console.log(response);
    //                 if (response.length > 0) {
    //                     var out = '';
    //                     for (var i = 0; i < response.length; i++) {
    //                         out += '<option value="' + response[i] + '">' + response[i] + ' </option>'
    //                     }
    //                     $('#slot').html(out);
    //                     $('#slot').change();
    //                 } else {
    //                     Swal.fire({
    //                         title: "Warning",
    //                         text: "No Available Slots لا يوجد مواعيد متاحة",
    //                     });
    //                     return false;
    //                 }
    //
    //             }
    //         });
    //     }
    //     else {
    //         $('#slot').html('<option value="">-- Choose doctor --</option>');
    //     }
    // });

    $('#style_id').on('change', function () {
        if ($('#style_id').val() == 2 && $('#option_id') != undefined) {
            $('#option_id').html('<option value="">-- Choose Option --</option>');
            $.ajax({
                url: '/get/option/',
                type: 'get',
                dataType: 'json',
                success: function (response) {
                    console.log(response);
                    var out = '';
                    out += '<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 "><label> Option </label></div>';
                    out += '<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 "><select name="option_id" id="option_id" class="form-control">';

                    for (var i = 0; i < response.length; i++) {
                        out += '<option value="' + response[i]['id'] + '">' + response[i]['name'] + ' </option>'
                    }
                    out += ' </select> </div>';
                    $('#option_id').html(out);
                    $('#option_id').change();
                }
            });
        } else {
            $('#option_id').html('');
        }
    });

    $('#hasNote').on('change', function () {
        if ($('#hasNote').val() == 1 && $('#note_id') != undefined) {
            $('#note_id').html('<option value="">-- Choose Note --</option>');
            $.ajax({
                url: '/get/note/',
                type: 'get',
                dataType: 'json',
                success: function (response) {
                    console.log(response);
                    var out = '';
                    out += '<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 "><label> Note </label></div>';
                    out += '<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 "><select name="note_id" id="note_id" class="form-control">';

                    for (var i = 0; i < response.length; i++) {
                        out += '<option value="' + response[i]['id'] + '">' + response[i]['name'] + ' </option>'
                    }
                    out += ' </select> </div>';
                    $('#note_id').html(out);
                    $('#note_id').change();
                }
            });
        } else {
            $('#note_id').html('');
        }
    });
    $('#style_id').on('change', function () {
        if ($('#style_id').val() == 2 && $('#option_id') != undefined) {
            $('#option_id').html('<option value="">-- Choose Option --</option>');
            $.ajax({
                url: '/get/option/',
                type: 'get',
                dataType: 'json',
                success: function (response) {
                    console.log(response);
                    var out = '';
                    out += '<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 "><label> Option </label></div>';
                    out += '<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 "><select name="option_id" id="option_id" class="form-control">';

                    for (var i = 0; i < response.length; i++) {
                        out += '<option value="' + response[i]['id'] + '">' + response[i]['name'] + ' </option>'
                    }
                    out += ' </select> </div>';
                    $('#option_id').html(out);
                    $('#option_id').change();
                }
            });
        } else {
            $('#option_id').html('');
        }
    });

    $('#hasNote').on('change', function () {
        if ($('#hasNote').val() == 1 && $('#note_id') != undefined) {
            $('#note_id').html('<option value="">-- Choose Note --</option>');
            $.ajax({
                url: '/get/note/',
                type: 'get',
                dataType: 'json',
                success: function (response) {
                    console.log(response);
                    var out = '';
                    out += '<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 "><label> Note </label></div>';
                    out += '<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 "><select name="note_id" id="note_id" class="form-control">';

                    for (var i = 0; i < response.length; i++) {
                        out += '<option value="' + response[i]['id'] + '">' + response[i]['name'] + ' </option>'
                    }
                    out += ' </select> </div>';
                    $('#note_id').html(out);
                    $('#note_id').change();
                }
            });
        } else {
            $('#note_id').html('');
        }
    });

    if ($('#service_by_title_or_code_ByTypeAndPolicy').length > 0) {


    }

    if ($('#booking_create_user_id') !== undefined) {
        $('#booking_create_user_id').select2({placeholder: 'Name, File Code, Phone, Email Or Proof No.'});

        $("#booking_create_user_id").select2({
            ajax: {
                url: '/patient_magic_search?searchTerm=' + $('#booking_create_user_id').val(),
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
            placeholder: 'Name, File Code, Phone, Email Or Proof No.'
        });
    }
    if ($('#depend_user_id') !== undefined) {
        $('#depend_user_id').select2({placeholder: 'Name, File Code, Phone, Email Or Proof No.'});

        $("#depend_user_id").select2({
            ajax: {
                url: '/patient_magic_search?searchTerm=' + $('#depend_user_id').val(),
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
        });
    }
    if ($('#patient_id')[0] !== undefined && $('#bp_1')[0] !== undefined) {
        $('#service').select2();
        $('#service_code').select2();
        $('#service_type').select2();
        $('#visit_order_DT').DataTable({
            responsive: true,
            "bLengthChange": false,
            "bFilter": false
        });
        $("#dx_full").on('change', function () {
            dx_add('dx_full', 1);
        });
        $("#dx_full").select2({
            ajax: {
                url: '/dx/full' + $('#dx_full').val(),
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
        });


        $("#dx_fast").on('change', function () {
            dx_add('dx_fast', 0);
        });
        $("#dx_fast").select2({
            ajax: {
                url: '/dx/fast' + $('#dx_fast').val(),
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
        });
        var service_type = $('#service_type').val() != "" ? $('#service_type').val() : 0;

        $("#service").select2({
            ajax: {
                url: '/service/by/title_or_code',
                type: "get",
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        searchTerm: params.term, type_id: $('#service_type').val(), policy_id: $('#policy_id').val()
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
        });


    }
});

function custody_logs_show(data) {
    if (data.length > 0) {
        var out = '';
        for (var i = 0; i < data.length; i++) {
            out += '<tr><td>' + (i + 1) + '</td><td>' + new Date(data[i]['created_at']).toDateString() + ' ' + new Date(data[i]['created_at']).toLocaleTimeString() + '</td><td>' + data[i]['stock'] + '</td><td>' + data[i]['create_by']['name_1'] + '</td></tr>'
        }
        $('#custoy_logs_tbody').html(out);
        $('#custody_log').modal('show');
    } else {
        Swal.fire({
            title: "info",
            icon: "info",
            text: "لا يوجد بيانات متاحة No Data",
        });
        return false;
    }
}

function new_attach_field() {
    var current_count = $('#attach_count');


    var section_options = '';
    for (var x = 0; x < AttachSections.length; x++) {
        section_options += '<option value="' + AttachSections[x] + '">' + AttachSections[x] + '</option>'
    }
    var new_count = parseInt(current_count.val()) + 1;
    var element = document.createElement("div");
    element.classList.add('form-group');
    element.classList.add('row');
    var html = '<div class="col-md-3 col-sm-3 col-xs-12"><select class="form-control " name="attach_section_' + new_count + '" id="attach_section"><option value="">-- Choose اختر--</option>' + section_options + '</select></div><div class="col-md-5 col-sm-5 col-xs-12"><input type="text" placeholder="Title العنوان" class="form-control" name="attach_title_' + new_count + '" id="attach_title"></div><div class="col-md-4 col-sm-4 col-xs-12"><input type="file" class="form-control " name="attach_file_' + new_count + '" id="attach_file"></div>';
    element.innerHTML = html;
    document.getElementById('attach_container').appendChild(element);
    current_count.val(parseInt(current_count.val()) + 1);
}

function insertParam(key, value) {
    key = encodeURIComponent(key);
    value = encodeURIComponent(value);

    // kvp looks like ['key1=value1', 'key2=value2', ...]
    var kvp = document.location.search.substr(1).split('&');
    var i = 0;

    for (; i < kvp.length; i++) {
        if (kvp[i].startsWith(key + '=')) {
            var pair = kvp[i].split('=');
            pair[1] = value;
            kvp[i] = pair.join('=');
            break;
        }
    }

    if (i >= kvp.length) {
        kvp[kvp.length] = [key, value].join('=');
    }

    // can return this or...
    var params = kvp.join('&');

    // reload page with new params
    document.location.search = params;
}

function slots_actions_assign_patient_modal(response) {
    if (slots_actions_verify_no_show(response['status']) == true) {
        $('#booking_create_day').val(response['day']);
        $('#booking_create_slot').val(response['slot']);
        // $('#booking_create_btn').click();
        $('#booking_create').modal('show');
        return false;
    }
}

var PROOF_TYPES = {1: 'Iqama', 2: 'Passport', 3: 'NationalID'};
var GENDER = {0: 'Male ذكر', 1: 'Female انثى'};

function draw_patient_card(response) {
    slots_actions_verify_no_show(response['status']);
    $('#booking_patient_card_tagging').text(response['tagging']);
    $('#booking_patient_card_phone').text(response['user']['phone']);
    $('#booking_patient_card_gender').text(GENDER[response['user']['gender']]);
    $('#booking_patient_card_date').text(response['day']);
    $('#booking_patient_card_slot').text(response['slot']);
    $('#booking_patient_card_proofType').text((response['user']['proof_type'] != null) ? PROOF_TYPES[response['user']['proof_type']] : '-');
    $('#booking_patient_card_proofNo').text(response['user']['proof_no']);
    $('#booking_patient_card_clinic').text(response['clinic']['title']);
    $('#booking_patient_card_doctor').text(response['doctor']['name_1'] + ' ' + response['doctor']['name_2']);
    $('#booking_patient_card_bookedBy').text(response['creator']['name_1']);
    $('#booking_patient_card_datetime').text(new Date(response['created_at']).toDateString());
    if (response['statuses'].length > 0) {
        var out = '';
        for (var i = 0; i < response['statuses'].length; i++) {
            var BOOKING_STATUSES = {0: 'Booked', 1: 'Confirmed', 2: 'Canceled', 3: 'Rescheduled'};
            out += '<tr><td>' + (i + 1) + '</td><td>' + BOOKING_STATUSES[response['statuses'][i]['status']] + '</td><td>' + response['statuses'][i]['note'] + '</td><td>' + new Date(response['statuses'][i]['created_at']).toDateString() + ' ' + new Date(response['statuses'][i]['created_at']).toLocaleTimeString() + '</td></tr>'
        }
        $('#booking_log_tbody').html(out);
    }
    if (response['notes'].length > 0) {
        var out = '';
        for (var i = 0; i < response['notes'].length; i++) {
            out += '<tr><td>' + (i + 1) + '</td><td>' + response['notes'][i]['note'] + '</td><td>' + new Date(response['notes'][i]['created_at']).toDateString() + ' ' + new Date(response['notes'][i]['created_at']).toLocaleTimeString() + '</td></tr>'
        }
        $('#booking_notes_tbody').html(out);
    }
}

function slots_actions_show_all() {
    $('#booking_actions_bill_btn').show();
    $('#booking_actions_confirm_btn').show();
    $('#cancel_reason')[0].innerText = '';
    $('#cancel_reason')[0].removeAttribute('readonly');
    $('#cancel_btn')[0].removeAttribute('disabled');
    $('#booking_reschedule_tab')[0].style.display = 'block';
    $('#booking_cancel_tab')[0].style.display = 'block';
}

function slots_actions_hide_all() {

    $('#booking_cancel_tab').hide();
    $('#booking_actions_bill_btn').hide();
    $('#booking_actions_confirm_btn').hide();
    $('#booking_reschedule_tab').hide();

}

function booking_billed_paid() {
    var form_data = new FormData();
    form_data.append('booking_id', $('#booking_billed_id').val());
    form_data.append('attach_title', $('#attach_title').val());
    form_data.append('patient_id', $('#patient_id').val());
    form_data.append('attach_file', $('#attach_file').prop('files')[0]);
    form_data.append('_token', $('input[name="_token"]').val());

    //-----------------------------------------------
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('input[name="_token"]').val()
        }
    });
    $.ajax({
        url: "/attach/upload",
        method: "POST",
        data: form_data,
        dataType: 'JSON',
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {

            if (data === "extension_error") {
                loading_off();
                Swal.fire({
                    title: "Warning",
                    text: "File Extension is Invalid!",
                });
                return false;
            }
        }
    });
}

function booking_billed_process() {
    var form_data = new FormData();
    $("form#booking_billed_process_form :input").each(function () {
        var input = $(this);
        if (input[0].type == 'radio') {
            form_data.append(input[0].name, $('input[name="' + input[0].name + '"]:checked').val());
        } else {
            form_data.append(input[0].name, input.val());
        }
    });

    //-----------------------------------------------
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('input[name="_token"]').val()
        }
    });
    $.ajax({
        url: "/booking/booking_billed_paid",
        method: "POST",
        data: form_data,
        dataType: 'JSON',
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
            if (data === "error") {
                Swal.fire({
                    title: "error",
                    icon: "error",
                    text: "خطأ عام General Error",
                });
                return false;
            }
            $('#booking_billed').modal('hide');
            patient_visits_finance(data);
        }
    });
}

function booking_bill_action(data) {
    //get consult fees according
    $('#booking_billed_id').val(data['id']);
    if (data['booking_category_id'] > 1) {
        $('#booking_billed_mode_insurance').hide();
    }
    $('#booking_billed_policy_id').val(data['user']['insurance_policy_id']);
    var pay_mode = $('input[name="booking_billed_payment_mode"]:checked').val();
    if (data['user']['insurance_company_id'] == 1) {
        $('#booking_billed_mode_0')[0].setAttribute('disabled', 'disabled');
    }
    // $.ajax({
    //     url: '/get_consult_fees/' +(pay_mode=='0'?data['user']['insurance_policy_id']:1)+'/'+data['doctor']['class_id'],
    //     type: 'get',
    //     dataType: 'json',
    //     success: function (response) {
    //         if (response != null) {
    //             var required_cost=parseFloat(response['service']['price']);
    //             if(pay_mode==0){
    //                 required_cost=(required_cost*response['policy']['co_payment'])/100;
    //             }
    //
    //             $('#booking_billed_service_title').val(response['service']['title']);
    //             $('#booking_billed_requested_fees').val(required_cost);
    //             $('#booking_billed_service_id').val(response['service']['id']);
    //         } else {
    //             Swal.fire({
    //                 title: "error",
    //                 icon: "error",
    //                 text: "لا يمكن اتمام العملية",
    //             });
    //             return false;
    //         }
    //
    //     },
    //     error: function (xhr, ajaxOptions, thrownError) {
    //         Swal.fire({
    //             title: "error",
    //             icon: "error",
    //             text: "خطأ عام",
    //         });
    //         return false;
    //     }
    // });
    $('#booking_billed').modal('show');
    if (data['booking_category_id'] > 1) {
        booking_billed_process();
    }
}

function slots_actions_initial(response) {
    data = response;
    $('#start_visit_temp')[0].setAttribute('href', '/visits/create/' + response['id']);
    $('#start_vitals_temp')[0].setAttribute('href', '/visits/init/vitals/' + response['id']);
    if (response['status'] < 1) {
        $('#booking_actions_confirm_btn')[0].removeAttribute('disabled');
        $('#booking_actions_confirm_btn')[0].setAttribute('onclick', 'confirm_action(this, "Are You sure about this Action..","/booking/status/change?booking_id=' + response['id'] + '&status=1' + '")');
    } else if (response['status'] >= 1 && response['status'] < 3) {
        if ($('#booking_actions_bill_btn')[0] != undefined) {
            $('#booking_actions_bill_btn')[0].removeAttribute('disabled');
            $('#booking_actions_bill_btn')[0].setAttribute('onclick', 'booking_bill_action( ' + JSON.stringify(response) + ')');
        }
    } else {
        $('#booking_actions_confirm_btn')[0].setAttribute('disabled', '');
        if ($('#booking_actions_bill_btn')[0] != undefined) {
            $('#booking_actions_bill_btn')[0].setAttribute('disabled', '');
        }
    }
    var booking_id_inputs = document.getElementsByName('booking_id');
    for (var i = 0; i < booking_id_inputs.length; i++) {
        booking_id_inputs[i].value = response['id'];
    }
    //TODO Prepare reschedule Form
    $("#days").datepicker({
        format: 'yyyy-mm-dd',
        time: false,
        date: true,
        todayHighlight: true,
        beforeShowDay: function (date) {
            var sdate = moment(date).format('YYYY-MM-DD');
            if ($.inArray(sdate, json_days_only_days) !== -1) {
                return {
                    enabled: true
                }
            } else {
                return {
                    enabled: false
                }
            }
        }
    });
    $('#days').on('change', function () {
        var day = $('#days').val();
        if (day == undefined || day == "") {
            Swal.fire({
                title: "error",
                title: "error",
                text: "No Available Slots لا يوجد مواعيد متاحة",
            });
            return false;
        }
        var out = '';
        var slots = json_days[day];
        for (var i = 0; i < slots.length; i++) {
            out += '<option value="' + slots[i]['slot'] + '">' + slots[i]['slot'] + '</option>'
        }
        $('#slot').html(out);

    });
}

function slots_actions_verify_no_show(status) {
    if (status == 2) {
        //No Show
        Swal.fire({
            icon: "error",
            title: "error",
            text: "موعد غير صالح Not Valid Appointment",
        });
        return false;
    }
    return true;
}

function slots_actions(response) {
    //TODO Draw Patient Card
    draw_patient_card(response);
    slots_actions_initial(response);
    //TODO switch by status
    var log_status = response['statuses'][0];
    var status = response['status'];

    switch (status) {
        case 1: {
            //Confirmed
            $('#booking_reschedule_tab')[0].style.display = 'block';
            break;
        }
        case 2: {
            //No Show
            Swal.fire({
                icon: "error",
                title: "error",
                text: "موعد غير صالح Not Valid Appointment",
            });
            return false;
            break;
        }
        case 3: {
            //Billed/Attended

            break;
        }
        case 4: {
            //Blocked
            slots_actions_hide_all();
            break;
        }
        case 6: {
            //Booked
            slots_actions_hide_all();
            break;
        }

        default: {
            slots_actions_show_all();
            break;
        }
    }


    $('#patient_id').val(response['user_id']);
    $('#type').val(response['type']);
    $('#type').change();
    $('#booking_actions_clinic_id').val(response['clinic_id']);
    $('#booking_actions_clinic_id').change();
    $('#booking_actions_doctor_id').val(response['entity_id']);
    $('#booking_actions_doctor_id').change();
    $('#booking_actions_title')[0].innerText = response['user']['name_1'] + '[' + response['user']['file_code'] + ' ]';
    // $('#booking_actions_btn').click();
    $('#booking_actions').modal('show');
}

function show_visits_patient(patient_id) {
    $('#patient_id').val(patient_id);

    var sick_leave = [];
    sick_leave['en'] = 'Sick Leave';
    sick_leave['ar'] = 'اجازة مرضية';
    var rx = [];
    rx['en'] = 'Rx';
    rx['ar'] = 'الروشتة';
    $.ajax({
        url: '/patient_visits/' + patient_id,
        type: 'get',
        dataType: 'json',
        success: function (response) {
            console.log(response);
            if (response.length > 0) {
                var out = '';
                for (var i = 0; i < response.length; i++) {
                    out += '<tr><td>' + (parseInt(i) + 1) + '</td><td>' + response[i]['created_at'] + '</td><td>' + response[i]['doctor'] + '</td><td>' + response[i]['nurse'] + '</td><td>' + response[i]['code'] + '</td><td> ' + response[i]['ucaf'] + response[i]['forms'] + response[i]['rx'] + response[i]['lab'] + response[i]['radio'] + response[i]['instructions'] + response[i]['finance'] + ' </td></tr>';
                }
                $('#patient_visits_tbody').html(out);
            } else {
                Swal.fire({
                    title: "Warning",
                    text: "No Available Slots لا يوجد مواعيد متاحة",
                });
                return false;
            }

        }
    });
    // $('#patient_visits_btn').click();
    $('#patient_visits').modal('toggle');
}

$('#hasNoteNo').on('change', function () {
    if ($('#hasNoteNo').val() == 0 && $('#note_id') != undefined) {
        $('#note_id').html('');

    }
});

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

function patient_visits_calc_requests(visit_id) {
    if ($('#amount').length > 0) {
        var amount = 0;
        var discount_amount = 0;
        var amount_net = 0;
        var co_payment_amount = 0;
        var vat_patient = 0;
        var patient_net = 0;
        var vat_ins = 0;
        var net_due_amount = 0;
        var checked_inputs = $('input:checkbox:checked');
        var checked_inputs_ids = [];

        reset_copay();
        
        if (checked_inputs.length > 0) {

            $.each(checked_inputs, function (index, input) {
                checked_inputs_ids.push(input.id);
            });
            console.log(checked_inputs_ids);
            $('#patient_visits_finance_selected_requests').val(JSON.stringify(checked_inputs_ids));
            // recalc_copay(visit_id,$('#patient_visits_finance_selected_requests').val());


            $.ajax({
                method: "GET",
                url: '/recalc_copay/' + visit_id + '/' + JSON.stringify(checked_inputs_ids)
            }).done(function (data) {
                data = JSON.parse(data);
                console.log(data);
                for (var i = 0; i < data.length; i++) {
                    $('#co_payment_amount_' + data[i]['id'] + '')[0].innerText = parseFloat(data[i]['co_payment_amount']).toFixed(2);
                    $('#vat_patient_' + data[i]['id'] + '')[0].innerText = parseFloat(data[i]['vat_patient']).toFixed(2);
                    $('#patient_net_' + data[i]['id'] + '')[0].innerText = parseFloat(data[i]['patient_net']).toFixed(2);
                    $('#net_due_amount_' + data[i]['id'] + '')[0].innerText = parseFloat(data[i]['net_due_amount']).toFixed(2);
                }


            }).then(function () {

                $.each(checked_inputs_ids, function (index, id) {

                    amount += parseFloat($('#amount_' + id + '')[0].innerText);
                    discount_amount += parseFloat($('#discount_amount_' + id + '')[0].innerText);
                    amount_net += parseFloat($('#amount_net_' + id + '')[0].innerText);
                    console.log($('#co_payment_amount_' + id + '')[0].innerText);
                    co_payment_amount += parseFloat($('#co_payment_amount_' + id + '')[0].innerText);
                    vat_patient += parseFloat($('#vat_patient_' + id + '')[0].innerText);
                    patient_net += parseFloat($('#patient_net_' + id + '')[0].innerText);
                    vat_ins += parseFloat($('#vat_ins_' + id + '')[0].innerText);
                    net_due_amount += parseFloat($('#net_due_amount_' + id + '')[0].innerText);
                });
                $('#amount')[0].innerText = amount.toFixed(2);
                $('#discount_amount')[0].innerText = discount_amount.toFixed(2);
                $('#amount_net')[0].innerText = amount_net.toFixed(2);
                //----------------------
                $('#vat_amount')[0].innerText = (vat_patient + vat_ins).toFixed(2);
                $('#co_payment_amount_plus_vat_patient')[0].innerText = (co_payment_amount + vat_patient).toFixed(2);
                $('#patient_payment')[0].innerText = (co_payment_amount + vat_patient).toFixed(2);
                //----------------------
                $('#co_payment_amount')[0].innerText = co_payment_amount.toFixed(2);
                $('#vat_patient')[0].innerText = vat_patient.toFixed(2);
                $('#vat_ins')[0].innerText = vat_ins.toFixed(2);
                $('#due_amount')[0].innerText = (co_payment_amount + vat_patient).toFixed(2);
            });
        }
    }
    loading_off();
}

function recalc_copay(visit_id, selected) {
    loading_on();

}

function reset_copay() {
    $('#current_copay_max').val($('#initial_copay_max').val());
    var UNchecked_inputs = $( 'input[name="v_requests[]"]:not(:checked)' );
    if (UNchecked_inputs.length > 0) {
        $.each(UNchecked_inputs, function (index, input) {
            id = input.id;
            console.log(id);
            // $('#co_payment_amount_' + id)[0].innerText = parseFloat($('#input_co_payment_amount_' + id).val()).toFixed(2);
            // $('#vat_patient_' + id)[0].innerText = parseFloat($('#input_vat_patient_' + id).val()).toFixed(2);
            // $('#patient_net_' + id)[0].innerText = (parseFloat($('#input_co_payment_amount_' + id).val()) + parseFloat($('#input_vat_patient_' + id).val())).toFixed(2);
        });
    }
    $('#amount')[0].innerText = 0;
    $('#discount_amount')[0].innerText = 0;
    $('#amount_net')[0].innerText = 0;
    //----------------------
    $('#vat_amount')[0].innerText = 0;
    $('#co_payment_amount_plus_vat_patient')[0].innerText = 0;
    $('#patient_payment')[0].innerText = 0;
    //----------------------
    $('#co_payment_amount')[0].innerText = 0;
    $('#vat_patient')[0].innerText = 0;
    $('#vat_ins')[0].innerText = 0;
    $('#due_amount')[0].innerText = 0;
}

function recalc_copay_backup(v_request_id) {
    var vat_div_on_100 = parseFloat($('#input_vat_' + v_request_id).val()) / 100;
    var copay_max = parseFloat($('#current_copay_max').val()).toFixed(2);

    console.log('welcome', $('#current_copay_max').val());

    var old_copay = parseFloat($('#input_co_payment_amount_' + v_request_id).val()).toFixed(2);

    var old_vat_patient = parseFloat($('#input_vat_patient_' + v_request_id).val()).toFixed(2);

    var old_patient_net = parseFloat($('#input_patient_net_' + v_request_id).val()).toFixed(2);
    var new_max_copay = 0;
    var new_copay = 0;
    var new_vat_patient = 0;
    var new_patient_net = 0;
    if (parseFloat(copay_max) >= parseFloat(old_copay)) {

        new_copay = 0;
        new_vat_patient = 0;
        new_patient_net = 0;
        /////////////////////////////////////
        new_max_copay = parseFloat(copay_max - old_copay).toFixed(2);
        console.log(1);


    }
    else if (parseFloat(copay_max) < parseFloat(old_copay) && parseFloat(copay_max) > 0) {
        new_copay = old_copay - copay_max;
        new_vat_patient = old_copay * vat_div_on_100;
        new_patient_net = new_copay + new_vat_patient;
        /////////////////////////////////////
        new_max_copay = 0;
        console.log(2);


    }
    // else {
    //     $('#current_copay_max').val(0);
    //     copay_max=0;
    //     $('#co_payment_amount_' + id + '')[0].innerText = parseFloat(old_copay - copay_max).toFixed(2) + '';
    //     $('#vat_patient_' + id + '')[0].innerText = parseFloat(parseFloat($('#co_payment_amount_' + id + '')[0].innerText) * vat_div_on_100).toFixed(2) + '';
    //     $('#patient_net_' + id + '')[0].innerText = (parseFloat($('#vat_patient_' + id + '')[0].innerText)+parseFloat($('#co_payment_amount_' + id + '')[0].innerText)).toFixed(2);
    //     console.log(3);
    //
    // }


    //todo assign new values in inputs and TDs
    $('#current_copay_max').val(new_max_copay);
    $('#co_payment_amount_' + v_request_id + '')[0].innerText = new_copay;
    $('#vat_patient_' + v_request_id + '')[0].innerText = new_vat_patient;
    $('#patient_net_' + v_request_id + '')[0].innerText = new_patient_net;


    delete copay_max;
    delete old_copay;
    delete old_vat_patient;
    delete old_patient_net;
}

function finance_wizard_delete_invoice(invoice_id) {
    Swal.fire({
        title: " Confirm",
        text: 'Confirm Cancel',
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
            method: "GET",
            url: '/patients/finance/wizard/delete/invoice/' + invoice_id
        }).done(function (data) {
            data = JSON.parse(data);
            if (data == 1) {

                Swal.fire({
                    title: "Success",
                    text: "Data has been Saved تم الاجراء بنجاح",
                    icon: "success",
                    buttons: true
                });
                $('#patient_visits_finance').modal('hide');
                patient_visits_finance($('#visit_id').val());
                loading_off();
            } else {
                Swal.fire({
                    title: "error",
                    text: "OPERATION FAILED خطأ عــــام",
                    icon: "error",
                    buttons: true
                });
                return;
            }

        })
    }
})
    ;
}

function visit_finance_wizard_unpaid(v_request_id) {
    Swal.fire({
        title: " Confirm",
        text: 'Confirm unpaid تأكيد الغاء الدفع',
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
            method: "GET",
            url: '/patients/unpaid/' + v_request_id
        }).done(function (data) {
            data = JSON.parse(data);
            if (data == 1) {
                $('#patient_visits_finance').modal('hide');
                patient_visits_finance($('#visit_id').val());
                loading_off();
                Swal.fire({
                    title: "Success",
                    text: "Data has been Saved تم الاجراء بنجاح",
                    icon: "success",
                    buttons: true
                });

            } else {
                Swal.fire({
                    title: "error",
                    text: "OPERATION FAILED خطأ عــــام",
                    icon: "error",
                    buttons: true
                });
                return;
            }

        })
    }
})
    ;
}

function visit_finance_wizard_select_service() {

    loading_on();
    var form_data = new FormData();
    form_data.append('visit_id', $('#visit_id').val());
    form_data.append('policy_id', $('#patient_visits_finance_policy_id').val());
    form_data.append('service_id', $('#service_by_title_or_code_ByTypeAndPolicy').val());
    form_data.append('_token', $('input[name="_token"]').val());

    //-----------------------------------------------
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('input[name="_token"]').val()
        }
    });
    $.ajax({
        url: "/patients/finance/wizard/new/service",
        method: "POST",
        data: form_data,
        dataType: 'JSON',
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
            if (data == 0) {
                Swal.fire({
                    title: 'error',
                    icon: 'error',
                    text: 'Something went wrong'
                });
                return false;
            }
            $('#patient_visits_finance').modal('hide');
            patient_visits_finance($('#visit_id').val());
            loading_off();
            Swal.fire({
                title: "Success",
                text: "Data has been Saved تم الاجراء بنجاح",
                icon: "success",
                buttons: true
            });
        }
    });

}

function patient_visits_finance_pay_create_invoice() {
    var checked_inputs = $('input:checkbox:checked');
    if (checked_inputs.length < 1) {
        Swal.fire({
            title: 'error',
            icon: 'error',
            text: 'No Selected Services'
        });
        return false;
    }
    loading_on();
    var form_data = new FormData();
    //todo adding all custom data of requests
    var selected = JSON.parse($('#patient_visits_finance_selected_requests').val());
    $.each(selected, function (index, id) {
        form_data.append('co_payment_amount_' + id, $('#co_payment_amount_' + id + '')[0].innerText);
        form_data.append('vat_patient_' + id, $('#vat_patient_' + id + '')[0].innerText);
        form_data.append('patient_net_' + id, $('#patient_net_' + id + '')[0].innerText);
        form_data.append('net_due_amount_' + id, $('#net_due_amount_' + id + '')[0].innerText);
    });
    form_data.append('requests', $('#patient_visits_finance_selected_requests').val());

    form_data.append('visit_id', $('#visit_id').val());
    form_data.append('_token', $('input[name="_token"]').val());

    //-----------------------------------------------
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('input[name="_token"]').val()
        }
    });
    $.ajax({
        url: "/patients/finance/wizard/pay_create_invoice",
        method: "POST",
        data: form_data,
        dataType: 'JSON',
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
            if (data == 0) {
                Swal.fire({
                    title: 'error',
                    icon: 'error',
                    text: 'No Selected Services'
                });
                return false;
            }
            $('#patient_visits_finance').modal('hide');
            patient_visits_finance($('#visit_id').val());
            $('#tab_Invoices')[0].click();
            loading_off();
            Swal.fire({
                title: "Success",
                text: "Data has been Saved تم الاجراء بنجاح",
                icon: "success",
                buttons: true
            });
            location.reload();
        }
    });

}

function patient_visits_finance(visit_id) {
    $('#visit_id').val(visit_id);
   
    $.ajax({
        url: '/patients/finance/wizard/data/' + visit_id,
        type: 'get',
        dataType: 'json',
        success: function (response) {

            // if (response.length > 0) {
            // response=JSON.parse(response);
            $('#visit_id').val(visit_id);
            // console.log(response['visit_finance_requests']);
            $('#visit_finance_requests').html('<h3>No Data</h3>');
            $('#visit_finance_invoices').html('<h3>No Data</h3>');
            if (response['visit_finance_invoices'] != null) {
                $('#visit_finance_invoices').html(response['visit_finance_invoices']);
            }
            if (response['visit_finance_requests'] != null) {
                $('#visit_finance_requests').html(response['visit_finance_requests']);
                patient_visits_calc_requests(visit_id);
            }

            // }
        }
    });


    $('#patient_visits_finance').modal('show');
}

function upload_trait(visi_id) {

    if ($('#attach_section').val() !== "" && $('#attach_file').prop('files')[0] !== undefined) {
        loading_on();
        var form_data = new FormData();
        form_data.append('attach_section', $('#attach_section').val());
        form_data.append('attach_title', $('#attach_title').val());
        form_data.append('patient_id', $('#patient_id').val());
        form_data.append('attach_file', $('#attach_file').prop('files')[0]);
        form_data.append('_token', $('input[name="_token"]').val());

        //-----------------------------------------------
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('input[name="_token"]').val()
            }
        });
        $.ajax({
            url: "/attach/upload",
            method: "POST",
            data: form_data,
            dataType: 'JSON',
            contentType: false,
            cache: false,
            processData: false,
            success: function (data) {

                if (data === "extension_error") {
                    loading_off();
                    Swal.fire({
                        title: "Warning",
                        text: "File Extension is Invalid!",
                    });
                    return false;
                } else if (data === 'exist_error') {
                    loading_off();
                    Swal.fire({
                        title: "Warning",
                        text: "please choose file first!",
                    });
                    return false;
                } else {
                    var AttachDT = $('#AttachDT').DataTable();
                    var file = data["file"];
                    var ext = file.split('.')[1];
                    var preview = '<img  src="/attachments/' + data["file"] + '" width="100" height="100">';
                    if (ext === 'png' || ext === 'jpg' || ext === 'jpeg') {
                        preview = '<img  src="/attachments/' + data["file"] + '" width="100" height="100">';
                    } else if (ext === 'docx' || ext === 'doc') {
                        preview = '<a href="/attachments/' + data["file"] + '" target="_blank"> <i class="far fa-file-word icon_word" ></i></a>';
                    } else if (ext === 'pdf') {
                        preview = '<a href="/attachments/' + data["file"] + '" target="_blank"> <i class="far fa-file-pdf icon_pdf" ></i></a>';
                    } else if (ext === 'mp4') {
                        preview = '<a href="/attachments/' + data["file"] + '" target="_blank"> <i class="far fa-file-video icon_mp4" ></i></a>';
                    }
                    var rowNode = AttachDT.row.add([
                        data['section'],
                        data['title'],
                        change_date_to_dmy(data['attach_date']),
                        preview,
                        '<a title="Delete File" class="btn btn-danger" onclick="attach_delete(this,' + data['id'] + ')" >Delete</a>'
                    ]).draw(false).node();
                    if ($('#Attach_even')[0] != undefined) {
                        $('#Attach_even')[0].remove();
                    }
                    $("#attach_section").val($('#attach_section option[value="General"]').val());
                    $('#attach_title').val(null);
                    $('#attach_file').val(null);
                    $('#loading_area')[0].style.display = 'none';
                    Swal.fire({
                        title: "Success",
                        text: "File has Been Uploaded",
                        icon: "success",
                        buttons: true
                    });
                }
            }
        });
    } else {
        Swal.fire({
            title: "Warning",
            text: "Please Select Section And File!",
        });
        return;
    }
}

function patient_attach_delete(obj, id) {

    if (id != undefined && id != null) {
        Swal.fire({
            title: " Confirm",
            text: 'Confirm Delete',
            icon: "warning",
            showCancelButton: true,
            showConfirmButton: true,
            confirmButtonText: 'Confirm',
            cancelButtonText: 'Cancel',
        }).then((result) => {
            if(result.isConfirmed
    )
        {
            $.ajax({
                method: "GET",
                url: '/patients/attach/delete/' + id
            }).done(function (data) {
                data = JSON.parse(data);
                if (data == 1) {
                    var tr = obj.parentElement.parentElement;
                    tr.remove();

                    Swal.fire({
                        title: "Success",
                        text: "Data has been Saved تم الاجراء بنجاح",
                        icon: "success",
                        buttons: true
                    });
                    return;
                } else {
                    Swal.fire({
                        title: "error",
                        text: "OPERATION FAILED خطأ عــــام",
                        icon: "error",
                        buttons: true
                    });
                    return;
                }

            })
        }
    })
        ;

    } else {

        Swal.fire({
            title: "error",
            text: "Something went wrong خطأ عــــام",
            icon: "error",
            buttons: true
        });
        return;
    }
}

function select_change(parent_input, child_input, url) {
    if ($(parent_input).val() !== "") {
        $(child_input).empty();
        $.ajax({
            url: url + $(parent_input).val(),
            type: 'get',
            dataType: 'json',
            success: function (response) {
                console.log(response);
                var out = '';
                for (var i = 0; i < response.length; i++) {
                    out += '<option value="' + response[i]['id'] + '">' + response[i]['name_{{app()->getLocale()}}'] + ' </option>'
                }
                $(child_input).html(out);
                $(child_input).change();
            }
        });
    } else {
        $(child_input).empty();
    }
}




function edit_ucaf_switch_doctors() {
    var recent_service = $('#recent_consult_service').val();
    if (recent_service !== "" && recent_service !== undefined) {
        visit_order_delete(recent_service);
    }
    var policy_id = $('#policy_id').val();
    var doctor_id = $('#doctor_id').val();
    if (policy_id !== '' && policy_id !== undefined && doctor_id !== '' && doctor_id !== undefined) {
        $.ajax({
            url: '/ucaf/switch/doctors?policy_id=' + policy_id + '&doctor_id=' + doctor_id,
            type: 'get',
            dataType: 'json',
            async: false,
            success: function (response) {
                if (response !== null) {
                    visit_order_add(response);
                    $('#recent_consult_service').val(response);
                }
            }
        });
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

function patient_file_code_generate() {

    if ($('#name_1').val() != "" && $('#name_4').val() != "" && $('#new_id').val() != "") {
        $('#file_code').val(($('#name_4').val().substring(0, 2) + $('#name_1').val().substring(0, 2) + $('#new_id').val()).toUpperCase());
    }
}


function setAgeAccordingBDate() {
    if (document.getElementById('dob').value !== "") {
        var dob = document.getElementById('dob').value.replace('-', '').replace('-', '');
        var year = Number(dob.substr(0, 4));
        var month = Number(dob.substr(4, 2)) - 1;
        var day = Number(dob.substr(6, 2));
        var today = new Date();
        var age = today.getFullYear() - year;
        if (today.getMonth() < month || (today.getMonth() == month && today.getDate() < day)) {
            // age--;
        }

        $('#age').val(age);
    }

}

function setdateofbirth() {
    obj = $("#national_id");
    var nationalID = obj.val();
    if (nationalID.length == 14) {
        //--------Check first digit ---------------
        if (nationalID[0] == 2 || nationalID[0] == 3) {
            if (obj.val()[0] == 3) {
                var year = "20" + obj.val()[1] + "" + obj.val()[2];
                //--------------------
                if (validateDayMonth(obj.val()[5] + "" + obj.val()[6], obj.val()[3] + "" + obj.val()[4], year) == true) {
                    validNID(year);
                } else {
                    invalidNID();
                }
                //--------------------
            } else if (obj.val()[0] == 2) {
                var year = "19" + obj.val()[1] + "" + obj.val()[2];
                if (validateDayMonth(obj.val()[5] + "" + obj.val()[6], obj.val()[3] + "" + obj.val()[4], year) == true) {
                    validNID(year);
                } else {
                    invalidNID();
                }
            }
        } else {
            invalidNID();
        }
    } else {
        invalidNID();
    }
}


function validateDayMonth(day, month, year) {
    var months = ["01", "02", "03", "04", "05", "06", "07", "08", "09", "10", "11", "12"];
    var days = ["01", "02", "03", "04", "05", "06", "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18", "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"];
    if (months.indexOf(month) != -1 && days.indexOf(day) != -1) {
        if ((month == '02' && day == '29' && leapYear(year) == false) || (month == '02' && day == '30') || (month == '02' && day == '31') || (month == '04' && day == '31') || (month == '06' && day == '31') || (month == '09' && day == '31') || (month == '11' && day == '31')) {
            return false;
        } else {
            var GivenDate = year + '-' + month + '-' + day;
            var CurrentDate = new Date();
            GivenDate = new Date(GivenDate);
            if (GivenDate > CurrentDate) {
                return false;
            } else {
                return true;
            }
        }
    } else {
        return false;
    }

}

function leapYear(year) {
    return ((year % 4 == 0) && (year % 100 != 0)) || (year % 400 == 0);
}

function SetDayMonth() {
    obj = $("#national_id");
    var month = obj.val()[3] + "" + obj.val()[4];
    var day = obj.val()[5] + "" + obj.val()[6];
    var date = day + "/" + month + "/" + year;
    $("#b_date").val(date);
    var d = new Date();
    var thisYear = d.getFullYear();
    var age = thisYear - year;
    $("#age").val(age);
}


function invalidNID() {
    $("#national_id")[0].classList.add('invalid');
    $("#national_id")[0].classList.remove('valid');
    $("#b_date").val(null);
    $("#age").val(null);
}

function validNID(year) {
    obj = $("#national_id");
    var month = obj.val()[3] + "" + obj.val()[4];
    var day = obj.val()[5] + "" + obj.val()[6];
    var date = day + "/" + month + "/" + year;
    $("#b_date").val(date);
    var d = new Date();
    var thisYear = d.getFullYear();
    var age = thisYear - year;
    $("#age").val(age);
    $("#national_id")[0].classList.add('valid');
    $("#national_id")[0].classList.remove('invalid');
}

function insurance_approval_reject(url) {
    Swal.fire({
        title: "Reject Request",
        text: "Write Rejection Reason:",
        input: 'text',
        showCancelButton: true,
        confirmButtonColor: 'green'
    }).then((result) => {
        if(result.value
)
    {
        window.location.href = url + '?reject_reason=' + result.value;
    }
})
    ;
}

function fetchdata() {
    $.ajax({
        url: '/wait_list/get',
        type: 'get',
        success: function (response) {
            data = JSON.parse(response);
            console.log(data);
            var notis = '';
            var counter = 0;
            if (data.length > 0) {
                for (var msg_x = 0; msg_x < data.length; msg_x++) {
                    counter++;
                    notis += '<a href="' + data[msg_x]['url'] + '">'
                        + '<div class="btn-sm btn-danger btn-circle"><i class="fa fa-link"></i></div>'
                        + '<div class="mail-contnet">'
                        + '<strong class="text-info">' + data[msg_x]['patient'] + '</strong><br> <span '
                        + 'class="text-danger">' + data[msg_x]['refer_time'] + '</span></div>'
                        + '</a>';
                    //--------------------------------------------
                }
                $.toast({
                    heading: 'Waiting Referral'
                    , text: counter + ' Patients'
                    , position: 'bottom-left'
                    , loaderBg: '#ff6849'
                    , icon: 'info'
                    , hideAfter: 2500
                    , stack: 6
                })
            }


            $('#notification_area')[0].innerHTML = notis;
            if (counter > 0) {
                $('#count_area')[0].innerText = counter;
            } else {
                $('#count_area')[0].innerText = "";
            }
        }
    });
}

//================================================================================
//================================================================================
var order_templete = ['<b style="visibility:hidden ">0</b>Principal', '2<sup>nd</sup>', '3<sup>rd</sup>', '4<sup>th</sup>', '5<sup>th</sup>', '6<sup>th</sup>', '7<sup>th</sup>', '8<sup>th</sup>', '9<sup>th</sup>', '10<sup>th</sup>']

function dx_add(source, dx_list) {
    var dx_id = $('#' + source).val();
    if (dx_id === "") {
        return false;
    }
    var dx_record;
    if (dx_list == 0) {
        dx_record = get_dx_fast(dx_id);
    } else {
        dx_record = get_dx_full(dx_id);
    }

    dx_order = dx_arr.length;


    if (dx_id === "") {
        Swal.fire({
            title: "warning",
            type: "warning",
            text: "please Select Dx",
        });
        return;
    }

    if (dx_arr.length >= 4) {
        Swal.fire({
            title: "Warning",
            type: "warning",
            icon: "warning",
            text: "you should not select More than 4 Dx",
        });
        return;
    }

    for (var i = 0; i < dx_arr.length; i++) {
        if (dx_arr[i]['dx'] == dx_record['id']) {
            Swal.fire({
                title: "Warning",
                type: "warning",
                icon: "warning",
                text: "Do not repeat Dx",
            });
            return;
        }
    }
//==========================================================
    dx_arr.push({
        dx: dx_id,
        dx_order: dx_order,
        dx_list: dx_list
    });

    var dx_DT = $('#dx_DT').DataTable();
    $("#dx_holder").val(JSON.stringify(dx_arr));
    /*------------------------------------------------------------------------*/
    dx_arr = dx_arr.reverse();
    $('#dx_DT').dataTable().fnClearTable();
    var dx_DT = $('#dx_DT').DataTable();
    for (var i = 0; i < dx_arr.length; i++) {
        var dx_record;
        if (dx_arr[i]['dx_list'] == 0) {
            dx_record = get_dx_fast(dx_arr[i]['dx']);
        } else {
            dx_record = get_dx_full(dx_arr[i]['dx']);
        }
        console.log(dx_record)
        var dx_string = dx_record['Diagnosis'];
        if (dx_string.length > 38) dx_string = dx_string.substring(0, 38);
        var rowNode = dx_DT.row.add([
            order_templete[dx_arr[i]['dx_order']],
            dx_record['code'],
            dx_record['Diagnosis'],
            '<a class="btn-sm btn-danger" onclick="dx_delete(' + (dx_arr[i]['dx']) + ')" href="javascript:void(0)"><i class="fa fa-minus-square red"></i> </a>'
        ]).draw(false).node();
        // dx_DT.order([0, 'desc']).draw();
        $(rowNode).find("td").each(function (index) {
            if (index == 2) {
                $(this).attr("class", "scrolled_td");
            }
        });
    }
    /*------------------------------------------------------------------------*/


    $('#dx_full_temp').val(null);
    $('#dx_full').val(null);
    $('#dx_full').change();
    $('#dx_fast').val(null);
    $('#dx_fast').change();
}


function dx_delete(dx_id) {
    $('#dx_DT').dataTable().fnClearTable();
    for (var i = 0; i < dx_arr.length; i++) {
        if (dx_id == dx_arr[i]['dx']) {
            dx_arr.splice(i, 1);
        }
    }
    resort_dx();
    $("#dx_holder").val(JSON.stringify(dx_arr));
    for (var i = 0; i < dx_arr.length; i++) {
        var dx_DT = $('#dx_DT').DataTable();
        var dx_record;
        if (dx_arr[i]['dx_list'] == 0) {
            var dx_record = get_dx_fast(dx_arr[i]['dx']);
        } else {
            var dx_record = get_dx_full(dx_arr[i]['dx']);
        }
        var dx_string = dx_record['Diagnosis'];
        if (dx_string.length > 38) dx_string = dx_string.substring(0, 38);
        var rowNode = dx_DT.row.add([
            order_templete[dx_arr[i]['dx_order']],
            dx_record['code'],
            dx_record['Diagnosis'],
            '<a class="btn-sm btn-danger text-white" onclick="dx_delete(' + (dx_arr[i]['dx']) + ')" href="javascript:void(0)"><i class="fa fa-minus-square red"></i></a>'
        ]).draw(false).node();
        $(rowNode).find("td").each(function (index) {
            if (index == 2) {
                $(this).attr("class", "scrolled_td");
            }
        });
    }
}

function resort_dx() {
    dx_arr.sort(function (a, b) {
        return a.dx_order - b.dx_order;
    });
    for (var i = 0; i < dx_arr.length; i++) {
        dx_arr[i]['dx_order'] = i;
    }
}

function dx_reload() {
    $("#dx_holder").val(JSON.stringify(dx_arr));
    for (var i = 0; i < dx_arr.length; i++) {
        var dx_DT = $('#dx_DT').DataTable();
        var dx_record;
        if (dx_arr[i]['dx_list'] == 0) {
            dx_record = get_dx_fast(dx_arr[i]['dx']);
        } else {
            dx_record = get_dx_full(dx_arr[i]['dx']);
        }

        var rowNode = dx_DT.row.add([
            order_templete[dx_arr[i]['dx_order']],
            dx_record['code'],
            dx_record['Diagnosis'],
            '<a class="btn-sm btn-danger text-white" onclick="dx_delete(' + (dx_arr[i]['dx']) + ')" href="javascript:void(0)"><i class="fa fa-minus-square red"></i></a>'
        ]).draw(false).node();
    }
}

$('#service').on('change', function () {
    var service = $('#service').val();
    var code = $('#service_code').val();
    if (service !== "") {
        if (service != code) {
            $('#service_code').val(service);
            $('#service_code').change();
            service_change_to_append_note(service);
        }
    }
});

function service_change_to_append_note(service_id) {
    var service = get_service(service_id);
    if (service.type_id == 5) {
        $('#service_note').show();
    } else {
        $('#service_note').hide();
    }
}

$('#service_code').on('change', function () {
    var code = $('#service_code').val();
    var service = $('#service').val();

    if (code !== "") {
        if (service != code) {
            $('#service').val(code);
            $('#service').change();
        }
    } else {
        $('#service').val(null);
        $('#service').change();
    }
});

//================================================================================
//================================================================================
function dep_group_add(service) {


    var patient = $("#depend_user_id option:selected");
    var relation_id = $("#relation_id option:selected");


    if (patient.val() === "" || patient.val() === undefined || patient.val() === undefined || relation_id === "") {
        Swal.fire({
            title: "error",
            icon: "error",
            text: "please Select Relation and Patient اختر صلة القرابة والمريض",
        });
        return;
    }

    for (var i = 0; i < dep_group_arr.length; i++) {
        if (dep_group_arr[i]['patient_id'] == patient.val()) {
            Swal.fire({
                title: "error",
                icon: "error",
                text: "Do not repeat Same Relative Patient لا يمكن تكرار نفس المريض ",
            });
            return;
        }
    }
//==========================================================
    dep_group_arr.push({
        patient_id: patient.val(),
        patient_text: patient.text(),
        relation_id_id: relation_id.val(),
        relation_id_text: relation_id.text()
    });

    var dep_group_DT = $('#dep_group_DT').DataTable();
    $("#dep_group_holder").val(JSON.stringify(dep_group_arr));


    var rowNode = dep_group_DT.row.add([
        relation_id.text(),
        patient.text(),
        '<a  onclick="dep_group_delete(' + (patient.val()) + ')" class="btn-sm btn-danger text-white" href="javascript:void(0)"><i class="fa fa-minus-square red"></i></a>'
    ]).draw(false).node();


    $('#depend_user_id').val('');
    $('#depend_user_id').change();
    $('#relation_id').val(1);
    $('#relation_id').change();

}

function dep_group_reload() {
    $("#dep_group_holder").val(JSON.stringify(dep_group_arr));
    for (var i = 0; i < dep_group_arr.length; i++) {
        var dep_group_DT = $('#dep_group_DT').DataTable();
        var rowNode = dep_group_DT.row.add([
            dep_group_arr[i]['relation_id_text'],
            dep_group_arr[i]['patient_text'],
            '<a  onclick="dep_group_delete(' + (dep_group_arr[i]['patient_id']) + ')" class="btn-sm btn-danger text-white" href="javascript:void(0)"><i class="fa fa-minus-square red"></i></a>'
        ]).draw(false).node();

    }

}


function dep_group_delete(patient_id) {
    $('#dep_group_DT').dataTable().fnClearTable();
    for (var i = 0; i < dep_group_arr.length; i++) {
        if (patient_id == dep_group_arr[i]['patient_id']) {
            dep_group_arr.splice(i, 1);
        }
    }
    $("#dep_group_holder").val(JSON.stringify(dep_group_arr));
    var dep_group_DT = $('#dep_group_DT').DataTable();
    for (var i = 0; i < dep_group_arr.length; i++) {
        var rowNode = dep_group_DT.row.add([
            dep_group_arr[i]['relation_id_text'],
            dep_group_arr[i]['patient_text'],
            '<a  onclick="dep_group_delete(' + (dep_group_arr[i]['patient_id']) + ')" class="btn-sm btn-danger text-white" href="javascript:void(0)"><i class="fa fa-minus-square red"></i></a>'
        ]).draw(false).node();

    }

}

//================================================================================
//================================================================================
function visit_order_add(service) {


    service_quantity = $('#service_quantity').val();
    service_note_1 = $('#service_note_1').val();
    service_note_2 = $('#service_note_2').val();
    service_note_3 = $('#service_note_3').val();
    service_note_4 = $('#service_note_4').val();
    service_note_5 = $('#service_note_5').val();


    if (service === "" || service_quantity === "") {

        Swal.fire({
            title: "error",
            type: "error",
            icon: "error",
            text: "please Select Service and quantity ",
        });
        return;
    }
    var service_note = '';
    var service_record = get_service(service);
    if (service_record.type_id == 5 && (service_note_1 == "" || service_note_2 == "" || service_note_3 == "" || service_note_4 == "")) {
        Swal.fire({
            title: "error",
            icon: "error",
            type: "error",
            text: "please write Dose ",
        });
        return;
    } else if (service_record.type_id != 5) {
        service_note = '';
    } else {
        service_note = service_note_1 + ' ' + service_note_2 + ' Every ' + service_note_3 + ' ' + service_note_4 + ' For ' + service_note_5;
    }
    if (parseInt(service_quantity) <= 0) {
        Swal.fire({
            title: "error",
            icon: "error",
            type: "error",
            text: "Invalid Quantity ",
        });
        return;
    }
    for (var i = 0; i < visit_order_arr.length; i++) {
        if (visit_order_arr[i]['service'] == service) {
            Swal.fire({
                title: "error",
                icon: "error",
                type: "error",
                text: "Do not repeat Service",
            });
            return;
        }
    }
//==========================================================
    visit_order_arr.push({
        service: service,
        service_note: service_note,
        service_quantity: service_quantity
    });

    var visit_order_DT = $('#visit_order_DT').DataTable();
    $("#visit_order_holder").val(JSON.stringify(visit_order_arr));


    var service_type_record = get_service_type(service_record['type_id']);
    var rowNode = visit_order_DT.row.add([
        service_record['code'],
        service_record['title'],
        service_type_record['title'],
        service_quantity,
        service_note,
        '<a  onclick="visit_order_delete(' + (service) + ')" class="btn-sm btn-danger text-white" href="javascript:void(0)"><i class="fa fa-minus-square red"></i></a>'
    ]).draw(false).node();
    $(rowNode).find("td").each(function (index) {
        if (index == 1) {
            $(this).attr("class", "scrolled_td");
        }
    });
    if (service_record['pre_approval'] == 1) {
        rowNode.style.backgroundColor = 'yellow';
    }

    $('#service_note_2').val($('#service_note_2 option:first').val());
    $('#service_note_4').val($('#service_note_4 option:first').val());
    $('#service_code').val($('#service_code option:first').val());
    $('#service').val($('#service option:first').val());
    $('#service_type').val($('#service_type option:first').val());
    $('#service_note_1').val('');
    $('#service_note_3').val('');
    $('#service_note_5').val('');
    $('#service_quantity').val(1);
    $('#service_quantity').change();
    $('#select2-service-container')[0].innerText = 'Search (3 characters at least)';
    visit_order_calc();
    //Adding Pairing Services
    if (service_record['pairing'] !== null) {
        for (var i = 0; i < visit_order_arr.length; i++) {
            if (visit_order_arr[i]['service'] == service_record['pairing']) {
                return false;
            }
        }
        visit_order_add(service_record['pairing']);
    }
}

function visit_order_reload() {
    $("#visit_order_holder").val(JSON.stringify(visit_order_arr));
    for (var i = 0; i < visit_order_arr.length; i++) {
        var visit_order_DT = $('#visit_order_DT').DataTable();
        var service_record = get_service(visit_order_arr[i]['service']);
        var service_type_record = get_service_type(service_record['type_id']);
        var delete_btn = '';
        if (service_type_record['id'] != 1) {
            delete_btn = '<a  onclick="visit_order_delete(' + (visit_order_arr[i]['service']) + ')" class="btn-sm btn-danger text-white" href="javascript:void(0)"><i class="fa fa-minus-square red"></i></a>'
        }
        var rowNode = visit_order_DT.row.add([
            service_record['code'],
            service_record['title'],
            service_type_record['title'],
            visit_order_arr[i]['service_quantity'],
            visit_order_arr[i]['service_note'],
            delete_btn
        ]).draw(false).node();
        if (service_record['pre_approval'] == 1) {
            rowNode.style.backgroundColor = 'yellow';
        }
        $(rowNode).find("td").each(function (index) {
            if (index == 1) {
                $(this).attr("class", "scrolled_td");
            }
        });
    }
    visit_order_calc()
}

function visit_order_delete(service) {
    $('#visit_order_DT').dataTable().fnClearTable();
    for (var i = 0; i < visit_order_arr.length; i++) {
        if (service == visit_order_arr[i]['service']) {
            visit_order_arr.splice(i, 1);
        }
    }
    $("#visit_order_holder").val(JSON.stringify(visit_order_arr));
    for (var i = 0; i < visit_order_arr.length; i++) {
        var visit_order_DT = $('#visit_order_DT').DataTable();
        var service_record = get_service(visit_order_arr[i]['service']);
        var service_type_record = get_service_type(service_record['type_id']);
        var delete_btn = '';
        if (service_type_record['id'] != 1) {
            delete_btn = '<a  onclick="visit_order_delete(' + (visit_order_arr[i]['service']) + ')" class="btn-sm btn-danger text-white" href="javascript:void(0)"><i class="fa fa-minus-square red"></i></a>'
        }
        var rowNode = visit_order_DT.row.add([
            service_record['code'],
            service_record['title'],
            service_type_record['title'],
            visit_order_arr[i]['service_quantity'],
            delete_btn
        ]).draw(false).node();
        if (service_record['pre_approval'] == 1) {
            rowNode.style.backgroundColor = 'yellow';
        }
        $(rowNode).find("td").each(function (index) {
            if (index == 1) {
                $(this).attr("class", "scrolled_td");
            }
        });
    }
    visit_order_calc()
}

function calc_dob() {
    if ($('#age').val() !== "" && $('#age').val() !== undefined && !isNaN($('#age').val())) {
        var date = new Date();
        date.setFullYear(date.getFullYear() - $('#age').val());
        var month = date.getMonth() + 1;
        month = month < 10 ? '0' + month : month;

        var day = date.getDate() < 10 ? '0' + date.getDate() : date.getDate();
        $('#dob').val((date.getFullYear()) + '-' + month + '-' + day);
        // $('#dob').val(date.getFullYear()+'-'+date.getUTCMonth());
    }
}

function visit_order_calc() {
    var policy_limit = parseInt($('#policy_limit').val());
    var current_total = 0;
    if (visit_order_arr.length > 0) {
        for (var i = 0; i < visit_order_arr.length; i++) {
            var service_record = get_service(visit_order_arr[i]['service']);
            current_total += (parseFloat(service_record['price']) - parseFloat(service_record['discount']) + parseFloat(service_record['vat'])) * parseInt(visit_order_arr[i]['service_quantity']);
        }
        $('#current_total').val(current_total);
        if (current_total > policy_limit) {
            Swal.fire({
                title: "Warning",
                type: "warning",
                icon: "warning",
                text: "You are exceeding maximum amount for this patient, if you continue you will need preapproval.",
            });
        }
    }
}

function get_service(id) {
    var x;
    $.ajax({
        url: '/get/service/' + id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            x = response;
        }
    });
    return x;
}

function get_dx_full(id) {
    var x;
    $.ajax({
        url: '/get/dx/full/' + id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            x = response;
        }
    });
    return x;
}

function get_dx_fast(id) {
    var x;
    $.ajax({
        url: '/get/dx/fast/' + id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            x = response;
        }
    });
    return x;
}

function get_service_type(id) {
    var x;
    $.ajax({
        url: '/get/service_type/' + id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            x = response;
        }
    });
    return x;
}

function get_visit_attach(visit_id) {
    var x;
    $.ajax({
        url: '/get/visit/attach/' + visit_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            x = response;
        }
    });
    return x;
}

function get_visit_pre_approval_list(visit_id) {
    var x;
    $.ajax({
        url: '/get/visit/pre_approval/' + visit_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            $('#pre_approval_service').empty()
            console.log(response);
            var out = '<option value="" >- Choose -</option>';
            for (var i = 0; i < response.length; i++) {
                out += '<option value="' + response[i]['id'] + '">' + response[i]['code'] + ' </option>'
            }
            $('#pre_approval_service').html(out);
            $('#pre_approval_service').change();
        }
    });
    return x;
}

function get_dashboard_table_month() {
    var month = 1;
    if ($('#table_month').val() !== undefined && $('#table_month').val() != "") {
        month = $('#table_month').val();
    }
    $.ajax({
        url: '/table_rank_by_month/' + month,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            x = response;
        }
    });
    return x;
}

function get_visit_requests(visit_id) {
    var x;
    $.ajax({
        url: '/get/visit/requests/' + visit_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            x = response;
        }
    });
    return x;
}

function get_services_byTypeId(type_id) {
    var policy_id = $('#policy_id').val();
    var x;
    $.ajax({
        url: '/get/services/by_type/' + type_id + '/' + policy_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            x = response;
        }
    });
    return x;
}

function get_services_all() {
    var policy_id = $('#policy_id').val();
    var x;
    $.ajax({
        url: '/get/services/all/' + policy_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            x = response;
        }
    });
    return x;
}

function get_attach_record(id) {
    var x;
    $.ajax({
        url: '/get/attach/' + id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            x = response;
        }
    });
    return x;
}

function check_iqama() {

    if (isNaN($('#iqama_id').val()) || $('#iqama_id').val().length !== 10) {
        $('#iqama_id')[0].classList.add('iqama_red');
        $('#iqama_id')[0].classList.remove('iqama_green');
        $('#submit_patient')[0].disabled = true;

    } else {

        $.ajax({
            url: '/iqama/check?iqama=' + $('#iqama_id').val(),
            type: 'get',
            dataType: 'json',
            async: false,
            success: function (response) {
                if (response !== -1) {
                    $('#iqama_id')[0].classList.remove('iqama_red');
                    $('#iqama_id')[0].classList.add('iqama_green');
                    $('#submit_patient')[0].removeAttribute('disabled');
                } else {
                    $('#iqama_id')[0].classList.add('iqama_red');
                    $('#iqama_id')[0].classList.remove('iqama_green');

                    $('#submit_patient')[0].disabled = true;
                }
            }
        });


    }

}

$('#service_type').on('change', function () {
    var service_title = "";
    var service_code = "";
    if ($('#service_type').val() != "") {
        var services = get_services_byTypeId($('#service_type').val());
        service_code += '<option value="">Choose </option>'
        service_title += '<option value="">Choose </option>'
        for (var i = 0; i < services.length; i++) {
            service_title += '<option value="' + services[i]['id'] + '">' + services[i]['title'] + ' </option>'
            service_code += '<option value="' + services[i]['id'] + '">' + services[i]['code'] + ' </option>'
        }
        $('#service').html(service_title);
        $('#service_code').html(service_code);
        $('#service').change();
        $('#service_code').change();
    } else {
        var services = get_services_all();

        service_code += '<option value="">Choose </option>'
        service_title += '<option value="">Choose </option>'
        for (var i = 0; i < services.length; i++) {
            service_title += '<option value="' + services[i]['id'] + '">' + services[i]['title'] + ' </option>'
            service_code += '<option value="' + services[i]['id'] + '">' + services[i]['code'] + ' </option>'
        }
        $('#service').html(service_title);
        $('#service_code').html(service_code);
        $('#service').change();
        $('#service_code').change();
    }
});

function getBMI() {
    var An_height = 0;
    var An_weight = 0;
    var BMI = 0;
    var BMICat = '';

    An_height = $("#An_height").val() / 100;
    An_weight = $("#An_weight").val();

    if (An_weight != 0 && An_height != 0) {
        BMI = An_weight / (An_height * An_height);

        if (BMI < 18.5) {
            BMICat = 'Underweight';
        } else if (BMI >= 18.5 && BMI <= 24.9) {
            BMICat = 'Normal weight';

        } else if (BMI >= 25 && BMI <= 29.9) {
            BMICat = 'Overweight';
        } else if (BMI >= 30) {
            BMICat = 'Obesity';
        } else {
            BMICat = 'Normal weight';
        }
    }
    $("#bmi").val(parseFloat(BMI).toFixed(1));
}

function confirm_modal(msg, modal) {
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
        modal.modal('show');
    }
})
    ;
}

function attach_delete(attach_id) {
    Swal.fire({
        title: " Confirm",
        text: 'Confirm Delete',
        icon: "warning",
        showCancelButton: true,
        showConfirmButton: true,
        confirmButtonText: 'Confirm',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if(result.isConfirmed
)
    {
        window.location = '/visits/attach/delete/' + attach_id;
    }
})
    ;
}

function hide_menu() {
    setTimeout(function () {
        $('.sidebartoggler')[0].click()
    }, 1000);
}

function services_excel_import_modal(policy_id) {
    $('#policy_id').val(policy_id);
    $('#services_excel_import_btn').click();
}

$('#patient_forms').on('hidden.bs.modal', function () {
    patient_forms_modal_reset();
});

function patient_forms_modal_reset() {
    var visit_forms = ['form_Medical_Examination_For_Work', 'form_Medical_Examination_For_School', 'form_Notice_for_Visit', 'form_Sick_Leave'];
    $.each(visit_forms, function (index, input) {
        $('#form_' + input)[0].reset();
    });
}

function patient_forms_modal(patient_id, visit_id) {
    patient_forms_modal_reset();
    var visit_forms = ['form_Medical_Examination_For_Work', 'form_Medical_Examination_For_School', 'form_Notice_for_Visit', 'form_Sick_Leave'];

    $.each(visit_forms, function (index, input) {
        $('#patient_id_' + input).val(patient_id);
        $('#visit_id_' + input).val(visit_id);
    });
    $.ajax({
        url: '/patients/visit_forms_load/' + visit_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            $.each(visit_forms, function (index, input) {
                var temp = response[input];
                if (temp != null) {
                    if ($('#submit_' + input)[0] != undefined) {
                        $('#submit_' + input)[0].innerText = 'Update تحديث';
                    }
                    $('#timestamp_' + input).val(temp['timestamp']);
                    $('#notes_' + input).val(temp['notes']);
                    if ($('#vacation_' + input) != undefined) {
                        $('#vacation_' + input).val(temp['vacation']);
                    }
                    if ($('#vacation_start_' + input) != undefined) {
                        $('#vacation_start_' + input).val(temp['vacation_start']);
                    }
                    if ($('#fit_0_' + input) != undefined) {
                        $('#fit_' + temp['fit'] + '_' + input).checked = true;
                    }
                    $('#print_' + input)[0].removeAttribute('disabled');
                    $('#print_' + input)[0].setAttribute('href', '/patients/visit_forms_print/' + temp['id']);
                }
            });

        }
    });

    $('#patient_forms').modal('show');
}

function show_instructions(visit_id) {
    loading_on();
    $('#instructions_body')[0].innerHTML = '';
    $.ajax({
        url: '/patients/get_visit_instructions/' + visit_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            var html = '';
            for (var i = 0; i < response.length; i++) {
                html += '<a href="' + response[i]['file'] + '" class="btn btn-dark btn-block" target="_blank">' + response[i]['title'] + ' <i class="fa fa-print"></i></a>'
            }
            $('#instructions_body')[0].innerHTML = html;
            $('#instructions').modal('show');
            loading_off();
        }
    });
}

function update_cost_services_excel_import_modal() {
    $('#update_cost_services_excel_import_btn').click();
}

function mass_patients_modal(clinic_id) {
    $('#clinic_id').val(clinic_id);
    $('#mass_patients_btn').click();
}

function mandatory_field_color(obj) {
    console.log(obj.value !== '');
    if (obj.value === '') {
        red_field(obj);
    } else {
        green_field(obj);
    }
}

function normal_field(obj) {
    obj.classList.remove('iqama_green');
    obj.classList.remove('iqama_red');
}

function red_field(obj) {
    obj.classList.remove('iqama_green');
    obj.classList.add('iqama_red');
}

function green_field(obj) {
    obj.classList.remove('iqama_red');
    obj.classList.add('iqama_green');
}

// $('#attach_section').on('change',function (){
//     if(isNumber($('#attach_section').val()) && $('#attach_section').val()==4){
//         $('#pre_approval_no')[0].removeAttribute('disabled');
//     }else {
//         $('#pre_approval_no')[0].setAttribute('disabled');
//     }
// });
function attach_section_change() {
    if ($('#attach_section').val() !== undefined && $('#attach_section').val() == 4) {
        $('#pre_approval_no')[0].removeAttribute('disabled');
        red_field($('#pre_approval_no')[0]);
        $('#pre_approval_service')[0].removeAttribute('disabled');
        get_visit_pre_approval_list($('#visit_id').val());
    } else {
        $('#pre_approval_service').empty();
        normal_field($('#pre_approval_no')[0]);
        $('#pre_approval_no')[0].setAttribute('disabled', 'disabled');
        $('#pre_approval_service')[0].setAttribute('disabled', 'disabled');
    }
}

function upload_trait() {
    if ($('#file_file').prop('files')[0] !== undefined && $('#file_title').val() !== "") {
        if ($('#attach_section').val() === '4' && ($('#pre_approval_service').val() === '' || $('#pre_approval_service').val() === undefined)) {
            Swal.fire({
                icon: "warning",
                title: "Warning",
                text: "You must Select Service For Preapproval..",
            });
            return false;
        }

        if ($('#attach_section').val() === '4' && ($('#pre_approval_no').val() === '' || $('#pre_approval_no').val() === undefined)) {
            Swal.fire({
                icon: "warning",
                title: "Warning",
                text: "You must Enter Preapproval Number..",
            });
            return false;
        }
        $(".preloader").fadeIn();
        var form_data = new FormData();
        form_data.append('title', $('#title').val());
        form_data.append('visit_id', $('#visit_id').val());

        form_data.append('attach_section', $('#attach_section').val());
        form_data.append('pre_approval_service', $('#pre_approval_service').val());
        form_data.append('pre_approval_no', $('#pre_approval_no').val());

        form_data.append('file_file', $('#file_file').prop('files')[0]);
        form_data.append('_token', $('input[name="_token"]').val());

        //-----------------------------------------------
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('input[name="_token"]').val()
            }
        });
        $.ajax({
            url: "/visits/attach/store",
            method: "POST",
            data: form_data,
            dataType: 'JSON',
            contentType: false,
            cache: false,
            processData: false,
            success: function (data) {
                if (data === "extension_error") {
                    $(".preloader").fadeOut();
                    Swal.fire({
                        icon: "warning",
                        title: "Warning",
                        text: "File Extension is Invalid!",
                    });
                    return false;
                } else if (data === "exist") {
                    $(".preloader").fadeOut();
                    Swal.fire({
                        icon: "warning",
                        title: "Warning",
                        text: "Same Title Extension Exist in Same UCAF!",
                    });
                    return false;
                } else if (data === "general_error") {
                    $(".preloader").fadeOut();
                    Swal.fire({
                        icon: "warning",
                        title: "Warning",
                        text: "General Error!",
                    });
                    return false;

                } else {
                    visit_attach_reload();
                    $(".preloader").fadeOut();
                    Swal.fire({
                        title: "Success",
                        text: "File has Been Uploaded",
                        icon: "success",
                        buttons: true
                    });
                }
                $(".preloader").fadeOut();
            },
            error: function (XMLHttpRequest, textStatus, errorThrown) {
                $(".preloader").fadeOut();
                Swal.fire({
                    icon: "warning",
                    title: "Warning",
                    text: "Something went wrong!",
                });
                return false;
            }
        });
    } else {
        Swal.fire({
            title: "Warning",
            text: "Please Enter Title And File!",
        });
        return;
    }
}

function waiting_message() {
    Swal.fire({
        title: "Please Wait",
        text: "Preparing Data",
        icon: "info"
    });
}

function requests_update() {

    $(".preloader").fadeIn();
    var form_data = new FormData();
    for (var i = 0; i < $("#visits_requests :input").length; i++) {
        if ($("#visits_requests :input")[i].checked === true) {
            form_data.append($("#visits_requests :input")[i].id, $("#visits_requests :input")[i].value);
        }
    }
    form_data.append('visit_id', $('#visit_id').val());
    form_data.append('_token', $('input[name="_token"]').val());

    //-----------------------------------------------
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('input[name="_token"]').val()
        }
    });
    $.ajax({
        url: "/visits/requests/fulfill",
        method: "POST",
        data: form_data,
        dataType: 'JSON',
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
            visit_requests_reload();
            $(".preloader").fadeOut();
            Swal.fire({
                title: "Success",
                text: "Requests have been saved",
                icon: "success",
                buttons: true
            });
            $(".preloader").fadeOut();
        }
    });
    $(".preloader").fadeOut();


}

function visit_requests_reload() {
    var visit_id = $('#visit_id').val();
    var visit_requests = get_visit_requests(visit_id);
    if (visit_requests.length > 0) {
        var requests_html = "";
        for (var i = 0; i < visit_requests.length; i++) {
            var done = "";
            if (visit_requests[i]['done'] == 1) {
                done = 'checked';
            }
            var service_record = get_service(visit_requests[i]['service_id']);
            requests_html += '<div className="col-lg-12 col-ms-12 col-sm-12 col-xs-12 "><input ' + done + ' name="visit_request_' + visit_requests[i]['id'] + '" id="visit_request_' + visit_requests[i]['id'] + '" type="checkbox" value="1" ><label for="visit_request_' + visit_requests[i]['id'] + '"> ' + service_record['title'] + '</label> </div>&nbsp; &nbsp; ';
        }
        $('#visits_requests').html(requests_html);
    }
}

function visit_attach_reload() {
    var visit_id = $('#visit_id').val();
    var visit_attach = get_visit_attach(visit_id);
    console.log(visit_attach.length);
    var attach_html = "";
    if (visit_attach.length > 0) {
        for (var ati = 0; ati < visit_attach.length; ati++) {
            attach_html += '<tr><td><a id="' + visit_attach[ati]['id'] + '" onclick="file_preview(this.id)" href="#">' + visit_attach[ati]['title'] + '</a> </td>' +
                '<td><a   class="btn-sm btn-danger" onclick="attach_delete(' + visit_attach[ati]['id'] + ')" href="javascript:void(0)"><i class="fa fa-minus-square red"></i></a> </td></tr>';
        }
        $('#visit_attach_table').html(attach_html);

    }
}


function mark_served(req_id) {
    Swal.fire({
        title: " Confirm",
        text: 'Confirm that Service is served تأكيد تقديم الخدمة',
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
            method: "GET",
            url: '/mark_served/' + req_id
        }).done(function (data) {
            data = JSON.parse(data);
            if (data == 1) {

                Swal.fire({
                    title: "Success",
                    text: "Data has been Saved تم الاجراء بنجاح",
                    icon: "success",
                    buttons: true
                });
                other_waiting_reload($('#cat_id').val());
            } else {
                Swal.fire({
                    title: "error",
                    text: "OPERATION FAILED خطأ عــــام",
                    icon: "error",
                    buttons: true
                });
                return;
            }

        })
    }
})
    ;
}

function draw_labs(lab_request_id) {
    loading_on();
    var id = null;
    var type = 'test';
    if ($('#result_panel').val() != 0) {
        id = $('#result_panel').val();
        type = 'panel';
    } else if ($('#result_test').val() != 0) {
        id = $('#result_test').val();
    }

    $.ajax({
        url: '/draw/labs/' + type + '/' + id + '?lab_request_id=' + lab_request_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            if (response.length > 0) {
                $('#lab_result_test_area').html(response);
                loading_off();
            }
        }
    });
}

function draw_radio(radio_request_id) {
    loading_on();
    id = $('#radio_test').val();
    $.ajax({
        url: '/draw/radio/' + id + '?radio_request_id=' + radio_request_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            if (response.length > 0) {
                $('#radio_result_test_area').html(response);
                loading_off();
            }
        }
    });
}

function result_lab(category_id, patient_id, visit_request_id, service_id, lab_request_id, panel_id, test_id) {
    $('#lab_result_test_area').html('');
    if (lab_request_id != 0) {
        $('#lab_request_id').val(lab_request_id);
        $('#result_panel').val(panel_id);
        $('#result_panel').select2({disabled: 'readonly'});
        $('#result_panel').change();
        $('#result_test').val(test_id);
        $('#result_test').select2({disabled: 'readonly'});
        $('#result_test').change();
    } else {
        $('#lab_request_id').val(0);
        $('#result_panel').val(0);
        $('#result_panel').select2({disabled: ''});
        $('#result_panel').change();
        $('#result_test').val(0);
        $('#result_test').select2({disabled: ''});
        $('#result_test').change();
    }
    $('#lab_category_id').val(category_id);
    $('#lab_patient_id').val(patient_id);
    $('#lab_visit_request_id').val(visit_request_id);
    $('#lab_service_id').val(service_id);

    $('#lab_result').modal('show');
}

function result_radio(category_id, patient_id, visit_request_id, service_id, radio_request_id, test_id) {
    $('#radio_result_test_area').html('');
    if (radio_request_id != 0) {
        $('#radio_request_id').val(radio_request_id);
        $('#radio_test').val(test_id);
        $('#radio_test').select2({disabled: 'readonly'});
        $('#radio_test').change();
    } else {
        $('#radio_request_id').val(0);
        $('#radio_test').val(0);
        $('#radio_test').select2({disabled: ''});
        $('#radio_test').change();
    }
    $('#radio_category_id').val(category_id);
    $('#radio_patient_id').val(patient_id);
    $('#radio_visit_request_id').val(visit_request_id);
    $('#radio_service_id').val(service_id);

    $('#radio_result').modal('show');
}

function other_waiting_reload(cat_id) {

    $.ajax({
        url: '/waiting/reload/other/' + cat_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            if (response.length > 0) {
                $('#example_1').dataTable().fnDestroy();
                $('#waiting_list_dt').html(response);
                var table = $('#example_1').DataTable({
                    sort: true,
                    dom: 'Bfrtip',
                    "filter": true,
                    "searching": true
                });
            }
        }
    });
}

$('#image_service_id').on('change', function () {
    if ($('#report') != undefined) {
        $('#report').html('<textarea value=""></textarea>');
        // $('#image_service_id').empty();

        $.ajax({
            url: '/get/radiology/result/' + $('#image_service_id').val(),
            type: 'get',
            dataType: 'json',
            success: function (response) {
                console.log(response);
                console.log('scd');

                var out = '';
                out += '<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 "><label> Report result </label></div>';
                out += '<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">';

                //    for (var i = 0; i < response.length; i++) {
                out += '<textarea name="report"  value="' + response['report'] + '">' + response['report'] + ' </textarea>'
                //    }
                out += ' </div>';
                $('#report').html(out);
                $('#report').change();
            }
        });
    } else {
        $('#report').html('');
    }
});

function other_result_reload(cat_id) {

    $.ajax({
        url: '/result/reload/other/' + cat_id,
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            if (response.length > 0) {
                $('#example_2').dataTable().fnDestroy();
                $('#result_list_dt').html(response);
                var table = $('#example_2').DataTable({
                    sort: true,
                    dom: 'Bfrtip',
                    "filter": true,
                    "searching": true
                });
            }
        }
    });
}

function nurse_waiting_reload() {
    $.ajax({
        url: '/waiting/reload/nurse',
        type: 'get',
        dataType: 'json',
        async: false,
        success: function (response) {
            if (data.length > 0) {
                for (var msg_x = 0; msg_x < data.length; msg_x++) {
                    counter++;
                    notis += '<a href="/visits/create/' + data[msg_x]['id'] + '">'
                        + '<div class="btn-sm btn-danger btn-circle"><i class="fa fa-link"></i></div>'
                        + '<div class="mail-contnet">'
                        + '<strong class="text-info">' + data[msg_x]['patient_name'] + '</strong><br> <span '
                        + 'class="text-dark">FileCode: ' + data[msg_x]['file_code'] + '</span><br> <span '
                        + 'class="text-danger">' + data[msg_x]['datetime'] + '</span></div>'
                        + '</a>';
                    //--------------------------------------------
                }
                $.toast({
                    heading: 'Waiting Referral'
                    , text: counter + ' Patients'
                    , position: 'bottom-left'
                    , loaderBg: '#ff6849'
                    , icon: 'info'
                    , hideAfter: 2500
                    , stack: 6
                })
            }


            // response=JSON.parse(response);
            if (response.length > 0) {
                var html = "";
                for (var ati = 0; ati < response.length; ati++) {
                    html += '<tr><td><strong class="text-success">' + response[ati]['clinic'] + ' </strong></td><td><strong class="text-success">' + response[ati]['doctor'] + ' </strong></td><td>' + response[ati]['patient'] + ' </td><td>' + response[ati]['refer_time'] + ' </td><td><strong class="text-warning">' + response[ati]['wait_time'] + ' </strong></td><td><a href="' + response[ati]['url'] + '" class="btn btn-primary">Start</a> </td>' +
                        '</tr>';
                }
                $('#waiting_list_dt').html(html);
            }
        }
    });

}

$('#pregnancy').on('change', function () {
    if ($('#pregnancy').prop("checked")) {
        $('#lmp')[0].setAttribute('required', true);
    } else {
        $('#lmp')[0].removeAttribute('required');
    }
});

function dashboard_month_table_reload(first_time) {
    if (first_time == 0) {
        $(".preloader").fadeIn();
    }
    var table_data = get_dashboard_table_month();

    if (table_data !== undefined) {
        $('#month_name')[0].innerText = table_data['month_name'];
        var total = 0;
        var doctors_data = JSON.parse(table_data['doctors']);
        var clinics_data = JSON.parse(table_data['clinics']);
        var doctors_html = "";
        if (doctors_data.length > 0) {
            $.each(doctors_data, function (index, value) {
                total += value['revenue'];
                var rank = parseInt(index) + 1;
                doctors_html += '<tr><td>' + rank + '</td><td>' + value['doctor'] + ' </td><td>' + value['visits'] + ' </td><td>' + value['services'] + ' </td><td>' + Math.ceil(value['revenue']) + ' </td></tr>';
            });
        }
        $('#dashboard_doctors_table')[0].innerHTML = doctors_html;
        var clinics_html = "";
        if (clinics_data.length > 0) {
            $.each(clinics_data, function (index, value) {
                var rank = parseInt(index) + 1;
                clinics_html += '<tr><td>' + rank + '</td><td>' + value['clinic'] + ' </td><td>' + value['visits'] + ' </td><td>' + value['services'] + ' </td><td>' + Math.ceil(value['revenue']) + ' </td></tr>';
            });
        }
        $('#dashboard_clinics_table')[0].innerHTML = clinics_html;
        $('#month_total')[0].innerText = Math.ceil(total) + ' SAR';
        if (first_time == 0) {
            $(".preloader").fadeOut();
        }
    }
    $(".preloader").fadeOut();
}

function file_preview(id) {
    var attach = get_attach_record(id);
    $('#file_preview_title')[0].innerText = attach['title'];
    $('#file_preview_body')[0].innerHTML = '<object data="/attachments/' + attach['attach'] + '" type=\"application/pdf\" width=\"100%\" height=\"500px\">';
    $('#file_preview_btn').click();
}

function enlarge_pdf(file) {
    $('#file_preview_title')[0].innerText = 'Attachment';
    $('#file_preview_body')[0].innerHTML = '<object data="/attachments/' + file + '" type=\"application/pdf\" width=\"100%\" height=\"500px\">';
    $('#file_preview_btn').click();
}

function enlarge_img(file) {
    $('#file_preview_title')[0].innerText = 'Photo';
    $('#file_preview_body')[0].innerHTML = '<img src="' + file + '" width="auto" >';
    $('#file_preview_btn').click();
}

$('.img').on('click', function () {
    enlarge_img(this.getAttribute('src'));
});

function visit_attach_modal(visit_id) {
    $('#attach_section').val('');
    $('#pre_approval_no')[0].setAttribute('disabled', 'disabled');
    $('#pre_approval_service')[0].setAttribute('disabled', 'disabled');


    $('#visits_requests')[0].innerHTML = "";
    $('#visit_attach_table')[0].innerHTML = "";
    $(".preloader").fadeIn();
    $('#visit_id').val(visit_id);
    visit_attach_reload();
    visit_requests_reload();

    $('#visit_attach_btn').click();
    $(".preloader").fadeOut();
}


function check_waiting_completion() {
    if (waiting_patient_ids.length > 0) {
        var form_data = new FormData();
        form_data.append('patient_ids', JSON.stringify(waiting_patient_ids));
        form_data.append('_token', $('input[name="_token"]').val());

        //-----------------------------------------------
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('input[name="_token"]').val()
            }
        });
        $.ajax({
            url: "/waiting/check",
            method: "POST",
            data: form_data,
            dataType: 'JSON',
            contentType: false,
            cache: false,
            processData: false,
            success: function (data) {
                console.log(data);
                waiting_reload(data);

            }
        });
    }
}

function waiting_reload(still_waiting) {

    $(".wait_div").each(function (index, ele) {
        id = ele.id;
        id = parseInt(id.replace('refer_patient_', ''));
        if (jQuery.inArray(id, still_waiting) === -1) {
            console.log('still' + id);
            $('#refer_patient_' + id)[0].innerHTML = "UCAF Done";
        }
    });
    waiting_patient_ids = still_waiting;

}
