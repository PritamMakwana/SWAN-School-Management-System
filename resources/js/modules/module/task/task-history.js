$(function () {
    if ($("#elm2").length > 0) {
        tinymce.init({
            readonly: 1,
            selector: "textarea#elm2",
            content_style: ".mce-content-body {font-size:20px;font-family:Arial,sans-serif;}",
            theme: "modern",
            height: 200,
        });
    }
});

$(document).on('click','.comment-form', function(){
    var formId = $(this).attr('id');
    $("#"+formId).submit(function (e) {
        e.preventDefault(); // avoid to execute the actual submit of the form.
        let data = $("#" + formId).serialize(); // get all form information
        let url = $("#" + formId).attr('action'); // get form url
        axios({
                method: 'POST',
                url: url,
                params: {
                    data: data
                },
            })
            .then((res) => {
                swal(commentUpdated, {
                            icon: "success",
                        });
            })
            .catch((err) => {
                throw err
        });
    });
});