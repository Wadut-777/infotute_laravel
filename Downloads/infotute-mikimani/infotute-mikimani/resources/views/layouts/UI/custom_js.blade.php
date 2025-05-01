<script>
    $(".onlyNumeric").keypress(function (e) {
        if ((e.which != 8) && (e.which !=	46) && (e.which != 0) && (e.which < 48 || e.which > 57)) {
            return false;
        }
    });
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

    $(".custom-file-input").on("change", function() {
        let fileName = $(this).val().split("\\").pop();
        $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
    });

    $('.select2').select2();
</script>
