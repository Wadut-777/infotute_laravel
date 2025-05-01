
$('#submitMemberRegistrationForm').click(function(){
    let restrictSubmission = false,
        noOutsiderDetails = true,
        noInsiderDetails = true,
        noBulkImport = true,
        emailIdRef = $('#emailId'),
        contactNumberRef = $('#contactNumber');
    if($('#memberName').val().length === 0){

        if($('#fullName').val().length === 0){
            $('#errorFullName').text('Member Name or Full name  is required');
        }else{

            noOutsiderDetails = false;
            $('#errorFullName').text('');
        }
        if(contactNumberRef.val().length === 0){
            $('#errorContactNumber').text('Member Name or contact number is required');
        }else if(contactNumberRef.val().length !== 10){
            $('#errorContactNumber').text('contact number should have 10 digits.');
        }else if(/^[6-9]\d{9}$/.test(contactNumberRef.val()) === false){
            $('#errorContactNumber').text('contact number pattern does not match');
        }else{

            noOutsiderDetails = false;
            $('#errorContactNumber').text('');
        }
        if(emailIdRef.val().length === 0){
            $('#errorEmailId').text('Member Name or email id is required');
        }else if(/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(emailIdRef.val()) === false){
            $('#errorEmailId').text('email pattern does not match');
        }else{

            noOutsiderDetails = false;
            $('#errorEmailId').text('');
        }
        if($('#address').val().length === 0){
            $('#errorAddress').text('Member Name or address is required');
        }else{

            noOutsiderDetails = false;
            $('#errorAddress').text('');
        }
        if(noOutsiderDetails){
            $('#errorMemberName').text('Select a member name or fill outsider details');
        }else{
            $('#errorMemberName').text('');
        }

        if($('#bulkImportMembers').val() === ''){
            if(noOutsiderDetails){
                $('#errorBulkImportMembers').text('Please upload a file to bulk import');
            }
        }else{
            noBulkImport = false;
            $('#errorBulkImportMembers').text('');
        }
        restrictSubmission = true;
    }else{
        noInsiderDetails = false;
        $('#errorMemberName').text('');
    }

    if(noBulkImport){
        if($('#membershipExpiryDate').val().length === 0){
            $('#errorMembershipExpiryDate').text('Membership expiry date is required');
            restrictSubmission = true;
        }else{
            $('#errorMembershipExpiryDate').text('');
        }

        if($('input[name="membershipStatus"]').is(':checked') === false){
            $('#errorMembershipStatus').text('Membership status is required.');
            restrictSubmission = true;
        }else{
            $('#errorMembershipStatus').text('');
        }
    }else{
        $('#errorMembershipExpiryDate').text('');
        $('#errorMembershipStatus').text('');
        restrictSubmission = false;
    }
    if(!noInsiderDetails || !noBulkImport ){
        $('#errorFullName').text('');
        $('#errorContactNumber').text('');
        $('#errorEmailId').text('');
        $('#errorAddress').text('');
        $('#errorMemberName').text('');
    }
    if( noOutsiderDetails && noInsiderDetails && noBulkImport){
        $('#errorBulkImportMembers').text('Fill and upload the template file for bulk import or fill details for single entry');
        restrictSubmission = true;
    }else{
        $('#errorBulkImportMembers').text('');
        restrictSubmission = false;
    }
    if(restrictSubmission){
        return false;
    }
    $('#memberRegistrationForm').submit();
});

$('#memberName').change(function(){

    if($(this).val().length){

        $('#errorMemberName').text('');
    }
});

// $('#memberTypeFilter').on('change',function(){
//     $('#memberTypeFilterFormSee').submit();
// });

$(function(){
    $('.multi-select').val('').select2({
        width: '100%'
    });
});
// $('#memberType').change(function () {
//     // let memberNameRef = $('#memberName');
//     // memberNameRef.children("optgroup[label='Teacher']").show();
//     // memberNameRef.children("optgroup[label='Student']").show();
//     // if($.inArray('teacher',$(this).val()) === -1){
//     //     console.log(memberNameRef.children("optgroup[label='Teacher']"));
//     //     memberNameRef.children("optgroup[label='Teacher']").hide();
//     // }
//     // if($.inArray('student',$(this).val()) === -1){
//     //     memberNameRef.children("optgroup[label='Student']").hide();
//     // }
//     // memberNameRef.trigger('change');
// });
