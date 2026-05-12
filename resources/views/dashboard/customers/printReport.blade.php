<div class="modal fade" id="kt_modal_print_customer" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">
            <div class="modal-header" id="kt_modal_print_customer_header">
                <h2 class="fw-bolder">{{ t('Range Report') }}</h2>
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
                <form id="print-report" class="form" method="POST" action="{{ route('customers.printReport') }}" enctype="multipart/form-data">
                    @csrf
                   <input type="text" name="id" value="{{ $id }}" hidden>
                    <div class="d-flex flex-column scroll-y me-n7 pe-7" id="kt_modal_print_customer_scroll" data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto" data-kt-scroll-dependencies="#kt_modal_print_customer_header" data-kt-scroll-wrappers="#kt_modal_print_customer_scroll" data-kt-scroll-offset="300px">

                        <div class="fv-row mb-7">
                            <label class="required fw-bold fs-6 mb-2 @error('from_date') is-invalid @enderror">{{ t('From Date') }}</label>
                            <input type="date" name="from" id="from_date" value="" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="{{ t('From Date') }}" />
                            <div id="from_date-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>
                        <div class="fv-row mb-7">
                            <label class="required fw-bold fs-6 mb-2 @error('to_date') is-invalid @enderror">{{ t('To Date') }}</label>
                            <input type="date" name="to" id="to_date" value="" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="{{ t('From Date') }}" />
                            <div id="to_date-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>
                        
                    </div>
                    <div class="text-center pt-15">
                        <x-buttons.discard-button />
                        <button type="submit" onclick="closeModal()" class="btn btn-primary"{{--  data-kt-users-modal-action="submit" --}}>
                            <span class="indicator-label">{{ t('Submit') }}</span>
                            <span class="indicator-progress">{{ t('Please wait...') }}
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    function closeModal() {
        setTimeout(() => {
            $('#kt_modal_print_customer').modal('hide');
            document.getElementById('print-report')
            .reset();
            $('.error-msg').text('');

            Swal.fire({
                text: '{{ t("Print Successfully") }}',
                icon: "success",
                buttonsStyling: false,
                confirmButtonText: '{{ t("Ok, got it!") }}',
                customClass: {
                    confirmButton: "btn btn-primary"
                }
            });
        }, 1000); 
    }
</script>