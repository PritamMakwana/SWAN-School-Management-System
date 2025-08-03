$(function () {
    $(document).on('submit','.vacation-form',function(){
        e.preventDefault();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $(`[name="_token"]`).val()
            }
        });
        $.ajax({
            url: updateStatusUrl,
            method: 'post',
            data: {
                status: $(`[name="status"]`).val(),
                vacation_id: $(`[name="vacation_id"]`).val(),
            },
            success: function () {
                $('#create-modal').modal('hide');
                location.reload();
            }
        });
    });
});