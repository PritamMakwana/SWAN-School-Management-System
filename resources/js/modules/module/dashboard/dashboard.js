$(function () {
    // load datatable on page load
    var loadtable = $('.datatables').DataTable({
        processing: true,
        serverSide: true,
        dataSrc: "",
        ajax: dashboardAttedanceUrl,
        columns: [{
                data: 'DT_RowIndex',
                name: 'DT_RowIndex'
            },
            {
                data: 'user_id',
                name: 'user_id'
            },
            {
                data: 'name',
                name: 'name'
            },
            {
                data: 'created_at',
                name: 'created_at'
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
