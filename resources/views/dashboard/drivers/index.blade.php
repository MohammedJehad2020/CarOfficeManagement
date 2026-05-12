<x-master title="{{ t('Drivers') }}">
    <div id="kt_modal_add_order"></div>
    <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0 pt-6">
            <!--begin::Card title-->
            <div class="card-title">
                <!--begin::Search-->
                <div class="d-flex align-items-center position-relative my-1">
                    <!--begin::Svg Icon | path: icons/duotune/general/gen021.svg-->
                    <span class="svg-icon svg-icon-1 position-absolute ms-6">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2"
                                rx="1" transform="rotate(45 17.0365 15.1223)" fill="black" />
                            <path
                                d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                fill="black" />
                        </svg>
                    </span>
                    <!--end::Svg Icon-->
                    <input type="text" data-kt-user-table-filter="search"
                        class="form-control form-control-solid w-250px ps-14" placeholder="{{ t('search') }}" />
                </div>
                <!--end::Search-->
            </div>
            <!--begin::Card title-->
            <!--begin::Card toolbar-->
            <div class="card-toolbar">
                <!--begin::Toolbar-->
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <!--begin::Filter-->
                    {{-- <button type="button" class="btn btn-light-primary me-3" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        <!--begin::Svg Icon | path: icons/duotune/general/gen031.svg-->
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <path
                                    d="M19.0759 3H4.72777C3.95892 3 3.47768 3.83148 3.86067 4.49814L8.56967 12.6949C9.17923 13.7559 9.5 14.9582 9.5 16.1819V19.5072C9.5 20.2189 10.2223 20.7028 10.8805 20.432L13.8805 19.1977C14.2553 19.0435 14.5 18.6783 14.5 18.273V13.8372C14.5 12.8089 14.8171 11.8056 15.408 10.964L19.8943 4.57465C20.3596 3.912 19.8856 3 19.0759 3Z"
                                    fill="black" />
                            </svg>
                        </span>
                        <!--end::Svg Icon-->{{ t('Filter') }}
                    </button> --}}
                    <!--begin::Menu 1-->
                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true">
                        <!--begin::Header-->
                        <div class="px-7 py-5">
                            <div class="fs-5 text-dark fw-bolder">Filter Options</div>
                        </div>
                        <!--end::Header-->
                        <!--begin::Separator-->
                        <div class="separator border-gray-200"></div>
                        <!--end::Separator-->
                        <!--begin::Content-->
                        <div class="px-7 py-5" data-kt-user-table-filter="form">
                            <!--begin::Input group-->
                            <div class="mb-10">
                                <label class="form-label fs-6 fw-bold">Role:</label>
                                <select class="form-select form-select-solid fw-bolder" data-kt-select2="true"
                                    data-placeholder="Select option" data-allow-clear="true"
                                    data-kt-user-table-filter="role" data-hide-search="true">
                                    <option></option>
                                    <option value="Administrator">Administrator</option>
                                    <option value="Analyst">Analyst</option>
                                    <option value="Developer">Developer</option>
                                    <option value="Support">Support</option>
                                    <option value="Trial">Trial</option>
                                </select>
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="mb-10">
                                <label class="form-label fs-6 fw-bold">Two Step Verification:</label>
                                <select class="form-select form-select-solid fw-bolder" data-kt-select2="true"
                                    data-placeholder="Select option" data-allow-clear="true"
                                    data-kt-user-table-filter="two-step" data-hide-search="true">
                                    <option></option>
                                    <option value="Enabled">Enabled</option>
                                </select>
                            </div>
                            <!--end::Input group-->
                            <!--begin::Actions-->
                            <div class="d-flex justify-content-end">
                                <button type="reset" class="btn btn-light btn-active-light-primary fw-bold me-2 px-6"
                                    data-kt-menu-dismiss="true" data-kt-user-table-filter="reset">Reset</button>
                                <button type="submit" class="btn btn-primary fw-bold px-6" data-kt-menu-dismiss="true"
                                    data-kt-user-table-filter="filter">Apply</button>
                            </div>
                            <!--end::Actions-->
                        </div>
                        <!--end::Content-->
                    </div>
                    <!--end::Menu 1-->
                    <!--end::Filter-->
                    <!--begin::Add user-->
                    @if(auth('web')->user()->status == 'Enabled')
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#kt_modal_add_user">
                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr075.svg-->
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none">
                                <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2"
                                    rx="1" transform="rotate(-90 11.364 20.364)" fill="black" />
                                <rect x="4.36396" y="11.364" width="16" height="2" rx="1"
                                    fill="black" />
                            </svg>
                        </span>
                        <!--end::Svg Icon-->{{ t('Add Driver') }}
                    </button>
                    @endif
                    &nbsp; &nbsp;

                    <button type="button" onclick="delete_box_select()" class="btn btn-danger"
                        data-kt-user-table-select="delete_selected">{{ t('Delete Selected') }}</button>
                    <!--end::Add user-->
                </div>
                <!--end::Toolbar-->
                <!--begin::Group actions-->
                <div class="d-flex justify-content-end align-items-center d-none"
                    data-kt-user-table-toolbar="selected">
                    <div class="fw-bolder me-5">
                        <span class="me-2" data-kt-user-table-select="selected_count"></span>{{ t('Selected') }}
                    </div>
                    <button type="button" class="btn btn-danger"
                        data-kt-user-table-select="delete_selected">{{ t('Delete Selected') }}</button>
                </div>
                <!--end::Group actions-->
                <!--begin::Modal - Adjust Balance-->
                <div class="modal fade" id="kt_modal_export_users" tabindex="-1" aria-hidden="true">
                    <!--begin::Modal dialog-->
                    <div class="modal-dialog modal-dialog-centered mw-650px">
                        <!--begin::Modal content-->
                        <div class="modal-content">
                            <!--begin::Modal header-->
                            <div class="modal-header">
                                <!--begin::Modal title-->
                                <h2 class="fw-bolder">{{ t('Export Drivers') }}</h2>
                                <!--end::Modal title-->
                                <!--begin::Close-->
                                <div class="btn btn-icon btn-sm btn-active-icon-primary"
                                    data-kt-users-modal-action="close">
                                    <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->
                                    <span class="svg-icon svg-icon-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none">
                                            <rect opacity="0.5" x="6" y="17.3137" width="16"
                                                height="2" rx="1" transform="rotate(-45 6 17.3137)"
                                                fill="black" />
                                            <rect x="7.41422" y="6" width="16" height="2"
                                                rx="1" transform="rotate(45 7.41422 6)" fill="black" />
                                        </svg>
                                    </span>
                                    <!--end::Svg Icon-->
                                </div>
                                <!--end::Close-->
                            </div>
                            <!--end::Modal header-->
                            <!--begin::Modal body-->
                            <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                                <!--begin::Form-->
                                <form id="kt_modal_export_users_form" class="form" action="#">
                                    <!--begin::Input group-->
                                    <div class="fv-row mb-10">
                                        <!--begin::Label-->
                                        <label class="fs-6 fw-bold form-label mb-2">Select Roles:</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <select name="role" data-control="select2"
                                            data-placeholder="Select a role" data-hide-search="true"
                                            class="form-select form-select-solid fw-bolder">
                                            <option></option>
                                            <option value="Administrator">Administrator</option>
                                            <option value="Analyst">Analyst</option>
                                            <option value="Developer">Developer</option>
                                            <option value="Support">Support</option>
                                            <option value="Trial">Trial</option>
                                        </select>
                                        <!--end::Input-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="fv-row mb-10">
                                        <!--begin::Label-->
                                        <label class="required fs-6 fw-bold form-label mb-2">Select Export
                                            Format:</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <select name="format" data-control="select2"
                                            data-placeholder="Select a format" data-hide-search="true"
                                            class="form-select form-select-solid fw-bolder">
                                            <option></option>
                                            <option value="excel">Excel</option>
                                            <option value="pdf">PDF</option>
                                            <option value="cvs">CVS</option>
                                            <option value="zip">ZIP</option>
                                        </select>
                                        <!--end::Input-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Actions-->
                                    <div class="text-center">
                                        <button type="reset" class="btn btn-light me-3"
                                            data-kt-users-modal-action="cancel">Discard</button>
                                        <button type="submit" class="btn btn-primary"
                                            data-kt-users-modal-action="submit">
                                            <span class="indicator-label">Submit</span>
                                            <span class="indicator-progress">Please wait...
                                                <span
                                                    class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                        </button>
                                    </div>
                                    <!--end::Actions-->
                                </form>
                                <!--end::Form-->
                            </div>
                            <!--end::Modal body-->
                        </div>
                    </div>
                </div>
                <x-drivers.add-drivers :cars="$cars" :offices="$offices" />
            </div>
        </div>
        <form id="driversForm" action="{{ route('drivers.exports') }}" method="GET">
            <div class="card-body py-4">
                <table class="table align-middle table-row-dashed fs-6 gy-5" id="datatable" {{-- id="kt_table_users" --}}>
                    <thead>
                        <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                            <th class="w-10px pe-2 p-5">
                                <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                    <input class="form-check-input" id="check_all" type="checkbox"
                                        data-kt-check="true" data-kt-check-target="#datatable .form-check-input"
                                        value="1" />
                                </div>
                            </th>
                            <th class="min-w-125px">{{ t('Driver') }}</th>
                            <th class="min-w-125px">{{ t('Car') }}</th>
                            <th class="min-w-125px">{{ t('Mobile') }}</th>
                            <th class="min-w-125px">{{ t('Address') }}</th>
                            <th class="min-w-125px">{{ t('Last Order') }}</th>
                            <th class="min-w-125px">{{ t('Joined Date') }}</th>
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
@include('dashboard.drivers.scripts.datatableJs')
@include('dashboard.includes.scripts.orderJs')
@include('dashboard.includes.delete_item', ['route_delete' => url('/drivers')])
@include('dashboard.includes.delete_array', ['route_delete' => route('drivers.del_ids')])
@include('dashboard.includes.export_items', ['route_export' => route('drivers.exports')])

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
                    text: '{{ t("Added User Successfully") }}',
                    icon: "success",
                    buttonsStyling: false,
                    confirmButtonText: '{{ t("Ok, got it!") }}',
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
                    var id_error = index + '-error';
                    $('#' + id_error).text(value[0]);
                });
            }
        });
    });
