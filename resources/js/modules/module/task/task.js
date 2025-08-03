        // on view tasks specification
        $(document).on('click', '.view-task', function () {
            id = $(this).attr('id');
            var url = taskDetailUrl;
            url = url.replace(':id', id);
            axios({
                    method: 'get',
                    url: url,
                    data: {
                        '_token': TaskToken
                    },
                }).then((res) => {
                    $("#specification-id").val(res.data.specification);
                    $("#create-modal").modal('show');
                })
                .catch((err) => {
                    throw err
                });
        });

        // on delete click call swal
        $(document).on('click', '.delete-task', function () {
            swal({
                    title: TaskTitle,
                    text: TaskText,
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        id = $(this).attr('id');
                        var url = TaskUrl;
                        url = url.replace(':id', id);
                        $.ajax({
                            type: "post",
                            url: url,
                            data: {
                                '_token': TaskToken
                            },
                            success: function (data) {
                                if (data == 0) {
                                    swal(TaskRunning, {
                                        icon: "warning",
                                    });
                                } else {
                                    swal(TaskSuccess, {
                                        icon: "success",
                                    });
                                }

                                location.reload();
                            },
                            error: function (data) {
                                swal(TaskError, {
                                    icon: "warning",
                                });
                            },
                        });
                    } else {
                        swal(TaskNotDeleted);
                    }
                });
        });

        $(function () {
            var loadtable = $('.datatables').DataTable({
                processing: true,
                serverSide: true,
                dataSrc: "",
                ajax: adminTaskGetUrl,
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },

                    {
                        data: 'username',
                        name: 'username'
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

            setInterval(function () {
                loadtable.ajax.reload();
            }, 5000);
        });


        $(function () {
            if ($("#elm2").length > 0) {
                tinymce.init({
                    readonly: 1,
                    selector: "textarea#elm2",
                    content_style: ".mce-content-body {font-size:20px;font-family:Arial,sans-serif;}",
                    theme: "modern",
                    height: 200,
                });
            }
        });

        $(document).on('click', '.comment-form', function () {
            var formId = $(this).attr('id');
            $("#" + formId).submit(function (e) {
                e.preventDefault(); // avoid to execute the actual submit of the form.
                let data = $("#" + formId).serialize(); // get all form information
                let url = $("#" + formId).attr('action'); // get form url
                axios({
                        method: 'POST',
                        url: url,
                        params: {
                            data: data
                        },
                    })
                    .then((res) => {
                        swal(TaskCommentUpdated, {
                            icon: "success",
                        });
                    })
                    .catch((err) => {
                        throw err
                    });
            });
        });


        $(document).on('click', '.edit-status', function () {
            id = $(this).attr('id');
            $('.task-id').val(id);
            $('#create-modal-task').modal('show');
        });
