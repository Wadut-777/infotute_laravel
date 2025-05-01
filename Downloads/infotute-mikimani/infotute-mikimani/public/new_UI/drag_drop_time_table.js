$(document).ready(function () {
    "use strict";


    function warning() {
        $(".inner-box").mouseover(function () {
            var obj = $(this);
            $(".btn-custom-close").click(function () {
                swal({
                    title: "Are you sure?",
                    text: "You will not be able to recover this imaginary file!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Yes, delete it!",
                    closeOnConfirm: false
                }, function () {
                    swal("Deleted!", "Your imaginary file has been deleted.", "success");
                    $(obj).remove();
                });
            });
        });
    }


    $(".object-drag").draggable({
        helper: function () {
            var content =
                "<div class='box object-drag object-drag-clone'>" +
                "<div class='box-body'>" +
                "<div class='col-12'>" +
                "<div class='row'>" +
                "<div class='col-3'>" +
                "<img class='avatar avatar-xxl rounded-circle bg-warning-light' src='../images/avatar/avatar-16.png'>" +
                "</div>" +
                "<div class='col-6'>" +
                "<h5 class='mt-4'><b>Hasanul Ahmed</b></h5>" +
                "<h6>Designation : Teacher</h6>" +
                "<h6>Qualification : PHD</h6>" +
                "</div>" +
                "<div class='col-3 text-end'>" +
                "<i class='glyphicon glyphicon-info-sign'></i>" +
                "</div>" +
                "</div >" +
                "</div >" +
                "<div class='col-12 pt-2'>" +
                " <span class='badge badge-success badge-pill'>Science</span>" +
                " <span class='badge badge-success badge-pill'>English</span> " +
                "</div>" +
                "</div >" +
                "</div >";
            return content;
        },
        opacity: 0.35,
        revert: true,
        revertDuration: 2000,
        scroll: true,
        scrollSpeed: 100,
        zIndex: 100,
    });


    $(".carousel-inner").droppable({
        drop: function (event, ui) {
            $.toast({
                heading: 'Busy',
                text: 'Not Available.',
                position: 'top-right',
                loaderBg: '#ff6849',
                icon: 'error',
                hideAfter: 3500
            });
            $(this).append(
                '<div class="carousel-item">' +
                '<div class="inner-box d-flex flex-column text-center p-2 box-outline-primary inner-select mt-1 mb-1">' +
                    '<div class="position-relative">' +
                        '<img class="avatar avatar-lg rounded-circle bg-warning-light" src="../images/avatar/avatar-16.png" alt="">' +
                        '<button type="button" class="btn-close position-absolute top-0 end-0  btn-custom-close" aria-label="Close"></button>' +
                    '</div>'+
                    '<div>' +
                        '<b>' +
                            '<h6 style="margin-bottom: 0rem;">Ramesh Ahmed</h6>'+
                        '</b>' +
                    '</div>' +
                    '<div class="text-mute"> Science 1st Class </div>' +
                '</div>' +
            '</div>'
            );
            $(this).removeClass("bg-success-light");

            $(".object-drag").draggable({
                revert: false
            });

            warning();

        },
        tolerance: "pointer",
        over: function (event, ui) {
            $(this).addClass("bg-success-light");
        },

        out: function (event, ui) {
            $(this).removeClass("bg-success-light");
        },
    });




});
