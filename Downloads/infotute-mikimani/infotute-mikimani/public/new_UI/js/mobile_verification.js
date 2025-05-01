
    function otpButton(id) {
        $('.otpinputResult' + id).empty();
        $('#otp' + id).css({"border": "1px solid  #e3ebf3"});

        var phone = $('#No' + id).val();

        console.log()

        if(phone == "")
        {
            alert('please enter valid mobile number');
            return false;
        }
        $.ajax({
            type: 'get',
            url: "/generate-otp",
            dataType: 'JSON',
            data: {contact: phone},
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
