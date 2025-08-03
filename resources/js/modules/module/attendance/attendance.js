$(function () {
    // load datatable on page load
    var loadtable = $('.datatables').DataTable({
        processing: true,
        serverSide: true,
        dataSrc: "",
        ajax: getAttendanceUrl,
        columns: [{
                data: 'DT_RowIndex',
                name: 'DT_RowIndex'
            },
            {
                data: 'logged_in',
                name: 'logged_in'
            }, 
            {
                data: 'logged_out',
                name: 'logged_out'
            },
            {
                data: 'totalhours',
                name: 'totalhours'
            },
            {
                data: 'working_hours',
                name: 'working_hours'
            },
        ]
    });

    $(document).on('click', '.log-in', function () {
        axios({
                method: 'GET',
                url: employeeLoginUrl,
            })
            .then((res) => {
                if (res.data.is_logged_in == 1) {
                    swal("{{ __('attendances::lang.attendance-marked') }}", {
                        icon: "warning",
                    });
                } else {
                    $('.append-attedance-mark-button').append(
                        '<a href="javascript:void(0)" class="btn btn-danger log-out"><i class="fas fa-sign-out-alt"></i> Punch Out</a>'
                        );
                    $('.log-in').remove();
                    loadtable.ajax.reload();
                }

            })
            .catch((err) => {
                throw err
            });
    });

    // logged out script
    $(document).on('click', '.log-out', function () {
        swal({
                title: "{{ __('attendances::lang.are-you-sure-logged-out') }}",
                text: "{{ __('attendances::lang.once-you-logged-out-not-login-again') }}",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    var url = employeeLogoutUrl;
                    $.ajax({
                        type: "get",
                        url: url,
                        success: function (data) {
                            if (data == 0) {
                                location.reload();
                            } else {
                                swal("{{ __('attendances::lang.logged-out') }}", {
                                    icon: "success",
                                });
                                $('.append-attedance-mark-button').append(
                                    '<a href="javascript:void(0)" class="btn btn-success log-in"><i class="fas fa-sign-in-alt"></i> Punch In</a>'
                                    );
                                $('.log-out').remove();
                                loadtable.ajax.reload();
                            }
                        },
                        error: function (data) {
                            swal("{{ __('attendances::lang.something-went-wrong') }}", {
                                icon: "warning",
                            });
                        },
                    });
                } else {
                    swal("{{ __('attendances::lang.keep-doing-work') }}");
                }
            });
    });

    //code for digitial clock
    clockUpdate();
    setInterval(clockUpdate, 1000);

    function clockUpdate() {
        var customTimeZone = configTime;
        var dateObj = new Date;
        var date = new Date(dateObj.toLocaleString("en-US", {
            timeZone: customTimeZone
        }));

        function addZero(x) {
            if (x < 10) {
                return x = '0' + x;
            } else {
                return x;
            }
        }

        function twentyFourHour(x) {
            if (x > 24) {
                return x = x - 24;
            } else if (x == 0) {
                return x = 24;
            } else {
                return x;
            }
        }
        var h = addZero(twentyFourHour(date.getHours()));
        var m = addZero(date.getMinutes());
        var s = addZero(date.getSeconds());
        $('.digital-clock').text(h + ':' + m + ':' + s)
    }
});