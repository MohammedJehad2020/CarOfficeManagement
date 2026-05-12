<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.js"></script>
<!--begin::Javascript-->
<script>
    var hostUrl = "assets/";
</script>
<!--begin::Global Javascript Bundle(used by all pages)-->
<script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
<script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
<!--end::Global Javascript Bundle-->
<!--begin::Page Vendors Javascript(used by this page)-->
<script src="{{ asset('assets/plugins/custom/leaflet/leaflet.bundle.js') }}"></script>
<script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
<!--end::Page Vendors Javascript-->
<script src="{{ asset('assets/js/custom/apps/user-management/users/list/table.js') }}"></script>
<script src="{{ asset('assets/js/custom/apps/user-management/users/list/export-users.js') }}"></script>
<script src="{{ asset('assets/js/custom/apps/user-management/roles/list/update-role.js') }}"></script>
<script src="{{ asset('assets/js/custom/apps/user-management/users/list/add.js') }}"></script>

<!--begin::Page Custom Javascript(used by this page)-->
<script src="{{ asset('assets/js/custom/account/settings/signin-methods.js') }}"></script>
<script src="{{ asset('assets/js/custom/account/settings/profile-details.js') }}"></script>
<script src="{{ asset('assets/js/custom/account/settings/deactivate-account.js') }}"></script>

<script src="{{ asset('assets/js/custom/modals/select-location.js') }}"></script>
<script src="{{ asset('assets/js/widgets.bundle.js') }}"></script>
<script src="{{ asset('assets/plugins/custom/formrepeater/formrepeater.bundle.js') }}"></script>
<script src="{{ asset('assets/js/custom/widgets.js') }}"></script>
<script src="{{ asset('assets/js/custom/apps/ecommerce/catalog/save-category.js') }}"></script>
<script src="{{ asset('assets/js/custom/apps/chat/chat.js') }}"></script>
<script src="{{ asset('assets/js/custom/utilities/modals/upgrade-plan.js') }}"></script>
<script src="{{ asset('assets/js/custom/utilities/modals/create-app.js') }}"></script>
<script src="{{ asset('assets/js/custom/utilities/modals/users-search.js') }}"></script>
<script src="https://unpkg.com/axios/dist/axios.min.js"></script>
<script>
    $(document).ready(function () {
        $('#customerDropdown').change(function () {
            var selectedOption = $(this).val();
            if (selectedOption) {
                window.location.href = selectedOption;
            }
        });
    });
</script>
<script>
function loadMaps() {
 
  initMap();
  initMap2();
  initMap4();


}
</script>
{{-- Add New Order --}}
<script>
  function addOrder(id) {
      url = '{{ route('orders.create', ':id') }}',
          url = url.replace(':id', id);

      $.ajax({
          type: "GET",
          url: url,
          data: {
              customer_id: id,
          },
          success: function(response) {
              $('#kt_modal_add_order').replaceWith(response);
              $('#kt_modal_add_order').modal('show');
          }
      });

  }
</script>
<script>
  var GOOGLE_MAPS_API_KEY = '{{ env("GOOGLE_MAPS_API_KEY") }}';
</script>
<script async defer
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCzWEvkJgel6-6AGYnYSkkgT_qj5OOQvkY&callback=loadMaps"
    type="text/javascript"></script>
<!--end::Page Custom Javascript-->
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>

  // Enable pusher logging - don't include this in production
  Pusher.logToConsole = true;
  var pusherApiKey = '{{ env("PUSHER_APP_KEY") }}';
  var pusherAppCluster = '{{ env("PUSHER_APP_CLUSTER") }}';

  var pusher = new Pusher(pusherApiKey, {
    cluster: pusherAppCluster
  });

  var channel = pusher.subscribe('order-status-changed');
  channel.bind('App\\Events\\OrderStatusChanged', function(data) {
    var office_id = '{{ Auth::guard("web")->id() }}';
    if(office_id == data.order.office_id){
        var message = "{{ t('Order : ') }}" + data.order.customer.name + '{{ t(" - New Status: ") }}' + data.order.status_name;
        var audio_path = '{{ asset("assets/sounds/mixkit-correct-answer-tone-2870.wav") }}';
        const audio = new Audio(audio_path);
        audio.play();
        var tableOrders = $('.ChangeStatus').DataTable();
        var rowData = tableOrders.rows().data().toArray();

        // Find the row index based on the order ID
        var rowIndex = rowData.findIndex(function(row) {
            return row.id === data.order.id; 
        });

        if (rowIndex !== -1) {
            rowData[rowIndex].status = data.order.status_name;
            rowData[rowIndex].started_at = data.order.started_at;
            rowData[rowIndex].end_at = data.order.end_at;
            tableOrders.row(rowIndex).data(rowData[rowIndex]).draw(false);
        }

        if(data.order.status == 0){
            toastr.warning(message);
        }else if(data.order.status == 1 || data.order.status == 4 || data.order.status == 2){
            toastr.success(message);
        }else if(data.order.status == 3){
            toastr.info(message);
        }else if(data.order.status == 5){
            toastr.error(message);
        }
    }
  });
