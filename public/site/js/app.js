'use strict';

var wow = new WOW(
    {
        boxClass: 'wow',      // animated element css class (default is wow)
        animateClass: 'animated', // animation css class (default is animated)
        offset: 0,          // distance to the element when triggering the animation (default is 0)
        mobile: true,       // trigger animations on mobile devices (default is true)
        live: true,       // act on asynchronously loaded content (default is true)
        callback: function (box) {
            // the callback is fired every time an animation is started
            // the argument that is passed in is the DOM node being animated
        },
        scrollContainer: null // optional scroll container selector, otherwise use window
    }
);

function getUserData(ref_id) {
    if (ref_id) {
        return $.post("ajax.php", {refr_id: ref_id});
    } else {
        return false
    }
}


$("#shop-ref-container").find("form").submit(function (event) {
    event.preventDefault();
    var refr_id = $(this).find("input#dox-refId");
    $.post("ajax.php", {shop_manager: true, refr_id: refr_id.val()}, function (data) {
        if (data.length > 0) {
            var dialog = $("#buy-product-dialog");

            dialog.find("#dox-name").val(data[0].fullname);
            dialog.find("#dox-balance").val(data[0].totalCash);
            dialog.find("#dox-bv-balance").val(data[0].totalBv);
            dialog.find("#dox-refId").val(refr_id.val());
            dialog.find("#userId").val(data[0].id);
            dialog.find("#dox-referrer-id").val(data[0].id);
            $("#shop-ref-container").addClass("hide");
            dialog.removeClass("hide");
        } else {
            alert("This not an ID of a user, it might be an ID of a purchasing order. Please check with your Referrer.");
        }
        //console.log();
    });
});




$("#select-products input[type='checkbox']").on("change", function (event) {
    var parentTr = $(this).parents("tr");
    var cart = $("#selected-products");
    var parentTrClone = parentTr.clone();
    var id = parentTr.data("id");
    parentTrClone.find("th").remove();

    if (this.checked) {
        parentTr.find("input[type='number']").attr("disabled", false).attr("required", true);
        cart.append(parentTrClone);
    } else {
        cart.find("tr[data-id='" + id + "']").remove();
        parentTr.find("input[type='number']").attr("disabled", true).attr("required", false);
    }

    console.log(calculateShopTotalCash());
    console.log(calculateShopTotalBv());

});
$("#select-products .quantitySelector").on("input", function (event) {
    var id = $(this).data("id");
    $("#selected-products").find(".quantitySelector[data-id='" + id + "']").val($(this).val());
    console.log(calculateShopTotalCash());
    console.log(calculateShopTotalBv());
});

function calculateShopTotalCash() {
    var totalPrice = 0;
    $("#selected-products").find("tbody>tr").each(function () {
        var price = $(this).find(".price").html();
        var quantity = $(this).find(".quantity>input").val();
        totalPrice += parseInt(price) * parseInt(quantity);
    });
    $("#selected-products").find("tfoot th.totalPrice").html(totalPrice);
    $("#cashAmount").val(totalPrice);
    return totalPrice;
}

function calculateShopTotalBv() {
    var totalPrice = 0;
    $("#selected-products").find("tbody>tr").each(function () {
        var price = $(this).find(".bv").html();
        var quantity = $(this).find(".quantity>input").val();
        totalPrice += parseInt(price) * parseInt(quantity);
    });
    $("#selected-products").find("tfoot th.totalBv").html(totalPrice);
    $("#bvAmount").val(totalPrice);
    return totalPrice;
}

// $('#select-products').filterTable();

$("#shop-add-product-btn").on("click", function (event) {
    event.preventDefault();
    $("#shop-ref-container").addClass("hide");
    $("#shop-add-product").removeClass("hide").addClass("animated");
    recenter();
});

$(".are-you-sure").on("submit", function (event) {
    var r = confirm("Reset Pin?");
    if (r == true) {

    } else {
        return false;
    }
});

$('.confirm').on("submit", function () {
    return confirm('Are you sure that you want to do this?');
});

$("#select-doxs input[type='checkbox']").on("change", function (event) {
    if (this.checked) {
        $(this).parent().parent().find("select.select-account").prop("disabled", false).prop("required", true);
    } else
        $(this).parent().parent().find("select").prop("disabled", true).prop("required", false);

    $('.select-control').selectpicker('render');
});
$("#select-users input[type='checkbox']").on("change", function (event) {
    if (this.checked) {
        $(this).parent().parent().find("input[type='number']").prop("disabled", false).prop("required", true);
    } else
        $(this).parent().parent().find("input[type='number']").prop("disabled", true).prop("required", false);

    $('.select-control').selectpicker('render');
});

$(".select-account").on("change", function (event) {
    var form_data = new FormData(); var $this = $(this);
    form_data.append('uid', $(this).val());
    form_data.append('_token', $('input[name="_token"]').val());


    //-----------------------------------------------
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('input[name="_token"]').val()
        }
    });

    $.ajax({
        url: "/api/network/descendant/accounts",
        method: "POST",
        data: form_data,
        dataType: 'JSON',
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
            if (data.length > 0) {

                var output = '<option value="">الوكالة Node</option>';
                var i = 2;
                $.each(data, function (account) {
                    output += '<option value="' + this.id + '">' + zeroPad(this.name,3) + '</option>';
                    i++;
                });
                $this.parent().next().children("select").html(output);
            } else {

            }
        }
    });
});

