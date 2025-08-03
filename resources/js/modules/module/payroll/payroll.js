$(document).on('click','.delete-payroll',function(){
    swal({
        title: PayrollTitle,
        text: PayrollText,
        icon: "warning",
        buttons: true,
        dangerMode: true,
        })
        .then((willDelete) => {
        if (willDelete) {
            id = $(this).attr('id');
            var url = PayrollUrl;
            url = url.replace(':id',id);
            $.ajax({           
                type:"post",
                url: url,
                data: {'_token': PayrollToken},
                success: function(data) {
                    swal(PayrollSuccess, {
                        icon: "success",
                    });
                    location.reload();
                },
                error: function(data) {
                    swal(PayrollError, {
                        icon: "warning",
                    });
                },
            });
        } else {
            swal(PayrollNotDeleted);
        }
    });
});



$(document).on('change', '.user-dropdown',function () {
    var id = $(this).val();
    var url = PayrollUrl;
    url = url.replace(':id',id);  
    axios({
    method  : 'GET',
    url : url,
    }).then((res)=>{
        console.log(res.data.attendance);
        console.log(res.data);
        $('#working-days').val(res.data.attendance);
        $('#paid-leave').val(res.data.paid_leave);
        $('#unpaid-leave').val(res.data.unpaid_leave);
    })
    .catch((err) => {throw err});
});        