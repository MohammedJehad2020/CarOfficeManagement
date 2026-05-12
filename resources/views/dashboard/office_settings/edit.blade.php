<x-master title="{{ t('Office Setting') }}">
    <div id="kt_modal_add_order"></div>

    <div class="card mb-5 mb-xl-10">
        <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
            data-bs-target="#kt_account_profile_details" aria-expanded="true" aria-controls="kt_account_profile_details">
            <div class="card-title m-0">
                <h3 class="fw-bolder m-0">{{ t('Settings') }}</h3>
            </div>
        </div>
        <div {{-- id="kt_account_settings_profile_details" --}} class="collapse show">
            <form id="office_settings_form" class="form" method="POST" action=""
                enctype="multipart/form-data">
                @csrf
                {{-- @method('patch') --}}
                <div class="card-body border-top p-9">
                    <input type="text" name="id" value="{{ $office_setting->id }}" hidden>

                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label required fw-bold fs-6">{{ t('Commission') }}</label>
                        <div class="col-lg-3 fv-row">
                            <input type="text" name="commission" id="commission"
                                class="form-control form-control-lg form-control-solid"
                                placeholder="{{ t('Commission') }}" value="{{ $office_setting?->commission }}" />
                            <div id="commission-error" class="text-danger error-msg"></div>
                        </div>
                    </div>
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label required fw-bold fs-6">{{ t('Min Cost') }}</label>
                        <div class="col-lg-3 fv-row">
                            <input type="text" name="min_cost" id="min_cost"
                                class="form-control form-control-lg form-control-solid"
                                placeholder="{{ t('Min Cost') }}" value="{{ $office_setting?->min_cost }}" />
                            <div id="min_cost-error" class="text-danger error-msg"></div>
                        </div>
                    </div>
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label required fw-bold fs-6">{{ t('Kl Cost') }}</label>
                        <div class="col-lg-3 fv-row">
                            <input type="text" name="kl_cost" id="kl_cost"
                                class="form-control form-control-lg form-control-solid"
                                placeholder="{{ t('Kl Cost') }}" value="{{ $office_setting?->kl_cost }}" />
                            <div id="kl_cost-error" class="text-danger error-msg"></div>
                        </div>
                    </div>
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label required fw-bold fs-6">{{ t('Min Balance') }}</label>
                        <div class="col-lg-3 fv-row">
                            <input type="text" name="min_balance" id="min_balance"
                                class="form-control form-control-lg form-control-solid"
                                placeholder="{{ t('Min Balance') }}" value="{{ $office_setting?->min_balance }}" />
                            <div id="min_balance-error" class="text-danger error-msg"></div>
                        </div>
                    </div>
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label required fw-bold fs-6">{{ t('Min Waiting') }}</label>
                        <div class="col-lg-3 fv-row">
                            <input type="text" name="min_waiting" id="min_waiting"
                                class="form-control form-control-lg form-control-solid"
                                placeholder="{{ t('Min Waiting') }}" value="{{ $office_setting?->min_waiting }}" />
                            <div id="min_waiting-error" class="text-danger error-msg"></div>
                        </div>
                    </div>
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label required fw-bold fs-6">{{ t('Cost Waiting') }}</label>
                        <div class="col-lg-3 fv-row">
                            <input type="text" name="cost_waiting" id="cost_waiting"
                                class="form-control form-control-lg form-control-solid"
                                placeholder="{{ t('Cost Waiting') }}" value="{{ $office_setting?->cost_waiting }}" />
                            <div id="cost_waiting-error" class="text-danger error-msg"></div>
                        </div>
                    </div>
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label required fw-bold fs-6">{{ t('Tax Rate') }}</label>
                        <div class="col-lg-3 fv-row">
                            <input type="text" name="tax_value" id="tax_value"
                                class="form-control form-control-lg form-control-solid"
                                placeholder="{{ t('Tax Rate') }}" value="{{ $office_setting?->tax_value }}" />
                            <div id="tax_value-error" class="text-danger error-msg"></div>
                        </div>
                    </div>
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label required fw-bold fs-6">{{ t('Invoice Start') }}</label>
                        <div class="col-lg-3 fv-row">
                            <input type="text" name="invoice_start" id="invoice_start"
                                class="form-control form-control-lg form-control-solid"
                                placeholder="{{ t('Invoice Start') }}" value="{{ $office_setting?->invoice_start }}" />
                            <div id="invoice_start-error" class="text-danger error-msg"></div>
                        </div>
                    </div>

                   
                </div>
                <div class="card-footer d-flex justify-content-center py-6 px-9">
                    <x-buttons.discard-button />
                    <x-buttons.submit-button />
                </div>
            </form>
        </div>
    </div>
</x-master>
@include('dashboard.includes.scripts.orderJs')

<script>
    $('#office_settings_form').submit(function(e) {
        e.preventDefault();
        var id = $('#id').val();
        var url = '{{ route('office_settings.store') }}';
        // url = url.replace(':id', id);
        let formData = new FormData(this);
        $.ajax({
            type: 'POST',
            url: url,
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
                document.getElementById('office_settings_form')
                    .reset(); //reset all inputs in form after storing data
                //console.log(data);
                $('.error-msg').text('');

                Swal.fire({
                    text: '{{ t("Edited Successfully") }}',
                    icon: "success",
                    buttonsStyling: false,
                    confirmButtonText: '{{ t("Ok, got it!") }}',
                    customClass: {
                        confirmButton: "btn btn-primary"
                    }
                });
                $('#commission').val(data.commission);
                $('#min_cost').val(data.min_cost);
                $('#kl_cost').val(data.kl_cost);
                $('#min_balance').val(data.min_balance);
                $('#min_waiting').val(data.min_waiting);
                $('#cost_waiting').val(data.cost_waiting);
                $('#tax_value').val(data.tax_value);
                $('#invoice_start').val(data.invoice_start);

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
