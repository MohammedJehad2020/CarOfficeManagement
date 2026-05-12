<div class="modal fade" id="kt_modal_edit_order" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">
            <div class="modal-header" id="kt_modal_add_user_header">
                <h2 class="fw-bolder">{{ t('Edit Order') }}</h2>
                <div class="btn btn-icon btn-sm btn-active-icon-primary" data-kt-users-modal-action="close" data-bs-dismiss="modal">
                    <span class="svg-icon svg-icon-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <rect opacity="0.5" x="6" y="17.3137" width="16" height="2"
                                rx="1" transform="rotate(-45 6 17.3137)" fill="black" />
                            <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                transform="rotate(45 7.41422 6)" fill="black" />
                        </svg>
                    </span>
                </div>
            </div>
            <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                <form id="edit-order" class="form" method="POST" action="{{ route('orders.store') }}"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="text" name="id" value="{{ $order->id }}" hidden>
                    <input type="text" name="office_id" value="{{ $order->office_id }}" hidden>
                    <div class="d-flex flex-column scroll-y me-n7 pe-7" id="kt_modal_add_user_scroll"
                        data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}"
                        data-kt-scroll-max-height="auto" data-kt-scroll-dependencies="#kt_modal_add_user_header"
                        data-kt-scroll-wrappers="#kt_modal_add_user_scroll" data-kt-scroll-offset="300px">

                        <div class="mb-7 fv-row">
                            <label for="customer_id"
                                class="required fs-5 fw-bold mb-2 @error('customer_id') is-invalid @enderror">{{ t('Customer') }}</label>
                            <select name="customer_id" id="customer_id" data-control="select2" data-hide-search="true"
                                {{-- data-placeholder="{{ t('Select Customer') }}" --}} class="form-select form-select-solid customer_id">
                                <option value="{{ null }}">{{ t('Select Customer') }}</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ $order->customer_id == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                                @endforeach
                                <option value="0">{{ t('Add New Customer') }}</option>
                            </select>
                            <div id="customer_id-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>
                        <div class="fv-row mb-7 name" hidden>
                            <label
                                class="required fw-bold fs-6 mb-2 @error('name') is-invalid @enderror">{{ t('Full Name') }}</label>
                            <input type="text" name="name" id="name" value=""
                                class="form-control form-control-solid mb-3 mb-lg-0"
                                placeholder="{{ t('Full Name') }}" />
                            <div id="name-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>

                        <div class="fv-row mb-7 mobile" hidden>
                            <label
                                class="required fw-bold fs-6 mb-2 @error('mobile') is-invalid @enderror">{{ t('Mobile') }}</label>
                            <input type="number" name="mobile" id="mobile" value=""
                                class="form-control form-control-solid mb-3 mb-lg-0"
                                placeholder="{{ t('Mobile') }}" />
                            <div id="mobile-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>

                        <div class="mb-7 fv-row">
                            <label for="address_from"
                                class="required fs-5 fw-bold mb-2 @error('address_from') is-invalid @enderror">{{ t('From Address') }}</label>
                            <select name="address_from_id" id="address_from_id" data-control="select2"
                                data-hide-search="true" {{-- data-placeholder="{{ t('Select Customer') }}" --}}
                                class="form-select form-select-solid addresses FromAddress">
                                <option value="{{ null }}">{{ t('Select Address') }}</option>
                                @foreach ($addresses as $address)
                                    <option value="{{ $address->id }}"
                                        {{ $order->address_from_id==$address->id?'selected':'' }}>
                                        {{ t($address->address) }}</option>
                                @endforeach
                                <option value="0">{{ t('Add New Customer') }}</option>
                            </select>
                            <div id="address_from_id-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>

                        <div class="fv-row mb-7 from_title" hidden>
                            <label
                                class="required fw-bold fs-6 mb-2 @error('from_title') is-invalid @enderror">{{ t('From Title') }}</label>
                            <input type="text" name="from_title" id="from_title" value="{{ $order->from_title }}"
                                class="form-control form-control-solid mb-3 mb-lg-0 from_title"
                                placeholder="{{ t('From Title') }}" />
                            <div id="from_title-error" class="text-danger error-msg"> </div>
                        </div>
                        <div class="fv-row mb-7 from_address" hidden>
                            <label
                                class="required fw-bold fs-6 mb-2 @error('from_address') is-invalid @enderror">{{ t('From Address') }}</label>
                            <input type="text" name="address_from" id="from_address" value="{{ $order->address_from }}"
                                class="form-control form-control-solid mb-3 mb-lg-0 from_address"
                                placeholder="{{ t('From Address') }}" />
                            <div id="address_from-error" class="text-danger error-msg"> </div>
                        </div>

                        <div class="fv-row mb-7 from_lon" hidden>
                            <label
                                class="required fw-bold fs-6 mb-2 @error('from_lon') is-invalid @enderror">{{ t('From Langitude') }}</label>
                            <input type="text" name="from_lon" id="from_lon" value="{{ $order->from_lon }}"
                                class="form-control form-control-solid mb-3 mb-lg-0 from_lon"
                                placeholder="{{ t('From Langitude') }}" />
                            <div id="from_lon-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>
                        <div class="fv-row mb-7 from_lat" hidden>
                            <label
                                class="required fw-bold fs-6 mb-2 @error('from_lat') is-invalid @enderror">{{ t('From Latitude') }}</label>
                            <input type="text" name="from_lat" id="from_lat" value="{{ $order->from_lat }}"
                                class="form-control form-control-solid mb-3 mb-lg-0 from_lat"
                                placeholder="{{ t('From Langitude') }}" />
                            <div id="from_lat-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>

                        <div class="mb-7 fv-row">
                            <label for="address_to"
                                class="fs-5 fw-bold mb-2 @error('address_to') is-invalid @enderror">{{ t('To Address') }}</label>
                            <select name="address_to_id" id="address_to_id" data-control="select2"
                                data-hide-search="true" {{-- data-placeholder="{{ t('Select Customer') }}" --}}
                                class="form-select form-select-solid addresses ToAddress">
                                <option value="{{ null }}">{{ t('Select Address') }}</option>
                                @foreach ($addresses as $address)
                                    <option value="{{ $address->id }}"
                                        {{ $order->address_to_id==$address->id?'selected':'' }}>
                                        {{ t($address->address) }}</option>
                                @endforeach
                                <option value="0">{{ t('Add New Customer') }}</option>

                            </select>
                            <div id="address_to_id-error" class="text-danger error-msg"></div>
                        </div>
                        <div class="fv-row mb-7 to_title" hidden>
                            <label
                                class="fw-bold fs-6 mb-2 @error('to_title') is-invalid @enderror">{{ t('To Title') }}</label>
                            <input type="text" name="to_title" id="to_title" value="{{ $order->to_title }}"
                                class="form-control form-control-solid mb-3 mb-lg-0 to_title"
                                placeholder="{{ t('To Title') }}" />
                            <div id="to_title-error" class="text-danger error-msg"> </div>
                        </div>
                        <div class="fv-row mb-7 to_address" hidden>
                            <label
                                class="fw-bold fs-6 mb-2 @error('to_address') is-invalid @enderror">{{ t('To Address') }}</label>
                            <input type="text" name="address_to" id="address_to" value="{{ $order->address_to }}"
                                class="form-control form-control-solid mb-3 mb-lg-0 to_address"
                                placeholder="{{ t('To Address') }}" />
                            <div id="address_to-error" class="text-danger error-msg"> </div>
                        </div>
                        <div class="fv-row mb-7 to_lon" hidden>
                            <label
                                class="fw-bold fs-6 mb-2 @error('to_lon') is-invalid @enderror">{{ t('To Langitude') }}</label>
                            <input type="text" name="to_lon" id="to_lon" value="{{ $order->to_lon }}"
                                class="form-control form-control-solid mb-3 mb-lg-0 to_lon"
                                placeholder="{{ t('To Langitude') }}" />
                            <div id="to_lon-error" class="text-danger error-msg"></div>
                        </div>
                        <div class="fv-row mb-7 to_lat" hidden>
                            <label
                                class="fw-bold fs-6 mb-2 @error('to_lat') is-invalid @enderror">{{ t('To Latitude') }}</label>
                            <input type="text" name="to_lat" id="to_lat" value="{{ $order->to_lat }}"
                                class="form-control form-control-solid mb-3 mb-lg-0 to_lat"
                                placeholder="{{ t('To Langitude') }}" />
                            <div id="to_lat-error" class="text-danger error-msg"></div>
                        </div>
                        <div class="mb-7 fv-row">
                            <label for="status" class="required fs-5 fw-bold mb-2">{{ t('Status') }}</label>
                            <select name="status" id="status" data-control="select2" data-hide-search="true" data-placeholder="{{ t('Select Status') }}" class="form-select form-select-solid">
                                    <option value="{{ null }}">{{ t('Select Status') }}</option>
                                    <option value="0" {{ $order->status == 0 ? 'selected' : '' }}>{{ t('Pending') }}</option>
                                    <option value="1" {{ $order->status == 1 ? 'selected' : '' }}>{{ t('Accepted') }}</option>
                                    <option value="2" {{ $order->status == 2 ? 'selected' : '' }}>{{ t('Arrived') }}</option>
                                    <option value="3" {{ $order->status == 3 ? 'selected' : '' }}>{{ t('PickUp user') }}</option>
                                    <option value="4" {{ $order->status == 4 ? 'selected' : '' }}>{{ t('PickOff user') }}</option>
                                    <option value="5" {{ $order->status == 5 ? 'selected' : '' }}>{{ t('Rejected') }}</option>
                                    <option value="6" {{ $order->status == 6 ? 'selected' : '' }}>{{ t('Waiting List') }}</option>
                                    <option value="7" {{ $order->status == 7 ? 'selected' : '' }}>{{ t('Canceled') }}</option>
                                </select>
                            <div id="status-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>
                        <div class="mb-7 fv-row">
                            <label for="number_of_passengers" class="required fs-5 fw-bold mb-2 @error('number_of_passengers') is-invalid @enderror">{{ t('Number of Passengers') }}</label>
                            <select name="number_of_passengers" id="edit_number_of_passengers" data-control="select2" data-hide-search="true" class="form-select form-select-solid number_of_passengers">
                                    <option value="{{ null }}">{{ t('Select Number of passengers') }}</option>
                                    <option value="5" {{ $order->number_of_passengers == 5 ? 'selected' : '' }}>5</option>
                                    <option value="7" {{ $order->number_of_passengers == 7 ? 'selected' : '' }}>7</option>
                                </select>
                            <div id="number_of_passengers-error" class="text-danger error-msg"></div>
                        </div>
                        <div class="mb-7 fv-row">
                            <label for="driver"
                                class="fs-5 fw-bold mb-2 @error('driver_id') is-invalid @enderror">{{ t('Driver') }}</label>
                            <select name="driver_id" id="driver_id" data-control="select2" data-hide-search="true" class="form-select form-select-solid FreeDrivers">
                                <option value="{{ null }}">{{ t('Select Driver') }}</option>
                                @foreach ($drivers as $driver)
                                    <option value="{{ $driver->id }}" {{ $driver->id == $order->driver_id ? 'selected' : '' }}>{{ t($driver->name) }}</option>
                                @endforeach
                            </select>
                            <div id="driver_id-error" class="text-danger error-msg"></div>
                        </div>
                        <div class="fv-row mb-7">
                            <label class="fw-bold fs-6 mb-2">{{ t('Selected Driver') }}</label>
                            <div class="d-flex fv-row Drivers">

                                @if ($order?->driver)
                                    <div class="form-check form-check-custom form-check-solid">
                                        <input class="form-check-input me-3" name="" type="radio"
                                            value="{{ $order?->driver->id }}" id="kt_modal_update_role_option_0"
                                            checked />
                                        <a href="../../demo9/dist/apps/ecommerce/catalog/edit-product.html"
                                            class="symbol symbol-50px">
                                            <span id="driver-image" class="symbol-label"
                                                style="background-image:url({{ $order?->driver?->image ? asset('storage/uploads/drivers-images/' . $order?->driver?->image) : asset('/assets/media/avatars/blank.png') }});"></span>
                                        </a>
                                        <label class="form-check-label" for="kt_modal_update_role_option_0">
                                            <div class="fw-bolder text-gray-800 driver_name">{{ $order?->driver?->name }}</div>
                                            <div class="text-gray-600 driver_car">{{ $order?->driver?->car?->name }}</div>
                                        </label>
                                        {{-- <span class="badge badge-light-warning">2 km</span> --}}
                                    </div>
                                @endif
                            </div>
                            <div class='separator separator-dashed my-5'></div>
                            <div id="driver_id-error" class="text-danger error-msg"> </div>
                        </div>

                    </div>
                    <div class="text-center pt-15">
                        <x-buttons.discard-button />
                        <x-buttons.submit-button />
                        @if(in_array($order->status,[0, 5]))
                        <button type="button" onclick="sendDriverNotification({{ $order->id }},{{ $order->driver_id }})" class="btn btn-success">
                            <span class="indicator-label">{{ t('Resend Notification') }}</span>
                            <span class="indicator-progress">{{ t('Please wait...') }}
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                        </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
    $('#edit-order').submit(function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        $.ajax({
            type: 'POST',
            url: "{{ route('orders.store') }}",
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
                $('#kt_modal_edit_order').modal('hide')
                document.getElementById('edit-order')
                    .reset(); //reset all inputs in form after storing data
                //console.log(data);
                $('.error-msg').text('');

                Swal.fire({
                    text: '{{ t("Edit Order Successfully") }}',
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
    function sendDriverNotification(order_id, driver_id){
        Swal.fire({
                title: '{{ t("When you re-send a notification, the status of the request will change to Pending!") }}',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: '{{ t("Yes, agree") }}',
                cancelButtonText: '{{ t("No, cancel it!") }}',
                reverseButtons: true,

                showLoaderOnConfirm: true,
                preConfirm: (login) => {
                    url = '{{ route('orders.resendNotification', ':driver_id') }}';
                       url = url.replace(':driver_id', driver_id);
                    $.ajax({
                        type: "POST",
                        url: url,
                        data: {
                            order_id: order_id,
                            driver_id:driver_id,
                            _token: '{{ csrf_token() }}',
                        },
                        success: function(response) {
                            $('#datatable').DataTable().ajax.reload();
                            $('#kt_modal_edit_order').modal('hide')
                            Swal.fire({
                                text: '{{ t("Send Notification Successfully") }}',
                                icon: "success",
                                buttonsStyling: false,
                                confirmButtonText: '{{ t("Ok, got it!") }}',
                                customClass: {
                                    confirmButton: "btn btn-primary"
                                }
                            });
                        }
                    });

                },

                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {

            })
    }
</script>
<script>
    $('body').on('change', '#driver_id', function(e) {
        var id = $('#driver_id').val();
        url = '{{ route('drivers.driverDetails', ':id') }}',
                url = url.replace(':id', id);
            $.ajax({
                url: url,
                data: {
                    driver_id: id,
                },
                type: "GET",
                success: function(data) {
                    $('.driver_name').text(data.name);
                    $('.driver_car').text(data.car.name);
                    var symbolLabel = document.querySelector('.symbol-label');
                    var newImageUrl = null;
                    if(data.image != null){
                        newImageUrl = '{{ url(asset("storage/uploads/drivers-images/")) }}'+'/' + data.image
                    }else{
                        newImageUrl = '{{ url(asset("/assets/media/avatars/blank.png")); }}'
                    }
                    var symbolLabel = document.getElementById('driver-image');
                    symbolLabel.style.backgroundImage = 'url(' + newImageUrl + ')';
                }
            });

    });
</script>
<script>
    function changeDriverId(driverId){
        var id = driverId;
        url = '{{ route('drivers.driverDetails', ':id') }}',
                url = url.replace(':id', id);
            $.ajax({
                url: url,
                data: {
                    driver_id: id,
                },
                type: "GET",
                success: function(data) {
                    $('.driver_name').text(data.name);
                    $('.driver_car').text(data.car.name);
                    var symbolLabel = document.querySelector('.symbol-label');
                    var newImageUrl = null;
                    if(data.image != null){
                        newImageUrl = '{{ url(asset("storage/uploads/drivers-images/")) }}'+'/' + data.image
                    }else{
                        newImageUrl = '{{ url(asset("/assets/media/avatars/blank.png")); }}'
                    }
                    var symbolLabel = document.getElementById('driver-image');
                    symbolLabel.style.backgroundImage = 'url(' + newImageUrl + ')';
                }
            });
    }
</script>
<script>
    $('body').on('change', '#edit_number_of_passengers', function(e) {
        var number_of_passengers = $(this).val(); // Use $(this) to refer to the changed element
        var url = '{{ route('orders.getFreeDriversByNumberOfPassengers', ':number_of_passengers') }}';
        url = url.replace(':number_of_passengers', number_of_passengers);
        
        $.ajax({
            url: url,
            data: {
                number_of_passengers: number_of_passengers,
            },
            type: "GET",
            success: function(data) {
                $('.FreeDrivers').empty();
                $('.FreeDrivers').append('<option value="{{ null }}">{{ t('Select Driver') }}</option>');
                var orderDriverId = {{ $order->driver_id }};
                var orderNumberOfPassengers = {{ $order->number_of_passengers }};
                var driverCarNumberOfPassengers = {{ $order?->driver?->category?->number_of_passengers }};

                $.each(data.freeDrivers, function(index, driver){
                    var selectedAttribute = {{ $order->driver_id }} === driver.id ? 'selected' : '';
                    if (selectedAttribute === 'selected') {
                        changeDriverId(driver.id);
                    } 
                    /* if(orderNumberOfPassengers === driverCarNumberOfPassengers && driver.category.number_of_passengers === orderNumberOfPassengers && driver.id != orderDriverId){
                        $('.FreeDrivers').append('<option value="{{ $order->driver_id }}" ' + selectedAttribute + '>{{ $order?->driver?->name }}</option>');
                     } */
                    $('.FreeDrivers').append('<option value="' + driver.id +
                        '" ' + selectedAttribute + '>' + driver.name + '</option>');
                });
                $('.FreeDrivers').val(orderDriverId);
            }
        });
    });
</script>