</script>
<script>
    function add_order(id) {
        url = '{{ route('drivers.addOrder', ':id') }}',
            url = url.replace(':id', id);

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
    $('body').on('change', '.customer_id', function(e) {
        var customer_id = $('.customer_id').val();
        if (customer_id == 0) {
            $('.name').removeAttr('hidden');
            $('.mobile').removeAttr('hidden');
            $('.addresses').empty();
            $('.addresses').append('<option value="{{ null }}">{{ t('Chose address') }}</option>');
            $('.addresses').append('<option value="0">{{ t('Add New Address') }}</option>');
        } else {
            $('.name').attr('hidden', true);
            $('.mobile').attr('hidden', true);
            url = '{{ route('addresses.customerAddresses', ':id') }}',
                url = url.replace(':id', customer_id);
            $.ajax({
                url: url,
                data: {
                    customer_id: customer_id,
                },
                type: "GET",
                success: function(data) {
                    $('.addresses').empty();
                    $('.addresses').append(
                        '<option value="{{ null }}">{{ t('Chose address') }}</option>'
                        );
                    $.each(data.addresses, function(index, address) {
                        $('.addresses').append('<option value="' + address.id +
                            '">' + address.address + '</option>');
                    });
                    $('.addresses').append(
                        '<option value="0">{{ t('Add New Address') }}</option>');

                }
            });
        }

    });
</script>
<script>
    $('body').on('change', '.FromAddress', function(e) {
        var from_address_id = $('.FromAddress').val();
        if (from_address_id == 0) {
            $('.from_title').removeAttr('hidden');
            $('.from_address').removeAttr('hidden');
            $('.from_title').val(null);
            $('.from_address').val(null);
            $('.from_lon').val(null);
            $('.from_lat').val(null);

        } else {
            $('.from_title').removeAttr('hidden');
            $('.from_address').attr('hidden', true);
            $('.from_lat').attr('hidden', true);
            $('.from_lon').attr('hidden', true);

            url = '{{ route('addresses.addressData', ':id') }}',
                url = url.replace(':id', from_address_id);
            $.ajax({
                url: url,
                data: {
                    address_id: from_address_id,
                },
                type: "GET",
                success: function(data) {
                    $('.from_title').val(data.address.title);
                    $('.from_address').val(data.address.address);
                    $('.from_lon').val(data.address.location_lon);
                    $('.from_lat').val(data.address.location_lat); 
                }
            });
        }

    });
</script>
<script>
    $('body').on('change', '.ToAddress', function(e) {
        var to_address_id = $('.ToAddress').val();
        if (to_address_id == 0) {
            $('.to_title').removeAttr('hidden');
            $('.to_address').removeAttr('hidden');
            $('.to_title').val(null);
            $('.to_address').val(null);
            $('.to_lon').val(null);
            $('.to_lat').val(null);

        } else {
            $('.to_title').removeAttr('hidden');
            $('.to_address').attr('hidden', true);
            $('.to_lat').attr('hidden', true);
            $('.to_lon').attr('hidden', true);

            url = '{{ route('addresses.addressData', ':id') }}',
                url = url.replace(':id', to_address_id);
            $.ajax({
                url: url,
                data: {
                    address_id: to_address_id,
                },
                type: "GET",
                success: function(data) {
                    $('.to_title').val(data.address.title);
                    $('.to_address').val(data.address.address);
                    $('.to_lon').val(data.address.location_lon);
                    $('.to_lat').val(data.address.location_lat); 
                }
            });
        }

    });
</script>
<script>
    $('body').on('change', '#car_id', function(e) {
        var car_id = $('#car_id').val();
        url = '{{ route('drivers.cars_categories', ':id') }}',
                url = url.replace(':id', car_id);
            $.ajax({
                url: url,
                data: {
                    car_id: car_id,
                },
                type: "GET",
                success: function(data) {
                    $('#car_category_id').empty();
                    $('#car_category_id').append('<option value="{{ null }}">{{ t('Chose Category') }}</option>');
                    $.each(data.categories, function(index, category) {
                        $('#car_category_id').append('<option value="' + category.id +
                            '">' + category.name + '</option>');
                    });
                }
            });

    });
</script>