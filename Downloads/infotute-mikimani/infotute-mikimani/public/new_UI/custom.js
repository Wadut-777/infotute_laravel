// navbar show on scroll down
window.onscroll = function () { scrollFunction() };

function scrollFunction() {
    if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
        document.getElementById("navshow").style.top = "0";
    } else {
        document.getElementById("navshow").style.top = "-70px";
    }

    // if (window.screen.width == 767) {
    //     if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
    //         document.getElementById("navshow").style.top = "0";
    //     } else {
    //         document.getElementById("navshow").style.top = "-110px";
    //     }
    // }
}

// Searching
$(document).ready(function () {
    $(".search-targets").on("keyup", function () {
        var value = $(this).val().toLowerCase();
        $("#teacher-target .target-result").filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });

    $(".paid-button").click("keyup", function () {
        var value = $(this).val().toLowerCase();
        $("#invoices-table tbody tr").filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });

    $(".unpaid-button").click("keyup", function () {
        var value = $(this).val().toLowerCase();
        $("#invoices-table tbody tr").filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });

});



// Clock
/*function update() {
    $('.month').html(moment().format('MMMM'));
    $('.time').html(moment().format('h:mm a'));
    $('.year').html(moment().format('YYYY'));
    $('.day_number').html(moment().format('DD'));

    $('.month1').html(moment().format('MMM')); //month 'Aug'
    $('.year1').html(moment().format('YY'));  //year '21'
    $('.day_number1').html(moment().format('Do')); //date 25th
    $('.mycustomdate').html(moment().format('Do MMM YYYY'));
    $('.mycustomdate').html(moment().format('Do MMM YYYY'));
    $('.mycustomdate').html(moment().format('Do MMM YYYY'));
}*/
setInterval(update, 1000);

// function pagespileup() {
//     var numOutbox = $('.outer-box').length;
//     for (let i = 0; i < numOutbox; i++) {
//         // var outer_box_div = document.getElementsByClassName(".outer-box")[i];
//         var numInbox = $(".time-table tbody tr td:eq("+ i +") .inner-box").length;
//         for (let j = 0; i < numInbox; j++) {
//             $(".time-table tbody tr td:eq("+ i +") .inner-box:eq("+ j +")").css({"background-color":"red"});
//         }
//     }
// }
// pagespileup();

$("#teacher-slider").owlCarousel({

    navigation : true, // Show next and prev buttons
    slideSpeed : 300,
    paginationSpeed : 400,
    singleItem:true

    // "singleItem:true" is a shortcut for:
    // items : 1,
    // itemsDesktop : false,
    // itemsDesktopSmall : false,
    // itemsTablet: false,
    // itemsMobile : false

});

jQuery(document).ready(function () {
    "use strict";

    $(".dropdown1").hover(
        function () {
            $('.dropdown-menu', this).fadeIn();
        },
        function () {
            $('.dropdown-menu', this).fadeOut();
        }
    );

    // $(".teacher-drop-down").hover(
    //     function () {
    //         $('.teacher-drop-down-time-table').show();
    //     },
    //     function () {
    //         $('.teacher-drop-down-time-table').hide();
    //     }
    // )
    $("#course_checkbox1").change(function () {
        if (this.checked) {
            $('.show_col_1').show();
            $('.show_col_2').hide();
        } else {
            $('.show_col_2').show();
            $('.show_col_1').hide();
        }
    });


    $("#course_checkbox2").change(function () {
        if (this.checked) {
            $('.show_col_1').show();
            $('.show_col_2').hide();
        } else {
            $('.show_col_2').show();
            $('.show_col_1').hide();
        }
    });

    $("#course_checkbox3").change(function () {
        if (this.checked) {
            $('.show_col_3').show();
        } else {
            $('.show_col_3').hide();
        }
    });

    $("#department_checkbox1").change(function () {
        if (this.checked) {
            $('.show_col_4').show();
        } else {
            $('.show_col_4').hide();
        }
    });

    $("#course_checkbox6").change(function () {
        if (this.checked) {
            $('.course-input').show();
        } else {
            $('.course-input').hide();
        }
    });

    // Table and card switch
    $(".table-card-switch").change(function () {
        if (this.checked) {
            $('.table-view').show();
            $('.card-view').hide();
        } else {
            $('.card-view').show();
            $('.table-view').hide();
        }
    });



    function show_hide_content() {
        if ($("#course_checkbox1").checked) {
            $('.show_col_1').show();
            $('.show_col_2').hide();
        }
        else {
            $('.show_col_2').show();
            $('.show_col_1').hide();
        }

        if ($("#course_checkbox2").checked) {
            $('.show_col_1').show();
            $('.show_col_2').hide();
        }
        else {
            $('.show_col_2').show();
            $('.show_col_1').hide();
        }

        if ($("#course_checkbox3").checked) {
            $('.show_col_3').show();
        }
        else {
            $('.show_col_3').hide();
        }

        if ($("#department_checkbox1").checked) {
            $('.show_col_4').show();
        }
        else {
            $('.show_col_4').hide();
        }

        if ($("#course_checkbox6").checked) {
            $('.course-input').show();
        }
        else {
            $('.course-input').hide();
        }

        // table and card if condition to show and hide
        if ($(".table-card-switch").checked) {
            $('.table-view').hide();
            $('.card-view').show();
        }
        else {
            $('.card-view').show();
            $('.table-view').hide();
        }

    }

    show_hide_content();

});

// $("#custom-switch").change(function(){
//     if(this.checked){
//         $('#custom-table').addClass('editable_table');
//     }else{
//         $('#custom-table').removeClass('editable_table');
//     }
// });

// $("#custom-switch").change(
//     function(){
//         $('#custom-table').addClass("editable_table");
//     },
//     function(){
//         $('#custom-table').removeClass("editable_table");
//     }
// );

// $(document).ready(function() {
//     $("#custom-switch").on("change", function () {
//         switch_edit(this);
//     })
// });

// function switch_edit(ele){
//     if($(ele).prop("checked") == true){
//         $('#custom-table').addClass('editable_table');
//         // $('#custom-table').removeClass('editable_table');
//     }
//     else if($(ele).prop("checked") == false){
//         $('#custom-table').addClass('editable_table');
//         $('#custom-table').removeClass('editable_table');
//     }
// }

// setInterval(switch_edit,1000);


jQuery(document).ready(function () {
    "use strict";

    $('#custom-select').on('change', function () {
        if ($(this).val() == "student") {
            $(".student-access-options").show();
        }
        else {
            $(".student-access-options").hide();
        }

        if ($(this).val() == "teacher") {
            $(".teacher-access-options").show();
        }
        else {
            $(".teacher-access-options").hide();
        }

        if ($(this).val() == "staff") {
            $(".staff-access-options").show();
        }
        else {
            $(".staff-access-options").hide();
        }
    });

    function tempFunc() {
        if ($("#custom-select").selected == "student") {
            $(".student-access-options").show();
        }
        else {
            $(".student-access-options").hide();
        }

        if ($("#custom-select").selected == "teacher") {
            $(".teacher-access-options").show();
        }
        else {
            $(".teacher-access-options").hide();
        }

        if ($("#custom-select").selected == "staff") {
            $(".staff-access-options").show();
        }
        else {
            $(".staff-access-options").hide();
        }
    }

    tempFunc();

});

