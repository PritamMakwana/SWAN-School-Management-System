$("form#uploadHolidayForm").submit(function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $(`[name="_token"]`).val()
        }
    });
    var isExcelFile = $('#customFile').val();

    var formData = new FormData($(this)[0]);

    if (isExcelFile) {
        $('#progress').show().val('this is test');
        $('.btn-formed').attr('disabled', 'disabled');
        $('.demo-b').attr('disabled', 'disabled');
        $.ajax({
            url: holidayFileImportUrl,
            type: 'POST',
            data: formData,
            async: false,
            success: function (data) {
                if (data.errors) {
                    $('.alert-danger').html('');
                    $.each(data.errors, function (key, value) {
                        $('.alert-danger').show();
                        $('.alert-danger').append('<li>' + value + '</li>');
                    });
                } else {
                    $('.alert-danger').hide();
                    $('#create-modal').modal('hide');
                    location.reload();
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    } else {
        $('#error').html('');
        $('#error').append('Upload holiday is required.');
    }
});
