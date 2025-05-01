$(function() {

    $('.deleteCls').click(function () {
        if (confirm("Do you want to delete ? It will be deleted permanently.")){
            let user_type   =   $(this).data('user');
            let user_id     =   $(this).data('value');
            axios({
                method  : 'delete',
                url     : "delete-user",
                data  : {
                    user_type  :  user_type,
                    user_id    :  user_id,
                },
            })
                .then(function (response) {
                    if (response.data.status === "success") {
                        alert(response.data.message);
                        $('#myApplication'+user_id).remove();
                    } else {
                        alert(response.data.message);
                    }
                })
                .catch(function (error) {

                });
        }
    });

});
