<x-master title="{{ t('Orders') }}">
    <div id="kt_modal_add_order"></div>
    <div id="kt_modal_edit_order"></div>
    <div id="kt_modal_edit_address"></div>
    <div id="kt_modal_edit_address_to"></div>
    <div id="kt_modal_edit_order_status"></div>
    <div id="kt_modal_edit_order_driver"></div>


    <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0 pt-6">
            <!--begin::Card title-->
            <div class="card-title">
                <!--begin::Search-->
                <div class="d-flex align-items-center position-relative my-1">
                    <!--begin::Svg Icon | path: icons/duotune/general/gen021.svg-->
                    <span class="svg-icon svg-icon-1 position-absolute ms-6">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="black" />
                            <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="black" />
                        </svg>
                    </span>
                    <!--end::Svg Icon-->
                    <input type="text" data-kt-user-table-filter="search" class="form-control form-control-solid w-250px ps-14" placeholder="{{ t('search') }}" />
                </div>
                <!--end::Search-->
            </div>
            <!--begin::Card title-->
            <!--begin::Card toolbar-->
            <div class="card-toolbar">
                <!--begin::Toolbar-->
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <!--begin::Filter-->
                    <button type="button" class="btn btn-light-primary me-3" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                    <!--begin::Svg Icon | path: icons/duotune/general/gen031.svg-->
                    <span class="svg-icon svg-icon-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M19.0759 3H4.72777C3.95892 3 3.47768 3.83148 3.86067 4.49814L8.56967 12.6949C9.17923 13.7559 9.5 14.9582 9.5 16.1819V19.5072C9.5 20.2189 10.2223 20.7028 10.8805 20.432L13.8805 19.1977C14.2553 19.0435 14.5 18.6783 14.5 18.273V13.8372C14.5 12.8089 14.8171 11.8056 15.408 10.964L19.8943 4.57465C20.3596 3.912 19.8856 3 19.0759 3Z" fill="black" />
                        </svg>
                    </span>
                    <!--end::Svg Icon-->{{ t('Filter') }}</button>
                    <!--begin::Menu 1-->
                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true">
                        <!--begin::Header-->
                        <div class="px-7 py-5">
                            <div class="fs-5 text-dark fw-bolder">{{ t('Filter Options') }}</div>
                        </div>
                        <!--end::Header-->
                        <!--begin::Separator-->
                        <div class="separator border-gray-200"></div>
                        <!--end::Separator-->
                        <!--begin::Content-->
                        <div class="px-7 py-5" data-kt-user-table-filter="form">
                            <!--begin::Input group-->
                            <div class="mb-10">
                                <label class="form-label fs-6 fw-bold">{{ t('Driver:') }}</label>
                                <select class="form-select form-select-solid fw-bolder" name="driver_id" id="driver_id" data-kt-select2="true" data-placeholder="Select option" data-allow-clear="true" data-kt-user-table-filter="driver_name" data-hide-search="true">
                                    <option value="{{ null }}">{{ t('Select Driver') }}</option>
                                    @foreach($drivers as $driver)
                                      <option value="{{ $driver->id }}">{{ t($driver->name) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="mb-10">
                                <label class="form-label fs-6 fw-bold">{{ t('Customer:') }}</label>
                                <select class="form-select form-select-solid fw-bolder" name="customer_id" id="customer_id" data-kt-select2="true" data-placeholder="Select option" data-allow-clear="true" data-kt-user-table-filter="customer_name" data-hide-search="true">
                                    <option value="{{ null }}">{{ t('Select Customer') }}</option>
                                    @foreach($customers as $customer)
                                      <option value="{{ $customer->id }}">{{ t($customer->name) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-10">
                                <label class="form-label fs-6 fw-bold">{{ t('From Date:') }}</label>
                                <input type="date" name="from" id="from_date" class="form-control form-control-g form-control-solid fw-bolder">
                            </div>
                            <div class="mb-10">
                                <label class="form-label fs-6 fw-bold">{{ t('To Date:') }}</label>
                                <input type="date" name="to" id="to_date" class="form-control form-control-g form-control-solid fw-bolder">
                            </div>
                            <!--end::Input group-->
                            <!--begin::Actions-->
                            <div class="d-flex justify-content-end">
                                <button type="button" onclick="resetFilter()" class="btn btn-light btn-active-light-primary fw-bold me-2 px-6" {{-- data-kt-menu-dismiss="true" data-kt-user-table-filter="reset" --}}>{{ t('Reset') }}</button>
                                <button type="button" id="submit_filter" class="btn btn-primary fw-bold px-6" {{-- data-kt-menu-dismiss="true" --}} {{-- data-kt-user-table-filter="filter" --}}>{{ t('Apply') }}</button>
                            </div>
                            <!--end::Actions-->
                        </div>
                        <!--end::Content-->
                    </div>
                    <!--end::Menu 1-->
                    <!--end::Filter-->
                    <!--begin::Add user-->
                   {{-- @can('user-create') --}}
                    <button type="button" onclick="addOrder()" class="btn btn-primary" data-bs-toggle="modal">
                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr075.svg-->
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="black" />
                                <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="black" />
                            </svg>
                        </span>
                        <!--end::Svg Icon-->{{ t('Add Order') }}</button>
                   {{-- @endcan --}}
                    &nbsp; &nbsp;

                    <button type="button" onclick="delete_box_select()" class="btn btn-danger" data-kt-user-table-select="delete_selected">{{ t('Delete Selected') }}</button>
                    <!--end::Add user-->
                </div>
                <!--end::Toolbar-->
                <!--begin::Group actions-->
                <div class="d-flex justify-content-end align-items-center d-none" data-kt-user-table-toolbar="selected">
                    <div class="fw-bolder me-5">
                    <span class="me-2" data-kt-user-table-select="selected_count"></span>{{ t('Selected') }}</div>
                    <button type="button" class="btn btn-danger" data-kt-user-table-select="delete_selected">{{ t('Delete Selected') }}</button>
                </div>
                <!--end::Group actions-->
              
            </div>
        </div>
       <form id="DriversForm" action="{{ route('orders.export') }}" method="GET">
        <div class="card-body py-4">
            <table class="table align-middle table-row-dashed fs-6 gy-5 OrdersTable ChangeStatus" id="datatable" {{-- id="kt_table_users" --}}>
                <thead>
                    <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                        <th class="w-10px pe-2 p-5">
                            <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                <input class="form-check-input" id="check_all" type="checkbox" data-kt-check="true" data-kt-check-target="#datatable .form-check-input" value="1" />
                            </div>
                        </th> 
                        <th class="min-w-125px">{{ t('Customer') }}</th>
                        <th class="min-w-125px">{{ t('Driver') }}</th>
                        <th class="min-w-125px">{{ t('From') }}</th>
                        <th class="min-w-125px">{{ t('To') }}</th>
                        <th class="min-w-125px">{{ t('Sterted At') }}</th>
                        <th class="min-w-125px">{{ t('End At') }}</th>
                        <th class="min-w-125px">{{ t('Status') }}</th>
                        <th>{{ t('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 fw-bold">

                </tbody>
            </table>
        </div>
       </form>
    </div>
</x-master>
@include('dashboard.orders.scripts.datatableJs')
@include('dashboard.includes.scripts.orderJs')
@include('dashboard.includes.delete_item',['route_delete'=>url("/orders")])
@include('dashboard.includes.delete_array', ['route_delete' => route('orders.del_ids')])
{{-- @include('dashboard.includes.export_items', ['route_export' => route('drivers.export')]) --}}


<script>
    function addOrder(id) {
        url = '{{ route('orders.create') }}';
        $.ajax({
            type: "GET",
            url: url,
            data: {},
            success: function(response) {
                $('#kt_modal_add_order').replaceWith(response);
                $('#kt_modal_add_order').modal('show');
            }
        });

    }
</script>
<script>
    function editOrder(id) {
        url = '{{ route('orders.edit', ':id') }}',
            url = url.replace(':id', id);

        $.ajax({
            type: "GET",
            url: url,
            data: {
                id: id,
            },
            success: function(response) {
                $('#kt_modal_edit_order').replaceWith(response);
                $('#kt_modal_edit_order').modal('show');
            }
        });
    }
</script>
<script>
    function editStatus(id) {
        url = '{{ route('orders.editStatus', ':id') }}',
            url = url.replace(':id', id);

        $.ajax({
            type: "GET",
            url: url,
            data: {
                id: id,
            },
            success: function(response) {
                $('#kt_modal_edit_order_status').replaceWith(response);
                $('#kt_modal_edit_order_status').modal('show');
            }
        });
    }
</script>
  <script>
    $('#add-user').submit(function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        $.ajax({
            type: 'POST',
            url: "{{ route('drivers.store') }}",
            data: formData,
            contentType: false,
            processData: false,
            success: (data) => {
                var index = data;
                $.each(data, function(index, value) {
                    $('#' + value).removeClass('invalid-border');
                    $('#' + value + "_valid").removeClass('d-block');
                    $('#' + value + "_valid").html();
                });
                $('#datatable').DataTable().ajax.reload();
                $('#kt_modal_add_user').modal('hide')
                document.getElementById('add-user')
            .reset(); //reset all inputs in form after storing data
                //console.log(data);
                $('.error-msg').text('');

                Swal.fire({
                    text: "Added User Successfully",
                    icon: "success",
                    buttonsStyling: false,
                    confirmButtonText: "Ok, got it!",
                    customClass: {
                        confirmButton: "btn btn-primary"
                    }
                });

            },
            error: function(data) {
                $('.error-msg').text('');
                var errors = data.responseJSON.errors;
            var erorr_arr = [];
            $.each(errors, function(index, value) {
                var id_error = index+'-error';
                 $('#'+ id_error).text(value[0]);
            });
            }
        });
    });
</script>
<script>
    function resetFilter(){
        $('#driver_id').val('').change();
        $('#customer_id').val('').change();
        $('#to_date').val('').change();
        $('#from_date').val('').change();
    }
</script>

