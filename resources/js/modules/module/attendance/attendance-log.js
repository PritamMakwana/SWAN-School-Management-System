$(function () {
    // load datatable on page load
    var loadtable = $('.datatable').DataTable({
        processing: true,
        serverSide: true,
        dataSrc: "",
        ajax: attedanceLogUrl,
        columns: [{
                data: 'DT_RowIndex',
                name: 'DT_RowIndex'
            },
            {
                data: 'user_id',
                name: 'user_id'
            },
            {
                data: 'user_name',
                name: 'user_name'
            },
            {
                data: 'created_at',
                name: 'created_at'
            },
            {
                data: 'login_logout',
                name: 'login_logout'
            },
            {
                data: 'workingHour',
                name: 'workingHour'
            },
            {
                data: 'totalhours',
                name: 'totalhours'
            },
        ]
    });
});