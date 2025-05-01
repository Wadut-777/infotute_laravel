
    function otpButton(id,dgid) {
        $('.otpinputResult' + id).empty();
        $('#otp' + id).css({"border": "1px solid  #e3ebf3"});

        var phone = $('#No' + id).val();
        var type     =  $("#Tea").val();


        console.log(phone.length);

        if(phone.length!==10)
        {
            alert('please enter valid mobile number');
            return false;
        }
        $.ajax({
            type: 'get',
            url: "/generate-otp",
            dataType: 'JSON',
            data: {contact: phone, type: type},
            success: function (response) {
                console.log(response);

                if (response.status == 0) {
                    $('.otpinputResult' + id).empty();
                    $('.otpinputResult' + id).append(
                        '<span style="color: red;font-size: 9px">' +
                        '<i class="fa fa-times" aria-hidden="true"></i> ' +
                        response.msg +
                        '</span>'
                    );
                    $('#otp' + id).css({"border": "1px solid red"});
                }
                if(response.status == 1)
                {
                    console.log(response.msg);
                    $('.otpinputResult' + id).empty();
                    $('.otpinputResult' + id).append(

                        '<span style="color: green;font-size: 9px">' +
                        '<i class="fa fa-check" aria-hidden="true"></i> ' +
                        response.msg +
                        '</span>'
                    );
                }
                if (response.status === 'p'){
                    console.log('p');
                        Swal.fire({
                            title: "Do you want to merge with parent?",
                            text: response.user.father_name+" & "+response.user.mother_name+'   '+
                             response.student_name,
                            type: "warning",
                            showCancelButton: true,
                            confirmButtonClass: "btn-danger",
                            confirmButtonText: "Yes, Merge !",
                            cancelButtonText: "No !",
                            closeOnConfirm: false,
                            closeOnCancel: false,

                        }).then((result) => {
                            /* Read more about isConfirmed, isDenied below */
                            if (result.isConfirmed) {
                                $('#dgdetails'+dgid).empty();
                                Swal.fire("Merged!", "success", "success");
                                $('#dgdetails'+dgid).append(
                                    ' <div class="col-sm-12 col-md-12">'+
                                    '<span style="font-size:2em;font-weight:bolder">Merge to parent '+ response.user.father_name+" & "+response.user.mother_name+'</span>'+
                                    '<input type="hidden" name="merge_parent_id" value="'+response.user.id+'">'+
                                    '</div>'

                                );
                            } else if (result.isDenied) {
                                Swal.fire("Cancelled", "Donot merge :)", "error");
                            }
                        });
                }
            }
        })
    }

    function verifyOtpButton(id) {
        var sentOtp = $('#otp' + id).val();
        var phone = $('#No' + id).val();
        console.log(sentOtp);
        $.ajax({
            type: 'get',
            url: "/verify-otp" ,
            dataType: 'JSON',
            data: {
                otp: sentOtp,
                contact: phone,
            },
            success: function (response) {
                if (response.status == "updated and in between") {
                    $('.otpinput' + id).empty();
                    $('.phone' + id).hide();
                    $('.otpinput' + id).append(
                        phone +
                        '&nbsp;<i class="fa fa-check" aria-hidden="true" style="color: green"></i> '
                    );
                    // $('#otp' + id).css({"border" : "1px solid green"});
                    $('.btnSubmit').prop("hidden",false);

                }
                if (response.status == "not updated and in between") {
                    console.log('db error');
                    // $('.otpinput' + id).append(
                    //     '<span style="color: green;font-size: 9px">' +
                    //     '<i class="fa fa-check" aria-hidden="true"></i>' +
                    //     'Otp Verified' +
                    //     '</span>'
                    // );
                    // $('#otp' + id).css({"border" : "1px solid green"});

                }
                if (response.status == "not in between") {
                    $('.otpinputResult' + id).empty();
                    $('.otpinputResult' + id).append(
                        '<span style="color: red;font-size: 9px">' +
                        '<i class="fa fa-times" aria-hidden="true"></i> ' +
                        'Otp Expired' +
                        '</span>'
                    );
                    $('#otp' + id).css({"border": "1px solid red"});

                }
                if (response.status == "no otp") {
                    $('.otpinputResult' + id).empty();
                    $('.otpinputResult' + id).append(
                        '<span style="color: red;font-size: 9px">' +
                        '<i class="fa fa-times" aria-hidden="true"></i> ' +
                        'Invalid Otp' +
                        '</span>'
                    );
                    $('#otp' + id).css({"border": "1px solid red"});

                }

            }
        })
    }
