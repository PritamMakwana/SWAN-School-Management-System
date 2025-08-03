$(document).on('click', '.delete-holiday', function () {
    swal({
            title: areYouSure,
            text: notRecover,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        })
        .then((willDelete) => {
            if (willDelete) {
                id = $(this).attr('id');
                var url = holidayDeleteUrl;
                url = url.replace(':id', id);
                $.ajax({
                    type: "post",
                    url: url,
                    data: {
                        '_token': csrf_token
                    },
                    success: function (data) {
                        swal(holidayDeleted, {
                            icon: "success",
                        });
                        location.reload();
                    },
                    error: function (data) {
                        swal(holidayWentWrong, {
                            icon: "warning",
                        });
                    },
                });
            } else {
                swal(holidayNotDeleted);
            }
        });
});

// edit holiday modal code
$(document).on('click', '.edit-holiday', function () {
    id = $(this).attr('id');
    var url = holidayEditUrl;
    url = url.replace(':id', id);
    axios({
            method: 'GET',
            url: url,
        })
        .then((res) => {
            console.log(res.data.id);
            $('#holiday-id').val(res.data.id);
            $('#holiday-name').val(res.data.name);
            $('#date-id').val(res.data.date);
            $("#edit-modal").modal('show');
        })
    });

    //update script for holiday
    const editApp = new Vue({
        el: '#edit-app',
        data: {
            form: {
                id : '',
                name: '',
                date: '',
            },
            allerros: [],
            success: false,
        },
        methods: {
            onSubmit() {
                dataform = new FormData();
                dataform.append('id', $('#holiday-id').val());
                dataform.append('name', $('#holiday-name').val());
                dataform.append('date', $('#date-id').val());
                axios.post(holidayUpdateUrl, dataform).then(response => {
                    this.allerros = [];
                    this.form.id = '';
                    this.form.name = '';
                    this.form.date = '';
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
    //store script for holiday
    const app = new Vue({
        el: '#app',
        data: {
            form: {
                name: '',
                date: '',
            },
            allerros: [],
            success: false,
        },
        methods: {
            onSubmit() {
                dataform = new FormData();
                dataform.append('name', $('#name').val());
                dataform.append('date', $('#date').val());
                axios.post(holidayStoreUrl, dataform).then(response => {
                    this.allerros = [];
                    this.form.name = '';
                    this.form.date = '';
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
var year = (new Date).getFullYear();
$('.datetimepicker-create').datetimepicker({
    format: 'YYYY-MM-DD',
    minDate: new Date(year, 0, 1),
    maxDate: new Date(year + 1, 11, 31),
    icons: {
        date: 'fa fa-calendar',
    },
});