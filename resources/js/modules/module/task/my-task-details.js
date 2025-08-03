$(function () {
    if ($("#elm2").length > 0) {
        tinymce.init({
            readonly : 1,
            selector: "textarea#elm2",
            content_style: ".mce-content-body {font-size:20px;font-family:Arial,sans-serif;}",
            theme: "modern",
            height: 200,
        });
    }
});