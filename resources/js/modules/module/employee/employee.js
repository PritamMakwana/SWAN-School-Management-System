$(document).on('click','.delete-role',function(){
    swal({
        title: titleName,
        text: "Once deleted, you will not be able to recover this employee!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
        })
        .then((willDelete) => {
        if (willDelete) {
            id = $(this).attr('id');
            var url = deleteEmployeeUrl;
            url = url.replace(':id',id);
            $.ajax({           
                type:"post",
                url: url,
                data: {'_token': csrfToken},
                success: function(data) {
                    swal(empDeleted, {
                        icon: "success",
                    });
                    location.reload();
                },
                error: function(data) {
                    swal(empNotDeleted, {
                        icon: "warning",
                    });
                },
            });
        } else {
            swal(empNotDeleted);
        }
    });
});