function zeroPad(num, places) {
    var zero = places - num.toString().length + 1;
    return Array(+(zero > 0 && zero)).join("0") + num;
}
$("#add-tc .select-parent").on("change", function (event) {
    var $this = $(event.currentTarget);
    var selectAccount = $this.parent().next().children("select");

    if ($this.val() === "")
        return;

    $.post("/api/network/descendant/accounts", {uid: $this.val(),token:$('input[name="_token"]').val()}, function (data) {
        if (data.length > 0) {
            console.log(data);

            var output = '<option value="">Select account</option>';

            $.each(data, function () {
                output += '<option value="' + this.id + '">' + zeroPad(this.name, 0) + '</option>';
            });

            selectAccount.html(output);

            selectAccount.attr("disabled", false);
        } else {
            selectAccount.attr("disabled", true);
        }
    });

});
$("#add-tc .enable-next").on("change", function (event) {
    var $this = $(event.currentTarget);
    var selectPosition = $this.parent().next().children("select");

    if ($this.val() === "") {
        selectPosition.attr('disabled', true);
        return;
    }
    selectPosition.attr('disabled', false);
});


// if ($(window).width() > 720) {
//     $('.form-validate').popover({
//         template: $("#popover-template").html(),
//         trigger: "focus",
//         position: "right"
//     });
// } else {
//     $(".form-group").append('<div class="help-block with-errors"></div>');
// }

$('.modal-dialog form').on('valid.bs.validator', function (e) {
    var field = $(e.relatedTarget);
    field.attr('data-content', field.attr('data-content-old'));
});
$('.modal-dialog form').on('invalid.bs.validator', function (e) {
    var field = $(e.relatedTarget);
    field.attr('data-content-old', field.attr('data-content'));
    field.attr('data-content', e.detail[0]);

});
$(".request-pin-btn").on("click", function (event) {
    event.preventDefault();
    if (!$(this).hasClass("disabled")) {
        var parentModal = $($(this).data('modal-id'));
        var modal = $($(this).data('target'));
        if ($($(this).data('target')).find("#pin-message").length > 0) {
            var data = getUserData($("form input[name='toId']").val());
            data.success(function (userData) {
                if (userData.length > 0) {
                    $("#pin-message").find("span.pin-value").html($("form input[name='cash']").val());
                    $("#pin-message").find("span.pin-user").html(userData[0].fullname);
                    parentModal.modal('toggle');
                    modal.modal('toggle');
                } else {
                    alert("You can't send to this ID.");

                }

            });

        } else {
            modal.modal('toggle');
        }

    }
});
$(".pin-form").submit(function (e) {
    e.preventDefault();
    $("#pin-code").val($("#dialog-pin-code").val());

    $("#pin-code").parent('form').submit();
});

wow.init();

// $('.select-control').selectpicker();

$('[data-toggle="tooltip"]').tooltip()

if ($("#main").length > 0) {

    var levels = 3;

    if (typeof dox1 !== 'undefined' && dox1 == true)
        levels = 4;


    $("#tree-con").orgChart({container: $("#main-network"), interactive: true, showLevels: levels});

    var i = 2;
    $(".orgChart").find(".node.level0 span.pos").html("(001)");

    $(".orgChart").find(".node span.package").each(function () {
        var html = $(this).html();

        switch (parseInt(html)) {
            case 0:
                $(this).html("-");
                break;
            case 1:
                $(this).html("Bronze");
                $(this).parent().parent().addClass("bronze");
                break;
            case 2:
                $(this).html("Silver");
                $(this).parent().parent().addClass("silver");
                break;
            case 3:
                $(this).html("Gold");
                $(this).parent().parent().addClass("gold");
                break;
            case 4:
                $(this).html("Diamond");
                $(this).parent().parent().addClass("diamond");
                break;
            case 5:
                $(this).html("DOX FOR ALL");
                $(this).parent().parent().addClass("doxonly");
                break;
            case 6:
                $(this).html("DOX FOR FREE");
                $(this).parent().parent().addClass("doxonly");
                break;
            case 90:
                $(this).html("Vigor Board");
                $(this).parent().parent().addClass("diamond");
                break;
        }

    });
    $(".orgChart").find(".node.level1").each(function () {
        $(this).find("span.pos").html("(00" + i + ")");
        i++;
    });
    if (typeof dox1 !== 'undefined' && dox1 == true) {
        $(".orgChart").find(".node.level2").each(function () {
            $(this).find("span.pos").html("(00" + i + ")");
            i++;
        });
    }
}

$(".magnify-image").each(function () {
    console.log($(this).magnify());
});

$(".variation-images").on("click", "a", function (e) {
    e.preventDefault();
    $(".main-image > div").addClass('hide');
    $($(this).data('target')).removeClass('hide');

});

