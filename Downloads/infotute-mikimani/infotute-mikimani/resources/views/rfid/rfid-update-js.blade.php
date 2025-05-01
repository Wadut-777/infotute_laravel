<script>
    $(function () {
        $('.rfidCls').blur(function () {
            let user_type       = $(this).data('user');
            let user_type_id    = "{{$singleDetail->id}}";
            let rfid            = $(this).val();
            console.log(user_type, user_type_id, rfid);
            axios({
                method  : 'patch',
                url     : '{{route("update-user-rfid")}}',
                data: {
                    user_type       : user_type,
                    user_type_id    : user_type_id,
                    rfid            : rfid,
                    "_token"        : "{{@csrf_token()}}",
                },
            })
                .then(function (response) {
                    if (response.status === "success") {

                    } else if (response.status === "error") {
                        alert(response.message);
                    } else {
                    }
                })
                .catch(function (error) {
                });
        });
    });
</script>
