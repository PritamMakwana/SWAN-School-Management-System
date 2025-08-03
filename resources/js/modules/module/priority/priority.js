// on delete click call swal
    $(document).on('click', '.delete-priority', function () {
        swal({
                title: PriorityTitle,
                text: PriorityText,
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    id = $(this).attr('id');
                    var url = PriorityUrl;
                    url = url.replace(':id', id);
                    $.ajax({
                        type: "post",
                        url: url,
                        data: {
                            '_token':PriorityToken
                        },
                        success: function (data) {
                            swal(PrioritySuccess, {
                                icon: "success",
                            });
                            location.reload();
                        },
                        error: function (data) {
                            swal(PriorityError, {
                                icon: "warning",
                            });
                        },
                    });
                } else {
                    swal(PriorityNotDeleted);
                }
            });
    });
    // edit project modal code
    $(document).on('click', '.edit-priority', function () {
        id = $(this).attr('id');
        var url = PriorityEditUrl;
        url = url.replace(':id', id);
        axios({
                method: 'GET',
                url: url,
            })
            .then((res) => {
                $('#priority-id').val(res.data.id);
                $('#priority-name').val(res.data.name);
                $('#favcolor').val(res.data.color);
                $("#edit-modal").modal('show');
            })
            .catch((err) => {
                throw err
            });
    });
    //update script for department
    const editApp = new Vue({
        el: '#edit-app',
        data: {
            form: {
                id: '',
                name: '',
                color: '',
            },
            allerros: [],
            success: false,
        },
        methods: {
            onSubmit() {
                dataform = new FormData();
                dataform.append('name', $('#priority-name').val());
                dataform.append('id', $('#priority-id').val());
                dataform.append('color', $('#favcolor').val());
                axios.post(PriorityUpdateUrl, dataform).then(response => {
                    this.allerros = [];
                    this.form.id = '';
                    this.form.name = '';
                    this.form.color = '';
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
    //store script for department
    const app = new Vue({
        el: '#app',
        data: {
            form: {
                name: '',
            },
            allerros: [],
            success: false,
        },
        methods: {
            onSubmit() {
                dataform = new FormData();
                dataform.append('name', this.form.name);
                dataform.append('color', this.form.color);
                axios.post(PriorityStoreUrl, dataform).then(response => {
                    this.allerros = [];
                    this.form.name = '';
                    this.form.color = '';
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
    $("#favcolor").change(function () {
        $(".border1").css('background-color', $(this).val());
    });
