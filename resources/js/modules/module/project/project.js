  // on delete click call swal
    $(document).on('click', '.delete-project', function () {
        swal({
                title: ProjectTitle,
                text: ProjectText,
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    id = $(this).attr('id');
                    var url = ProjectUrl;
                    url = url.replace(':id', id);
                    $.ajax({
                        type: "post",
                        url: url,
                        data: {
                            '_token': ProjectToken
                        },
                        success: function (data) {
                            if (data == 0) {
                                swal(ProjectInUse, {
                                    icon: "warning",
                                });
                            } else {
                                swal(ProjectSuccess, {
                                    icon: "success",
                                });
                            }
                            location.reload();
                        },
                        error: function (data) {
                            swal(ProjectError, {
                                icon: "warning",
                            });
                        },
                    });
                } else {
                    swal(ProjectNotDeleted);
                }
            });
    });

    // edit project modal code
    $(document).on('click', '.edit-project', function () {
        id = $(this).attr('id');
        var url = ProjectEditUrl;
        url = url.replace(':id', id);
        axios({
                method: 'GET',
                url: url,
            })
            .then((res) => {
                $("#edit-modal").modal('show');
                $('#project-title').val(res.data.title);
                tinyMCE.get('project-specification').setContent(res.data.specification);
                $('#project-deadline').val(res.data.deadline);
                $('#project-start-date').val(res.data.start_date);
                $('#project-id').val(res.data.id);
                $("#project-status").val(res.data.status).find("option[value=" + res.data.status + "]")
                    .attr('selected', true);
                $("#project-priority-id").val(res.data.priority_id).find("option[value=" + res.data
                    .priority_id + "]").attr('selected', true);
            })
            .catch((err) => {
                throw err
            });
    });

    //update script for project
    const editApp = new Vue({
        el: '#edit-app',
        data: {
            form: {
                id: '',
                title: '',
                specification: '',
                start_date: '',
                deadline: '',
                priority_id: '',
                status: '',
            },
            allerros: [],
            success: false,
        },
        methods: {
            onSubmit() {
                dataform = new FormData();
                dataform.append('id', $('#project-id').val());
                dataform.append('title', $('#project-title').val());
                dataform.append('specification', tinyMCE.get('project-specification').getContent());
                dataform.append('start_date', $('#project-start-date').val());
                dataform.append('deadline', $('#project-deadline').val());
                dataform.append('priority_id', $('#project-priority-id').val());
                dataform.append('status', $('#project-status').val());
                axios.post(ProjectUpdateUrl, dataform).then(response => {
                    this.allerros = [];
                    this.form.id = '';
                    this.form.title = '';
                    this.form.specification = '';
                    this.form.start_date = '';
                    this.form.deadline = '';
                    this.form.priority_id = '';
                    this.status = '';
                    if (response.data.success) {
                        location.reload();
                    }
                }).catch((error) => {
                    this.allerros = error.response.data.errors;
                    this.success = false;
                });
            }
        },
    });
    //store script for project
    const app = new Vue({
        el: '#app',
        data: {
            allerros: [],
            success: false,
        },
        methods: {
            onSubmit() {
                dataform = new FormData();
                dataform.append('title', $('#title').val());
                dataform.append('specification', tinyMCE.get('specification-id').getContent());
                dataform.append('start_date', $('#start-date').val());
                dataform.append('deadline', $('#deadline').val());
                dataform.append('priority_id', $('#priority-id').val());
                axios.post(ProjectStoreUrl, dataform).then(response => {
                    if (response.data.success) {
                        location.reload();
                    }
                }).catch((error) => {
                    this.allerros = error.response.data.errors;
                    this.success = false;
                });
            },
        },
    });

    $(document).on('keypress', '.search-project', function (e) {
        var key = e.which;
        if (key == 13) {
            var data = {
                search_term: this.value,
            }
            axios.post(ProjectSearchUrl, data).then(response => {
                $("#search-project").html('');
                $("#search-project").append(response.data);
            }).catch((error) => {
                console.log(error);
            });
        }
    });

    $(document).on('click', '.search-button', function (e) {
        var data = {
            search_term: $('.search-project').val(),
        }
        axios.post(ProjectSearchUrl, data).then(response => {
            $("#search-project").html('');
            $("#search-project").append(response.data);
        }).catch((error) => {
            console.log(error);
        });
    });

    $(document).on('click', '.edit-status', function () {
        id = $(this).attr('id');
        $('.project-id').val(id);
        $('#create-modal-project').modal('show');
    });