</script>
<script>
  Pusher.logToConsole = true;
  var pusherDriverAddOrder = new Pusher(pusherApiKey, {
    cluster: pusherAppCluster
  });

  var channelAddOrder = pusherDriverAddOrder.subscribe('driver-add-new-order');
  channelAddOrder.bind('App\\Events\\DriverAddNewOrder', function(data) {
    var office_id = '{{ Auth::guard("web")->id() }}';
    $(document).ready(function() {
        var dataTableOrdersHome = $('.OrdersTable').DataTable();

      var statusHtml = '<span class="badge badge-light-' + data.order.status_color + ' me-4">' + data.order.status_name + '</span>';
      var checkboxInput = '<input type="checkbox" class="select-checkbox" value="' + data.order.id + '">';
      var newRow = [
      ];

      // Add the new column data to each row
      dataTableOrdersHome.rows().every(function (rowIdx, tableLoop, rowLoop) {
          var newData = newRow[rowIdx]; // Replace this with your actual logic
          dataTableOrdersHome.cell(rowIdx, -1).data(newData); // Assuming the new column is the last one
      });

      // Resort the table based on the new column
      var newColumnIndex = dataTableOrdersHome.columns().indexes().length - 1; // Assuming the new column is the last one
      dataTableOrdersHome.order([[newColumnIndex, 'asc']]).draw(false);
    });
    

    if(office_id == data.order.office_id){
        var audio_path = '{{ asset("assets/sounds/mixkit-correct-answer-tone-2870.wav") }}';
        const audio = new Audio(audio_path);
        audio.play();
        var message = "{{ t('Driver : ') }}" + data.order.driver.name + '{{ t(" - Add New order for: ") }}' + data.order.customer.name;
        toastr.success(message);
    }
  });
</script>
<script>
  Pusher.logToConsole = true;
  var pusherCustomerAddOrder = new Pusher(pusherApiKey, {
    cluster: pusherAppCluster
  });

  var channelCustomerAddOrder = pusherCustomerAddOrder.subscribe('customer-add-new-order');
  channelCustomerAddOrder.bind('App\\Events\\CustomerAddNewOrder', function(data) {
    var office_id = '{{ Auth::guard("web")->id() }}';

    if(office_id == data.order.office_id){
        var message = "{{ t('Customer : ') }}" + data.order.customer.name + '{{ t(" - Add New order.") }}';
        var audio_path = '';
        if(data.order.from_lon == null && data.order.driver_id == null){
          audio_path = '{{ asset("assets/sounds/danger.mp3") }}';
        }else{
          audio_path = '{{ asset("assets/sounds/mixkit-correct-answer-tone-2870.wav") }}';
        }
        const audio = new Audio(audio_path);
        audio.play();
        toastr.success(message);
    }
    $(document).ready(function() {
        var dataTableOrdersHome = $('.OrdersTable').DataTable();

      var statusHtml = '<span class="badge badge-light-' + data.order.status_color + ' me-4">' + data.order.status_name + '</span>';
      var checkboxInput = '<input type="checkbox" class="select-checkbox" value="' + data.order.id + '">';
      var newRow = [
      ];

      // Add the new column data to each row
      dataTableOrdersHome.rows().every(function (rowIdx, tableLoop, rowLoop) {
          var newData = newRow[rowIdx]; // Replace this with your actual logic
          dataTableOrdersHome.cell(rowIdx, -1).data(newData); // Assuming the new column is the last one
      });

      // Resort the table based on the new column
      var newColumnIndex = dataTableOrdersHome.columns().indexes().length - 1; // Assuming the new column is the last one
      dataTableOrdersHome.order([[newColumnIndex, 'asc']]).draw(false);
    });
  });
</script>
<script>

  // Enable pusher logging - don't include this in production
  Pusher.logToConsole = true;
  var pusherApiKey = '{{ env("PUSHER_APP_KEY") }}';
  var pusherAppCluster = '{{ env("PUSHER_APP_CLUSTER") }}';

  var pusher = new Pusher(pusherApiKey, {
    cluster: pusherAppCluster
  });

  var channel = pusher.subscribe('customer-change-order-status');
  channel.bind('App\\Events\\CustomerChangeOrderStatus', function(data) {
    var office_id = '{{ Auth::guard("web")->id() }}';
    if(office_id == data.order.office_id){
        var message = "{{ t('Customer : ') }}" + data.order.customer.name + '{{ t(" - Change Order Status: ") }}' + data.order.status_name;
        var audio_path = '{{ asset("assets/sounds/mixkit-correct-answer-tone-2870.wav") }}';
        const audio = new Audio(audio_path);
        audio.play();
        var tableOrders = $('.ChangeStatus').DataTable();
        var rowData = tableOrders.rows().data().toArray();

        // Find the row index based on the order ID
        var rowIndex = rowData.findIndex(function(row) {
            return row.id === data.order.id; 
        });

        if (rowIndex !== -1) {
            rowData[rowIndex].status = data.order.status_name;
            rowData[rowIndex].started_at = data.order.started_at;
            rowData[rowIndex].end_at = data.order.end_at;
            tableOrders.row(rowIndex).data(rowData[rowIndex]).draw(false);
        }

        if(data.order.status == 0 || data.order.status == 6){
            toastr.warning(message);
        }else if(data.order.status == 1 || data.order.status == 4 || data.order.status == 2){
            toastr.success(message);
        }else if(data.order.status == 3){
            toastr.info(message);
        }else if(data.order.status == 5 || data.order.status == 7){
            toastr.error(message);
        }
    }
  });
</script>
<script>
    Pusher.logToConsole = true;
    var pusherDriverAddOrder = new Pusher(pusherApiKey, {
      cluster: pusherAppCluster
    });
  
    var channelAddOrder = pusherDriverAddOrder.subscribe('test-send-notification');
    channelAddOrder.bind('App\\Events\\TestSendNotification', function(data) {
      var message = data.message;
          toastr.success(message);
    });
  </script>
