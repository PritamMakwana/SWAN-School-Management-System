$(document).on('click','.delete-notice',function(){
    swal({
        title: noticeTitle,
        text: noticeText,
        icon: "warning",
        buttons: true,
        dangerMode: true,
        })
        .then((willDelete) => {
        if (willDelete) {
            id = $(this).attr('id');
            var url = deleteNoticeUrl;
            url = url.replace(':id',id);
            $.ajax({           
                type:"post",
                url: url,
                data: token,
                success: function(data) {
                        swal(noticeDeleted, {
                            icon: "success",
                        });
                    location.reload(); 
                },
                error: function(data) {
                    swal(noticeWentWrong, {
                        icon: "warning",
                    });
                },
            });
        } else {
            swal(noticeNotDeleted);
        }
    });
});

// edit project modal code
$(document).on('click','.edit-notice',function(){
    id = $(this).attr('id');
    var url = noticeEditUrl;
    url = url.replace(':id',id);  
    axios({
    method  : 'get',
    url : url,
    data: {'_token': token},
    })
    .then((res)=>{
        $('#notice-id').val(res.data.id);
        $('#title-id').val(res.data.title);
        tinymce.get('elm1').setContent(res.data.description);
        $("#edit-modal").modal('show');
    })
    .catch((err) => {throw err});
});
//update script for department
const editApp = new Vue({
    el: '#edit-app',
    data: {
        form: {
            name: '',
            id : '',
        },
        allerros: [],
        success: false,
    },
    methods: {
        onSubmit() {
            dataform = new FormData();
            dataform.append('id', $('#notice-id').val());
            dataform.append('title', $('#title-id').val());
            dataform.append('description', tinyMCE.get('elm1').getContent());
            axios.post(noticeUpdateUrl, dataform).then(response => {
                this.allerros = [];
                this.form.name = '';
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
//store script for department
const app = new Vue({
    el: '#app',
    data: {
        form: {
            title: '',
            description: '',
        },
        allerros: [],
        success: false,
    },
    methods: {
        onSubmit() {
            dataform = new FormData();
            dataform.append('title', this.form.title);
            dataform.append('description', tinyMCE.get('description').getContent());
            axios.post(noticeStoreUrl, dataform).then(response => {
                this.allerros = [];
                this.form.title = '';
                this.form.description = '';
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