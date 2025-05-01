/*$(".onlyNumeric").keypress(function (e) {
    //if the letter is not digit then display error and don't type anything
    if (e.which != 8 && e.which !=	46 && e.which != 0 && (e.which < 48 || e.which > 57)) {
        //display error message
        // $("#errmsg").html("Digits Only").show().fadeOut("slow");
        return false;
    }
});*/

$('.enableEdit').change(function(){
    if ($(this).is(':checked')) {
        $('.enableEdit').prop('checked', true);
        $('.clsEnable').prop('disabled',false);
        $('.clsEnable').removeClass('field-disabled');
    }
    else{
        $('.enableEdit').prop('checked', false);
        $('.clsEnable').prop('disabled',true);
        $('.clsEnable').addClass('field-disabled');
    }
});

$(".onlyNumeric").keypress(function (e) {
    let myLimit     =   $(this).data('limit');
    let numLength   =   $(this).val().length + 1;
    console.log(myLimit,numLength);
    let check   =   false;
    if (myLimit){
        if (myLimit>=numLength){
            check   =   true;
        }
        else {
            return false;
        }
    }
    else {
        check   =   true;
    }
    if (check) {
        if (e.which != 8 && e.which != 46 && e.which != 0 && (e.which < 48 || e.which > 57)) {
            return false;
        }
    }
});

$(".textLimit").keypress(function (e) {
    let myLimit     =   $(this).data('limit');
    let numLength   =   $(this).val().length + 1;
    console.log(myLimit,numLength);
    let check   =   false;
    if (myLimit){
        if (myLimit>=numLength){
            check   =   true;
        }
        else {
            return false;
        }
    }
    else {
        check   =   true;
    }
    if (check) {

    }
});

$('.shortDisplay').text(function () {
    let elem    =   $(this);
    let myLimit =   $(this).data('limit');
    let disnum      =   10;
    if (myLimit){
        disnum      =   myLimit;
    }
    //console.log(elem);
    let myeletext   =   elem.text();
    if (elem) elem.text(myeletext.slice(0, disnum) + (myeletext.length > disnum ? ".." : ""));
});
