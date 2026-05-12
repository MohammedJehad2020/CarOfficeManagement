<div class="modal fade" id="kt_modal_edit_address_to" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">
            <div class="modal-header" id="kt_modal_add_user_header">
                <h2 class="fw-bolder">{{ t('Edit To Address') }}</h2>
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
                <form id="editAddressTo" class="form" method="POST" action="{{ route('addresses.store') }}"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="text" name="customer_id" value="{{ $order->customer_id }}" hidden>
                    <input type="text" name="id" value="{{ $order->id }}" hidden>
                    <div class="d-flex flex-column scroll-y me-n7 pe-7" id="kt_modal_add_user_scroll"
                        data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}"
                        data-kt-scroll-max-height="auto" data-kt-scroll-dependencies="#kt_modal_add_user_header"
                        data-kt-scroll-wrappers="#kt_modal_add_user_scroll" data-kt-scroll-offset="300px">

                        <div class="fv-row mb-7">
                            <label
                                class="fw-bold fs-6 mb-2 @error('title') is-invalid @enderror">{{ t('Title') }}</label>
                            <input type="text" name="title" value="{{ $order->to_title }}" id="add_title"
                                class="form-control form-control-solid mb-3 mb-lg-0"
                                placeholder="{{ t('Title') }}" />
                            <div id="edit-title-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>

                        <div class="fv-row mb-7">
                            <label
                                class="required fw-bold fs-6 mb-2 @error('address') is-invalid @enderror">{{ t('Address') }}</label>
                            <input type="text" name="address" value="{{ $order->address_to }}" id="add_address"
                                class="form-control form-control-solid mb-3 mb-lg-0"
                                placeholder="{{ t('Address') }}" />
                            <div id="edit-address-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>


                    </div>
                    <div class="text-center pt-15">
                        {{-- <x-buttons.discard-button /> --}}
                        <x-buttons.submit-button />
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    $('#editAddressTo').submit(function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        $.ajax({
            type: 'POST',
            url: "{{ route('address_to.update') }}",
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
                $('#kt_modal_edit_address_to').modal('hide')
                document.getElementById('editAddressTo')
                    .reset(); //reset all inputs in form after storing data
                //console.log(data);
                $('.error-msg').text('');

                Swal.fire({
                    text: '{{ t("Edit Address Successfully") }}',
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
                    var id_error = 'edit-' + index + '-error';
                    $('#' + id_error).text(value[0]);
                });
            }
        });
    });
</script>
