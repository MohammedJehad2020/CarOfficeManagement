<div class="modal fade" id="kt_modal_edit_order_status" tabindex="-1" aria-hidden="true">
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
                <form id="edit-order-status" class="form" method="POST" action="{{ route('orders.store') }}"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="text" name="id" value="{{ $order->id }}" hidden>
                    <input type="text" name="office_id" value="{{ $order->office_id }}" hidden>
                    <div class="d-flex flex-column scroll-y me-n7 pe-7" id="kt_modal_add_user_scroll"
                        data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}"
                        data-kt-scroll-max-height="auto" data-kt-scroll-dependencies="#kt_modal_add_user_header"
                        data-kt-scroll-wrappers="#kt_modal_add_user_scroll" data-kt-scroll-offset="300px">
                        <div class="mb-7 fv-row">
                            <label for="status" class="required fs-5 fw-bold mb-2">{{ t('Status') }}</label>
                           <select name="status"
                                    id="status"
                                    data-control="select2"
                                    data-hide-search="true"
                                    data-placeholder="{{ t('Select Status') }}"
                                    class="form-select form-select-solid">

                                <option selected
                                        value="{{ $order->status->value }}">

                                    {{ $order->status->label() }}

                                </option>

                                @foreach($order->status->transitions() as $status)

                                    <option value="{{ $status->value }}"
                                        {{ $order->status === $status ? 'selected' : '' }}>

                                        {{ $status->label() }}

                                    </option>

                                @endforeach

                            </select>
                            <div id="status-error" class="text-danger error-msg">{{-- $message --}}</div>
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
    $('#edit-order-status').submit(function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        $.ajax({
            type: 'POST',
            url: "{{ route('orders.updateStatus') }}",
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
                $('#kt_modal_edit_order_status').modal('hide')
                document.getElementById('edit-order-status')
                    .reset(); //reset all inputs in form after storing data
                //console.log(data);
                $('.error-msg').text('');

                Swal.fire({
                    text: '{{ t("Edit Order Status Successfully") }}',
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