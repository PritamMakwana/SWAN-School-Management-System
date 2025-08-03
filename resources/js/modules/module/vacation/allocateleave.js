// on delete click call swal
    $(document).on('click','.delete-leave',function(){
        swal({
            title: VacationAllocateTitle,
            text: VacationAllocateText,
            icon: "warning",
            buttons: true,
            dangerMode: true,
            })
            .then((willDelete) => {
            if (willDelete) {
                id = $(this).attr('id');
                var url = VacationAllocateUrl;
                url = url.replace(':id',id);
                $.ajax({           
                    type:"post",
                    url: url,
                    data: {'_token': VacationAllocateToken},
                    success: function(data) {
                        swal(VacationAllocateSuccess, {
                            icon: "success",
                        });
                        location.reload();
                    },
                    error: function(data) {
                        swal(VacationAllocateError, {
                            icon: "warning",
                        });
                    },
                });
            } else {
                swal(VacationAllocateNotDeleted);
            }
        });
    });
    
    // edit Allocated Leave modal code
    $(document).on('click','.edit-leave',function(){
        id = $(this).attr('id');
        var url = VacationAllocateEditUrl;
        url = url.replace(':id',id);           
        axios({
        method  : 'GET',
        url : url,
        }).then((res)=>{
            $('#allocate-id').val(res.data.id);
            $('#allocate-leave').val(res.data.allocate_leave);
            $("#user-id").val(res.data.user_id);
            $("#edit-modal").modal('show');
        })
        .catch((err) => {throw err});
    });

    //update script for allocate leave
    const editApp = new Vue({
        el: '#edit-app',
        data: {
            form: {
                id : '',
                allocate_leave: '',
            },
            allerros: [],
            success: false,
        },
        methods: {
            onSubmit() {
                dataform = new FormData();
                dataform.append('id', $('#allocate-id').val());
                dataform.append('allocate_leave', $('#allocate-leave').val());
                axios.post(VacationAllocateUpdateUrl, dataform).then(response => {
                    this.allerros = [];
                    this.form.id = '';
                    this.form.allocate_leave = '';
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

    //store script for allocate leave
    const app = new Vue({
        el: '#app',
        data: {
            form: {
                allocate_leave : '',
                user_id : '',
            },
            allerros: [],
            success: false,
        },
        methods: {
            onSubmit() {
                dataform = new FormData();
                dataform.append('allocate_leave', this.form.allocate_leave);
                dataform.append('user_id', this.form.user_id);
                axios.post(VacationAllocateStoreUrl, dataform).then(response => {
                    this.allerros = [];
                    this.form.allocate_leave = '';
                    this.form.user_id = '';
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