$(".dropdown-menu.multi > li > a.trigger").on("click", function (e) {
    var current = $(this).next();
    var grandparent = $(this).parent().parent();
    if ($(this).hasClass('left-caret') || $(this).hasClass('right-caret'))
        $(this).toggleClass('right-caret left-caret');
    grandparent.find('.trigger').not(this).removeClass('shown');
    $(this).toggleClass('shown');
    grandparent.find(".sub-menu:visible").not(current).hide();
    current.toggle();
    e.stopPropagation();
});

$(".dropdown-menu.multi > li > a:not(.trigger)").on("click", function () {
    var root = $(this).closest('.dropdown');
    root.find('.left-caret').toggleClass('right-caret left-caret');
    root.find('.sub-menu:visible').hide();
});


if (typeof childData !== 'undefined') {
    $(".typeahead").select2({
        ajax: {
            url: '/api/network/descendants/lookup?searchTerm=' + $(".typeahead").val(),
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
    // $(".typeahead").select2({
    //     ajax: {
    //         url: '/api/network/descendants/lookup',
    //         method: 'GET',
    //         delay: 500,
    //         minimumInputLength: 3,
    //         data: function (params) {
    //             console.log(params.term);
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
}


//check


var a = ['', 'one ', 'two ', 'three ', 'four ', 'five ', 'six ', 'seven ', 'eight ', 'nine ', 'ten ', 'eleven ', 'twelve ', 'thirteen ', 'fourteen ', 'fifteen ', 'sixteen ', 'seventeen ', 'eighteen ', 'nineteen '];
var b = ['', '', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety'];

function inWords(num) {
    if ((num = num.toString()).length > 9) return 'overflow';
    var n = ('000000000' + num).substr(-9).match(/^(\d{2})(\d{2})(\d{2})(\d{1})(\d{2})$/);
    if (!n) return;
    var str = '';
    str += (n[1] != 0) ? (a[Number(n[1])] || b[n[1][0]] + ' ' + a[n[1][1]]) + 'crore ' : '';
    str += (n[2] != 0) ? (a[Number(n[2])] || b[n[2][0]] + ' ' + a[n[2][1]]) + 'lakh ' : '';
    str += (n[3] != 0) ? (a[Number(n[3])] || b[n[3][0]] + ' ' + a[n[3][1]]) + 'thousand ' : '';
    str += (n[4] != 0) ? (a[Number(n[4])] || b[n[4][0]] + ' ' + a[n[4][1]]) + 'hundred ' : '';
    str += (n[5] != 0) ? ((str != '') ? 'and ' : '') + (a[Number(n[5])] || b[n[5][0]] + ' ' + a[n[5][1]]) + ' ' : '';
    return str;
}

if (typeof weeklyEarning !== 'undefined' && weeklyEarning == true) {
    $(function () {
        $(".downloadCheck").on("click", function (e) {
            //e.preventDefault();
            var canvas = document.getElementById("cnv");
            var ctx = canvas.getContext("2d");
            var imageObj = new Image();
            var that = this;

            imageObj.onload = function () {
                ctx.drawImage(imageObj, 0, 0);
                ctx.font = "42px Oswald";
                ctx.fillStyle = "#000000";
                ctx.textAlign = "center";
                ctx.fillText($(that).data('date'), 1138, 140);
                ctx.textAlign = "left";
                ctx.fillText(userFullname, 195, 305);
                ctx.textAlign = "center";
                ctx.font = "45px Oswald";
                ctx.fillText($(that).data('amount'), 1070, 345);
                ctx.textAlign = "left";
                ctx.font = "32px Oswald";
                ctx.fillText(inWords($(that).data('amount')).toUpperCase(), 90, 420);


                var dt = canvas.toDataURL();
                that.href = dt;
                that.download = "check-" + $(that).data('week') + ".png";
                $(that).html("DOWNLOAD");

            };
            imageObj.src = "/site/images/check.jpg";
        });
    });
}
// if (typeof esmc_cert !== 'undefined' && esmc_cert == true) {
//     $(function () {
//         alert(12);
//         $(".downloadEsmc").on("click", function (e) {
//             //e.preventDefault();
//             var canvas = document.getElementById("cnv");
//             var ctx = canvas.getContext("2d");
//             var imageObj = new Image();
//             var that = this;
//
//             imageObj.onload = function () {
//                 ctx.drawImage(imageObj, 0, 0);
//                 ctx.font = "42px Oswald";
//                 ctx.fillStyle = "#087DC1";
//                 ctx.textAlign = "center";
//                 ctx.fillText(date, 1143, 135);
//                 ctx.textAlign = "left";
//                 ctx.fillText(userFullname, 1260, 1050);
//                 ctx.textAlign = "center";
//                 ctx.font = "32px Oswald";
//
//
//                 var dt = canvas.toDataURL();
//                 that.href = dt;
//                 that.download = "ESMC_CERTIFICATE" +  ".png";
//                 $(that).html("DOWNLOAD");
//             };
//             imageObj.src = "images/esmc_cert.png";
//         });
//     });
// }

// $('.dataTable').DataTable();

// $('.date-time-picker').datetimepicker();

