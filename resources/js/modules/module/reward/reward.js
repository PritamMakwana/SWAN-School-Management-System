 // on delete click call swal
  $(document).on('click', '.delete-reward', function () {
      swal({
              title: RewardTitle,
              text: RewardText,
              icon: "warning",
              buttons: true,
              dangerMode: true,
          })
          .then((willDelete) => {
              if (willDelete) {
                  id = $(this).attr('id');
                  var url = RewardUrl;
                  url = url.replace(':id', id);
                  $.ajax({
                      type: "post",
                      url: url,
                      data: {
                          '_token': RewardToken
                      },
                      success: function (data) {
                          swal(RewardSuccess, {
                              icon: "success",
                          });
                          location.reload();
                      },
                      error: function (data) {
                          swal(RewardError, {
                              icon: "warning",
                          });
                      },
                  });
              } else {
                  swal(RewardNotDeleted);
              }
          });
  });
  // edit project modal code
  $(document).on('click', '.edit-reward', function () {
      id = $(this).attr('id');
      var url = RewardEditUrl;
      url = url.replace(':id', id);
      axios({
              method: 'GET',
              url: url,
          })
          .then((res) => {
              console.log(res);
              $('#reward-id').val(res.data.id);
              $('#reward-name').val(res.data.name);
              $('#gift-item').val(res.data.gift_item);
              $('#cash-prize').val(res.data.cash_prize);
              $('#date-id').val(res.data.date);
              $('#user-id').val(res.data.user_id);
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
              gift_item: '',
              cash_prize: '',
              date: '',
              user_id: '',
          },
          allerros: [],
          success: false,
      },
      methods: {
          onSubmit() {
              dataform = new FormData();
              dataform.append('id', $('#reward-id').val());
              dataform.append('name', $('#reward-name').val());
              dataform.append('gift_item', $('#gift-item').val());
              dataform.append('cash_prize', $('#cash-prize').val());
              dataform.append('date', $('#date-id').val());
              dataform.append('user_id', $('#user-id').val());
              axios.post(RewardUpdateUrl, dataform).then(response => {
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
              name: '',
              gift_item: '',
              cash_prize: '',
              date: '',
              user_id: '',
          },
          allerros: [],
          success: false,
      },
      methods: {
          onSubmit() {
              dataform = new FormData();
              dataform.append('name', $('#name').val());
              dataform.append('gift_item', $('#reward-gift-item').val());
              dataform.append('cash_prize', $('#prize').val());
              dataform.append('date', $('#reward-date').val());
              dataform.append('user_id', $('#reward-user-id').val());
              axios.post(RewardStoreUrl, dataform).then(response => {
                  this.allerros = [];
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
  var year = (new Date).getFullYear();
  $('.datetimepicker-create').datetimepicker({
      format: 'YYYY-MM-DD',
      minDate: new Date(year, 0, 1),
      maxDate: new Date(year, 11, 31),
      icons: {
          date: 'fa fa-calendar',
      },
  });
