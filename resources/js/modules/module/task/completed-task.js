$(document).on('click', '.edit-status', function () {
    id = $(this).attr('id');
    $('.task-id').val(id);
    $('#create-modal-my-task').modal('show');
});

$(document).on('click','.completed-edit-status',function(){
    id = $(this).attr('id');
    $('.task-id').val(id);
    $('#create-modal-task').modal('show');
});