 // on delete click call swal
 $(document).on('click', '.delete-role', function () {
     swal({
             title: RoleTitle,
             text: RoleText,
             icon: "warning",
             buttons: true,
             dangerMode: true,
         })
         .then((willDelete) => {
             if (willDelete) {
                 id = $(this).attr('id');
                 var url = RoleUrl;
                 url = url.replace(':id', id);
                 $.ajax({
                     type: "post",
                     url: url,
                     data: {
                         '_token': RoleToken
                     },
                     success: function (data) {
                         if (data == 'false') {
                             swal(RoleNotDeleted, {
                                 icon: "warning",
                             });
                         } else {
                             swal(RoleSuccess, {
                                 icon: "success",
                             });
                         }
                         location.reload();
                     },
                     error: function (data) {
                         swal(RoleError, {
                             icon: "warning",
                         });
                     },
                 });
             } else {
                 swal(RoleNotDeleted);
             }
         });
 });

 // edit project modal code
 $(document).on('click', '.edit-role', function () {
     id = $(this).attr('id');
     var url = RoleEditUrl;
     url = url.replace(':id', id);
     var roles = jsonRoles;
     axios({
             method: 'GET',
             url: url,
         })
         .then((res) => {
             var rolesForShow = [];
             $("#priority").html("");
             var staticOpt1 = RoleSelect;
             var staticOpt2 = RoleNoParent;
             $('#priority').append('<option value="">' + staticOpt1 + '</option>' +
                 '<option value="0">' + staticOpt2 + '</option>');

             $.each(roles, function (key, role) {
                 if (role.id != res.data.id) {
                     $('#priority').append($("<option>pick any one option</option>").attr(
                         "value", role.id).text(role.name));
                 }
             });
             $('#role-name').val(res.data.name);
             $('#role-id').val(res.data.id);
             $('#priority').val(res.data.priority);
             $("#edit-modal").modal('show');
         })
         .catch((err) => {
             throw err
         });
 });
 //update script for department
 const editApp = new Vue({
     el: '#edit-app',
     data: {
         form: {
             id: '',
             name: '',
             priority: '',
         },
         allerros: [],
         success: false,
     },
     methods: {
         onSubmit() {
             dataform = new FormData();
             dataform.append('id', $('#role-id').val());
             dataform.append('name', $('#role-name').val());
             dataform.append('priority', $('#priority').val());
             axios.post(RoleUpdateUrl, dataform).then(response => {
                 this.allerros = [];
                 this.form.id = '';
                 this.form.name = '';
                 this.form.priority = '';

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
             name: '',
             priority: '',
         },
         allerros: [],
         success: false,
     },
     methods: {
         onSubmit() {
             dataform = new FormData();
             dataform.append('name', this.form.name);
             dataform.append('priority', this.form.priority);
             axios.post(RoleStoreUrl, dataform).then(response => {
                 this.allerros = [];
                 this.form.name = '';
                 this.form.priority = '';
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
