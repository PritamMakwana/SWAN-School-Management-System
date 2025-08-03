$(document).on('click','.delete-notification',function(){
    swal({
        title: noticeTitle,
        text: noticeText,
        icon: "warning",
        buttons: true,
        dangerMode: true,
        })
        .then((willDelete) => {
        if (willDelete) {
            id = $(this).attr('id');
            var url = notificationDestroy;
            url = url.replace(':id',id);
            $.ajax({           
                type:"post",
                url: url,
                data: {'_token': token},
                success: function(data) {
                        swal(notificationDeleted, {
                            icon: "success",
                        });
                    location.reload(); 
                },
                error: function(data) {
                    swal(noticeWentWrong, {
                        icon: "warning",
                    });
                },
            });
        } else {
            swal(notificationNotDeleted);
        }
    });
});