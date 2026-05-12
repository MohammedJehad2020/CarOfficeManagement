<x-master title="{{ t('Home') }}">
    <div id="kt_modal_add_order"></div>
    <div id="kt_modal_edit_order"></div>
    <div id="kt_modal_edit_order_status"></div>


	<!--begin::Row-->
    <div class="row gy-5 g-xl-10">
        <!--begin::Col-->
        <div class="col-xxl-4 mb-lg-10 mb-xl-4 mb-xxl-10">
            <div class="row g-5 g-lg-10">
                <div class="col-md-6 col-xl-6 mb-md-5 mb-xxl-10">
                    <a href="{{ route('orders.index') }}" class="card bg-warning hoverable card-l-stretch mb-5 mb-xl-8">
                        <!--begin::Body-->
                        <div class="card-body">
                            <!--begin::Svg Icon | path: icons/duotune/graphs/gra007.svg-->
                            <span class="svg-icon svg-icon-white svg-icon-3x ms-n1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path opacity="0.3" d="M20 15H4C2.9 15 2 14.1 2 13V7C2 6.4 2.4 6 3 6H21C21.6 6 22 6.4 22 7V13C22 14.1 21.1 15 20 15ZM13 12H11C10.5 12 10 12.4 10 13V16C10 16.5 10.4 17 11 17H13C13.6 17 14 16.6 14 16V13C14 12.4 13.6 12 13 12Z" fill="black"></path>
                                    <path d="M14 6V5H10V6H8V5C8 3.9 8.9 3 10 3H14C15.1 3 16 3.9 16 5V6H14ZM20 15H14V16C14 16.6 13.5 17 13 17H11C10.5 17 10 16.6 10 16V15H4C3.6 15 3.3 14.9 3 14.7V18C3 19.1 3.9 20 5 20H19C20.1 20 21 19.1 21 18V14.7C20.7 14.9 20.4 15 20 15Z" fill="black"></path>
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                            <div class="text-white fw-bolder fs-2 mb-2 mt-5">{{ $orders_count }}</div>
                            <div class="fw-bold text-white">{{ t('Total Orders') }}</div>
                        </div>
                        <!--end::Body-->
                    </a>
                    <a href="{{ route('customers.index') }}" class="card bg-primary hoverable card-l-stretch mb-5 mb-xl-8">
                        <!--begin::Body-->
                        <div class="card-body">
                            <!--begin::Svg Icon | path: icons/duotune/graphs/gra007.svg-->
                            <span class="svg-icon svg-icon-white svg-icon-3x ms-n1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path opacity="0.3" d="M18 21.6C16.3 21.6 15 20.3 15 18.6V2.50001C15 2.20001 14.6 1.99996 14.3 2.19996L13 3.59999L11.7 2.3C11.3 1.9 10.7 1.9 10.3 2.3L9 3.59999L7.70001 2.3C7.30001 1.9 6.69999 1.9 6.29999 2.3L5 3.59999L3.70001 2.3C3.50001 2.1 3 2.20001 3 3.50001V18.6C3 20.3 4.3 21.6 6 21.6H18Z" fill="black"></path>
                                    <path d="M12 12.6H11C10.4 12.6 10 12.2 10 11.6C10 11 10.4 10.6 11 10.6H12C12.6 10.6 13 11 13 11.6C13 12.2 12.6 12.6 12 12.6ZM9 11.6C9 11 8.6 10.6 8 10.6H6C5.4 10.6 5 11 5 11.6C5 12.2 5.4 12.6 6 12.6H8C8.6 12.6 9 12.2 9 11.6ZM9 7.59998C9 6.99998 8.6 6.59998 8 6.59998H6C5.4 6.59998 5 6.99998 5 7.59998C5 8.19998 5.4 8.59998 6 8.59998H8C8.6 8.59998 9 8.19998 9 7.59998ZM13 7.59998C13 6.99998 12.6 6.59998 12 6.59998H11C10.4 6.59998 10 6.99998 10 7.59998C10 8.19998 10.4 8.59998 11 8.59998H12C12.6 8.59998 13 8.19998 13 7.59998ZM13 15.6C13 15 12.6 14.6 12 14.6H10C9.4 14.6 9 15 9 15.6C9 16.2 9.4 16.6 10 16.6H12C12.6 16.6 13 16.2 13 15.6Z" fill="black"></path>
                                    <path d="M15 18.6C15 20.3 16.3 21.6 18 21.6C19.7 21.6 21 20.3 21 18.6V12.5C21 12.2 20.6 12 20.3 12.2L19 13.6L17.7 12.3C17.3 11.9 16.7 11.9 16.3 12.3L15 13.6V18.6Z" fill="black"></path>
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                            <div class="text-white fw-bolder fs-2 mb-2 mt-5">{{ $customers_count }}</div>
                            <div class="fw-bold text-white">{{ t('Total Customers') }}</div>
                        </div>
                        <!--end::Body-->
                    </a>
                </div>
                <div class="col-md-6 col-xl-6 mb-md-5 mb-xxl-10">

                    <a href="{{ route('drivers.index') }}" class="card bg-danger hoverable card-l-stretch mb-5 mb-xl-8">
                        <!--begin::Body-->
                        <div class="card-body">
                            <!--begin::Svg Icon | path: icons/duotune/graphs/gra007.svg-->
                            <span class="svg-icon svg-icon-white svg-icon-3x ms-n1">
                                <svg width="256px" height="256px" viewBox="0 0 48.00 48.00" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#ededed" stroke-width="0.00048000000000000007"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd" d="M15.0549 39H23V31.0549C18.8284 31.5161 15.5161 34.8284 15.0549 39ZM25 31.0549V39H32.9451C32.4839 34.8284 29.1716 31.5161 25 31.0549ZM32.9452 41C32.8055 42.2647 32.4041 43.4491 31.7966 44.4993L33.5278 45.5007C34.4643 43.8818 35 42.0019 35 40C35 33.9249 30.0751 29 24 29C17.9249 29 13 33.9249 13 40C13 42.0019 13.5357 43.8818 14.4722 45.5007L16.2034 44.4993C15.5959 43.4491 15.1945 42.2647 15.0548 41H32.9452Z" fill="#c2c2c2"></path> <path d="M27 40C27 41.6569 25.6569 43 24 43C22.3431 43 21 41.6569 21 40C21 38.3431 22.3431 37 24 37C25.6569 37 27 38.3431 27 40Z" fill="#c2c2c2"></path> <path d="M31.5846 36.8449C31.2987 35.778 31.9319 34.6813 32.9988 34.3954L34.9307 33.8778C35.9976 33.5919 37.0943 34.2251 37.3801 35.292L38.4154 39.1557C38.7013 40.2227 38.0681 41.3193 37.0012 41.6052L35.0694 42.1229C34.0024 42.4087 32.9058 41.7756 32.6199 40.7086L31.5846 36.8449Z" fill="#c2c2c2"></path> <path d="M10.6199 35.2912C10.9058 34.2243 12.0024 33.5911 13.0694 33.877L15.0012 34.3947C16.0681 34.6805 16.7013 35.7772 16.4154 36.8441L15.3802 40.7078C15.0943 41.7748 13.9976 42.4079 12.9307 42.1221L10.9988 41.6044C9.93188 41.3185 9.29871 40.2219 9.5846 39.1549L10.6199 35.2912Z" fill="#c2c2c2"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M15 17V14H17V17C17 20.866 20.134 24 24 24C27.866 24 31 20.866 31 17V14H33V17C33 21.9706 28.9706 26 24 26C19.0294 26 15 21.9706 15 17Z" fill="#c2c2c2"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M13.7943 11H34.2494C34.3213 10.8165 34.3989 10.6002 34.4762 10.3526L34.4883 10.3139C34.758 9.45061 35 8.67596 35 7.09677C35 6.29597 34.4797 5.62166 33.791 5.08848C33.0932 4.54829 32.1402 4.08579 31.0787 3.7088C28.9529 2.95383 26.2719 2.5 24 2.5C21.7281 2.5 19.0471 2.95383 16.9213 3.7088C15.8598 4.08579 14.9068 4.54829 14.209 5.08848C13.5203 5.62166 13 6.29597 13 7.09677C13 8.56283 13.2452 9.33549 13.4971 10.1295L13.4971 10.1295C13.5206 10.2035 13.5441 10.2776 13.5675 10.3525C13.6448 10.6001 13.7224 10.8164 13.7943 11ZM20 8C20 7.44772 20.4477 7 21 7H27C27.5523 7 28 7.44772 28 8C28 8.55228 27.5523 9 27 9H21C20.4477 9 20 8.55228 20 8Z" fill="#c2c2c2"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M14.0214 13.4106C14.0668 13.1728 14.2845 13 14.5386 13H33.4614C33.7155 13 33.9332 13.1728 33.9786 13.4106L33.9788 13.4118L33.9791 13.413L33.9796 13.4159L33.9808 13.4227L33.9837 13.4409C33.9858 13.455 33.9882 13.4731 33.9905 13.4948C33.9951 13.5383 33.9993 13.5967 33.9999 13.6678C34.0011 13.8101 33.988 14.0048 33.9341 14.2341C33.8251 14.6976 33.5533 15.2868 32.9308 15.8594C31.6967 16.9946 29.1612 18 24 18C18.8388 18 16.3033 16.9946 15.0692 15.8594C14.4467 15.2868 14.1749 14.6976 14.0659 14.2341C14.012 14.0048 13.9989 13.8101 14.0001 13.6678C14.0007 13.5967 14.0049 13.5383 14.0095 13.4948C14.0118 13.4731 14.0142 13.455 14.0163 13.4409L14.0192 13.4227L14.0204 13.4159L14.0209 13.413L14.0212 13.4118L14.0214 13.4106Z" fill="#c2c2c2"></path> </g></svg>
                            </span>
                            <!--end::Svg Icon-->
                            <div class="text-white fw-bolder fs-2 mb-2 mt-5">{{ $drivers_count }}</div>
                            <div class="fw-bold text-white">{{ t('Total Driver') }}</div>
                        </div>
                        <!--end::Body-->
                    </a>
                    <a href="javascript:void();" class="card bg-success hoverable card-l-stretch mb-5 mb-xl-8">
                        <!--begin::Body-->
                        <div class="card-body">
                            <!--begin::Svg Icon | path: icons/duotune/graphs/gra007.svg-->
                            <span class="svg-icon svg-icon-white svg-icon-3x ms-n1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path opacity="0.3" d="M10.9607 12.9128H18.8607C19.4607 12.9128 19.9607 13.4128 19.8607 14.0128C19.2607 19.0128 14.4607 22.7128 9.26068 21.7128C5.66068 21.0128 2.86071 18.2128 2.16071 14.6128C1.16071 9.31284 4.96069 4.61281 9.86069 4.01281C10.4607 3.91281 10.9607 4.41281 10.9607 5.01281V12.9128Z" fill="black"></path>
                                    <path d="M12.9607 10.9128V3.01281C12.9607 2.41281 13.4607 1.91281 14.0607 2.01281C16.0607 2.21281 17.8607 3.11284 19.2607 4.61284C20.6607 6.01284 21.5607 7.91285 21.8607 9.81285C21.9607 10.4129 21.4607 10.9128 20.8607 10.9128H12.9607Z" fill="black"></path>
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                            <div class="text-white fw-bolder fs-2 mb-2 mt-5">{{ $daily_income.' ' .t('ILS') }}</div>
                            <div class="fw-bold text-white">{{ t('Daily income') }}</div>
                        </div>
                        <!--end::Body-->
                    </a>

                </div>
            </div>
        </div>
        <!--end::Col-->
        <div class="col-xl-8">
            <!--begin::List Widget 9-->
            <div class="card card-xl-stretch mb-5 mb-xl-8">
                <!--begin::Header-->
                <div class="card-header align-items-center border-0 mt-3">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="fw-bolder text-dark fs-3">{{ t('Orders') }}</span>
                    </h3>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body pt-5">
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
                              
                               {{-- @endcan --}}
                                &nbsp;
            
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
                                    <th class="min-w-125px">{{ t('Status') }}</th>
                                    <th>{{ t('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-600 fw-bold">
            
                            </tbody>
                        </table>
                    </div>
                </div>
                <!--end::Body-->
            </div>
            <!--end::List Widget 9-->
        </div>
   
    </div>
    <!--end::Row-->
</x-master>
@include('dashboard.includes.scripts.orderJs')
@include('dashboard.orders.scripts.datatableJsHome')
@include('dashboard.includes.delete_item',['route_delete'=>url("/orders")])
@include('dashboard.includes.delete_array', ['route_delete' => route('orders.del_ids')])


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