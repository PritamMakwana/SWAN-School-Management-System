 // on delete click call swal
    $(document).on('click', '.delete-vacations', function () {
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
                    var url = vacationDestroyUrl;
                    url = url.replace(':id', id);
                    $.ajax({
                        type: "post",
                        url: url,
                        data: {
                            '_token': vacationToken
                        },
                        success: function (data) {
                            swal(vacationDeleted, {
                                icon: "success",
                            });
                            location.reload();
                        },
                        error: function (data) {
                            swal(somethingWentWrong, {
                                icon: "warning",
                            });
                        },
                    });
                } else {
                    swal(vacationNotDeleted);
                }
            });
    });
    // edit vacations modal code
    $(document).on('click', '.edit-vacations', function () {
        id = $(this).attr('id');
        var url = vacationEditUrl;
        url = url.replace(':id', id);
        axios({
                method: 'GET',
                url: url,
            }).then((res) => {
                $('#start-date').val(res.data.start_date);
                $('#end-date').val(res.data.end_date);
                $('#reason').val(res.data.reason);
                $('#vacation-id').val(res.data.id);
                $('#paid-leave').val(res.data.paid_leave);
                $('#unpaid-leave').val(res.data.unpaid_leave);
                $("#edit-modal").modal('show');
            })
            .catch((err) => {
                throw err
            });
    });
    //update script for vacations
    const editApp = new Vue({
        el: '#edit-app',
        data: {
            form: {
                id: '',
                start_date: '',
                end_date: '',
                paid_leave: '',
                unpaid_leave: '',
                reason: '',
            },
            allerros: [],
            success: false,
        },
        methods: {
            onSubmit() {
                dataform = new FormData();
                dataform.append('id', $('#vacation-id').val());
                dataform.append('start_date', $('#start-date').val());
                dataform.append('end_date', $('#end-date').val());
                dataform.append('reason', $('#reason').val());
                dataform.append('paid_leave', $('#paid-leave').val());
                dataform.append('unpaid_leave', $('#unpaid-leave').val());
                axios.post(vacationUpdateUrl, dataform).then(response => {
                    this.allerros = [];
                    this.form.id = '';
                    this.form.start_date = '';
                    this.form.end_date = '';
                    this.form.reason = '';
                    this.form.paid_leave = '';
                    this.form.unpaid_leave = '';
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
    
    $(document).on('click','.reason', function(){
        let leave = allocateleave;
        let paidLeaves = parseInt(paidLeavesParse);
 
        let start = $('.start-date').val();
        let end = $('.end-date').val();
 
        let from = new Date(start);
        let to = new Date(end);
 
        let days = ((to - from) / 1000 / 60 / 60 / 24);
        if (!start || !end) {
            return 'not defined!';
        }
        let remainingLeaves = (leave - days);
        let remainingLeave = (remainingLeaves - paidLeaves);
        if (end == start) {
            days = 0.5;
            remainingLeave = (remainingLeave - 0.5);
        }
        if (remainingLeave > 0) {
            $('.unpaid-leave').val(0);
            $('.paid-leave').val(days);
        } else {
            let unpaid = Math.abs(remainingLeave);
            $('.paid-leave').val(days - unpaid);
            $(".unpaid-leave").val(unpaid);
        }
    });

    $(document).on('click','#reason', function(){
        let leave = allocateleave;
        let paidLeaves = parseInt(paidLeavesParse);
        let start = $('#start-date').val();
        let end = $('#end-date').val();
        let from = new Date(start);
        let to = new Date(end);
        let days = ((to - from) / 1000 / 60 / 60 / 24);
        if (!start || !end) {
            return 'not defined!';
        }
        let remainingLeaves = (leave - days);
        let remainingLeave = (remainingLeaves - paidLeaves);
        if (end == start) {
            days = 0.5;
            remainingLeave = (remainingLeave - 0.5);
        }
        if (remainingLeave > 0) {
            $('#unpaid-leave').val(0);
            $('#paid-leave').val(days);
        } else {
            let unpaid = Math.abs(remainingLeave);
            $('#paid-leave').val(days - unpaid);
            $("#unpaid-leave").val(unpaid);
        }
    });
    //store script for vacations
    const app = new Vue({
        el: '#app',
        data: {
            form: {
                reason: '',
                start_date: '',
                end_date: '',
                allocate_leave: '',
                paid_leave: '',
                unpaid_leave: '',
            },
            allerros: [],
            success: false,
        },
        methods: {
            onSubmit() {
                dataform = new FormData();
                dataform.append('reason', $('.reason').val());
                dataform.append('start_date', $('.start-date').val());
                dataform.append('end_date', $('.end-date').val());
                dataform.append('allocate_leave', $('.remaining-leave').val());
                dataform.append('paid_leave',  $('.paid-leave').val());
                dataform.append('unpaid_leave', $('.unpaid-leave').val());
                axios.post(vacationStoreUrl, dataform).then(response => {
                    this.allerros = [];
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
    $('.datetimepicker-create').datetimepicker({
        format: 'YYYY-MM-DD',
        icons: {
            date: 'fa fa-calendar',
        },
    });