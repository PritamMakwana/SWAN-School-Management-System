$(function () {
    // load datatable on page load
    var loadtable = $('.datatables').DataTable({
        processing: true,
        serverSide: true,
        dataSrc: "",
        ajax: taskGetUrl,
        columns: [{
                data: 'DT_RowIndex',
                name: 'DT_RowIndex'
            },
            {
                data: 'title',
                name: 'title'
            },
            {
                data: 'project-title',
                name: 'project-title'
            },
            {
                data: 'priority',
                name: 'priority'
            },
            {
                data: 'taskstatus',
                name: 'taskstatus'
            },
            {
                data: 'duration',
                name: 'duration'
            },
            {
                data: 'action',
                name: 'action'
            },
        ]
    });

    //function to start task
    $(document).on('click', '.start-task', function () {
        let data = $(this).attr('id');
        axios({
                method: 'GET',
                url: taskStartUrl,
                params: {
                    id: data
                },
            })
            .then((res) => {
                if (res.data.is_logged_in == 0) {
                    location.reload();
                } else {
                    loadtable.ajax.reload();
                }
            })
            .catch((err) => {
                throw err
            });
    });

    //function to stop task
    $(document).on('click', '.stop-task', function () {
        let data = $(this).attr('id');
        axios({
                method: 'GET',
                url: taskStopUrl,
                params: {
                    id: data
                },

            })
            .then((res) => {
                loadtable.ajax.reload();
            })
            .catch((err) => {
                throw err
            });
    });

    //function to move task to completed
    $(document).on('click', '.finish-task', function () {
        
    swal({  
        
            title: haveTaskCompleted,
            text: workMoveToFinish,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        })
        .then((willDelete) => {
            if (willDelete) {
                var url = taskCompletedUrl;
                var id  = $(this).attr('data-id');
                $.ajax({
                    type: "post",
                    url: url,
                    data: {'_token': csrf_token, 'id' : id},
                    success: function (data) {
                        console.log(data.is_logged_in);
                        if(data.is_logged_in == 0) {
                            location.reload()
                        }else{
                        swal(taskCompleted, {
                            icon: "success",
                        });
                        loadtable.ajax.reload();
                        }
                    },
                    error: function (data) {
                        swal(wentWrong, {
                            icon: "warning",
                        });
                    },
                });
            } else {
                swal(comeBack);
            }
        });
    });
});