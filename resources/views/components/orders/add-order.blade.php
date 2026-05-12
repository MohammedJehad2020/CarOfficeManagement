<div class="modal fade" id="kt_modal_add_order" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">
            <div class="modal-header" id="kt_modal_add_user_header">
                <h2 class="fw-bolder">{{ t('Add Order') }}</h2>
                <div class="btn btn-icon btn-sm btn-active-icon-primary" data-kt-users-modal-action="close" data-bs-dismiss="modal">
                    <span class="svg-icon svg-icon-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="black" />
                            <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="black" />
                        </svg>
                    </span>
                </div>
            </div>
            <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                <form id="add-order" class="form" method="POST" action="{{ route('orders.store') }}" enctype="multipart/form-data">
                    @csrf
                   <input type="text" name="office_id" value="{{ $office_id }}" hidden >
                    <div class="d-flex flex-column scroll-y me-n7 pe-7" id="kt_modal_add_user_scroll" data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto" data-kt-scroll-dependencies="#kt_modal_add_user_header" data-kt-scroll-wrappers="#kt_modal_add_user_scroll" data-kt-scroll-offset="300px">
                        
                        <div class="mb-7 fv-row">
                            <label for="customer_id" class="required fs-5 fw-bold mb-2 @error('customer_id') is-invalid @enderror">{{ t('Customer') }}</label>
                            <select name="customer_id" id="customer_id" data-control="select2" data-hide-search="true" {{-- data-placeholder="{{ t('Select Customer') }}" --}} class="form-select form-select-solid customer_id">
                                    <option value="{{ null }}">{{ t('Select Customer') }}</option>
                                    @foreach($customers as $customer)
                                      <option value="{{ $customer->id }}" {{-- @(($customer->id==$value)?'selected':'') --}} >{{ t($customer->name) }}</option>
                                    @endforeach
                                    <option value="0">{{ t('Add New Customer') }}</option>
                                </select>
                            <div id="customer_id-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>
                        <div class="fv-row mb-7 name" hidden>
                            <label class="required fw-bold fs-6 mb-2 @error('name') is-invalid @enderror">{{ t('Full Name') }}</label>
                            <input type="text" name="name" id="name" value="" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="{{ t('Full Name') }}" />
                            <div id="name-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>

                        <div class="fv-row mb-7 mobile" hidden>
                            <label class="required fw-bold fs-6 mb-2 @error('mobile') is-invalid @enderror">{{ t('Mobile') }}</label>
                            <input type="number" name="mobile" id="mobile" value="" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="{{ t('Mobile') }}" />
                            <div id="mobile-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>

                        <div class="mb-7 fv-row">
                            <label for="address_from" class="required fs-5 fw-bold mb-2 @error('address_from') is-invalid @enderror">{{ t('From Address') }}</label>
                            <select name="address_from_id" id="address_from_id" data-control="select2" data-hide-search="true" {{-- data-placeholder="{{ t('Select Customer') }}" --}} class="form-select form-select-solid addresses FromAddress">
                                    <option value="{{ null }}">{{ t('Select Address') }}</option>
                                </select>
                            <div id="address_from_id-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>

                        <div class="fv-row mb-7 from_title" hidden>
                            <label class="required fw-bold fs-6 mb-2 @error('from_title') is-invalid @enderror">{{ t('From Title') }}</label>
                            <input type="text" name="from_title" id="from_title" value="" class="form-control form-control-solid mb-3 mb-lg-0 from_title" placeholder="{{ t('From Title') }}" />
                            <div id="from_title-error" class="text-danger error-msg"> </div>
                        </div>
                        <div class="fv-row mb-7 from_address" hidden>
                            <label class="required fw-bold fs-6 mb-2 @error('from_address') is-invalid @enderror">{{ t('From Address') }}</label>
                            <input type="text" name="address_from" id="from_address" value="" class="form-control form-control-solid mb-3 mb-lg-0 from_address" placeholder="{{ t('From Address') }}" />
                            <div id="address_from-error" class="text-danger error-msg"> </div>
                        </div>

                        <div class="fv-row mb-7 from_lon" hidden>
                            <label class="required fw-bold fs-6 mb-2 @error('from_lon') is-invalid @enderror">{{ t('From Langitude') }}</label>
                            <input type="text" name="from_lon" id="from_lon" value="" class="form-control form-control-solid mb-3 mb-lg-0 from_lon" placeholder="{{ t('From Langitude') }}" />
                            <div id="from_lon-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>
                        <div class="fv-row mb-7 from_lat" hidden>
                            <label class="required fw-bold fs-6 mb-2 @error('from_lat') is-invalid @enderror">{{ t('From Latitude') }}</label>
                            <input type="text" name="from_lat" id="from_lat" value="" class="form-control form-control-solid mb-3 mb-lg-0 from_lat" placeholder="{{ t('From Langitude') }}" />
                            <div id="from_lat-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>

                        <div class="mb-7 fv-row">
                            <label for="address_to" class="fs-5 fw-bold mb-2 @error('address_to') is-invalid @enderror">{{ t('To Address') }}</label>
                            <select name="address_to_id" id="address" data-control="select2" data-hide-search="true" {{-- data-placeholder="{{ t('Select Customer') }}" --}} class="form-select form-select-solid addresses ToAddress">
                                    <option value="{{ null }}">{{ t('Select Address') }}</option>
                                    
                                </select>
                            <div id="address_to_id-error" class="text-danger error-msg"></div>
                        </div>
                        <div class="fv-row mb-7 to_title" hidden>
                            <label class="fw-bold fs-6 mb-2 @error('to_title') is-invalid @enderror">{{ t('To Title') }}</label>
                            <input type="text" name="to_title" id="to_title" value="" class="form-control form-control-solid mb-3 mb-lg-0 to_title" placeholder="{{ t('To Title') }}" />
                            <div id="to_title-error" class="text-danger error-msg"> </div>
                        </div>
                        <div class="fv-row mb-7 to_address" hidden>
                            <label class="fw-bold fs-6 mb-2 @error('to_address') is-invalid @enderror">{{ t('To Address') }}</label>
                            <input type="text" name="address_to" id="address_to" value="" class="form-control form-control-solid mb-3 mb-lg-0 to_address" placeholder="{{ t('To Address') }}" />
                            <div id="address_to-error" class="text-danger error-msg"> </div>
                        </div>
                        <div class="fv-row mb-7 to_lon" hidden>
                            <label class="required fw-bold fs-6 mb-2 @error('to_lon') is-invalid @enderror">{{ t('To Langitude') }}</label>
                            <input type="text" name="to_lon" id="to_lon" value="" class="form-control form-control-solid mb-3 mb-lg-0 to_lon" placeholder="{{ t('To Langitude') }}" />
                            <div id="to_lon-error" class="text-danger error-msg"></div>
                        </div>
                        <div class="fv-row mb-7 to_lat" hidden>
                            <label class="required fw-bold fs-6 mb-2 @error('to_lat') is-invalid @enderror">{{ t('To Latitude') }}</label>
                            <input type="text" name="to_lat" id="to_lat" value="" class="form-control form-control-solid mb-3 mb-lg-0 to_lat" placeholder="{{ t('To Langitude') }}" />
                            <div id="to_lat-error" class="text-danger error-msg"></div>
                        </div>
                        <div class="mb-7 fv-row">
                            <label for="number_of_passengers" class="required fs-5 fw-bold mb-2 @error('number_of_passengers') is-invalid @enderror">{{ t('Number of Passengers') }}</label>
                            <select name="number_of_passengers" id="number_of_passengers" data-control="select2" data-hide-search="true" class="form-select form-select-solid number_of_passengers">
                                    <option value="{{ null }}">{{ t('Select Number of passengers') }}</option>
                                    <option value="5">5</option>
                                    <option value="7">7</option>
                                </select>
                            <div id="number_of_passengers-error" class="text-danger error-msg"></div>
                        </div>
                        <div class="fv-row mb-7">
                            <label class="fw-bold fs-6 mb-2 @error('with_invoice') is-invalid @enderror">{{ t('Issuing a tax invoice') }}</label>
                            <div class="col-lg-8 d-flex align-items-center">
                                <div class="form-check form-check-solid form-switch fv-row">
                                    <input class="form-check-input w-45px h-30px" type="checkbox" name="with_invoice" id="allowmarketing">
                                    <label class="form-check-label" for="allowmarketing"></label>
                                </div>
                            </div>
                            <div id="with_invoice-error" class="text-danger error-msg"></div>
                        </div>
                        <div class="fv-row mb-7 InvoiceTitle" hidden>
                            <label class="fw-bold fs-6 mb-2 @error('invoice_title') is-invalid @enderror">{{ t('Invoice Title') }}</label>
                            <input type="text" name="invoice_title" id="invoice_title" value="" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="{{ t('Invoice Title') }}" />
                            <div id="invoice_title-error" class="text-danger error-msg"></div>
                        </div>

                        <div class="fv-row mb-7">
                            <label class="required fw-bold fs-6 mb-2">{{ t('Driver') }}</label>
                            <div class="d-flex fv-row FreeDriver" id="FreeDriver">

                            </div>
                            <div class='separator separator-dashed my-5'></div>
                            <div id="driver_id-error" class="text-danger error-msg"> </div>
                        </div>

                    </div>
                    <div class="text-center pt-15">
                        <x-buttons.discard-button />
                        <x-buttons.submit-button />
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
    $('#add-order').submit(function(e) {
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
                $('#kt_modal_add_order').modal('hide')
                document.getElementById('add-order')
                    .reset(); //reset all inputs in form after storing data
                //console.log(data);
                $('.error-msg').text('');

                Swal.fire({
                    text: "Added Order Successfully",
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
                    var id_error = index + '-error';
                    $('#' + id_error).text(value[0]);
                });
            }
        });
    });
</script>